<?php
declare(strict_types=1);

namespace App\Core;

final class I18n
{
    private static string $locale = 'fr';
    private static array $messages = [];
    private static array $supported = ['fr', 'ar', 'en'];

    public static function init(?string $locale = null): void
    {
        $cfg = config('SUPPORTED_LOCALES', 'fr,ar,en');
        self::$supported = array_values(array_filter(array_map('trim', explode(',', (string)$cfg))));
        $default = (string)config('DEFAULT_LOCALE', 'fr');
        $locale = $locale ?: $default;
        if (!in_array($locale, self::$supported, true)) $locale = $default;
        self::$locale = $locale;
        $_SESSION['locale'] = $locale;
        self::$messages = [];
        self::loadFile($locale, 'app');
        self::loadFile($locale, 'admin');
    }

    public static function loadFile(string $locale, string $file): void
    {
        $path = Config::root() . "/lang/{$locale}/{$file}.php";
        if (is_file($path)) {
            $data = require $path;
            if (is_array($data)) {
                self::$messages[$file] = array_replace_recursive(self::$messages[$file] ?? [], $data);
            }
        }
    }

    public static function locale(): string
    {
        return self::$locale;
    }

    public static function supported(): array
    {
        return self::$supported;
    }

    public static function isSupported(string $locale): bool
    {
        return in_array($locale, self::$supported, true);
    }

    public static function t(string $key, array $replace = [], ?string $locale = null): string
    {
        if ($locale && $locale !== self::$locale) {
            // load on-demand for specific locale
            $path = Config::root() . "/lang/{$locale}/app.php";
            $path2 = Config::root() . "/lang/{$locale}/admin.php";
            $msgs = [];
            if (is_file($path)) { $m = require $path; if (is_array($m)) $msgs['app'] = $m; }
            if (is_file($path2)) { $m = require $path2; if (is_array($m)) $msgs['admin'] = $m; }
            $value = self::lookup($msgs, $key);
        } else {
            $value = self::lookup(self::$messages, $key);
        }
        if ($value === null) $value = $key;
        foreach ($replace as $k => $v) {
            $value = str_replace(':' . $k, (string)$v, $value);
        }
        return $value;
    }

    private static function lookup(array $messages, string $key): ?string
    {
        // key like "nav.home" or "admin.dashboard.title"
        $parts = explode('.', $key);
        // try as file.key...
        $file = $parts[0] ?? '';
        $rest = array_slice($parts, 1);
        $node = $messages[$file] ?? null;
        if ($node !== null && $rest) {
            foreach ($rest as $p) {
                if (is_array($node) && array_key_exists($p, $node)) $node = $node[$p];
                else { $node = null; break; }
            }
            if (is_string($node)) return $node;
        }
        // try flat within 'app'
        $node = $messages['app'] ?? null;
        foreach ($parts as $p) {
            if (is_array($node) && array_key_exists($p, $node)) $node = $node[$p];
            else { $node = null; break; }
        }
        if (is_string($node)) return $node;
        // try full key in admin
        $node = $messages['admin'] ?? null;
        foreach ($parts as $p) {
            if (is_array($node) && array_key_exists($p, $node)) $node = $node[$p];
            else { $node = null; break; }
        }
        return is_string($node) ? $node : null;
    }
}
