<?php
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect($page)
{
    header('Location: ' . $page);
    exit;
}

function csrf_field()
{
    return '<input type="hidden" name="csrf_token" value="' .
        e(Csrf::generate()) . '">';
}

function request_string(array $source, $key)
{
    if (!array_key_exists($key, $source)) {
        return '';
    }
    if (!is_string($source[$key])) {
        http_response_code(400);
        exit('Invalid form input.');
    }
    return $source[$key];
}

function flash($message = null)
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return;
    }
    $current = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $current;
}

function dashboard_url()
{
    switch (Auth::role()) {
        case 'admin':
            return BASE_URL . 'admin.php';
        case 'tailor':
            return BASE_URL . 'tailor.php';
        case 'customer':
            return BASE_URL . 'customer.php';
        default:
            return BASE_URL . 'login.php';
    }
}