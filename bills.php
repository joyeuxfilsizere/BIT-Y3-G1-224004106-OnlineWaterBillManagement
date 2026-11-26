<?php

require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/controllers/BillController.php';

(new BillController($pdo))->handle();
