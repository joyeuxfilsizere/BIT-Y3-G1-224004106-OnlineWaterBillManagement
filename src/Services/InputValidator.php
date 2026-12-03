<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;

/**
 * Reusable primitive validation rules.
 */
final class InputValidator
{
    public static function isValidUsername(string $username): bool
    {
        return preg_match('/^[A-Za-z0-9_]{3,50}$/', $username) === 1;
    }

    public static function isValidEmail(string $email): bool
    {
        return strlen($email) <= 100
            && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isValidDate(string $value): bool
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }

    public static function isValidBillingMonth(string $value): bool
    {
        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $value) === 1;
    }

    public static function isValidUsage(string $value): bool
    {
        return preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $value) === 1;
    }
}
