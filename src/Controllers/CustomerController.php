<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Customer;
use App\Services\CustomerValidator;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;
use PDO;
use PDOException;

class CustomerController extends Controller
{
    private Customer $customers;

    public function __construct(?PDO $pdo = null)
    {
        parent::__construct($pdo);
        $this->customers = new Customer($this->pdo);
    }

    public function index(): void
    {
        Auth::requireRole(['admin', 'staff']);

        $editId = Request::positiveInt(Request::queryString('edit'));
        View::render('admin/customers', [
            'editCustomer' => $editId === null ? null : $this->customers->find($editId),
            'customerList' => $this->customers->all(),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('customers.php');

        $validation = CustomerValidator::validate($_POST);
        if ($validation['errors'] !== []) {
            Flash::set('error', 'Enter a name, meter number and address within the allowed lengths.');
            Response::redirect('customers.php');
        }

        try {
            $this->customers->create(
                $validation['full_name'],
                $validation['meter_no'],
                $validation['address']
            );
            Flash::set('success', 'Customer registered.');
        } catch (PDOException $exception) {
            $this->handleWriteFailure($exception, 'Saving customer failed');
        }

        Response::redirect('customers.php');
    }

    public function update(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('customers.php');

        $customerId = Request::positiveInt(Request::postString('customer_id'));
        $validation = CustomerValidator::validate($_POST);
        if ($customerId === null || $validation['errors'] !== []) {
            Flash::set('error', 'Enter a name, meter number and address within the allowed lengths.');
            Response::redirect('customers.php');
        }
        if ($this->customers->find($customerId) === null) {
            Flash::set('error', 'The customer record no longer exists.');
            Response::redirect('customers.php');
        }

        try {
            $this->customers->update(
                $customerId,
                $validation['full_name'],
                $validation['meter_no'],
                $validation['address']
            );
            Flash::set('success', 'Customer information updated.');
        } catch (PDOException $exception) {
            $this->handleWriteFailure($exception, 'Saving customer failed');
        }

        Response::redirect('customers.php');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('customers.php');

        $customerId = Request::positiveInt(Request::postString('customer_id'));
        if ($customerId === null || $this->customers->find($customerId) === null) {
            Flash::set('error', 'Choose a valid customer record.');
            Response::redirect('customers.php');
        }

        try {
            $this->customers->delete($customerId);
            Flash::set('success', 'Customer deleted.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                Flash::set('error', 'This customer has readings or bills and cannot be deleted.');
            } else {
                error_log('Customer deletion failed: ' . $exception->getMessage());
                Flash::set('error', 'The customer could not be deleted.');
            }
        }

        Response::redirect('customers.php');
    }

    private function handleWriteFailure(PDOException $exception, string $logPrefix): void
    {
        if ($exception->getCode() === '23000') {
            Flash::set('error', 'That meter number is already registered.');
            return;
        }

        error_log($logPrefix . ': ' . $exception->getMessage());
        Flash::set('error', 'Customer information could not be saved.');
    }
}
