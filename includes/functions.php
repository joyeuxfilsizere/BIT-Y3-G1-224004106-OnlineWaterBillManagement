<?php
/**
 * ============================================================
 * ONLINE WATER BILL MANAGEMENT SYSTEM
 * File: includes/functions.php
 * Student: IZERE JOYEUX FILS (224004106)
 *
 * Small helper functions used across the application.
 * ============================================================
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/input_validation.php';

/**
 * Escape text before printing it in HTML.
 * We use this on EVERY value that comes from a user or the database.
 * It stops HTML and JavaScript from being injected into our pages.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Send the browser to another page inside the project and stop the script.
 */
function redirect(string $path): void
{
    header('Location: ' . app_url($path));
    exit;
}

/**
 * Save a one-time message in the session.
 * It is shown on the next page, then removed.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Read and remove the one-time message.
 * Returns null when there is no message.
 */
function get_flash(): ?array
{
    if (empty($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

/**
 * Create (or reuse) the CSRF token for this session.
 *
 * CSRF means "Cross-Site Request Forgery". A hidden token proves
 * that the form really came from our own website, not from an
 * attacker's page.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Build the hidden CSRF input that is placed inside every form.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Check the token that was sent with a form.
 */
function csrf_is_valid(): bool
{
    $sentToken   = post_string('csrf_token', false);
    $storedToken = $_SESSION['csrf_token'] ?? '';

    if ($sentToken === '' || !is_string($storedToken) || $storedToken === '') {
        return false;
    }

    // hash_equals compares two strings in constant time.
    return hash_equals($storedToken, $sentToken);
}

/**
 * Read a value from $_POST as a string.
 * This protects us from visitors sending arrays where we expect text.
 *
 * $trim = false is used for passwords, because spaces can be part
 * of a password and must not be removed.
 */
function post_string(string $key, bool $trim = true): string
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return '';
    }

    return $trim ? trim($_POST[$key]) : $_POST[$key];
}

function positive_int(string $value): ?int
{
    $number = filter_var($value, FILTER_VALIDATE_INT);

    return $number !== false && $number > 0 ? $number : null;
}

function is_valid_date(string $value): bool
{
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

    return $date !== false && $date->format('Y-m-d') === $value;
}

function is_valid_billing_month(string $value): bool
{
    return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value) === 1;
}
