<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) return self::$pdo;
        $host = config('DB_HOST', 'db');
        $port = config('DB_PORT', '5432');
        $db = config('DB_NAME', 'atelier_bati');
        $user = config('DB_USER', 'atelier');
        $pass = config('DB_PASSWORD', '');
        $dsn = "pgsql:host={$host};port={$port};dbname={$db}";
        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            self::$pdo->exec("SET TIME ZONE '" . str_replace("'", "''", (string)config('APP_TIMEZONE', 'Europe/Paris')) . "'");
        } catch (PDOException $e) {
            logger('error', 'DB connection failed', ['error' => $e->getMessage()]);
            if (config('APP_DEBUG', false)) {
                throw $e;
            }
            http_response_code(500);
            echo 'Database connection error.';
            exit;
        }
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): \PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetch(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function insert(string $sql, array $params = []): string
    {
        $stmt = self::query($sql, $params);
        // for INSERT ... RETURNING id
        $row = $stmt->fetch();
        if ($row && isset($row['id'])) return (string)$row['id'];
        return self::pdo()->lastInsertId();
    }

    public static function transaction(callable $fn): mixed
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $fn($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
    }
}
