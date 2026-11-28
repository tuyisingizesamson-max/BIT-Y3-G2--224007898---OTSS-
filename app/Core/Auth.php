<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/Database.php';

class Auth
{
    public static function check()
    {
        return isset($_SESSION['user_id'], $_SESSION['role']);
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            header('Location: ' . BASE_URL . 'login.php');
            exit;
        }
        if (!self::isValidSession()) {
            Session::destroy();
            header('Location: ' . BASE_URL . 'login.php');
            exit;
        }
    }

    public static function isValidSession()
    {
        if (!self::check()) {
            return false;
        }
        $stmt = (new Database())->connect()->prepare(
            'SELECT role FROM users WHERE user_id = ?'
        );
        $stmt->execute([$_SESSION['user_id']]);
        $role = $stmt->fetchColumn();
        return is_string($role) && hash_equals($role, (string) $_SESSION['role']);
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (!hash_equals((string) $role, (string) $_SESSION['role'])) {
            http_response_code(403);
            exit('You are not authorized to view this page.');
        }
    }

    public static function requireAnyRole(array $roles)
    {
        self::requireLogin();
        if (!in_array($_SESSION['role'], $roles, true)) {
            http_response_code(403);
            exit('You are not authorized to view this page.');
        }
    }

    public static function user()
    {
        return $_SESSION['user_id'] ?? null;
    }

    public static function role()
    {
        return $_SESSION['role'] ?? null;
    }

    public static function clearRememberCookie()
    {
        $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        setcookie('tailoring_remember', '', [
            'expires' => time() - 3600,
            'path' => '/OnlineTailoringServiceSystem/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        unset($_COOKIE['tailoring_remember']);
    }
}