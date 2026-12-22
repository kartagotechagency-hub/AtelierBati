<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function verify(?string $token): bool
    {
        $session = $_SESSION['_csrf_token'] ?? '';
        return is_string($token) && is_string($session) && $session !== '' && hash_equals($session, $token);
    }

    public static function verifyOrFail(): void
    {
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
        if (!self::verify(is_string($token) ? $token : null)) {
            http_response_code(419);
            $_SESSION['_flash']['error'] = t('errors.csrf_invalid');
            $back = $_SERVER['HTTP_REFERER'] ?? base_url('/');
            header('Location: ' . $back);
            exit;
        }
    }
}
