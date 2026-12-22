<?php
declare(strict_types=1);
namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Core\I18n;

class DashboardController extends Controller
{
    public function index(array $params): void
    {
        I18n::init('fr');
        $stats = [
            'total' => (int)Database::fetch("SELECT COUNT(*) c FROM quote_requests")['c'],
            'new' => (int)Database::fetch("SELECT COUNT(*) c FROM quote_requests WHERE status='new'")['c'],
            'in_review' => (int)Database::fetch("SELECT COUNT(*) c FROM quote_requests WHERE status IN ('in_review','contacted','quoted','sent')")['c'],
            'accepted' => (int)Database::fetch("SELECT COUNT(*) c FROM quote_requests WHERE status='accepted'")['c'],
            'completed' => (int)Database::fetch("SELECT COUNT(*) c FROM quote_requests WHERE status='completed'")['c'],
        ];
        $recentQuotes = Database::fetchAll("SELECT qr.id, qr.reference, qr.status, qr.created_at, qr.city, qr.governorate, c.full_name, c.phone
            FROM quote_requests qr LEFT JOIN customers c ON c.id=qr.customer_id
            ORDER BY qr.created_at DESC LIMIT 8");
        $recentLogs = [];
        try {
            $recentLogs = Database::fetchAll("SELECT al.*, u.name as user_name FROM activity_logs al LEFT JOIN users u ON u.id=al.user_id ORDER BY al.created_at DESC LIMIT 8");
        } catch (\Throwable $e) {}
        $this->adminView('admin/dashboard/index', [
            'adminTitle' => t('admin.dashboard.title'),
            'activeAdmin' => 'dashboard',
            'stats' => $stats,
            'recentQuotes' => $recentQuotes,
            'recentLogs' => $recentLogs,
        ]);
    }
}
