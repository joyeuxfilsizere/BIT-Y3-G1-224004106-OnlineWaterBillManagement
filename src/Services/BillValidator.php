<?php

declare(strict_types=1);

namespace App\Services;

use App\Support\Request;

/**
 * Validates bill creation and editing input.
 */
final class BillValidator
{
    public static function validateCreate(array $input): array
    {
        $readingId = Request::positiveInt((string) ($input['reading_id'] ?? ''));
        $billingMonth = trim((string) ($input['billing_month'] ?? ''));
        $dueDate = trim((string) ($input['due_date'] ?? ''));
        $errors = [];

        if ($readingId === null) {
            $errors[] = 'reading_id';
        }
        if (!InputValidator::isValidBillingMonth($billingMonth)) {
            $errors[] = 'billing_month';
        }
        if (!InputValidator::isValidDate($dueDate)) {
            $errors[] = 'due_date';
        }

        return [
            'errors'        => $errors,
            'reading_id'    => $readingId,
            'billing_month' => $billingMonth,
            'due_date'      => $dueDate,
        ];
    }

    public static function validateUpdate(array $input): array
    {
        $billId = Request::positiveInt((string) ($input['bill_id'] ?? ''));
        $billingMonth = trim((string) ($input['billing_month'] ?? ''));
        $dueDate = trim((string) ($input['due_date'] ?? ''));
        $status = trim((string) ($input['status'] ?? ''));
        $errors = [];

        if ($billId === null) {
            $errors[] = 'bill_id';
        }
        if (!InputValidator::isValidBillingMonth($billingMonth)) {
            $errors[] = 'billing_month';
        }
        if (!InputValidator::isValidDate($dueDate)) {
            $errors[] = 'due_date';
        }
        if (!in_array($status, ['Unpaid', 'Paid', 'Overdue'], true)) {
            $errors[] = 'status';
        }

        return [
            'errors'        => $errors,
            'bill_id'       => $billId,
            'billing_month' => $billingMonth,
            'due_date'      => $dueDate,
            'status'        => $status,
        ];
    }
}
