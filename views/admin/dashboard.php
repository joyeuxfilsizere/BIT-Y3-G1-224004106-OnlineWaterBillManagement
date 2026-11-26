<?php
$pageTitle = 'Staff Dashboard';
require BASE_PATH . '/includes/portal_header.php';
?>
<h1 class="page-title">Staff Dashboard</h1>
<p class="muted">Overview of customers, meter readings and water bills.</p>

<section class="stat-grid" aria-label="System statistics">
    <article class="stat-card"><span>Customers</span><strong><?= (int) $stats['customers'] ?></strong></article>
    <article class="stat-card"><span>Users</span><strong><?= (int) $stats['users'] ?></strong></article>
    <article class="stat-card"><span>Meter readings</span><strong><?= (int) $stats['readings'] ?></strong></article>
    <article class="stat-card"><span>Bills</span><strong><?= (int) $stats['bills'] ?></strong></article>
    <article class="stat-card"><span>Paid bills</span><strong><?= (int) $stats['paid_bills'] ?></strong></article>
    <article class="stat-card"><span>Unpaid bills</span><strong><?= (int) $stats['unpaid_bills'] ?></strong></article>
    <article class="stat-card"><span>Total billed</span><strong><?= e(number_format((float) $stats['total_billed'], 0)) ?> RWF</strong></article>
</section>

<section class="card">
    <div class="card-header card-header-actions">
        <h2>Recent bills</h2>
        <a class="button button-small button-outline" href="<?= e(app_url('bills.php')) ?>">Manage bills</a>
    </div>
    <div class="card-body table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Customer</th><th>Month</th><th>Amount</th><th>Status</th><th>Due date</th></tr>
            </thead>
            <tbody>
                <?php if ($billList === []): ?>
                    <tr><td colspan="5">No bills have been created yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($billList as $bill): ?>
                        <tr>
                            <td><?= e($bill['full_name']) ?></td>
                            <td><?= e($bill['billing_month']) ?></td>
                            <td><?= e(number_format((float) $bill['amount'], 0)) ?> RWF</td>
                            <td>
                                <?php $statusBadge = $bill['status'] === 'Paid'
                                    ? 'badge-success'
                                    : ($bill['status'] === 'Overdue' ? 'badge-danger' : 'badge-warning'); ?>
                                <span class="badge <?= e($statusBadge) ?>"><?= e($bill['status']) ?></span>
                            </td>
                            <td><?= e($bill['due_date']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require BASE_PATH . '/includes/portal_footer.php'; ?>
