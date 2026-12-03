<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Check | <?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_stylesheet_url()) ?>">
</head>
<body>
    <main class="container">
        <h1 class="page-title">Phase 2 Setup Check</h1>
        <p class="muted">
            <?= e(APP_NAME) ?>
            &middot; IZERE JOYEUX FILS (224004106)
        </p>

        <div class="alert alert-success">
            <strong>Database connection successful.</strong>
            PHP connected to MySQL using PDO.
        </div>

        <?php if (!empty($missingTables)): ?>
            <div class="alert alert-error">
                <strong>Some tables are missing:</strong>
                <?= e(implode(', ', $missingTables)) ?>.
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
                        <span class="value"><?= e($databaseName) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">MySQL / MariaDB version</span>
                        <span class="value"><?= e($serverVersion) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">PHP version</span>
                        <span class="value"><?= e(PHP_VERSION) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Time zone</span>
                        <span class="value"><?= e(date_default_timezone_get()) ?></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Sample water tariff</span>
                        <span class="value">
                            <?= e(number_format(PRICE_PER_UNIT, 0)) ?>
                            <?= e(CURRENCY) ?> per unit
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="label">SQL mode</span>
                        <span class="value"><?= e($sqlMode) ?></span>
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
                                        <td><code><?= e($table) ?></code></td>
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
                                                <?= e($row['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= (int) $row['total_bills'] ?></td>
                                        <td><?= e(number_format((float) $row['total_amount'], 0)) ?> <?= e(CURRENCY) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <p class="muted small" style="margin-top: 14px;">
                        Total billed in the sample data:
                        <strong><?= e(number_format($totalBilled, 0)) ?> <?= e(CURRENCY) ?></strong>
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
