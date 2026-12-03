<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Session authentication and role checks.
 */
final class Auth
{
    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user'])
            ? $_SESSION['user']
            : null;
    }

    public static function requireLogin(): void
    {
        if (self::user() === null) {
            Flash::set('error', 'Please sign in to continue.');
            Response::redirect('login.php');
        }
    }

    public static function requireRole(array $allowedRoles): void
    {
        self::requireLogin();

        if (!in_array($_SESSION['user']['role'] ?? '', $allowedRoles, true)) {
            http_response_code(403);
            exit('You do not have permission to access this page.');
        }
    }
}
