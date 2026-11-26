<?php

require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$user = $_SESSION['user'] ?? null;
if (!is_array($user) || !in_array($user['role'] ?? '', ['admin', 'staff'], true)) {
    http_response_code(403);
    echo json_encode(['error' => 'You are not allowed to search these records.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['error' => 'Use GET to search records.']);
    exit;
}

$queryValue = $_GET['q'] ?? '';
$query = is_string($queryValue) ? trim($queryValue) : '';
if (strlen($query) < 2) {
    echo json_encode(['customers' => [], 'bills' => []]);
    exit;
}

try {
    require_once __DIR__ . '/../models/Customer.php';
    require_once __DIR__ . '/../models/Bill.php';

    $results = [
        'customers' => (new Customer($pdo))->search($query),
        'bills' => (new Bill($pdo))->search($query),
    ];
    echo json_encode($results, JSON_UNESCAPED_UNICODE);
} catch (PDOException $exception) {
    error_log('Record search failed: ' . $exception->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Search is temporarily unavailable.']);
}
