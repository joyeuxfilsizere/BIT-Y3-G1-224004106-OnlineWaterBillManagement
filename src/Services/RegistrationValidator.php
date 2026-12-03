<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validates customer and staff registration forms.
 */
final class RegistrationValidator
{
    public static function validate(array $input): array
    {
        $errors = [];
        $accountType = (string) ($input['account_type'] ?? '');
        $username = (string) ($input['username'] ?? '');
        $email = (string) ($input['email'] ?? '');
        $fullName = (string) ($input['full_name'] ?? '');
        $meterNumber = (string) ($input['meter_no'] ?? '');
        $address = (string) ($input['address'] ?? '');
        $password = (string) ($input['password'] ?? '');
        $passwordConfirmation = (string) ($input['password_confirmation'] ?? '');

        if (!in_array($accountType, ['customer', 'staff'], true)) {
            $errors[] = 'Choose whether you are registering as a customer or staff member.';
        }
        if (!InputValidator::isValidUsername($username)) {
            $errors[] = 'Username must be 3–50 letters, numbers or underscores.';
        }
        if (!InputValidator::isValidEmail($email)) {
            $errors[] = 'Enter a valid email address (maximum 100 characters).';
        }
        if ($accountType === 'customer') {
            if ($fullName === '' || strlen($fullName) > 100) {
                $errors[] = 'Enter your full name (maximum 100 characters).';
            }
            if ($meterNumber === '' || strlen($meterNumber) > 30) {
                $errors[] = 'Enter a meter number (maximum 30 characters).';
            }
            if ($address === '' || strlen($address) > 255) {
                $errors[] = 'Enter your address (maximum 255 characters).';
            }
        }
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if ($password !== $passwordConfirmation) {
            $errors[] = 'The password confirmation does not match.';
        }

        return $errors;
    }
}
