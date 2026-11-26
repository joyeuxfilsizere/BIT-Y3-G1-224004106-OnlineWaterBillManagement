<?php

require_once __DIR__ . '/../models/MeterReading.php';

class ReadingController
{
    private MeterReading $readings;

    public function __construct(PDO $pdo)
    {
        $this->readings = new MeterReading($pdo);
    }

    public function handle(): void
    {
        require_role(['admin', 'staff']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $editValue = $_GET['edit'] ?? '';
        $editId = is_string($editValue) ? positive_int($editValue) : null;
        $editReading = $editId === null ? null : $this->readings->find($editId);
        $customerList = $this->readings->customers();
        $readingList = $this->readings->all();
        require BASE_PATH . '/views/admin/readings.php';
    }

    private function handlePost(): void
    {
        if (!csrf_is_valid()) {
            set_flash('error', 'The form expired. Please try again.');
            redirect('readings.php');
        }

        $action = post_string('action');
        $readingId = positive_int(post_string('reading_id'));

        if ($action === 'delete') {
            if ($readingId === null || $this->readings->find($readingId) === null) {
                set_flash('error', 'Choose a valid meter reading.');
                redirect('readings.php');
            }

            try {
                $this->readings->delete($readingId);
                set_flash('success', 'Meter reading deleted.');
            } catch (PDOException $exception) {
                if ($exception->getCode() === '23000') {
                    set_flash('error', 'Delete the bill linked to this reading before deleting the reading.');
                } else {
                    error_log('Meter reading deletion failed: ' . $exception->getMessage());
                    set_flash('error', 'The meter reading could not be deleted.');
                }
            }
            redirect('readings.php');
        }

        $customerId = positive_int(post_string('customer_id'));
        $readingDate = post_string('reading_date');
        $unitsText = post_string('units_used');
        $unitsValid = preg_match('/^\d{1,8}(?:\.\d{1,2})?$/', $unitsText) === 1;

        if (!in_array($action, ['create', 'update'], true)
            || $customerId === null
            || !is_valid_date($readingDate)
            || !$unitsValid
            || ($action === 'update' && $readingId === null)) {
            set_flash('error', 'Choose a customer and enter a valid date and non-negative usage.');
            redirect('readings.php');
        }

        try {
            if ($action === 'update') {
                $this->readings->update($readingId, $customerId, $readingDate, (float) $unitsText);
                set_flash('success', 'Meter reading updated.');
            } else {
                $user = current_user();
                $this->readings->create(
                    $customerId,
                    $readingDate,
                    (float) $unitsText,
                    (int) $user['user_id']
                );
                set_flash('success', 'Meter reading recorded.');
            }
        } catch (DomainException $exception) {
            set_flash('error', $exception->getMessage());
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                set_flash('error', 'A reading already exists for this customer and date.');
            } else {
                error_log('Saving meter reading failed: ' . $exception->getMessage());
                set_flash('error', 'The meter reading could not be saved.');
            }
        }

        redirect('readings.php');
    }
}
