<?php

require_once __DIR__ . '/includes/auth_check.php';
$user = current_user();
if ($user !== null) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_SHORT_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(app_stylesheet_url()) ?>">
</head>
<body class="landing-page">
    <header class="site-header">
        <div class="site-header-inner">
            <a class="brand" href="<?= e(app_url()) ?>">
                <img class="brand-mark" src="<?= e(app_url('assets/images/aquaflow-logo.svg')) ?>" alt="">
                <span>AquaFlow</span>
            </a>
            <nav class="site-nav" aria-label="Main navigation">
                <?php if ($user !== null): ?>
                    <span>Signed in as <?= e($user['username']) ?></span>
                    <form method="post" action="<?= e(app_url('logout.php')) ?>">
                        <?= csrf_field() ?>
                        <button class="button button-outline" type="submit">Sign out</button>
                    </form>
                <?php else: ?>
                    <a href="<?= e(app_url('login.php')) ?>" data-auth-modal>
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M10 17l5-5-5-5M15 12H3M21 19V5a2 2 0 0 0-2-2h-5"/>
                        </svg>
                        Sign in
                    </a>
                    <a class="button button-primary" href="<?= e(app_url('register.php')) ?>" data-auth-modal>
                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                            <path d="M15 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/>
                        </svg>
                        Register
                    </a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <section class="landing-hero">
            <div class="landing-hero-inner">
                <div class="hero-copy">
                    <p class="eyebrow">ONLINE WATER BILL MANAGEMENT SYSTEM</p>
                    <h1>Water billing made simple</h1>
                    <p class="hero-description">
                        Staff record monthly meter readings. The system uses them to
                        calculate bills, and customers can check what they owe online.
                    </p>
                    <?php if ($user === null): ?>
                        <div class="hero-actions">
                            <a class="button button-primary" href="<?= e(app_url('register.php')) ?>" data-auth-modal>
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M15 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6"/>
                                </svg>
                                Register an account
                            </a>
                            <a class="hero-login-link" href="<?= e(app_url('login.php')) ?>" data-auth-modal>
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M10 17l5-5-5-5M15 12H3M21 19V5a2 2 0 0 0-2-2h-5"/>
                                </svg>
                                Already registered? Sign in
                            </a>
                        </div>
                    <?php else: ?>
                        <p class="welcome-message">Welcome back, <?= e($user['username']) ?>.</p>
                    <?php endif; ?>
                </div>

                <section class="sample-bill" aria-label="Example water bill">
                    <p class="sample-label">SAMPLE BILL</p>
                    <h2>November 2026</h2>
                    <p>Meter number: WTR-2026-001</p>
                    <hr>
                    <p class="bill-total-label">Amount due</p>
                    <p class="bill-total">7,000 <span>RWF</span></p>
                    <div class="bill-summary">
                        <span>Water used<br><strong>14 units</strong></span>
                        <span>Due date<br><strong>30 Nov 2026</strong></span>
                    </div>
                    <p class="bill-status">Payment status: <strong>Unpaid</strong></p>
                    <p class="bill-tariff">
                        Example tariff: <?= e(number_format(PRICE_PER_UNIT, 0)) ?> <?= e(CURRENCY) ?> per unit
                    </p>
                </section>
            </div>
        </section>

        <section class="features-section" aria-labelledby="features-title">
            <div class="features-inner">
                <p class="eyebrow">ONE PORTAL, THREE ROLES</p>
                <h2 id="features-title">Everything in one place</h2>
                <div class="feature-list">
                    <article class="feature-card">
                        <h3>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M3 10h18M5 6h14a2 2 0 0 1 2 2v10H3V8a2 2 0 0 1 2-2ZM7 14h3"/>
                            </svg>
                            Customer accounts
                        </h3>
                        <p>Check your meter details, water usage, amount due, due date and payment status in your personal dashboard.</p>
                    </article>
                    <article class="feature-card">
                        <h3>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M4 19V5M4 19h17M8 16v-4M13 16V8M18 16V5"/>
                            </svg>
                            Staff tools
                        </h3>
                        <p>Manage customer records, enter meter readings and generate or update bills from recorded water usage.</p>
                    </article>
                    <article class="feature-card">
                        <h3>
                            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3ZM9 12l2 2 4-4"/>
                            </svg>
                            Administrator oversight
                        </h3>
                        <p>Review system totals, manage staff accounts and approve or reject staff registration requests.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="workflow-section" aria-labelledby="workflow-title">
            <div class="features-inner">
                <p class="eyebrow">HOW IT WORKS</p>
                <h2 id="workflow-title">From meter reading to bill</h2>
                <ol class="workflow-list">
                    <li class="workflow-step">
                        <span class="workflow-number">01</span>
                        <h3>Record usage</h3>
                        <p>Staff enter a customer's meter reading for the billing period.</p>
                    </li>
                    <li class="workflow-step">
                        <span class="workflow-number">02</span>
                        <h3>Calculate the bill</h3>
                        <p>The bill is based on water used and the configured tariff of
                            <?= e(number_format(PRICE_PER_UNIT, 0)) ?> <?= e(CURRENCY) ?> per unit.</p>
                    </li>
                    <li class="workflow-step">
                        <span class="workflow-number">03</span>
                        <h3>Check it online</h3>
                        <p>Customers can review their bills, due dates and payment status from their account.</p>
                    </li>
                </ol>
            </div>
        </section>

        <dialog class="auth-dialog" id="auth-dialog" aria-label="Account access">
            <div class="auth-dialog-toolbar">
                <span>AquaFlow</span>
                <button class="auth-dialog-close" type="button" aria-label="Close dialog">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="m18 6-12 12M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            <iframe id="auth-frame" title="Sign in or create an account" data-auth-frame></iframe>
        </dialog>
    </main>

    <footer class="site-footer">
        AquaFlow Water Billing · IZERE JOYEUX FILS · Reg No: 224004106
    </footer>
    <script src="<?= e(app_url('assets/js/auth-modal.js')) ?>" defer></script>
</body>
</html>
