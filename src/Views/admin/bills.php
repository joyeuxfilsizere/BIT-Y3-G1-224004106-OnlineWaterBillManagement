<?php
$pageTitle = 'Manage Water Bills';
require __DIR__ . '/../layouts/portal_header.php';
?>
<h1 class="page-title">Water Bills</h1>
<p class="muted">Generate a bill from a meter reading. Amount = units used × <?= e(number_format(PRICE_PER_UNIT, 0)) ?> RWF.</p>

<section class="card">
    <div class="card-header"><h2>Generate a bill</h2></div>
    <div class="card-body">
        <?php if ($readingList === []): ?>
            <p>All readings already have bills, or no readings have been recorded yet.</p>
        <?php else: ?>
            <form method="post" action="<?= e(app_url('bills.php')) ?>" class="form-grid">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="create">
                <div class="form-wide">
                    <label class="form-label" for="reading_id">Meter reading</label>
                    <select class="form-control" id="reading_id" name="reading_id" required>
                        <option value="">Select a reading</option>
                        <?php foreach ($readingList as $reading): ?>
                            <option value="<?= (int) $reading['reading_id'] ?>">
                                <?= e($reading['full_name']) ?> — <?= e($reading['meter_no']) ?>,
                                <?= e($reading['reading_date']) ?>, <?= e($reading['units_used']) ?> units
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="billing_month">Billing month</label>
                    <input class="form-control" id="billing_month" name="billing_month" type="month"
                           value="<?= e(date('Y-m')) ?>" required>
                </div>
                <div>
                    <label class="form-label" for="due_date">Due date</label>
                    <input class="form-control" id="due_date" name="due_date" type="date"
                           value="<?= e(date('Y-m-t')) ?>" required>
                </div>
                <div class="form-wide">
                    <button class="button button-primary" type="submit">Generate bill</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</section>

<section class="card">
    <div class="card-header"><h2>All bills</h2></div>
    <div class="card-body table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Customer</th><th>Meter</th><th>Month</th><th>Units</th><th>Amount</th><th>Due date</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if ($billList === []): ?>
                    <tr><td colspan="8">No bills have been generated.</td></tr>
                <?php else: ?>
                    <?php foreach ($billList as $bill): ?>
                        <tr>
                            <td><?= e($bill['full_name']) ?></td>
                            <td><?= e($bill['meter_no']) ?></td>
                            <td><?= e($bill['billing_month']) ?></td>
                            <td><?= e($bill['units_used']) ?></td>
                            <td><?= e(number_format((float) $bill['amount'], 0)) ?> RWF</td>
                            <td><?= e($bill['due_date']) ?></td>
                            <td>
                                <?php $statusBadge = $bill['status'] === 'Paid'
                                    ? 'badge-success'
                                    : ($bill['status'] === 'Overdue' ? 'badge-danger' : 'badge-warning'); ?>
                                <span class="badge <?= e($statusBadge) ?>"><?= e($bill['status']) ?></span>
                            </td>
                            <td class="action-cell bill-actions">
                                <form method="post" action="<?= e(app_url('bills.php')) ?>" class="compact-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="bill_id" value="<?= (int) $bill['bill_id'] ?>">
                                    <strong class="small-label">Edit bill</strong>
                                    <label class="small-label">
                                        Month
                                        <input name="billing_month" type="month" value="<?= e($bill['billing_month']) ?>" required>
                                    </label>
                                    <label class="small-label">
                                        Due date
                                        <input name="due_date" type="date" value="<?= e($bill['due_date']) ?>" required>
                                    </label>
                                    <label class="small-label">
                                        Status
                                        <select name="status" required>
                                            <?php foreach (['Unpaid', 'Paid', 'Overdue'] as $status): ?>
                                                <option value="<?= e($status) ?>" <?= $bill['status'] === $status ? 'selected' : '' ?>>
                                                    <?= e($status) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </label>
                                    <button class="button button-small button-primary" type="submit">Save</button>
                                </form>
                                <form method="post" action="<?= e(app_url('bills.php')) ?>" onsubmit="return confirm('Delete this bill?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="bill_id" value="<?= (int) $bill['bill_id'] ?>">
                                    <button class="button button-small button-outline" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../layouts/portal_footer.php'; ?>
