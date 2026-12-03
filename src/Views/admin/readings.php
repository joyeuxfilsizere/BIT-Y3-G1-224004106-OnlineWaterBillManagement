<?php
$pageTitle = 'Manage Meter Readings';
require __DIR__ . '/../layouts/portal_header.php';
$isEditing = $editReading !== null;
?>
<h1 class="page-title">Meter Readings</h1>
<p class="muted">Record water usage for a customer. Negative usage is not allowed.</p>

<section class="card">
    <div class="card-header"><h2><?= $isEditing ? 'Edit reading' : 'Record a reading' ?></h2></div>
    <div class="card-body">
        <?php if ($customerList === []): ?>
            <p>Register a customer before recording a meter reading.</p>
        <?php else: ?>
            <form method="post" action="<?= e(app_url('readings.php')) ?>" class="form-grid">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                <?php if ($isEditing): ?>
                    <input type="hidden" name="reading_id" value="<?= (int) $editReading['reading_id'] ?>">
                <?php endif; ?>

                <div>
                    <label class="form-label" for="customer_id">Customer</label>
                    <?php if ($isEditing && $editReading['bill_id'] !== null): ?>
                        <input type="hidden" name="customer_id" value="<?= (int) $editReading['customer_id'] ?>">
                    <?php endif; ?>
                    <select class="form-control" id="customer_id" name="customer_id"
                            <?= $isEditing && $editReading['bill_id'] !== null ? 'disabled' : '' ?> required>
                        <option value="">Select a customer</option>
                        <?php foreach ($customerList as $customer): ?>
                            <option value="<?= (int) $customer['customer_id'] ?>"
                                <?= $isEditing && (int) $editReading['customer_id'] === (int) $customer['customer_id'] ? 'selected' : '' ?>>
                                <?= e($customer['full_name']) ?> (<?= e($customer['meter_no']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="reading_date">Reading date</label>
                    <input class="form-control" id="reading_date" name="reading_date" type="date"
                           value="<?= e($editReading['reading_date'] ?? date('Y-m-d')) ?>" required>
                </div>
                <div>
                    <label class="form-label" for="units_used">Units used</label>
                    <input class="form-control" id="units_used" name="units_used" type="number"
                           min="0" max="99999999.99" step="0.01"
                           value="<?= e($editReading['units_used'] ?? '') ?>" required>
                </div>
                <div class="form-actions">
                    <button class="button button-primary" type="submit"><?= $isEditing ? 'Save changes' : 'Record reading' ?></button>
                    <?php if ($isEditing): ?>
                        <a class="button button-small button-outline" href="<?= e(app_url('readings.php')) ?>">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
            <?php if ($isEditing && $editReading['bill_id'] !== null): ?>
                <p class="muted small">This reading already has a bill. Changing its units also updates the bill amount.</p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<section class="card">
    <div class="card-header"><h2>Recorded readings</h2></div>
    <div class="card-body table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Customer</th><th>Meter</th><th>Date</th><th>Units</th><th>Recorded by</th><th>Bill</th><th>Actions</th></tr>
            </thead>
            <tbody>
                <?php if ($readingList === []): ?>
                    <tr><td colspan="7">No meter readings have been recorded.</td></tr>
                <?php else: ?>
                    <?php foreach ($readingList as $reading): ?>
                        <tr>
                            <td><?= e($reading['full_name']) ?></td>
                            <td><?= e($reading['meter_no']) ?></td>
                            <td><?= e($reading['reading_date']) ?></td>
                            <td><?= e($reading['units_used']) ?></td>
                            <td><?= e($reading['reader_name']) ?></td>
                            <td><?= $reading['bill_id'] === null ? 'Not generated' : 'Generated' ?></td>
                            <td class="action-cell">
                                <a class="button button-small button-primary"
                                   href="<?= e(app_url('readings.php?edit=' . (int) $reading['reading_id'])) ?>">Edit</a>
                                <form method="post" action="<?= e(app_url('readings.php')) ?>" onsubmit="return confirm('Delete this reading?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="reading_id" value="<?= (int) $reading['reading_id'] ?>">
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
