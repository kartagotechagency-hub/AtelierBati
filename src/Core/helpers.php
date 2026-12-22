<?php
declare(strict_types=1);

if (function_exists('e')) {
    return;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function config(string $key, mixed $default = null): mixed
{
    return \App\Core\Config::get($key, $default);
}

function base_url(string $path = ''): string
{
    $base = rtrim((string)config('APP_URL', ''), '/');
    $path = '/' . ltrim($path, '/');
    return $base . ($path === '/' ? '' : $path);
}

function asset(string $path): string
{
    return base_url('/assets/' . ltrim($path, '/'));
}

function redirect(string $url, int $status = 302): never
{
    header('Location: ' . $url, true, $status);
    exit;
}

function current_locale(): string
{
    return \App\Core\I18n::locale();
}

function t(string $key, array $replace = [], ?string $locale = null): string
{
    return \App\Core\I18n::t($key, $replace, $locale);
}

function locale_url(string $path = '', ?string $locale = null): string
{
    $locale = $locale ?: current_locale();
    $path = trim($path, '/');
    return base_url('/' . $locale . ($path !== '' ? '/' . $path : ''));
}

function csrf_token(): string
{
    return \App\Core\Csrf::token();
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function is_post(): bool
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function request_path(): string
{
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    return '/' . trim($path, '/');
}

function str_slug(string $text): string
{
    $text = transliterator_transliterate('Any-Latin; Latin-ASCII; Lower()', $text) ?: strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    return trim($text, '-');
}

function now(): string
{
    return (new DateTimeImmutable('now', new DateTimeZone(config('APP_TIMEZONE', 'Europe/Paris'))))->format('Y-m-d H:i:s');
}

function format_date(?string $date, ?string $locale = null): string
{
    if (!$date) return '';
    $locale = $locale ?: current_locale();
    $ts = strtotime($date);
    if ($ts === false) return $date;
    $months = [
        'fr' => [1=>'janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'],
        'en' => [1=>'January','February','March','April','May','June','July','August','September','October','November','December'],
        'ar' => [1=>'يناير','فبراير','مارس','أبريل','ماي','جوان','جويلية','أوت','سبتمبر','أكتوبر','نوفمبر','ديسمبر'],
    ];
    $m = (int)date('n', $ts);
    $d = date('j', $ts);
    $y = date('Y', $ts);
    $name = $months[$locale][$m] ?? $months['fr'][$m] ?? (string)$m;
    if ($locale === 'ar') return $d . ' ' . $name . ' ' . $y;
    if ($locale === 'en') return $name . ' ' . $d . ', ' . $y;
    return $d . ' ' . $name . ' ' . $y;
}

function money_tnd(mixed $amount): string
{
    if ($amount === null || $amount === '') return '';
    return number_format((float)$amount, 0, ',', ' ') . ' ?';
}

function is_rtl(?string $locale = null): bool
{
    return ($locale ?: current_locale()) === 'ar';
}

function lang_dir(?string $locale = null): string
{
    return is_rtl($locale) ? 'rtl' : 'ltr';
}

function setting(string $key, mixed $default = null): mixed
{
    static $cache = null;
    if ($cache === null) {
        try {
            $cache = \App\Services\SettingsService::all();
        } catch (\Throwable $e) {
            $cache = [];
        }
    }
    return $cache[$key] ?? $default;
}

function localized(array $row, string $field, ?string $locale = null): string
{
    $locale = $locale ?: current_locale();
    $value = $row[$field . '_' . $locale] ?? $row[$field . '_fr'] ?? $row[$field] ?? '';
    return (string)$value;
}

function is_admin_logged(): bool
{
    return !empty($_SESSION['admin_user_id']);
}

function admin_user(): ?array
{
    return $_SESSION['admin_user'] ?? null;
}

function flash(string $key, ?string $value = null): ?string
{
    if ($value !== null) {
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
    $val = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $val;
}

function abort(int $code = 404, string $message = 'Not Found'): never
{
    http_response_code($code);
    $viewFile = dirname(__DIR__) . '/Views/pages/errors/' . $code . '.php';
    $locale = $_SESSION['locale'] ?? config('DEFAULT_LOCALE', 'fr');
    if (file_exists($viewFile)) {
        $title = (string)$code;
        $contentView = $viewFile;
        $settings = [];
        try { $settings = \App\Services\SettingsService::all(); } catch (\Throwable $e) {}
        require dirname(__DIR__) . '/Views/layouts/public.php';
        exit;
    }
    echo e($message);
    exit;
}

function logger(string $level, string $message, array $context = []): void
{
    $dir = dirname(__DIR__, 2) . '/storage/logs';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $line = '[' . date('Y-m-d H:i:s') . '] ' . strtoupper($level) . ' ' . $message;
    if ($context) $line .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    @file_put_contents($dir . '/app.log', $line . PHP_EOL, FILE_APPEND);
}
