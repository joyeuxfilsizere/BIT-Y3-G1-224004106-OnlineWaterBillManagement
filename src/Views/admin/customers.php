<?php
$pageTitle = 'Manage Customers';
require __DIR__ . '/../layouts/portal_header.php';
$isEditing = $editCustomer !== null;
?>
<h1 class="page-title">Manage Customers</h1>
<p class="muted">Register new customers or update existing customer details.</p>

<section class="card">
    <div class="card-header"><h2><?= $isEditing ? 'Edit customer' : 'Register customer' ?></h2></div>
    <div class="card-body">
        <form method="post" action="<?= e(app_url('customers.php')) ?>" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
            <?php if ($isEditing): ?>
                <input type="hidden" name="customer_id" value="<?= (int) $editCustomer['customer_id'] ?>">
            <?php endif; ?>

            <div>
                <label class="form-label" for="full_name">Full name</label>
                <input class="form-control" id="full_name" name="full_name" maxlength="100"
                       value="<?= e($editCustomer['full_name'] ?? '') ?>" required>
            </div>
            <div>
                <label class="form-label" for="meter_no">Meter number</label>
                <input class="form-control" id="meter_no" name="meter_no" maxlength="30"
                       value="<?= e($editCustomer['meter_no'] ?? '') ?>" required>
            </div>
            <div class="form-wide">
                <label class="form-label" for="address">Address</label>
                <input class="form-control" id="address" name="address" maxlength="255"
                       value="<?= e($editCustomer['address'] ?? '') ?>" required>
            </div>
            <div class="form-wide form-actions">
                <button class="button button-primary" type="submit"><?= $isEditing ? 'Save changes' : 'Register customer' ?></button>
                <?php if ($isEditing): ?>
                    <a class="button button-small button-outline" href="<?= e(app_url('customers.php')) ?>">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</section>

<section class="card">
    <div class="card-header"><h2>Customer list</h2></div>
    <div class="card-body table-wrap">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Meter number</th><th>Address</th><th>Actions</th></tr></thead>
            <tbody>
                <?php if ($customerList === []): ?>
                    <tr><td colspan="4">No customers have been registered.</td></tr>
                <?php else: ?>
                    <?php foreach ($customerList as $customer): ?>
                        <tr>
                            <td><?= e($customer['full_name']) ?></td>
                            <td><?= e($customer['meter_no']) ?></td>
                            <td><?= e($customer['address']) ?></td>
                            <td class="action-cell">
                                <a class="button button-small button-primary"
                                   href="<?= e(app_url('customers.php?edit=' . (int) $customer['customer_id'])) ?>">Edit</a>
                                <form method="post" action="<?= e(app_url('customers.php')) ?>" onsubmit="return confirm('Delete this customer?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="customer_id" value="<?= (int) $customer['customer_id'] ?>">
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
