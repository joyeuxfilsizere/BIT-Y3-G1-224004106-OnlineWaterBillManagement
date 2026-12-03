<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Services\UserValidator;
use App\Support\Auth;
use App\Support\Flash;
use App\Support\Request;
use App\Support\Response;
use App\Support\View;
use PDO;
use PDOException;

class UserController extends Controller
{
    private User $users;

    public function __construct(?PDO $pdo = null)
    {
        parent::__construct($pdo);
        $this->users = new User($this->pdo);
    }

    public function index(): void
    {
        Auth::requireRole(['admin']);

        View::render('admin/users', [
            'userList' => $this->users->allAccounts(),
        ]);
    }

    public function createStaff(): void
    {
        Auth::requireRole(['admin']);
        $this->requireCsrf('users.php');

        $validation = UserValidator::validateStaff($_POST);
        if ($validation['errors'] !== []) {
            Flash::set('error', 'Enter a valid username, email and password of at least 8 characters.');
            Response::redirect('users.php');
        }

        try {
            $this->users->createStaffAccount(
                $validation['username'],
                $validation['email'],
                password_hash($validation['password'], PASSWORD_DEFAULT)
            );
            Flash::set('success', 'Staff account created.');
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000') {
                Flash::set('error', 'That username or email is already in use.');
            } else {
                error_log('Staff account creation failed: ' . $exception->getMessage());
                Flash::set('error', 'The staff account could not be created.');
            }
        }

        Response::redirect('users.php');
    }

    public function reviewStaff(): void
    {
        Auth::requireRole(['admin']);
        $this->requireCsrf('users.php');

        $userId = Request::positiveInt(Request::postString('user_id'));
        $accountStatus = Request::postString('account_status');
        if ($userId === null || !in_array($accountStatus, ['Active', 'Rejected'], true)) {
            Flash::set('error', 'Choose a valid staff account and review decision.');
            Response::redirect('users.php');
        }

        try {
            $updated = $this->users->updatePendingStaffStatus($userId, $accountStatus);
        } catch (PDOException $exception) {
            error_log('Staff signup review failed: ' . $exception->getMessage());
            Flash::set('error', 'The staff account could not be updated.');
            Response::redirect('users.php');
        }

        if (!$updated) {
            Flash::set('error', 'That staff signup is no longer waiting for review.');
            Response::redirect('users.php');
        }

        $message = $accountStatus === 'Active'
            ? 'Staff signup approved. The account can now sign in.'
            : 'Staff signup rejected.';
        Flash::set('success', $message);
        Response::redirect('users.php');
    }
}
