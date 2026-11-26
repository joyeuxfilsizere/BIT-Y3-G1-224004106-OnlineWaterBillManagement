<?php
/**
 * ============================================================
 * ONLINE WATER BILL MANAGEMENT SYSTEM
 * File: config/database.php
 * Student: IZERE JOYEUX FILS (224004106)
 *
 * This file creates ONE PDO connection that every model can use.
 * PDO is PHP's database helper. We use it because it supports
 * prepared statements, which protect the system from SQL injection.
 * ============================================================
 */

require_once __DIR__ . '/config.php';

// Environment variables override the ignored host-specific local config.
$databaseSetting = static function (string $name, string $fallback): string {
    $environmentValue = getenv($name);
    if ($environmentValue !== false) {
        return $environmentValue;
    }

    if (array_key_exists($name, APP_LOCAL_CONFIG)) {
        if (!is_string(APP_LOCAL_CONFIG[$name])) {
            throw new UnexpectedValueException($name . ' must be a string.');
        }

        return APP_LOCAL_CONFIG[$name];
    }

    return $fallback;
};

define('DB_HOST', $databaseSetting('DB_HOST', '127.0.0.1'));
define('DB_NAME', $databaseSetting('DB_NAME', 'water_bill_management'));
define('DB_USER', $databaseSetting('DB_USER', 'root'));
define('DB_PASS', $databaseSetting('DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

// DSN = Data Source Name. It tells PDO where the database is.
$dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

$options = [
    // Throw an exception when SQL fails, so we notice errors immediately.
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

    // Fetch rows as associative arrays: $row['full_name'].
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // Use real MySQL prepared statements, not PHP's simulation.
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

    /**
     * Turn on strict SQL mode for this connection.
     * Without strict mode, MariaDB silently changes invalid values
     * (for example, -5 units becomes 0). With strict mode, the query
     * fails, which is easier to notice while developing.
     */
    $pdo->exec("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
} catch (PDOException $e) {
    // Do not show technical details to normal visitors.
    if (APP_DEBUG) {
        die('Database connection failed: ' . $e->getMessage());
    }

    die('Sorry, the database is not available right now. Please try again later.');
}
