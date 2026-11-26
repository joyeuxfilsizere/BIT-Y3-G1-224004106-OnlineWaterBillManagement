<?php

require_once __DIR__ . '/includes/auth_check.php';
require_login();
$user = current_user();

if ($user['role'] === 'customer') {
    require_once __DIR__ . '/models/Customer.php';
    require_once __DIR__ . '/models/Bill.php';

    $customerModel = new Customer($pdo);
    $customer = $customerModel->findForUser((int) $user['user_id']);
    $billList = $customer === null
        ? []
        : (new Bill($pdo))->forCustomer((int) $customer['customer_id']);
    $amountDue = 0.0;
    foreach ($billList as $bill) {
        if ($bill['status'] !== 'Paid') {
            $amountDue += (float) $bill['amount'];
        }
    }

    require __DIR__ . '/views/customer/dashboard.php';
    exit;
}

if (!in_array($user['role'], ['admin', 'staff'], true)) {
    http_response_code(403);
    exit('You do not have permission to access this page.');
}

require_once __DIR__ . '/models/Bill.php';
$billModel = new Bill($pdo);
$stats = $billModel->statistics();
$billList = array_slice($billModel->all(), 0, 5);
require __DIR__ . '/views/admin/dashboard.php';
