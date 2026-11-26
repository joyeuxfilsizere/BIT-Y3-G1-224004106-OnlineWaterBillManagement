<?php
$currentUser = current_user();
$flashMessage = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_stylesheet_url()) ?>">
</head>
<body>
    <header class="portal-header">
        <div class="portal-header-inner">
            <a class="brand" href="<?= e(app_url('dashboard.php')) ?>">
                <img class="brand-mark" src="<?= e(app_url('assets/images/aquaflow-logo.svg')) ?>" alt="">
                <span>AquaFlow</span>
            </a>
            <nav class="portal-nav" aria-label="Main navigation">
                <?php if ($currentUser['role'] === 'customer'): ?>
                    <a href="<?= e(app_url('dashboard.php')) ?>">My bills</a>
                <?php else: ?>
                    <a href="<?= e(app_url('dashboard.php')) ?>">Dashboard</a>
                    <a href="<?= e(app_url('customers.php')) ?>">Customers</a>
                    <a href="<?= e(app_url('readings.php')) ?>">Readings</a>
                    <a href="<?= e(app_url('bills.php')) ?>">Bills</a>
                    <?php if ($currentUser['role'] === 'admin'): ?>
                        <a href="<?= e(app_url('users.php')) ?>">Users</a>
                    <?php endif; ?>
                <?php endif; ?>
                <span><?= e($currentUser['username']) ?></span>
                <form method="post" action="<?= e(app_url('logout.php')) ?>">
                    <?= csrf_field() ?>
                    <button class="button button-outline" type="submit">Sign out</button>
                </form>
            </nav>
            <?php if ($currentUser['role'] !== 'customer'): ?>
                <div class="portal-search">
                    <label class="visually-hidden" for="record-search">Search customers and bills</label>
                    <input id="record-search" type="search" placeholder="Search customers or bills"
                           data-endpoint="<?= e(app_url('api/search.php')) ?>"
                           data-base-url="<?= e(app_url()) ?>" autocomplete="off">
                    <div id="record-search-results" class="search-results" aria-live="polite"></div>
                </div>
                <script src="<?= e(app_url('assets/js/search.js')) ?>" defer></script>
            <?php endif; ?>
        </div>
    </header>
    <script>
        if (window.parent !== window
            && window.frameElement
            && window.frameElement.hasAttribute('data-auth-frame')) {
            window.parent.location.assign(window.location.href);
        }
    </script>
    <main class="container">
        <?php if ($flashMessage !== null): ?>
            <div class="alert alert-<?= e($flashMessage['type']) ?>" role="alert">
                <?= e($flashMessage['message']) ?>
            </div>
        <?php endif; ?>
