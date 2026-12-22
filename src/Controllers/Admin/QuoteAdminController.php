<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\I18n;
use App\Core\Auth;
use App\Core\Csrf;

class QuoteAdminController extends Controller
{
    private array $statuses = ['new','in_review','contacted','quoted','sent','accepted','rejected','completed','archived'];

    public function index(array $params): void
    {
        I18n::init('fr');
        $status = trim((string)($_GET['status'] ?? ''));
        $q = trim((string)($_GET['q'] ?? ''));
        $where = [];
        $bind = [];
        if ($status !== '' && in_array($status, $this->statuses, true)) { $where[] = 'qr.status = :status'; $bind['status'] = $status; }
        if ($q !== '') { $where[] = '(qr.reference ILIKE :q OR c.full_name ILIKE :q OR c.email ILIKE :q OR c.phone ILIKE :q OR qr.city ILIKE :q)'; $bind['q'] = '%' . $q . '%'; }
        $sql = "SELECT qr.*, c.full_name, c.email, c.phone FROM quote_requests qr LEFT JOIN customers c ON c.id=qr.customer_id";
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY qr.created_at DESC LIMIT 200';
        $quotes = Database::fetchAll($sql, $bind);
        $this->adminView('admin/quotes/index', [
            'adminTitle' => t('admin.quotes.title'),
            'activeAdmin' => 'quotes',
            'quotes' => $quotes,
            'status' => $status,
            'q' => $q,
            'statuses' => $this->statuses,
        ]);
    }

