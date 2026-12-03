<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Bill;
use App\Models\Customer;
use App\Support\Auth;
use App\Support\View;

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();

        if ($user['role'] === 'customer') {
            $customer = (new Customer($this->pdo))->findForUser((int) $user['user_id']);
            $billList = $customer === null
                ? []
                : (new Bill($this->pdo))->forCustomer((int) $customer['customer_id']);

            $amountDue = 0.0;
            foreach ($billList as $bill) {
                if ($bill['status'] !== 'Paid') {
                    $amountDue += (float) $bill['amount'];
                }
            }

            View::render('customer/dashboard', [
                'customer' => $customer,
                'billList' => $billList,
                'amountDue' => $amountDue,
            ]);
            return;
        }

        if (!in_array($user['role'], ['admin', 'staff'], true)) {
            http_response_code(403);
            exit('You do not have permission to access this page.');
        }

        $billModel = new Bill($this->pdo);
        View::render('admin/dashboard', [
            'stats' => $billModel->statistics(),
            'billList' => array_slice($billModel->all(), 0, 5),
        ]);
    }
}
