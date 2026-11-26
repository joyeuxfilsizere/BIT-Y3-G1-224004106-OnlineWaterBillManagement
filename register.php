<?php

require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/controllers/AuthController.php';

if (isset($_SESSION['user'])) {
    redirect('index.php');
}

$controller = new AuthController($pdo);
$controller->register();
require __DIR__ . '/views/auth/register.php';
