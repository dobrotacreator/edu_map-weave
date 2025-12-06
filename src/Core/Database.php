<?php

declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $connection = null;
    private static array $config = [];

    public static function init(array $config): void
    {
        self::$config = $config;
    }

    public static function getConnection(?array $config = null): PDO
    {
        if (self::$connection !== null) {
            return self::$connection;
        }

        $dbConfig = $config ?? self::$config;
        if (empty($dbConfig)) {
            http_response_code(500);
            echo 'Database config not set.';
            exit;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $dbConfig['host'],
            $dbConfig['port'],
            $dbConfig['dbname'],
            $dbConfig['charset'] ?? 'utf8mb4'
        );

        try {
            self::$connection = new PDO($dsn, $dbConfig['user'], $dbConfig['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            // Для начала разработки достаточно простого сообщения
            http_response_code(500);
            echo 'Database connection error.';
            exit;
        }

        return self::$connection;
    }
}
