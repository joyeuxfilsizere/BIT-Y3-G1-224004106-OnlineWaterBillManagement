<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MeterReading;
use App\Services\ReadingValidator;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;
use DomainException;
use PDO;
use PDOException;

class ReadingController extends Controller
{
    private MeterReading $readings;

    public function __construct(?PDO $pdo = null)
    {
        parent::__construct($pdo);
        $this->readings = new MeterReading($this->pdo);
    }

    public function index(): void
    {
        Auth::requireRole(['admin', 'staff']);

        $editId = Request::positiveInt(Request::queryString('edit'));
        View::render('admin/readings', [
            'editReading' => $editId === null ? null : $this->readings->find($editId),
            'customerList' => $this->readings->customers(),
            'readingList' => $this->readings->all(),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('readings.php');

        $validation = ReadingValidator::validate($_POST);
        if ($validation['errors'] !== []) {
            Flash::set('error', 'Choose a customer and enter a valid date and non-negative usage.');
            Response::redirect('readings.php');
        }

        try {
            $user = Auth::user();
            $this->readings->create(
                (int) $validation['customer_id'],
                $validation['reading_date'],
                (float) $validation['units_used'],
                (int) $user['user_id']
            );
            Flash::set('success', 'Meter reading recorded.');
        } catch (DomainException $exception) {
            Flash::set('error', $exception->getMessage());
        } catch (PDOException $exception) {
            $this->handleWriteFailure($exception, 'Saving meter reading failed', false);
        }

        Response::redirect('readings.php');
    }

    public function update(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('readings.php');

        $validation = ReadingValidator::validate($_POST, true);
        if ($validation['errors'] !== []) {
            Flash::set('error', 'Choose a customer and enter a valid date and non-negative usage.');
            Response::redirect('readings.php');
        }

        try {
            $this->readings->update(
                (int) $validation['reading_id'],
                (int) $validation['customer_id'],
                $validation['reading_date'],
                (float) $validation['units_used']
            );
            Flash::set('success', 'Meter reading updated.');
        } catch (DomainException $exception) {
            Flash::set('error', $exception->getMessage());
        } catch (PDOException $exception) {
            $this->handleWriteFailure($exception, 'Saving meter reading failed', false);
        }

        Response::redirect('readings.php');
    }

    public function delete(): void
    {
        Auth::requireRole(['admin', 'staff']);
        $this->requireCsrf('readings.php');

        $readingId = Request::positiveInt(Request::postString('reading_id'));
        if ($readingId === null || $this->readings->find($readingId) === null) {
            Flash::set('error', 'Choose a valid meter reading.');
            Response::redirect('readings.php');
        }

        try {
            $this->readings->delete($readingId);
            Flash::set('success', 'Meter reading deleted.');
        } catch (PDOException $exception) {
            $this->handleWriteFailure($exception, 'Meter reading deletion failed', true);
        }

        Response::redirect('readings.php');
    }

    private function handleWriteFailure(
        PDOException $exception,
        string $logPrefix,
        bool $deleting
    ): void {
        if ($exception->getCode() === '23000') {
            $message = $deleting
                ? 'Delete the bill linked to this reading before deleting the reading.'
                : 'A reading already exists for this customer and date.';
            Flash::set('error', $message);
            return;
        }

        error_log($logPrefix . ': ' . $exception->getMessage());
        Flash::set(
            'error',
            $deleting
                ? 'The meter reading could not be deleted.'
                : 'The meter reading could not be saved.'
        );
    }
}
