<?php

/**
 * ============================================================
 * ONLINE WATER BILL MANAGEMENT SYSTEM
 * File: config/database.php
 * Student: IZERE JOYEUX FILS (224004106)
 *
 * Database settings only. The PDO connection itself is created by
 * App\Support\Database so every model receives the same connection.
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
