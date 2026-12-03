<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Validates customer records used by the staff management page.
 */
final class CustomerValidator
{
    public static function validate(array $input): array
    {
        $fullName = trim((string) ($input['full_name'] ?? ''));
        $meterNumber = trim((string) ($input['meter_no'] ?? ''));
        $address = trim((string) ($input['address'] ?? ''));
        $errors = [];

        if ($fullName === '' || strlen($fullName) > 100) {
            $errors[] = 'full_name';
        }
        if ($meterNumber === '' || strlen($meterNumber) > 30) {
            $errors[] = 'meter_no';
        }
        if ($address === '' || strlen($address) > 255) {
            $errors[] = 'address';
        }

        return [
            'errors'      => $errors,
            'full_name'   => $fullName,
            'meter_no'    => $meterNumber,
            'address'     => $address,
        ];
    }
}
