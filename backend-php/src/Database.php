<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

final class Database {
    private function __construct() {}

    public static function pdo(): PDO {
        static $pdo = null;
        if ($pdo instanceof PDO) return $pdo;

        $dsn  = trim($_ENV['DB_DSN'] ?? '');
        $user = (string)($_ENV['DB_USER'] ?? '');
        $pass = (string)($_ENV['DB_PASS'] ?? '');

        if ($dsn === '') {
            throw new RuntimeException('Database DSN is not configured. Ensure environment variables are loaded and DB_DSN is set.');
        }

        $persistent = self::envBool($_ENV['DB_PERSISTENT'] ?? null, false);
        $timeout    = self::envInt($_ENV['DB_TIMEOUT'] ?? null, 0);

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        if ($persistent) {
            $options[PDO::ATTR_PERSISTENT] = true;
        }
        if ($timeout > 0) {
            $options[PDO::ATTR_TIMEOUT] = $timeout;
        }

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            $driver = strtok($dsn, ':') ?: 'unknown';
            throw new RuntimeException('Failed to connect to database (driver: ' . $driver . ').', 0, $e);
        }

        return $pdo;
    }

    private static function envBool($value, bool $default): bool {
        if ($value === null) {
            return $default;
        }
        $v = strtolower(trim((string)$value));
        return in_array($v, ['1', 'true', 'yes', 'on'], true);
    }

    private static function envInt($value, int $default): int {
        if ($value === null || $value === '') {
            return $default;
        }
        $int = (int)$value;
        return $int >= 0 ? $int : $default;
    }
}
