<?php

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $users;

    public function __construct(PDO $pdo)
    {
        $this->users = new User($pdo);
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (!csrf_is_valid()) {
            set_flash('error', 'Your form session expired. Please try again.');
            redirect('login.php');
        }

        $login = post_string('login');
        $password = post_string('password', false);

        $errors = validate_login_input($login, $password);
        if ($errors !== []) {
            set_flash('error', implode(' ', $errors));
            redirect('login.php');
        }

        $user = $this->users->findForLogin($login);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            set_flash('error', 'The username/email or password is incorrect.');
            redirect('login.php');
        }

        if ($user['account_status'] !== 'Active') {
            $message = $user['account_status'] === 'Pending'
                ? 'Your staff signup is waiting for administrator approval.'
                : 'Your staff signup was not approved. Please contact an administrator.';
            set_flash('error', $message);
            redirect('login.php');
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'user_id' => (int) $user['user_id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'role' => $user['role'],
            'customer_id' => $user['customer_id'] === null
                ? null
                : (int) $user['customer_id'],
        ];

        redirect('index.php');
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (!csrf_is_valid()) {
            set_flash('error', 'Your form session expired. Please try again.');
            redirect('register.php');
        }

        $accountType = post_string('account_type');
        $username = post_string('username');
        $email = post_string('email');
        $fullName = post_string('full_name');
        $meterNumber = post_string('meter_no');
        $address = post_string('address');
        $password = post_string('password', false);
        $passwordConfirmation = post_string('password_confirmation', false);

        $errors = validate_registration_input([
            'account_type' => $accountType,
            'username' => $username,
            'email' => $email,
            'full_name' => $fullName,
            'meter_no' => $meterNumber,
            'address' => $address,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ]);

        if ($errors !== []) {
            set_flash('error', implode(' ', $errors));
            redirect('register.php');
        }

        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            if ($accountType === 'customer') {
                $this->users->createCustomerAccount(
                    $username,
                    $email,
                    $passwordHash,
                    $fullName,
                    $meterNumber,
                    $address
                );
            } else {
                $this->users->registerStaffAccount($username, $email, $passwordHash);
            }
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                $message = $accountType === 'customer'
                    ? 'That username, email or meter number is already registered.'
                    : 'That username or email is already registered.';
                set_flash('error', $message);
                redirect('register.php');
            }

            error_log('Account registration failed: ' . $exception->getMessage());
            set_flash('error', 'Registration could not be completed. Please try again.');
            redirect('register.php');
        }

        $message = $accountType === 'customer'
            ? 'Your customer account has been created. You can now sign in.'
            : 'Your staff signup was submitted. An administrator must approve it before you can sign in.';
        set_flash('success', $message);
        redirect('login.php');
    }
}