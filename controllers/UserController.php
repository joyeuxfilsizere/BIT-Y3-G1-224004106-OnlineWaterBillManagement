<?php

require_once __DIR__ . '/../models/User.php';

class UserController
{
    private User $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function handle(): void
    {
        require_role(['admin']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        }

        $userList = $this->users->allAccounts();
        require BASE_PATH . '/views/admin/users.php';
    }

    private function handlePost(): void
    {
        if (!csrf_is_valid()) {
            set_flash('error', 'The form expired. Please try again.');
            redirect('users.php');
        }

        $action = post_string('action');
        if ($action === 'review_staff') {
            $this->reviewStaffSignup();
            return;
        }
        if ($action !== 'create_staff') {
            set_flash('error', 'Choose a valid user-management action.');
            redirect('users.php');
        }

        $username = post_string('username');
        $email = post_string('email');
        $password = post_string('password', false);
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($email) > 100
            || strlen($password) < 8) {
            set_flash('error', 'Enter a valid username, email and password of at least 8 characters.');
            redirect('users.php');
        }

        try {
            $this->users->createStaffAccount(
                $username,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            );
            set_flash('success', 'Staff account created.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                set_flash('error', 'That username or email is already in use.');
            } else {
                error_log('Staff account creation failed: ' . $exception->getMessage());
                set_flash('error', 'The staff account could not be created.');
            }
        }

        redirect('users.php');
    }

    private function reviewStaffSignup(): void
    {
        $userId = positive_int(post_string('user_id'));
        $accountStatus = post_string('account_status');
        if ($userId === null || !in_array($accountStatus, ['Active', 'Rejected'], true)) {
            set_flash('error', 'Choose a valid staff account and review decision.');
            redirect('users.php');
        }

        try {
            $updated = $this->users->updatePendingStaffStatus($userId, $accountStatus);
        } catch (PDOException $exception) {
            error_log('Staff signup review failed: ' . $exception->getMessage());
            set_flash('error', 'The staff account could not be updated.');
            redirect('users.php');
        }

        if (!$updated) {
            set_flash('error', 'That staff signup is no longer waiting for review.');
            redirect('users.php');
        }

        $message = $accountStatus === 'Active'
            ? 'Staff signup approved. The account can now sign in.'
            : 'Staff signup rejected.';
        set_flash('success', $message);
        redirect('users.php');
    }
}
