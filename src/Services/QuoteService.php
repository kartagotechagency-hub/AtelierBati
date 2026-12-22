<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Mailer;
use App\Core\Uploader;
use App\Core\Validator;
use App\Core\Config;

class QuoteService
{
    public function createQuote(array $data, array $serviceIds, array $files): array
    {
        $ref = $this->generateReference();
        $now = now();

        return Database::transaction(function ($pdo) use ($data, $serviceIds, $files, $ref, $now) {
            // Upsert-ish customer by email/phone
            $customerId = $this->findOrCreateCustomer($data, $now);

            $budgetUnknown = !empty($data['budget_unknown']);
            $stmt = $pdo->prepare('INSERT INTO quote_requests
                (reference, customer_id, status, locale, building_type, property_status, surface_m2, rooms_count, governorate, city, address, map_location, desired_start_date, budget_min, budget_max, budget_unknown, description, source, created_at, updated_at)
                VALUES (:reference,:customer_id,:status,:locale,:building_type,:property_status,:surface_m2,:rooms_count,:governorate,:city,:address,:map_location,:desired_start_date,:budget_min,:budget_max,:budget_unknown,:description,:source,:created_at,:updated_at)
                RETURNING id');
            $stmt->execute([
                'reference' => $ref,
                'customer_id' => $customerId,
                'status' => 'new',
                'locale' => $data['locale'] ?? 'fr',
                'building_type' => $data['building_type'] ?: null,
                'property_status' => $data['property_status'] ?: null,
                'surface_m2' => $data['surface_m2'] !== '' ? $data['surface_m2'] : null,
                'rooms_count' => $data['rooms_count'] !== '' ? (int)$data['rooms_count'] : null,
                'governorate' => $data['governorate'] ?: null,
                'city' => $data['city'] ?: null,
                'address' => $data['address'] ?: null,
                'map_location' => $data['map_location'] ?: null,
                'desired_start_date' => $data['desired_start_date'] ?: null,
                'budget_min' => (!$budgetUnknown && $data['budget_min'] !== '') ? $data['budget_min'] : null,
                'budget_max' => (!$budgetUnknown && $data['budget_max'] !== '') ? $data['budget_max'] : null,
                'budget_unknown' => $budgetUnknown ? 'true' : 'false',
                'description' => $data['description'],
                'source' => 'website',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $quoteId = (int)$stmt->fetchColumn();

            // Services
            $svcStmt = $pdo->prepare('INSERT INTO quote_request_services (quote_request_id, service_id, service_name) VALUES (:qid,:sid,:name)');
            $serviceNames = [];
            foreach ($serviceIds as $sid) {
                $s = Database::fetch('SELECT s.id, st.title FROM services s LEFT JOIN service_translations st ON st.service_id=s.id AND st.locale=:l WHERE s.id=:id', ['id'=>$sid,'l'=>$data['locale'] ?? 'fr']);
                $name = $s['title'] ?? ('Service #' . $sid);
                $serviceNames[] = $name;
                $svcStmt->execute(['qid'=>$quoteId,'sid'=>$sid,'name'=>$name]);
            }

            // Status history
            $pdo->prepare('INSERT INTO quote_status_history (quote_request_id, old_status, new_status, note, changed_by_user_id, created_at) VALUES (:qid, NULL, :new, :note, NULL, NOW())')
                ->execute(['qid'=>$quoteId,'new'=>'new','note'=>'Demande créée via le site web.']);

            // Attachments
            $uploadDir = Config::root() . '/storage/uploads/private/quotes/' . $quoteId;
            foreach ($files as $file) {
                $res = Uploader::upload($file, $uploadDir, Uploader::DOC_MIMES, Uploader::MAX_SIZE);
                if ($res['ok']) {
                    $pdo->prepare('INSERT INTO quote_attachments (quote_request_id, original_name, stored_name, mime_type, file_size, storage_path, created_at)
                        VALUES (:qid,:orig,:stored,:mime,:size,:path,NOW())')
                        ->execute([
                            'qid' => $quoteId,
                            'orig' => $res['original_name'],
                            'stored' => $res['filename'],
                            'mime' => $res['mime'],
                            'size' => $res['size'],
                            'path' => 'storage/uploads/private/quotes/' . $quoteId . '/' . $res['filename'],
                        ]);
                } else {
                    logger('warning', 'Quote attachment rejected', ['error' => $res['error'] ?? 'unknown', 'name' => $file['name'] ?? '']);
                }
            }

            // Notifications (never block persistence)
            $this->notify($data, $ref, $serviceNames, $quoteId);

            return ['id' => $quoteId, 'reference' => $ref, 'customer_id' => $customerId];
        });
    }

    private function findOrCreateCustomer(array $data, string $now): int
    {
        $email = trim(strtolower((string)($data['email'] ?? '')));
        $phone = trim((string)($data['phone'] ?? ''));
        $customer = null;
        if ($email !== '') {
            $customer = Database::fetch('SELECT id FROM customers WHERE LOWER(email)=:e LIMIT 1', ['e'=>$email]);
        }
        if (!$customer && $phone !== '') {
            $customer = Database::fetch('SELECT id FROM customers WHERE phone=:p LIMIT 1', ['p'=>$phone]);
        }
        if ($customer) {
            Database::query('UPDATE customers SET full_name=:name, email=:email, phone=:phone, preferred_language=:lang, preferred_contact_method=:pcm, address=:addr, city=:city, governorate=:gov, updated_at=NOW() WHERE id=:id', [
                'id' => $customer['id'],
                'name' => $data['full_name'],
                'email' => $email ?: null,
                'phone' => $phone ?: null,
                'lang' => $data['preferred_language'] ?? 'fr',
                'pcm' => $data['preferred_contact'] ?: null,
                'addr' => $data['address'] ?: null,
                'city' => $data['city'] ?: null,
                'gov' => $data['governorate'] ?: null,
            ]);
            return (int)$customer['id'];
        }
        return (int)Database::insert('INSERT INTO customers (full_name,email,phone,preferred_language,preferred_contact_method,address,city,governorate,created_at,updated_at)
            VALUES (:name,:email,:phone,:lang,:pcm,:addr,:city,:gov,NOW(),NOW()) RETURNING id', [
            'name' => $data['full_name'],
            'email' => $email ?: null,
            'phone' => $phone ?: null,
            'lang' => $data['preferred_language'] ?? 'fr',
            'pcm' => $data['preferred_contact'] ?: null,
            'addr' => $data['address'] ?: null,
            'city' => $data['city'] ?: null,
            'gov' => $data['governorate'] ?: null,
        ]);
    }

    private function generateReference(): string
    {
        $date = date('Ymd');
        for ($i = 0; $i < 5; $i++) {
            $ref = 'AB-' . $date . '-' . strtoupper(bin2hex(random_bytes(2)));
            $exists = Database::fetch('SELECT id FROM quote_requests WHERE reference=:r', ['r'=>$ref]);
            if (!$exists) return $ref;
        }
        return 'AB-' . $date . '-' . strtoupper((string)time());
    }

    private function notify(array $data, string $ref, array $serviceNames, int $quoteId): void
    {
        $adminEmail = (string)(SettingsService::get('company_email', config('MAIL_ADMIN_TO', '')));
        $adminTo = (string)config('MAIL_ADMIN_TO', $adminEmail);
        $subject = "Nouvelle demande de devis {$ref} - Atelier Bâti";
        $servicesList = implode(', ', $serviceNames);
        $body = '<h2>Nouvelle demande de devis</h2>'
            . '<p><strong>Référence :</strong> ' . e($ref) . '</p>'
            . '<p><strong>Nom :</strong> ' . e($data['full_name']) . '</p>'
            . '<p><strong>Téléphone :</strong> ' . e($data['phone']) . '</p>'
            . '<p><strong>Email :</strong> ' . e($data['email'] ?? '-') . '</p>'
            . '<p><strong>Localisation :</strong> ' . e(trim(($data['city'] ?? '') . ' ' . ($data['governorate'] ?? ''))) . '</p>'
            . '<p><strong>Services :</strong> ' . e($servicesList) . '</p>'
            . '<p><strong>Description :</strong><br>' . nl2br(e($data['description'])) . '</p>'
            . '<p><a href="' . e(base_url('/admin/quotes/' . $quoteId)) . '">Voir dans l\'admin</a></p>';

        if ($adminTo) {
            $sent = Mailer::send($adminTo, $subject, $body);
            if ($sent) {
                try { Database::query('UPDATE quote_requests SET admin_notified_at=NOW() WHERE id=:id',['id'=>$quoteId]); } catch (\Throwable $e) {}
            }
        }

        // Confirmation to client
        $clientEmail = trim((string)($data['email'] ?? ''));
        if ($clientEmail && filter_var($clientEmail, FILTER_VALIDATE_EMAIL)) {
            $clientSubject = "Confirmation de votre demande {$ref} - Atelier Bâti";
            $clientBody = '<h2>Merci pour votre demande</h2>'
                . '<p>Bonjour ' . e($data['full_name']) . ',</p>'
                . '<p>Nous avons bien reçu votre demande de devis <strong>' . e($ref) . '</strong>.</p>'
                . '<p>Notre équipe vous contactera dans les meilleurs délais.</p>'
                . '<p>— Atelier Bâti</p>';
            Mailer::send($clientEmail, $clientSubject, $clientBody);
        }
    }
}
