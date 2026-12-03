<?php
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | <?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_stylesheet_url()) ?>">
</head>
<body class="auth-popup-page">
    <main class="auth-container">
        <section class="card auth-card">
            <div class="card-header">
                <h1>Create an account</h1>
                <p class="muted">Choose whether you are registering as a customer or staff member.</p>
            </div>
            <div class="card-body">
                <?php if ($flash !== null): ?>
                    <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                        <?= e($flash['message']) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= e(app_url('register.php')) ?>">
                    <?= csrf_field() ?>

                    <label class="form-label" for="account_type">Register as</label>
                    <select class="form-control" id="account_type" name="account_type" required>
                        <option value="customer">Customer</option>
                        <option value="staff">Staff</option>
                    </select>

                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" id="username" name="username" type="text"
                           minlength="3" maxlength="50" pattern="[A-Za-z0-9_]+"
                           autocomplete="username" required>
                    <small class="field-help">Use 3–50 letters, numbers or underscores.</small>

                    <label class="form-label" for="email">Email address</label>
                    <input class="form-control" id="email" name="email" type="email"
                           maxlength="100" autocomplete="email" required>

                    <fieldset id="customer-details" class="registration-details">
                        <legend class="form-label">Customer details</legend>

                        <label class="form-label" for="full_name">Full name</label>
                        <input class="form-control" id="full_name" name="full_name" type="text"
                               maxlength="100" autocomplete="name">

                        <label class="form-label" for="meter_no">Water meter number</label>
                        <input class="form-control" id="meter_no" name="meter_no" type="text"
                               maxlength="30">

                        <label class="form-label" for="address">Address</label>
                        <input class="form-control" id="address" name="address" type="text"
                               maxlength="255" autocomplete="street-address">
                    </fieldset>
                    <p id="staff-approval-note" class="muted" hidden>
                        Staff accounts need administrator approval before they can sign in.
                    </p>

                    <label class="form-label" for="password">Password</label>
                    <div class="password-field">
                        <input class="form-control" id="password" name="password" type="password"
                               minlength="8" autocomplete="new-password" required>
                        <button class="password-toggle" type="button" data-password-toggle
                                aria-controls="password" aria-label="Show password">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <span>Show</span>
                        </button>
                    </div>

                    <label class="form-label" for="password_confirmation">Confirm password</label>
                    <div class="password-field">
                        <input class="form-control" id="password_confirmation" name="password_confirmation"
                               type="password" minlength="8" autocomplete="new-password" required>
                        <button class="password-toggle" type="button" data-password-toggle
                                aria-controls="password_confirmation" aria-label="Show password">
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <span>Show</span>
                        </button>
                    </div>

                    <button class="button button-primary button-full" type="submit">Create account</button>
                </form>

                <p class="auth-link">Already registered? <a href="<?= e(app_url('login.php')) ?>">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M10 17l5-5-5-5M15 12H3M21 19V5a2 2 0 0 0-2-2h-5"/>
                    </svg>
                    Sign in
                </a></p>
                <p class="auth-link"><a href="<?= e(app_url()) ?>" target="_top">Return to the landing page</a></p>
            </div>
        </section>
    </main>
    <script src="<?= e(app_url('assets/js/password-toggle.js')) ?>" defer></script>
    <script src="<?= e(app_url('assets/js/register.js')) ?>" defer></script>
</body>
</html>
