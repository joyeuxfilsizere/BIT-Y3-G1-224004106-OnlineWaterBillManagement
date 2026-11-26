<?php

class Customer
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function all(): array
    {
        return $this->pdo->query(
            'SELECT customer_id, full_name, meter_no, address
             FROM customers
             ORDER BY full_name'
        )->fetchAll();
    }

    public function search(string $query): array
    {
        $statement = $this->pdo->prepare(
            'SELECT customer_id, full_name, meter_no
             FROM customers
             WHERE full_name LIKE :name_query OR meter_no LIKE :meter_query
             ORDER BY full_name
             LIMIT 5'
        );
        $term = '%' . $query . '%';
        $statement->execute([
            'name_query' => $term,
            'meter_query' => $term,
        ]);

        return $statement->fetchAll();
    }

    public function find(int $customerId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT customer_id, full_name, meter_no, address
             FROM customers
             WHERE customer_id = :customer_id'
        );
        $statement->execute(['customer_id' => $customerId]);
        $customer = $statement->fetch();

        return $customer ?: null;
    }

    public function findForUser(int $userId): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT customer_id, full_name, meter_no, address
             FROM customers
             WHERE user_id = :user_id'
        );
        $statement->execute(['user_id' => $userId]);
        $customer = $statement->fetch();

        return $customer ?: null;
    }

    public function create(string $fullName, string $meterNumber, string $address): void
    {
        $statement = $this->pdo->prepare(
            'INSERT INTO customers (full_name, meter_no, address)
             VALUES (:full_name, :meter_no, :address)'
        );
        $statement->execute([
            'full_name' => $fullName,
            'meter_no' => $meterNumber,
            'address' => $address,
        ]);
    }

    public function update(
        int $customerId,
        string $fullName,
        string $meterNumber,
        string $address
    ): void {
        $statement = $this->pdo->prepare(
            'UPDATE customers
             SET full_name = :full_name, meter_no = :meter_no, address = :address
             WHERE customer_id = :customer_id'
        );
        $statement->execute([
            'full_name' => $fullName,
            'meter_no' => $meterNumber,
            'address' => $address,
            'customer_id' => $customerId,
        ]);
    }

    public function delete(int $customerId): void
    {
        $statement = $this->pdo->prepare(
            'DELETE FROM customers WHERE customer_id = :customer_id'
        );
        $statement->execute(['customer_id' => $customerId]);
    }
}
