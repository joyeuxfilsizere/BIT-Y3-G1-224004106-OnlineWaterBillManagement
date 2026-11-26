<?php
/**
 * ============================================================
 * ONLINE WATER BILL MANAGEMENT SYSTEM
 * File: config/config.php
 * Student: IZERE JOYEUX FILS (224004106)
 *
 * This file stores settings that are used by the whole application.
 * If a value changes (for example the water price), we change it
 * HERE once instead of searching through every PHP file.
 * ============================================================
 */

// ---------- Application identity ----------
define('APP_NAME', 'AquaFlow Water Billing');
define('APP_SHORT_NAME', 'AquaFlow');

// Keep host-specific settings in config/local.php, which is ignored by Git.
$localConfigFile = __DIR__ . DIRECTORY_SEPARATOR . 'local.php';
$localConfig = [];
if (is_file($localConfigFile)) {
    $loadedConfig = require $localConfigFile;
    if (!is_array($loadedConfig)) {
        throw new RuntimeException('config/local.php must return an array.');
    }
    $localConfig = $loadedConfig;
}
define('APP_LOCAL_CONFIG', $localConfig);

/**
 * BASE_URL is the folder name of the project inside htdocs.
 * Our project is in C:\xampp\htdocs\waterBill, so the browser URL is
 * http://localhost/waterBill
 *
 * If you rename the project folder, change this one value.
 */
$baseUrl = getenv('BASE_URL');
if ($baseUrl === false) {
    $baseUrl = $localConfig['BASE_URL'] ?? '/waterBill';
}
if (!is_string($baseUrl) || ($baseUrl !== '' && $baseUrl[0] !== '/')) {
    throw new RuntimeException('BASE_URL must be an empty string or a path starting with /.');
}
define('BASE_URL', rtrim($baseUrl, '/'));

/**
 * BASE_PATH is the full folder path on the computer.
 * dirname(__DIR__) means: go one folder up from /config.
 * It is used when PHP needs to include another file safely.
 */
define('BASE_PATH', dirname(__DIR__));

// ---------- Water billing settings ----------
/**
 * Demonstration tariff only. The lecturer did not give an official
 * price, so 500 RWF per unit is sample data. Change this value and
 * every new bill will use the new price.
 */
define('PRICE_PER_UNIT', 500.00);
define('CURRENCY', 'RWF');

// ---------- Development settings ----------
$debugSetting = getenv('APP_DEBUG');
if ($debugSetting === false) {
    $debugSetting = $localConfig['APP_DEBUG'] ?? false;
}
$parsedDebugSetting = filter_var(
    $debugSetting,
    FILTER_VALIDATE_BOOLEAN,
    FILTER_NULL_ON_FAILURE
);
if ($parsedDebugSetting === null) {
    throw new RuntimeException('APP_DEBUG must be a boolean value.');
}
define(
    'APP_DEBUG',
    $parsedDebugSetting
);

ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Rwanda time zone, so bill dates and "today" are correct.
date_default_timezone_set('Africa/Kigali');

// ---------- Session settings ----------
/**
 * A session keeps the logged-in user remembered between pages.
 * These settings make the session cookie harder to steal:
 *  - httponly: JavaScript cannot read the cookie
 *  - samesite=Lax: helps against CSRF attacks from other websites
 *  - use_strict_mode: the server only accepts session IDs it created
 */
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    session_name('WATERBILLSESSID');

    session_set_cookie_params([
        'lifetime' => 0,          // ends when the browser is closed
        'path'     => '/',
        'httponly' => true,
        'secure'   => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Small helper to build links inside the project.
 * Example: app_url('login.php') returns "/waterBill/login.php"
 * This keeps links correct even if we add the project to a subfolder.
 */
function app_url(string $path = ''): string
{
    $path = ltrim($path, '/');
    return BASE_URL . ($path === '' ? '' : '/' . $path);
}

function app_stylesheet_url(): string
{
    $stylesheetPath = BASE_PATH . DIRECTORY_SEPARATOR . 'assets'
        . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'style.css';
    $modifiedAt = filemtime($stylesheetPath);
    if ($modifiedAt === false) {
        throw new RuntimeException('Unable to determine the stylesheet version.');
    }

    return app_url('assets/css/style.css') . '?v=' . $modifiedAt;
}
