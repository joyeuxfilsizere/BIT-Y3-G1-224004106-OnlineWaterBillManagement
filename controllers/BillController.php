<?php

require_once __DIR__ . '/../models/Bill.php';

class BillController
{
    private Bill $bills;

    public function __construct(PDO $pdo)
    {
        $this->bills = new Bill($pdo);
    }

    public function handle(): void
    {
        require_role(['admin', 'staff']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $billList = $this->bills->all();
        $readingList = $this->bills->availableReadings();
        require BASE_PATH . '/views/admin/bills.php';
    }

    private function handlePost(): void
    {
        if (!csrf_is_valid()) {
            set_flash('error', 'The form expired. Please try again.');
            redirect('bills.php');
        }

        $action = post_string('action');
        $billId = positive_int(post_string('bill_id'));

        if ($action === 'delete') {
            if ($billId === null || $this->bills->find($billId) === null) {
                set_flash('error', 'Choose a valid bill.');
                redirect('bills.php');
            }

            try {
                $this->bills->delete($billId);
                set_flash('success', 'Bill deleted.');
            } catch (PDOException $exception) {
                error_log('Bill deletion failed: ' . $exception->getMessage());
                set_flash('error', 'The bill could not be deleted.');
            }
            redirect('bills.php');
        }

        if ($action === 'create') {
            $readingId = positive_int(post_string('reading_id'));
            $billingMonth = post_string('billing_month');
            $dueDate = post_string('due_date');
            if ($readingId === null || !is_valid_billing_month($billingMonth)
                || !is_valid_date($dueDate)) {
                set_flash('error', 'Choose a reading, billing month and valid due date.');
                redirect('bills.php');
            }

            try {
                $this->bills->createFromReading($readingId, $billingMonth, $dueDate);
                set_flash('success', 'Bill generated from the meter reading.');
            } catch (DomainException $exception) {
                set_flash('error', $exception->getMessage());
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    set_flash('error', 'A bill already exists for that reading or customer and month.');
                } else {
                    error_log('Bill generation failed: ' . $exception->getMessage());
                    set_flash('error', 'The bill could not be generated.');
                }
            }
            redirect('bills.php');
        }

        $billingMonth = post_string('billing_month');
        $dueDate = post_string('due_date');
        $status = post_string('status');
        if ($action !== 'update' || $billId === null
            || !is_valid_billing_month($billingMonth)
            || !is_valid_date($dueDate)
            || !in_array($status, ['Unpaid', 'Paid', 'Overdue'], true)) {
            set_flash('error', 'Enter a valid billing month, due date and payment status.');
            redirect('bills.php');
        }
        if ($this->bills->find($billId) === null) {
            set_flash('error', 'The bill no longer exists.');
            redirect('bills.php');
        }

        try {
            $this->bills->update($billId, $billingMonth, $dueDate, $status);
            set_flash('success', 'Bill information updated.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                set_flash('error', 'A bill already exists for that customer and month.');
            } else {
                error_log('Bill update failed: ' . $exception->getMessage());
                set_flash('error', 'The bill could not be updated.');
            }
        }

        redirect('bills.php');
    }
}
