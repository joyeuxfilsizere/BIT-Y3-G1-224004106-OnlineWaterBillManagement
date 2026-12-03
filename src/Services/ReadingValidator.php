<?php

declare(strict_types=1);

namespace App\Services;

use App\Support\Request;

/**
 * Validates and normalises meter-reading input.
 */
final class ReadingValidator
{
    public static function validate(array $input, bool $requireId = false): array
    {
        $readingId = $requireId
            ? Request::positiveInt((string) ($input['reading_id'] ?? ''))
            : null;
        $customerId = Request::positiveInt((string) ($input['customer_id'] ?? ''));
        $readingDate = trim((string) ($input['reading_date'] ?? ''));
        $unitsText = trim((string) ($input['units_used'] ?? ''));
        $errors = [];

        if ($customerId === null) {
            $errors[] = 'customer_id';
        }
        if (!InputValidator::isValidDate($readingDate)) {
            $errors[] = 'reading_date';
        }
        if (!InputValidator::isValidUsage($unitsText)) {
            $errors[] = 'units_used';
        }
        if ($requireId && $readingId === null) {
            $errors[] = 'reading_id';
        }

        return [
            'errors'       => $errors,
            'reading_id'   => $readingId,
            'customer_id'  => $customerId,
            'reading_date' => $readingDate,
            'units_used'   => (float) $unitsText,
        ];
    }
}
