<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\Database; use App\Core\I18n; use App\Core\Csrf; use App\Core\Auth;

class CustomerAdminController extends Controller {
    public function index(array $params): void {
        I18n::init('fr');
        $q = trim((string)($_GET['q'] ?? ''));
        $sql = "SELECT c.*, (SELECT COUNT(*) FROM quote_requests qr WHERE qr.customer_id=c.id) as quotes_count FROM customers c";
        $bind = [];
        if ($q !== '') { $sql .= " WHERE c.full_name ILIKE :q OR c.email ILIKE :q OR c.phone ILIKE :q"; $bind['q']='%'.$q.'%'; }
        $sql .= " ORDER BY c.created_at DESC LIMIT 200";
        $customers = Database::fetchAll($sql, $bind);
        $this->adminView('admin/customers/index', ['adminTitle'=>t('admin.nav.customers'),'activeAdmin'=>'customers','customers'=>$customers,'q'=>$q]);
    }
    public function show(array $params): void {
        I18n::init('fr');
        $id = (int)($params['id'] ?? 0);
        $customer = Database::fetch('SELECT * FROM customers WHERE id=:id', ['id'=>$id]);
        if (!$customer) { http_response_code(404); echo 'Not found'; return; }
        $quotes = Database::fetchAll('SELECT * FROM quote_requests WHERE customer_id=:id ORDER BY created_at DESC', ['id'=>$id]);
        $this->adminView('admin/customers/show', ['adminTitle'=>$customer['full_name'],'activeAdmin'=>'customers','customer'=>$customer,'quotes'=>$quotes]);
    }
    public function updateNotes(array $params): void {
        I18n::init('fr'); Csrf::verifyOrFail();
        $id = (int)($params['id'] ?? 0);
        Database::query('UPDATE customers SET notes=:n, updated_at=NOW() WHERE id=:id', ['n'=>trim((string)($_POST['notes'] ?? '')), 'id'=>$id]);
        Auth::log('customer.update', 'customers', $id, 'Customer notes updated');
        flash('success', t('admin.common.saved'));
        $this->redirect(base_url('/admin/customers/'.$id));
    }
}
