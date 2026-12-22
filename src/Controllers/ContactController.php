<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\BasePublicController;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Core\Mailer;
use App\Middleware\RateLimiter;
use App\Services\SettingsService;

class ContactController extends BasePublicController
{
    public function show(array $params): void
    {
        $locale = $this->resolveLocale($params);
        $this->view('pages/contact', [
            'pageTitle' => t('seo.contact_title'),
            'metaDescription' => t('seo.contact_desc'),
            'canonical' => base_url('/' . $locale . '/contact'),
            'activePage' => 'contact',
            'formData' => $_SESSION['_contact_form'] ?? [],
            'formErrors' => $_SESSION['_contact_errors'] ?? [],
        ]);
        unset($_SESSION['_contact_form'], $_SESSION['_contact_errors']);
    }

    public function submit(array $params): void
    {
        $locale = $this->resolveLocale($params);
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            flash('error', t('errors.csrf_invalid'));
            $this->redirect(locale_url('contact', $locale));
        }
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        if (!RateLimiter::hit('contact:' . $ip, 8, 600)) {
            flash('error', t('errors.generic'));
            $this->redirect(locale_url('contact', $locale));
        }
        $data = [
            'name' => Validator::sanitizeString($_POST['name'] ?? ''),
            'email' => Validator::sanitizeString($_POST['email'] ?? ''),
            'phone' => Validator::sanitizeString($_POST['phone'] ?? ''),
            'subject' => Validator::sanitizeString($_POST['subject'] ?? ''),
            'message' => Validator::sanitizeString($_POST['message'] ?? ''),
        ];
        $errors = Validator::validate($data, [
            'name' => 'required|min:2|max:150',
            'email' => 'email|max:190',
            'phone' => 'max:50',
            'subject' => 'max:200',
            'message' => 'required|min:10|max:5000',
        ]);
        if (!empty($errors)) {
            $_SESSION['_contact_form'] = $_POST;
            $_SESSION['_contact_errors'] = $errors;
            flash('error', t('errors.generic'));
            $this->redirect(locale_url('contact', $locale));
        }
        Database::query('INSERT INTO contact_messages (locale,name,email,phone,subject,message,status,ip_address,created_at) VALUES (:locale,:name,:email,:phone,:subject,:message,\'new\',:ip,NOW())', [
            'locale'=>$locale,'name'=>$data['name'],'email'=>$data['email']?:null,'phone'=>$data['phone']?:null,'subject'=>$data['subject']?:null,'message'=>$data['message'],'ip'=>$ip
        ]);
        $adminTo = (string)config('MAIL_ADMIN_TO', SettingsService::get('company_email', ''));
        if ($adminTo) {
            $body = '<h2>Nouveau message de contact</h2><p><strong>Nom :</strong> '.e($data['name']).'</p><p><strong>Email :</strong> '.e($data['email']).'</p><p><strong>Téléphone :</strong> '.e($data['phone']).'</p><p><strong>Sujet :</strong> '.e($data['subject']).'</p><p><strong>Message :</strong><br>'.nl2br(e($data['message'])).'</p>';
            Mailer::send($adminTo, 'Nouveau message de contact - Atelier Bâti', $body);
        }
        flash('success', t('contact.success'));
        $this->redirect(locale_url('contact', $locale));
    }
}
