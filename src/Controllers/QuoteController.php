<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\BasePublicController;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Core\Uploader;
use App\Middleware\RateLimiter;
use App\Repositories\ServiceRepository;
use App\Services\QuoteService;
use App\Services\SettingsService;

class QuoteController extends BasePublicController
{
    public function showForm(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $services = (new ServiceRepository())->allPublished($locale);
        $this->view('pages/quote/form', [
            'pageTitle' => t('seo.quote_title'),
            'metaDescription' => t('seo.quote_desc'),
            'canonical' => base_url('/' . $locale . '/devis'),
            'activePage' => 'quote',
            'services' => $services,
            'pageScripts' => ['quote.js'],
            'formData' => $_SESSION['_quote_form'] ?? [],
            'formErrors' => $_SESSION['_quote_errors'] ?? [],
        ]);
        unset($_SESSION['_quote_form'], $_SESSION['_quote_errors']);
    }

    public function submit(array $params): void
    {
        $locale = $this->resolveLocale($params);
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            flash('error', t('errors.csrf_invalid'));
            $this->redirect(locale_url('devis', $locale));
        }

        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!RateLimiter::hit('quote:' . $ip, 8, 600)) {
            flash('error', t('errors.generic'));
            $this->redirect(locale_url('devis', $locale));
        }

        $data = [
            'services' => $_POST['services'] ?? [],
            'governorate' => Validator::sanitizeString($_POST['governorate'] ?? ''),
            'city' => Validator::sanitizeString($_POST['city'] ?? ''),
            'address' => Validator::sanitizeString($_POST['address'] ?? ''),
            'map_location' => Validator::sanitizeString($_POST['map_location'] ?? ''),
            'building_type' => Validator::sanitizeString($_POST['building_type'] ?? ''),
            'property_status' => Validator::sanitizeString($_POST['property_status'] ?? ''),
            'surface_m2' => Validator::sanitizeString($_POST['surface_m2'] ?? ''),
            'rooms_count' => Validator::sanitizeString($_POST['rooms_count'] ?? ''),
            'description' => Validator::sanitizeString($_POST['description'] ?? ''),
            'desired_start_date' => Validator::sanitizeString($_POST['desired_start_date'] ?? ''),
            'budget_min' => Validator::sanitizeString($_POST['budget_min'] ?? ''),
            'budget_max' => Validator::sanitizeString($_POST['budget_max'] ?? ''),
            'budget_unknown' => !empty($_POST['budget_unknown']) ? '1' : '',
            'full_name' => Validator::sanitizeString($_POST['full_name'] ?? ''),
            'phone' => Validator::sanitizeString($_POST['phone'] ?? ''),
            'email' => Validator::sanitizeString($_POST['email'] ?? ''),
            'preferred_contact' => Validator::sanitizeString($_POST['preferred_contact'] ?? ''),
            'preferred_language' => Validator::sanitizeString($_POST['preferred_language'] ?? $locale),
            'locale' => $locale,
        ];

        $rules = [
            'full_name' => 'required|min:2|max:150',
            'phone' => 'required|min:6|max:50',
            'email' => 'email|max:190',
            'description' => 'required|min:10|max:5000',
            'governorate' => 'max:120',
            'city' => 'max:120',
            'address' => 'max:500',
            'surface_m2' => 'numeric',
            'rooms_count' => 'numeric',
            'budget_min' => 'numeric',
            'budget_max' => 'numeric',
            'preferred_language' => 'in:fr,ar,en',
            'preferred_contact' => 'in:phone,email,whatsapp',
        ];
        $errors = Validator::validate($data, $rules);

        $serviceIds = array_values(array_filter(array_map('intval', (array)$data['services']), fn($v) => $v > 0));
        if (empty($serviceIds)) {
            $errors['services'][] = t('validation.required');
        }

        if ($data['budget_min'] !== '' && $data['budget_max'] !== '' && (float)$data['budget_min'] > (float)$data['budget_max']) {
            $errors['budget_max'][] = t('validation.in');
        }

        $files = Uploader::normalizeFilesArray($_FILES['attachments'] ?? []);
        if (count($files) > 10) {
            $errors['attachments'][] = t('validation.max', ['max' => '10']);
        }

        if (!empty($errors)) {
            $_SESSION['_quote_form'] = $_POST;
            $_SESSION['_quote_errors'] = $errors;
            flash('error', t('errors.generic'));
            $this->redirect(locale_url('devis', $locale));
        }

        try {
            $service = new QuoteService();
            $result = $service->createQuote($data, $serviceIds, $files);
            $this->redirect(locale_url('devis/confirmation/' . urlencode($result['reference']), $locale));
        } catch (\Throwable $e) {
            logger('error', 'Quote submission failed', ['error' => $e->getMessage()]);
            $_SESSION['_quote_form'] = $_POST;
            flash('error', t('errors.generic'));
            $this->redirect(locale_url('devis', $locale));
        }
    }

    public function confirmation(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $ref = $params['ref'] ?? '';
        $quote = null;
        if ($ref) {
            $quote = Database::fetch('SELECT qr.reference, qr.created_at, qr.status, c.full_name FROM quote_requests qr LEFT JOIN customers c ON c.id=qr.customer_id WHERE qr.reference = :ref LIMIT 1', ['ref' => $ref]);
        }
        if (!$quote) {
            \App\Core\Response::notFound();
        }
        $this->view('pages/quote/confirmation', [
            'pageTitle' => t('quote.success_title'),
            'metaDescription' => t('quote.success_text'),
            'canonical' => base_url('/' . $locale . '/devis/confirmation/' . $ref),
            'quote' => $quote,
        ]);
    }
}
