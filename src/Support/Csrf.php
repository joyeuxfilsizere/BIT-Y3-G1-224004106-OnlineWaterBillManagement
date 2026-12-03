<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Per-session CSRF token generation and validation.
 */
final class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="'
            . View::escape(self::token()) . '">';
    }

    public static function validate(): bool
    {
        $sentToken = Request::postString('csrf_token', false);
        $storedToken = $_SESSION['csrf_token'] ?? '';

        if ($sentToken === '' || !is_string($storedToken) || $storedToken === '') {
            return false;
        }

        return hash_equals($storedToken, $sentToken);
    }
}
