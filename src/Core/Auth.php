<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $email = trim(strtolower($email));
        $user = Database::fetch(
            'SELECT u.*, r.name as role_name FROM users u LEFT JOIN roles r ON r.id = u.role_id WHERE LOWER(u.email) = :email LIMIT 1',
            ['email' => $email]
        );
        if (!$user || empty($user['is_active'])) return false;
        if (!password_verify($password, $user['password_hash'])) return false;
        session_regenerate_id(true);
        $_SESSION['admin_user_id'] = (int)$user['id'];
        $_SESSION['admin_user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role_id' => (int)$user['role_id'],
            'role_name' => $user['role_name'] ?? '',
        ];
        $_SESSION['admin_permissions'] = self::loadPermissions((int)$user['role_id']);
        Database::query('UPDATE users SET last_login_at = NOW() WHERE id = :id', ['id' => $user['id']]);
        self::log('login', 'users', (int)$user['id'], 'Admin login');
        return true;
    }

    public static function logout(): void
    {
        $user = $_SESSION['admin_user'] ?? null;
        if ($user) self::log('logout', 'users', (int)$user['id'], 'Admin logout');
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], (bool)$params['secure'], (bool)$params['httponly']);
        }
        session_destroy();
    }

    public static function user(): ?array
    {
        return $_SESSION['admin_user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['admin_user_id']) ? (int)$_SESSION['admin_user_id'] : null;
    }

    public static function check(): bool
    {
        return self::id() !== null;
    }

    public static function hasPermission(string $permission): bool
    {
        $perms = $_SESSION['admin_permissions'] ?? [];
        if (in_array('*', $perms, true)) return true;
        return in_array($permission, $perms, true);
    }

    public static function requireAdmin(?string $permission = null): void
    {
        if (!self::check()) {
            $next = $_SERVER['REQUEST_URI'] ?? '/admin';
            $_SESSION['_flash']['error'] = t('admin.auth.login_required');
            redirect(base_url('/admin/login?next=' . urlencode($next)));
        }
        if ($permission && !self::hasPermission($permission)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }

    public static function loadPermissions(int $roleId): array
    {
        try {
            $rows = Database::fetchAll(
                'SELECT p.key FROM permissions p INNER JOIN role_permissions rp ON rp.permission_id = p.id WHERE rp.role_id = :role_id',
                ['role_id' => $roleId]
            );
            return array_map(fn($r) => $r['key'], $rows);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function log(string $action, string $entityType, ?int $entityId, string $description, array $meta = []): void
    {
        try {
            Database::query(
                'INSERT INTO activity_logs (user_id, action, entity_type, entity_id, description, ip_address, user_agent, meta_json, created_at)
                 VALUES (:user_id, :action, :entity_type, :entity_id, :description, :ip, :ua, :meta, NOW())',
                [
                    'user_id' => self::id(),
                    'action' => $action,
                    'entity_type' => $entityType,
                    'entity_id' => $entityId,
                    'description' => $description,
                    'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                    'ua' => substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
                    'meta' => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null,
                ]
            );
        } catch (\Throwable $e) {
            logger('warning', 'Activity log failed', ['error' => $e->getMessage()]);
        }
    }
}
