<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

final class SettingsService
{
    private static ?array $cache = null;

    public static function all(): array
    {
        if (self::$cache !== null) return self::$cache;
        try {
            $rows = Database::fetchAll('SELECT key, value FROM settings');
            $out = [];
            foreach ($rows as $row) {
                $out[$row['key']] = $row['value'];
            }
            self::$cache = $out;
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = self::all();
        return $all[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        Database::query(
            'INSERT INTO settings (key, value, updated_at) VALUES (:k, :v, NOW())
             ON CONFLICT (key) DO UPDATE SET value = EXCLUDED.value, updated_at = NOW()',
            ['k' => $key, 'v' => $value === null ? null : (string)$value]
        );
        self::$cache = null;
    }

    public static function setMany(array $data): void
    {
        foreach ($data as $k => $v) {
            self::set((string)$k, $v);
        }
    }

    public static function clearCache(): void
    {
        self::$cache = null;
    }
}
