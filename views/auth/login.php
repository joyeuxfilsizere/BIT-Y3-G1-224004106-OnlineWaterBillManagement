<?php
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in | <?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_stylesheet_url()) ?>">
</head>
<body class="auth-popup-page">
    <main class="auth-container">
        <section class="card auth-card">
            <div class="card-header">
                <h1>Welcome back</h1>
                <p class="muted">Sign in to view your water billing account.</p>
            </div>
            <div class="card-body">
                <?php if ($flash !== null): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(app_url('login.php')) ?>">
                    <?= csrf_field() ?>
                    <label class="form-label" for="login">Username or email</label>
                    <input class="form-control" id="login" name="login" type="text"
                           autocomplete="username" maxlength="100" required>

                    <label class="form-label" for="password">Password</label>
                    <div class="password-field">
                        <input class="form-control" id="password" name="password" type="password"
                               autocomplete="current-password" required>
                        <button class="password-toggle" type="button" data-password-toggle
                                aria-controls="password" aria-label="Show password">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <span>Show</span>
                        </button>
                    </div>

                    <button class="button button-primary button-full" type="submit">Sign in</button>
                </form>

                <p class="auth-link">Need an account? <a href="<?= e(app_url('register.php')) ?>">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M15 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/>
                    </svg>
                    Register
                </a></p>
                <p class="auth-link"><a href="<?= e(app_url()) ?>" target="_top">Return to the landing page</a></p>
            </div>
        </section>
    </main>
    <script src="<?= e(app_url('assets/js/password-toggle.js')) ?>" defer></script>
</body>
</html>
