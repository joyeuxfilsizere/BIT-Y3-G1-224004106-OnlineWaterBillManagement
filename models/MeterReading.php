<?php

class MeterReading
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT r.reading_id, r.customer_id, r.reading_date, r.units_used,
                    c.full_name, c.meter_no, u.username AS reader_name,
                    b.bill_id
             FROM meter_readings r
             JOIN customers c ON c.customer_id = r.customer_id
             JOIN users u ON u.user_id = r.reader_id
             LEFT JOIN bills b ON b.reading_id = r.reading_id
             ORDER BY r.reading_date DESC, r.reading_id DESC'
        )->fetchAll();
    }

    public function find(int $readingId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT r.reading_id, r.customer_id, r.reading_date, r.units_used,
                    b.bill_id
             FROM meter_readings r
             LEFT JOIN bills b ON b.reading_id = r.reading_id
             WHERE r.reading_id = :reading_id'
        );
        $statement->execute(['reading_id' => $readingId]);
        $reading = $statement->fetch();

        return $reading ?: null;
    }

    public function customers(): array
    {
        return $this->pdo->query(
            'SELECT customer_id, full_name, meter_no
             FROM customers
             ORDER BY full_name'
        )->fetchAll();
    }

    public function create(
        int $customerId,
        string $readingDate,
        float $unitsUsed,
        int $readerId
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO meter_readings (customer_id, reading_date, units_used, reader_id)
             VALUES (:customer_id, :reading_date, :units_used, :reader_id)'
        );
        $statement->execute([
            'customer_id' => $customerId,
            'reading_date' => $readingDate,
            'units_used' => $unitsUsed,
            'reader_id' => $readerId,
        ]);
    }

    public function update(
        int $readingId,
        int $customerId,
        string $readingDate,
        float $unitsUsed
    ): void {
        $existing = $this->find($readingId);
        if ($existing === null) {
            throw new DomainException('The meter reading could not be found.');
        }
        if ($existing['bill_id'] !== null && (int) $existing['customer_id'] !== $customerId) {
            throw new DomainException('A billed reading cannot be moved to another customer.');
        }

        $statement = $this->pdo->prepare(
            'UPDATE meter_readings
             SET customer_id = :customer_id, reading_date = :reading_date,
                 units_used = :units_used
             WHERE reading_id = :reading_id'
        );
        $statement->execute([
            'customer_id' => $customerId,
            'reading_date' => $readingDate,
            'units_used' => $unitsUsed,
            'reading_id' => $readingId,
        ]);

        if ($existing['bill_id'] !== null) {
            $statement = $this->pdo->prepare(
                'UPDATE bills
                 SET amount = ROUND(:units_used * :price, 2)
                 WHERE reading_id = :reading_id'
            );
            $statement->execute([
                'units_used' => $unitsUsed,
                'price' => PRICE_PER_UNIT,
                'reading_id' => $readingId,
            ]);
        }
    }

    public function delete(int $readingId): void
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM meter_readings WHERE reading_id = :reading_id'
        );
        $statement->execute(['reading_id' => $readingId]);
    }
}
