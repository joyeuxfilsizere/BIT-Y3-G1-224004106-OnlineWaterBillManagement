<?php

class User
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function findForLogin(string $login): ?array
    {
        $statement = $this->pdo->prepare(
            'SELECT u.user_id, u.username, u.email, u.password_hash, u.role,
                    u.account_status, c.customer_id
             FROM users u
             LEFT JOIN customers c ON c.user_id = u.user_id
             WHERE u.username = :username OR u.email = :email
             LIMIT 1'
        );
        $statement->execute([
            'username' => $login,
            'email' => $login,
        ]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function createCustomerAccount(
        string $username,
        string $email,
        string $passwordHash,
        string $fullName,
        string $meterNumber,
        string $address
    ): void {
        $this->pdo->beginTransaction();

        try {
            $statement = $this->pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role, account_status)
                 VALUES (:username, :email, :password_hash, :role, :account_status)'
            );
            $statement->execute([
                'username' => $username,
                'email' => $email,
                'password_hash' => $passwordHash,
                'role' => 'customer',
                'account_status' => 'Active',
            ]);

            $userId = (int) $this->pdo->lastInsertId();
            $statement = $this->pdo->prepare(
                'INSERT INTO customers (user_id, full_name, meter_no, address)
                 VALUES (:user_id, :full_name, :meter_no, :address)'
            );
            $statement->execute([
                'user_id' => $userId,
                'full_name' => $fullName,
                'meter_no' => $meterNumber,
                'address' => $address,
            ]);

            $this->pdo->commit();
        } catch (PDOException $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw $exception;
        }
    }

    public function createStaffAccount(
        string $username,
        string $email,
        string $passwordHash
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role)
             VALUES (:username, :email, :password_hash, :role)'
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => 'staff',
        ]);
    }

    public function registerStaffAccount(
        string $username,
        string $email,
        string $passwordHash
    ): void {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (username, email, password_hash, role, account_status)
             VALUES (:username, :email, :password_hash, :role, :account_status)'
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => 'staff',
            'account_status' => 'Pending',
        ]);
    }

    public function updatePendingStaffStatus(int $userId, string $accountStatus): bool
    {
        $statement = $this->pdo->prepare(
            "UPDATE users
             SET account_status = :account_status
             WHERE user_id = :user_id
               AND role = 'staff'
               AND account_status IN ('Pending', 'Rejected')"
        );
        $statement->execute([
            'account_status' => $accountStatus,
            'user_id' => $userId,
        ]);

        return $statement->rowCount() === 1;
    }

    public function allAccounts(): array
    {
        return $this->pdo->query(
            'SELECT user_id, username, email, role, account_status, created_at
             FROM users
             ORDER BY created_at DESC'
        )->fetchAll();
    }
}
