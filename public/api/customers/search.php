<?php
require_once __DIR__ . '/../../../app/Core/bootstrap.php';
require_once __DIR__ . '/../../../app/Models/customer.php';
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'customers' => []]);
    exit;
}
try {
    $authorized = Auth::isValidSession() && Auth::role() === 'admin';
} catch (PDOException $error) {
    error_log((string) $error);
    http_response_code(500);
    echo json_encode(['success' => false, 'customers' => [], 'message' => 'Search is temporarily unavailable.']);
    exit;
}
if (!$authorized) {
    http_response_code(403);
    echo json_encode(['success' => false, 'customers' => []]);
    exit;
}
$rawQuery = $_GET['q'] ?? '';
if (!is_string($rawQuery)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'customers' => []]);
    exit;
}
$query = trim($rawQuery);
if (strlen($query) < 2) {
    echo json_encode(['success' => true, 'customers' => []]);
    exit;
}
try {
    $customers = (new Customer())->search($query, 20);
    echo json_encode(['success' => true, 'customers' => $customers], JSON_UNESCAPED_UNICODE);
} catch (PDOException $error) {
    error_log((string) $error);
    http_response_code(500);
    echo json_encode(['success' => false, 'customers' => [], 'message' => 'Search is temporarily unavailable.']);
}
