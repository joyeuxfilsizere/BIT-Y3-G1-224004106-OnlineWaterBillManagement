<?php

require_once __DIR__ . '/../models/Customer.php';

class CustomerController
{
    private Customer $customers;

    public function __construct(PDO $pdo)
    {
        $this->customers = new Customer($pdo);
    }

    public function handle(): void
    {
        require_role(['admin', 'staff']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editValue = $_GET['edit'] ?? '';
        $editId = is_string($editValue) ? positive_int($editValue) : null;
        $editCustomer = $editId === null ? null : $this->customers->find($editId);
        $customerList = $this->customers->all();
        require BASE_PATH . '/views/admin/customers.php';
    }

    private function handlePost(): void
    {
        if (!csrf_is_valid()) {
            set_flash('error', 'The form expired. Please try again.');
            redirect('customers.php');
        }

        $action = post_string('action');
        $customerId = positive_int(post_string('customer_id'));

        if ($action === 'delete') {
            if ($customerId === null || $this->customers->find($customerId) === null) {
                set_flash('error', 'Choose a valid customer record.');
                redirect('customers.php');
            }

            try {
                $this->customers->delete($customerId);
                set_flash('success', 'Customer deleted.');
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    set_flash('error', 'This customer has readings or bills and cannot be deleted.');
                } else {
                    error_log('Customer deletion failed: ' . $exception->getMessage());
                    set_flash('error', 'The customer could not be deleted.');
                }
            }
            redirect('customers.php');
        }

        $fullName = post_string('full_name');
        $meterNumber = post_string('meter_no');
        $address = post_string('address');
        if ($fullName === '' || strlen($fullName) > 100
            || $meterNumber === '' || strlen($meterNumber) > 30
            || $address === '' || strlen($address) > 255
            || ($action === 'update' && $customerId === null)
            || !in_array($action, ['create', 'update'], true)) {
            set_flash('error', 'Enter a name, meter number and address within the allowed lengths.');
            redirect('customers.php');
        }
        if ($action === 'update' && $this->customers->find($customerId) === null) {
            set_flash('error', 'The customer record no longer exists.');
            redirect('customers.php');
        }

        try {
            if ($action === 'update') {
                $this->customers->update($customerId, $fullName, $meterNumber, $address);
                set_flash('success', 'Customer information updated.');
            } else {
                $this->customers->create($fullName, $meterNumber, $address);
                set_flash('success', 'Customer registered.');
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                set_flash('error', 'That meter number is already registered.');
            } else {
                error_log('Saving customer failed: ' . $exception->getMessage());
                set_flash('error', 'Customer information could not be saved.');
            }
        }

        redirect('customers.php');
    }
}
