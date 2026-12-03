<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Bill;
use App\Services\BillValidator;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;
use DomainException;
use PDO;
use PDOException;

class BillController extends Controller
{
    private Bill $bills;

    public function __construct(?PDO $pdo = null)
    {
        parent::__construct($pdo);
        $this->bills = new Bill($this->pdo);
    }

    public function index(): void
    {
        Auth::requireRole(['admin', 'staff']);

        View::render('admin/bills', [
            'billList' => $this->bills->all(),
            'readingList' => $this->bills->availableReadings(),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('bills.php');

        $validation = BillValidator::validateCreate($_POST);
        if ($validation['errors'] !== []) {
            Flash::set('error', 'Choose a reading, billing month and valid due date.');
            Response::redirect('bills.php');
        }

        try {
            $this->bills->createFromReading(
                (int) $validation['reading_id'],
                $validation['billing_month'],
                $validation['due_date']
            );
            Flash::set('success', 'Bill generated from the meter reading.');
        } catch (DomainException $exception) {
            Flash::set('error', $exception->getMessage());
        } catch (PDOException $exception) {
            $this->handleCreateFailure($exception);
        }

        Response::redirect('bills.php');
    }

    public function update(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('bills.php');

        $validation = BillValidator::validateUpdate($_POST);
        if ($validation['errors'] !== []) {
            Flash::set('error', 'Enter a valid billing month, due date and payment status.');
            Response::redirect('bills.php');
        }
        if ($this->bills->find((int) $validation['bill_id']) === null) {
            Flash::set('error', 'The bill no longer exists.');
            Response::redirect('bills.php');
        }

        try {
            $this->bills->update(
                (int) $validation['bill_id'],
                $validation['billing_month'],
                $validation['due_date'],
                $validation['status']
            );
            Flash::set('success', 'Bill information updated.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                Flash::set('error', 'A bill already exists for that customer and month.');
            } else {
                error_log('Bill update failed: ' . $exception->getMessage());
                Flash::set('error', 'The bill could not be updated.');
            }
        }

        Response::redirect('bills.php');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('bills.php');

        $billId = Request::positiveInt(Request::postString('bill_id'));
        if ($billId === null || $this->bills->find($billId) === null) {
            Flash::set('error', 'Choose a valid bill.');
            Response::redirect('bills.php');
        }

        try {
            $this->bills->delete($billId);
            Flash::set('success', 'Bill deleted.');
        } catch (PDOException $exception) {
            error_log('Bill deletion failed: ' . $exception->getMessage());
            Flash::set('error', 'The bill could not be deleted.');
        }

        Response::redirect('bills.php');
    }

    private function handleCreateFailure(PDOException $exception): void
    {
        if ($exception->getCode() === '23000') {
            Flash::set('error', 'A bill already exists for that reading or customer and month.');
            return;
        }

        error_log('Bill generation failed: ' . $exception->getMessage());
        Flash::set('error', 'The bill could not be generated.');
    }
}
