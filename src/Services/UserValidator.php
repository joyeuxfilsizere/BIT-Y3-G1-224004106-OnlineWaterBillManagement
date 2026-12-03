<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validates administrator-created staff accounts.
 */
final class UserValidator
{
    public static function validateStaff(array $input): array
    {
        $username = trim((string) ($input['username'] ?? ''));
        $email = trim((string) ($input['email'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $errors = [];

        if (!InputValidator::isValidUsername($username)) {
            $errors[] = 'username';
        }
        if (!InputValidator::isValidEmail($email)) {
            $errors[] = 'email';
        }
        if (strlen($password) < 8) {
            $errors[] = 'password';
        }

        return [
            'errors'   => $errors,
            'username' => $username,
            'email'    => $email,
            'password' => $password,
        ];
    }
}
