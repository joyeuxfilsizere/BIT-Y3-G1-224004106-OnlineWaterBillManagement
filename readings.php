<?php

require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/controllers/ReadingController.php';

(new ReadingController($pdo))->handle();
