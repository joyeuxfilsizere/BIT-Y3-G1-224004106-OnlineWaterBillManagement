<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use App\Controllers\Controller;
use App\Models\Bill;
use App\Models\Customer;
use App\Support\Request;
use App\Support\Response;
use PDOException;

class SearchApiController extends Controller
{
    public function search(): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!is_array($user) || !in_array($user['role'] ?? '', ['admin', 'staff'], true)) {
            Response::json(['error' => 'You are not allowed to search these records.'], 403);
            return;
        }

        if (Request::method() !== 'GET') {
            header('Allow: GET');
            Response::json(['error' => 'Use GET to search records.'], 405);
            return;
        }

        $query = Request::queryString('q');
        if (strlen($query) < 2) {
            Response::json(['customers' => [], 'bills' => []]);
            return;
        }

        try {
            $results = [
                'customers' => (new Customer($this->pdo))->search($query),
                'bills' => (new Bill($this->pdo))->search($query),
            ];
            Response::json($results, 200, JSON_UNESCAPED_UNICODE);
        } catch (PDOException $exception) {
            error_log('Record search failed: ' . $exception->getMessage());
            Response::json(['error' => 'Search is temporarily unavailable.'], 500);
        }
    }
}
