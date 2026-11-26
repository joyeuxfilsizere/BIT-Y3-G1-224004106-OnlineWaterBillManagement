<?php
/**
 * ============================================================
 * ONLINE WATER BILL MANAGEMENT SYSTEM
 * File: test_connection.php
 * Student: IZERE JOYEUX FILS (224004106)
 *
 * PHASE 2 SETUP CHECK
 * Open this page in the browser:
 *   http://localhost/waterBill/test_connection.php
 *
 * It proves that:
 *   1. PHP can connect to MySQL with PDO.
 *   2. The water_bill_management database exists.
 *   3. schema.sql and seed.sql were imported.
 *
 * This file is only a setup tool. You may delete it after Phase 2.
 * ============================================================
 */

require_once __DIR__ . '/config/database.php';

if (!in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
    http_response_code(404);
    exit('Not found.');
}

// ---------- Read basic database information ----------
$serverVersion = $pdo->query('SELECT VERSION()')->fetchColumn();
$databaseName  = $pdo->query('SELECT DATABASE()')->fetchColumn();
$sqlMode       = $pdo->query('SELECT @@SESSION.sql_mode')->fetchColumn();

// ---------- Count the rows in each table ----------
/**
 * The table names below come from a fixed list written by us.
 * They are NOT typed by a visitor, so it is safe to put them
 * directly inside the SQL string. User input would use a
 * prepared statement instead.
 */
$tables = ['users', 'customers', 'meter_readings', 'bills'];
$counts = [];
$missingTables = [];

foreach ($tables as $table) {
    try {
        $counts[$table] = (int) $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
    } catch (PDOException $e) {
        $missingTables[] = $table;
    }
}

// ---------- Small bill summary ----------
$billSummary = [];
$totalBilled = 0.0;

if (empty($missingTables)) {
    $billSummary = $pdo->query(
        "SELECT status, COUNT(*) AS total_bills, SUM(amount) AS total_amount
         FROM bills
         GROUP BY status
         ORDER BY status"
    )->fetchAll();

    $totalBilled = (float) $pdo->query(
        'SELECT COALESCE(SUM(amount), 0) FROM bills'
    )->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Check | <?= htmlspecialchars(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars(app_stylesheet_url()) ?>">
</head>
<body>
    <main class="container">
        <h1 class="page-title">Phase 2 Setup Check</h1>
        <p class="muted">
            <?= htmlspecialchars(APP_NAME) ?>
            &middot; IZERE JOYEUX FILS (224004106)
        </p>

        <div class="alert alert-success">
            <strong>Database connection successful.</strong>
            PHP connected to MySQL using PDO.
        </div>

        <?php if (!empty($missingTables)): ?>
            <div class="alert alert-error">
                <strong>Some tables are missing:</strong>
                <?= htmlspecialchars(implode(', ', $missingTables)) ?>.
                Please import <code>database/schema.sql</code> and then
                <code>database/seed.sql</code> in phpMyAdmin.
            </div>
        <?php endif; ?>

        <section class="card">
            <div class="card-header">
                <h2>Connection details</h2>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <span class="label">Database</span>
                        <span class="value"><?= htmlspecialchars((string) $databaseName) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">MySQL / MariaDB version</span>
                        <span class="value"><?= htmlspecialchars((string) $serverVersion) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">PHP version</span>
                        <span class="value"><?= htmlspecialchars(PHP_VERSION) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Time zone</span>
                        <span class="value"><?= htmlspecialchars(date_default_timezone_get()) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Sample water tariff</span>
                        <span class="value">
                            <?= htmlspecialchars(number_format(PRICE_PER_UNIT, 0)) ?>
                            <?= htmlspecialchars(CURRENCY) ?> per unit
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="label">SQL mode</span>
                        <span class="value"><?= htmlspecialchars((string) $sqlMode) ?></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Imported sample data</h2>
            </div>
            <div class="card-body">
                <?php if (empty($missingTables)): ?>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Table</th>
                                    <th>Rows found</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($counts as $table => $count): ?>
                                    <tr>
                                        <td><code><?= htmlspecialchars($table) ?></code></td>
                                        <td><?= (int) $count ?></td>
                                        <td>
                                            <span class="badge badge-success">Ready</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="muted">Data cannot be counted until all four tables exist.</p>
                <?php endif; ?>
            </div>
        </section>

        <?php if (empty($missingTables)): ?>
            <section class="card">
                <div class="card-header">
                    <h2>Sample bill summary</h2>
                </div>
                <div class="card-body">
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Status</th>
                                    <th>Number of bills</th>
                                    <th>Total amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($billSummary as $row): ?>
                                    <tr>
                                        <td>
                                            <span class="badge <?= $row['status'] === 'Paid' ? 'badge-success' : ($row['status'] === 'Overdue' ? 'badge-danger' : 'badge-warning') ?>">
                                                <?= htmlspecialchars($row['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= (int) $row['total_bills'] ?></td>
                                        <td><?= htmlspecialchars(number_format((float) $row['total_amount'], 0)) ?> <?= htmlspecialchars(CURRENCY) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="muted small" style="margin-top: 14px;">
                        Total billed in the sample data:
                        <strong><?= htmlspecialchars(number_format($totalBilled, 0)) ?> <?= htmlspecialchars(CURRENCY) ?></strong>
                        (paid, unpaid and overdue bills together).
                    </p>
                </div>
            </section>
        <?php endif; ?>

        <p class="muted small">
            This page is for setup checking only. You can delete
            <code>test_connection.php</code> before final submission.
        </p>
    </main>
</body>
</html>
