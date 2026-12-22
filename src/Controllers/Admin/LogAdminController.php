<?php
declare(strict_types=1);
namespace App\Controllers\Admin;
use App\Core\Controller; use App\Core\I18n; use App\Core\Database;

class LogAdminController extends Controller {
    public function index(array $params): void {
        I18n::init('fr');
        $logs = [];
        try {
            $logs = Database::fetchAll('SELECT al.*, u.name as user_name, u.email as user_email FROM activity_logs al LEFT JOIN users u ON u.id=al.user_id ORDER BY al.created_at DESC LIMIT 200');
        } catch (\Throwable $e) { $logs = []; }
        $this->adminView('admin/logs/index', ['adminTitle'=>t('admin.nav.logs'),'activeAdmin'=>'logs','logs'=>$logs]);
    }
}
