<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validates a sign-in attempt.
 */
final class LoginValidator
{
    public static function validate(string $login, string $password): array
    {
        $errors = [];

        if ($login === '') {
            $errors[] = 'Enter your username or email.';
        }
        if ($password === '') {
            $errors[] = 'Enter your password.';
        }

        return $errors;
    }
}
