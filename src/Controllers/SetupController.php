<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Request;
use App\Support\View;
use PDOException;

/**
 * Local-only database setup check retained for the deployment workflow.
 */
class SetupController extends Controller
{
    public function connection(): void
    {
        if (!Request::isLoopback()) {
            http_response_code(404);
            exit('Not found.');
        }

        $serverVersion = $this->pdo->query('SELECT VERSION()')->fetchColumn();
        $databaseName  = $this->pdo->query('SELECT DATABASE()')->fetchColumn();
        $sqlMode       = $this->pdo->query('SELECT @@SESSION.sql_mode')->fetchColumn();

        $tables = ['users', 'customers', 'meter_readings', 'bills'];
        $counts = [];
        $missingTables = [];

        foreach ($tables as $table) {
            try {
                $counts[$table] = (int) $this->pdo->query(
                    "SELECT COUNT(*) FROM `$table`"
                )->fetchColumn();
            } catch (PDOException $exception) {
                $missingTables[] = $table;
            }
        }

        $billSummary = [];
        $totalBilled = 0.0;

        if ($missingTables === []) {
            $billSummary = $this->pdo->query(
                "SELECT status, COUNT(*) AS total_bills, SUM(amount) AS total_amount
                 FROM bills
                 GROUP BY status
                 ORDER BY status"
            )->fetchAll();

            $totalBilled = (float) $this->pdo->query(
                'SELECT COALESCE(SUM(amount), 0) FROM bills'
            )->fetchColumn();
        }

        View::render('setup/connection', [
            'serverVersion' => $serverVersion,
            'databaseName' => $databaseName,
            'sqlMode' => $sqlMode,
            'counts' => $counts,
            'missingTables' => $missingTables,
            'billSummary' => $billSummary,
            'totalBilled' => $totalBilled,
        ]);
    }
}
