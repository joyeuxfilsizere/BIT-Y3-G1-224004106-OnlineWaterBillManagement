<?php

require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/controllers/UserController.php';

(new UserController($pdo))->handle();
