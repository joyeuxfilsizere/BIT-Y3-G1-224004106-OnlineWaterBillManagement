<?php

require_once __DIR__ . '/functions.php';

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user'])
        ? $_SESSION['user']
        : null;
}

function require_login(): void
{
    if (current_user() === null) {
        set_flash('error', 'Please sign in to continue.');
        redirect('login.php');
    }
}

function require_role(array $allowedRoles): void
{
    require_login();

    if (!in_array($_SESSION['user']['role'] ?? '', $allowedRoles, true)) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }
}
