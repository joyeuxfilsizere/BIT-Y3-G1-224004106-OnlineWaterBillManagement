<?php

require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/controllers/CustomerController.php';

(new CustomerController($pdo))->handle();
