<?php

require_once __DIR__ . '/../includes/input_validation.php';

$passed = 0;

function expect_true(bool $condition, string $message): void
{
    global $passed;

    if (!$condition) {
        throw new RuntimeException($message);
    }

    $passed++;
    echo "PASS: {$message}\n";
}

function errors_contain(array $errors, string $expected): bool
{
    foreach ($errors as $error) {
        if (str_contains($error, $expected)) {
            return true;
        }
    }

    return false;
}

$validCustomer = [
    'account_type' => 'customer',
    'username' => 'customer_1',
    'email' => 'customer@example.com',
    'full_name' => 'Test Customer',
    'meter_no' => 'METER-1001',
    'address' => 'Kigali',
    'password' => 'validation-only-password',
    'password_confirmation' => 'validation-only-password',
];

expect_true(is_valid_username('customer_1'), 'accepts a valid username');
expect_true(!is_valid_username('ab'), 'rejects a username that is too short');
expect_true(!is_valid_username('customer!'), 'rejects unsupported username characters');
expect_true(is_valid_email('customer@example.com'), 'accepts a valid email address');
expect_true(!is_valid_email('customer@'), 'rejects an invalid email address');
expect_true(
    !is_valid_email(str_repeat('a', 90) . '@example.com'),
    'rejects an email address over 100 characters'
);

expect_true(
    count(validate_login_input('', '')) === 2,
    'reports both missing login fields'
);
expect_true(
    validate_login_input('customer1', 'password') === [],
    'accepts non-empty login fields'
);

expect_true(
    validate_registration_input($validCustomer) === [],
    'accepts valid customer registration data'
);

$validStaff = $validCustomer;
$validStaff['account_type'] = 'staff';
unset($validStaff['full_name'], $validStaff['meter_no'], $validStaff['address']);
expect_true(
    validate_registration_input($validStaff) === [],
    'accepts valid staff registration without customer details'
);

$missingCustomerDetails = $validCustomer;
$missingCustomerDetails['full_name'] = '';
$missingCustomerDetails['meter_no'] = '';
$missingCustomerDetails['address'] = '';
$missingErrors = validate_registration_input($missingCustomerDetails);
expect_true(
    errors_contain($missingErrors, 'full name')
        && errors_contain($missingErrors, 'meter number')
        && errors_contain($missingErrors, 'address'),
    'requires customer name, meter number and address'
);

$invalidAccountType = $validCustomer;
$invalidAccountType['account_type'] = 'other';
expect_true(
    errors_contain(validate_registration_input($invalidAccountType), 'registering as'),
    'rejects an unsupported account type'
);

$shortPassword = $validCustomer;
$shortPassword['password'] = 'short';
$shortPassword['password_confirmation'] = 'short';
expect_true(
    errors_contain(validate_registration_input($shortPassword), 'at least 8 characters'),
    'rejects a password shorter than 8 characters'
);

$passwordMismatch = $validCustomer;
$passwordMismatch['password_confirmation'] = 'different-validation-password';
expect_true(
    errors_contain(validate_registration_input($passwordMismatch), 'confirmation does not match'),
    'rejects a password confirmation mismatch'
);

echo "\n{$passed} validation checks passed.\n";
