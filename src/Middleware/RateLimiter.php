<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Database;

final class RateLimiter
{
    public static function hit(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $key = hash('sha256', $key);
        $now = time();
        $file = sys_get_temp_dir() . '/ab_rl_' . $key . '.json';
        $data = ['count' => 0, 'start' => $now];
        if (is_file($file)) {
            $raw = json_decode((string)@file_get_contents($file), true);
            if (is_array($raw) && isset($raw['start'], $raw['count'])) {
                $data = $raw;
            }
        }
        if (($now - (int)$data['start']) > $decaySeconds) {
            $data = ['count' => 0, 'start' => $now];
        }
        $data['count'] = (int)$data['count'] + 1;
        @file_put_contents($file, json_encode($data));
        return $data['count'] <= $maxAttempts;
    }

    public static function tooManyAttempts(string $key, int $maxAttempts, int $decaySeconds): bool
    {
        $key = hash('sha256', $key);
        $file = sys_get_temp_dir() . '/ab_rl_' . $key . '.json';
        if (!is_file($file)) return false;
        $raw = json_decode((string)@file_get_contents($file), true);
        if (!is_array($raw)) return false;
        if ((time() - (int)$raw['start']) > $decaySeconds) return false;
        return (int)$raw['count'] >= $maxAttempts;
    }

    public static function clear(string $key): void
    {
        $key = hash('sha256', $key);
        $file = sys_get_temp_dir() . '/ab_rl_' . $key . '.json';
        if (is_file($file)) @unlink($file);
    }
}
