<?php
declare(strict_types=1);

namespace App\Core;

final class Config
{
    private static array $data = [];

    public static function load(string $root): void
    {
        self::$data = $_ENV + $_SERVER;
        $envFile = $root . '/.env';
        if (is_file($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
                [$k, $v] = explode('=', $line, 2);
                $k = trim($k);
                $v = trim($v);
                if ((str_starts_with($v, '"') && str_ends_with($v, '"')) || (str_starts_with($v, "'") && str_ends_with($v, "'"))) {
                    $v = substr($v, 1, -1);
                }
                self::$data[$k] = $v;
                $_ENV[$k] = $v;
            }
        }
        self::$data['ROOT'] = $root;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        if (array_key_exists($key, self::$data)) {
            $val = self::$data[$key];
            if ($val === 'true') return true;
            if ($val === 'false') return false;
            if ($val === 'null') return null;
            return $val;
        }
        return $default;
    }

    public static function root(): string
    {
        return (string)(self::$data['ROOT'] ?? dirname(__DIR__, 2));
    }
}
