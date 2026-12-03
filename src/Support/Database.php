<?php

declare(strict_types=1);

namespace App\Support;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Creates and reuses the application's single PDO connection.
 */
final class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        if (!defined('DB_HOST') || !defined('DB_NAME') || !defined('DB_USER')
            || !defined('DB_PASS') || !defined('DB_CHARSET')) {
            throw new RuntimeException('Database configuration is not loaded.');
        }

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            $pdo->exec("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
            self::$connection = $pdo;
        } catch (PDOException $exception) {
            error_log('Database connection failed: ' . $exception->getMessage());

            if (APP_DEBUG) {
                throw new RuntimeException(
                    'Database connection failed: ' . $exception->getMessage(),
                    0,
                    $exception
                );
            }

            throw new RuntimeException(
                'Sorry, the database is not available right now. Please try again later.',
                0,
                $exception
            );
        }

        return self::$connection;
    }
}
