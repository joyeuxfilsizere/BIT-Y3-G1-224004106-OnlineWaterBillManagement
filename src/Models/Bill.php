<?php

declare(strict_types=1);

namespace App\Models;

use PDOException;
use DomainException;

class Bill extends BaseModel
{
    public function all(): array
    {
        return $this->pdo->query(
            'SELECT b.bill_id, b.customer_id, b.reading_id, b.billing_month,
                    b.amount, b.status, b.due_date, c.full_name, c.meter_no,
                    r.units_used
             FROM bills b
             JOIN customers c ON c.customer_id = b.customer_id
             JOIN meter_readings r ON r.reading_id = b.reading_id
             ORDER BY b.billing_month DESC, b.bill_id DESC'
        )->fetchAll();
    }

    public function search(string $query): array
    {
        $statement = $this->pdo->prepare(
            'SELECT b.bill_id, b.billing_month, b.amount, b.status,
                    c.full_name, c.meter_no
             FROM bills b
             JOIN customers c ON c.customer_id = b.customer_id
             WHERE c.full_name LIKE :name_query
                OR c.meter_no LIKE :meter_query
                OR b.billing_month LIKE :month_query
                OR b.status LIKE :status_query
             ORDER BY b.billing_month DESC
             LIMIT 5'
        );
        $term = '%' . $query . '%';
        $statement->execute([
            'name_query' => $term,
            'meter_query' => $term,
            'month_query' => $term,
            'status_query' => $term,
        ]);

        return $statement->fetchAll();
    }

    public function find(int $billId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT bill_id, customer_id, billing_month, amount, status, due_date
             FROM bills
             WHERE bill_id = :bill_id'
        );
        $statement->execute(['bill_id' => $billId]);
        $bill = $statement->fetch();

        return $bill ?: null;
    }

    public function forCustomer(int $customerId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT b.bill_id, b.billing_month, b.amount, b.status, b.due_date,
                    r.units_used
             FROM bills b
             JOIN meter_readings r ON r.reading_id = b.reading_id
             WHERE b.customer_id = :customer_id
             ORDER BY b.billing_month DESC'
        );
        $statement->execute(['customer_id' => $customerId]);

        return $statement->fetchAll();
    }

    public function availableReadings(): array
    {
        return $this->pdo->query(
            'SELECT r.reading_id, r.customer_id, r.reading_date, r.units_used,
                    c.full_name, c.meter_no
             FROM meter_readings r
             JOIN customers c ON c.customer_id = r.customer_id
             LEFT JOIN bills b ON b.reading_id = r.reading_id
             WHERE b.bill_id IS NULL
             ORDER BY r.reading_date DESC'
        )->fetchAll();
    }

    public function createFromReading(
        int $readingId,
        string $billingMonth,
        string $dueDate
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO bills (customer_id, reading_id, billing_month, amount, due_date)
             SELECT customer_id, reading_id, :billing_month,
                    ROUND(units_used * :price, 2), :due_date
             FROM meter_readings
             WHERE reading_id = :reading_id'
        );
        $statement->execute([
            'billing_month' => $billingMonth,
            'price' => PRICE_PER_UNIT,
            'due_date' => $dueDate,
            'reading_id' => $readingId,
        ]);

        if ($statement->rowCount() !== 1) {
            throw new DomainException('Select an existing meter reading.');
        }
    }

    public function update(
        int $billId,
        string $billingMonth,
        string $dueDate,
        string $status
    ): void {
        $statement = $this->pdo->prepare(
            'UPDATE bills
             SET billing_month = :billing_month, due_date = :due_date, status = :status
             WHERE bill_id = :bill_id'
        );
        $statement->execute([
            'billing_month' => $billingMonth,
            'due_date' => $dueDate,
            'status' => $status,
            'bill_id' => $billId,
        ]);
    }

    public function delete(int $billId): void
    {
        $statement = $this->pdo->prepare('DELETE FROM bills WHERE bill_id = :bill_id');
        $statement->execute(['bill_id' => $billId]);
    }

    public function statistics(): array
    {
        return $this->pdo->query(
            'SELECT
                (SELECT COUNT(*) FROM customers) AS customers,
                (SELECT COUNT(*) FROM users) AS users,
                (SELECT COUNT(*) FROM meter_readings) AS readings,
                COUNT(*) AS bills,
                COALESCE(SUM(CASE WHEN status = "Paid" THEN 1 ELSE 0 END), 0) AS paid_bills,
                COALESCE(SUM(CASE WHEN status <> "Paid" THEN 1 ELSE 0 END), 0) AS unpaid_bills,
                COALESCE(SUM(amount), 0) AS total_billed
             FROM bills'
        )->fetch();
    }
}
