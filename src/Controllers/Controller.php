<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Csrf;
use App\Support\Database;
use App\Support\Flash;
use App\Support\Response;
use PDO;

/**
 * Shared controller dependencies and request guards.
 */
abstract class Controller
{
    protected PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    protected function requireCsrf(
        string $redirectPath,
        string $message = 'The form expired. Please try again.'
    ): void {
        if (!Csrf::validate()) {
            Flash::set('error', $message);
            Response::redirect($redirectPath);
        }
    }
}