    public function show(array $params): void
    {
        I18n::init('fr');
        $id = (int)($params['id'] ?? 0);
        $quote = Database::fetch("SELECT qr.*, c.full_name, c.email, c.phone, c.preferred_contact_method, c.preferred_language, c.city as c_city, c.governorate as c_gov, c.address as c_address
            FROM quote_requests qr LEFT JOIN customers c ON c.id=qr.customer_id WHERE qr.id=:id", ['id'=>$id]);
        if (!$quote) { http_response_code(404); echo 'Not found'; return; }
        $services = Database::fetchAll('SELECT * FROM quote_request_services WHERE quote_request_id=:id ORDER BY id', ['id'=>$id]);
        $attachments = Database::fetchAll('SELECT * FROM quote_attachments WHERE quote_request_id=:id ORDER BY created_at DESC', ['id'=>$id]);
        $history = Database::fetchAll('SELECT h.*, u.name as user_name FROM quote_status_history h LEFT JOIN users u ON u.id=h.changed_by_user_id WHERE h.quote_request_id=:id ORDER BY h.created_at DESC', ['id'=>$id]);
        $notes = Database::fetchAll('SELECT n.*, u.name as user_name FROM quote_notes n LEFT JOIN users u ON u.id=n.user_id WHERE n.quote_request_id=:id ORDER BY n.created_at DESC', ['id'=>$id]);
        $this->adminView('admin/quotes/show', [
            'adminTitle' => $quote['reference'],
            'activeAdmin' => 'quotes',
            'quote' => $quote,
            'quoteServices' => $services,
            'attachments' => $attachments,
            'history' => $history,
            'notes' => $notes,
            'statuses' => $this->statuses,
        ]);
    }

    public function updateStatus(array $params): void
    {
        I18n::init('fr');
        Csrf::verifyOrFail();
        $id = (int)($params['id'] ?? 0);
        $new = trim((string)($_POST['status'] ?? ''));
        $note = trim((string)($_POST['note'] ?? ''));
        if (!in_array($new, $this->statuses, true)) { $this->redirect(base_url('/admin/quotes/' . $id)); }
        $quote = Database::fetch('SELECT id,status FROM quote_requests WHERE id=:id', ['id'=>$id]);
        if (!$quote) { $this->redirect(base_url('/admin/quotes')); }
        $old = $quote['status'];
        Database::query('UPDATE quote_requests SET status=:s, updated_at=NOW() WHERE id=:id', ['s'=>$new,'id'=>$id]);
        Database::query('INSERT INTO quote_status_history (quote_request_id, old_status, new_status, note, changed_by_user_id, created_at) VALUES (:qid,:old,:new,:note,:uid,NOW())', [
            'qid'=>$id,'old'=>$old,'new'=>$new,'note'=>$note ?: null,'uid'=>Auth::id()
        ]);
        Auth::log('quote.status', 'quote_requests', $id, "Status $old -> $new", ['old'=>$old,'new'=>$new]);
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/quotes/' . $id));
    }

    public function addNote(array $params): void
    {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id = (int)($params['id'] ?? 0);
        $note = trim((string)($_POST['note'] ?? ''));
        if ($note !== '') {
            Database::query('INSERT INTO quote_notes (quote_request_id, user_id, note, created_at) VALUES (:qid,:uid,:note,NOW())', [
                'qid'=>$id,'uid'=>Auth::id(),'note'=>$note
            ]);
            Auth::log('quote.note', 'quote_requests', $id, 'Note added');
            flash('success', t('admin.common.saved'));
        }
        $this->redirect(base_url('/admin/quotes/' . $id));
    }

    public function delete(array $params): void
    {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id = (int)($params['id'] ?? 0);
        // delete attachments files
        $atts = Database::fetchAll('SELECT storage_path FROM quote_attachments WHERE quote_request_id=:id', ['id'=>$id]);
        foreach ($atts as $a) { $p = \App\Core\Config::root() . '/' . ltrim($a['storage_path'], '/'); if (is_file($p)) @unlink($p); }
        Database::query('DELETE FROM quote_requests WHERE id=:id', ['id'=>$id]);
        Auth::log('quote.delete', 'quote_requests', $id, 'Quote deleted');
        flash('success', t('admin.common.deleted'));
        $this->redirect(base_url('/admin/quotes'));
    }

    public function downloadAttachment(array $params): void
    {
        I18n::init('fr');
        $id = (int)($params['id'] ?? 0);
        $attId = (int)($params['attachmentId'] ?? 0);
        $att = Database::fetch('SELECT * FROM quote_attachments WHERE id=:aid AND quote_request_id=:qid', ['aid'=>$attId,'qid'=>$id]);
        if (!$att) { http_response_code(404); echo 'Not found'; return; }
        $path = \App\Core\Config::root() . '/' . ltrim($att['storage_path'], '/');
        if (!is_file($path)) { http_response_code(404); echo 'Not found'; return; }
        header('Content-Type: ' . ($att['mime_type'] ?: 'application/octet-stream'));
        header('Content-Length: ' . filesize($path));
        header('Content-Disposition: attachment; filename="' . str_replace('"','', $att['original_name']) . '"');
        readfile($path);
        exit;
    }

    public function export(array $params): void
    {
        I18n::init('fr');
        $rows = Database::fetchAll("SELECT qr.reference, qr.status, qr.created_at, c.full_name, c.email, c.phone, qr.governorate, qr.city, qr.building_type, qr.surface_m2, qr.budget_min, qr.budget_max, qr.description
            FROM quote_requests qr LEFT JOIN customers c ON c.id=qr.customer_id ORDER BY qr.created_at DESC");
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="quotes-export-' . date('Ymd-His') . '.csv"');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, ['Reference','Status','Date','Nom','Email','Téléphone','Gouvernorat','Ville','Type','Surface m2','Budget min','Budget max','Description']);
        foreach ($rows as $r) {
            fputcsv($out, [$r['reference'],$r['status'],$r['created_at'],$r['full_name'],$r['email'],$r['phone'],$r['governorate'],$r['city'],$r['building_type'],$r['surface_m2'],$r['budget_min'],$r['budget_max'],$r['description']]);
        }
        fclose($out);
        exit;
    }
}
