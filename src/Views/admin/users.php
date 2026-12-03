<?php
$pageTitle = 'Manage Users';
require __DIR__ . '/../layouts/portal_header.php';
?>
<h1 class="page-title">Manage Users</h1>
<p class="muted">Create staff accounts and review public staff signups before they can access the system.</p>

<section class="card">
    <div class="card-header"><h2>Register a staff account</h2></div>
    <div class="card-body">
        <form method="post" action="<?= e(app_url('users.php')) ?>" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create_staff">
            <div>
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" minlength="3"
                       maxlength="50" pattern="[A-Za-z0-9_]+" required>
            </div>
            <div>
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" name="email" type="email"
                       maxlength="100" required>
            </div>
            <div>
                <label class="form-label" for="password">Temporary password</label>
                <input class="form-control" id="password" name="password" type="password"
                       minlength="8" required>
            </div>
            <div class="form-actions">
                <button class="button button-primary" type="submit">Create staff account</button>
            </div>
        </form>
    </div>
</section>

<section class="card">
    <div class="card-header"><h2>System accounts and staff approvals</h2></div>
    <div class="card-body table-wrap">
        <table class="data-table">
            <thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Account status</th><th>Created</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($userList as $account): ?>
                    <tr>
                        <td><?= e($account['username']) ?></td>
                        <td><?= e($account['email']) ?></td>
                        <td><span class="badge"><?= e(ucfirst($account['role'])) ?></span></td>
                        <td>
                            <?php $statusBadge = $account['account_status'] === 'Active'
                                ? 'badge-success'
                                : ($account['account_status'] === 'Rejected' ? 'badge-danger' : 'badge-warning'); ?>
                            <span class="badge <?= e($statusBadge) ?>"><?= e($account['account_status']) ?></span>
                        </td>
                        <td><?= e($account['created_at']) ?></td>
                        <td class="action-cell">
                            <?php if ($account['role'] === 'staff'
                                && in_array($account['account_status'], ['Pending', 'Rejected'], true)): ?>
                                <form method="post" action="<?= e(app_url('users.php')) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="review_staff">
                                    <input type="hidden" name="user_id" value="<?= e($account['user_id']) ?>">
                                    <input type="hidden" name="account_status" value="Active">
                                    <button class="button button-primary button-small" type="submit">Approve</button>
                                </form>
                                <?php if ($account['account_status'] === 'Pending'): ?>
                                    <form method="post" action="<?= e(app_url('users.php')) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="review_staff">
                                        <input type="hidden" name="user_id" value="<?= e($account['user_id']) ?>">
                                        <input type="hidden" name="account_status" value="Rejected">
                                        <button class="button button-outline button-small" type="submit">Reject</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../layouts/portal_footer.php'; ?>
