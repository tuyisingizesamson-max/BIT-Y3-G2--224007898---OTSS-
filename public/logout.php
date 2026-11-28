<?php
require_once __DIR__ . '/../app/Core/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
Csrf::requireValid($_POST['csrf_token'] ?? null);
Auth::clearRememberCookie();
Session::destroy();
redirect(BASE_URL . 'login.php');
