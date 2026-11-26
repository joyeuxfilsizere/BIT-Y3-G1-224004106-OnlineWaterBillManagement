<?php
$pageTitle = 'My Water Bills';
require BASE_PATH . '/includes/portal_header.php';
?>
<h1 class="page-title">My Water Bills</h1>

<?php if ($customer === null): ?>
    <div class="alert alert-warning">
        No customer profile is linked to this account. Please contact staff for help.
    </div>
<?php else: ?>
    <p class="muted">Welcome, <?= e($customer['full_name']) ?>.</p>

    <section class="stat-grid">
        <article class="stat-card">
            <span>Amount you owe</span>
            <strong><?= e(number_format($amountDue, 0)) ?> RWF</strong>
        </article>
        <article class="stat-card">
            <span>Meter number</span>
            <strong><?= e($customer['meter_no']) ?></strong>
        </article>
        <article class="stat-card">
            <span>Bills</span>
            <strong><?= count($billList) ?></strong>
        </article>
    </section>

    <section class="card">
        <div class="card-header"><h2>Billing history</h2></div>
        <div class="card-body table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Billing month</th><th>Water used</th><th>Amount</th><th>Due date</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if ($billList === []): ?>
                        <tr><td colspan="5">You do not have any bills yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($billList as $bill): ?>
                            <tr>
                                <td><?= e($bill['billing_month']) ?></td>
                                <td><?= e($bill['units_used']) ?> units</td>
                                <td><?= e(number_format((float) $bill['amount'], 0)) ?> RWF</td>
                                <td><?= e($bill['due_date']) ?></td>
                                <td>
                                    <?php $statusBadge = $bill['status'] === 'Paid'
                                        ? 'badge-success'
                                        : ($bill['status'] === 'Overdue' ? 'badge-danger' : 'badge-warning'); ?>
                                    <span class="badge <?= e($statusBadge) ?>"><?= e($bill['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>

<?php require BASE_PATH . '/includes/portal_footer.php'; ?>
