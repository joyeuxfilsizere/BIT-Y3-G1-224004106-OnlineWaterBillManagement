<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\LoginValidator;
use App\Services\RegistrationValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;
use PDO;
use PDOException;

class AuthController extends Controller
{
    private User $users;

    public function __construct(?PDO $pdo = null)
    {
        parent::__construct($pdo);
        $this->users = new User($this->pdo);
    }

    public function login(): void
    {
        if (Auth::user() !== null) {
            Response::redirect('index.php');
        }

        if (Request::method() !== 'POST') {
            View::render('auth/login');
            return;
        }

        if (!Csrf::validate()) {
            Flash::set('error', 'Your form session expired. Please try again.');
            Response::redirect('login.php');
        }

        $login = Request::postString('login');
        $password = Request::postString('password', false);

        $errors = LoginValidator::validate($login, $password);
        if ($errors !== []) {
            Flash::set('error', implode(' ', $errors));
            Response::redirect('login.php');
        }

        $user = $this->users->findForLogin($login);
        if ($user === null || !password_verify($password, $user['password_hash'])) {
            Flash::set('error', 'The username/email or password is incorrect.');
            Response::redirect('login.php');
        }

        if ($user['account_status'] !== 'Active') {
            $message = $user['account_status'] === 'Pending'
                ? 'Your staff signup is waiting for administrator approval.'
                : 'Your staff signup was not approved. Please contact an administrator.';
            Flash::set('error', $message);
            Response::redirect('login.php');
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

        Response::redirect('index.php');
    }

    public function register(): void
    {
        if (Auth::user() !== null) {
            Response::redirect('index.php');
        }

        if (Request::method() !== 'POST') {
            View::render('auth/register');
            return;
        }

        if (!Csrf::validate()) {
            Flash::set('error', 'Your form session expired. Please try again.');
            Response::redirect('register.php');
        }

        $accountType = Request::postString('account_type');
        $username = Request::postString('username');
        $email = Request::postString('email');
        $fullName = Request::postString('full_name');
        $meterNumber = Request::postString('meter_no');
        $address = Request::postString('address');
        $password = Request::postString('password', false);
        $passwordConfirmation = Request::postString('password_confirmation', false);

        $errors = RegistrationValidator::validate([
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
            Flash::set('error', implode(' ', $errors));
            Response::redirect('register.php');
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
                Flash::set('error', $message);
                Response::redirect('register.php');
            }

            error_log('Account registration failed: ' . $exception->getMessage());
            Flash::set('error', 'Registration could not be completed. Please try again.');
            Response::redirect('register.php');
        }

        $message = $accountType === 'customer'
            ? 'Your customer account has been created. You can now sign in.'
            : 'Your staff signup was submitted. An administrator must approve it before you can sign in.';
        Flash::set('success', $message);
        Response::redirect('login.php');
    }

    public function logout(): void
    {
        if (Request::method() !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Use the sign-out form to log out.');
        }

        if (!Csrf::validate()) {
            Flash::set('error', 'Your form session expired. Please sign in again.');
            Response::redirect('index.php');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $cookie = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $cookie['path'],
                $cookie['domain'],
                $cookie['secure'],
                $cookie['httponly']
            );
        }

        session_destroy();
        Response::redirect('index.php');
    }
}
