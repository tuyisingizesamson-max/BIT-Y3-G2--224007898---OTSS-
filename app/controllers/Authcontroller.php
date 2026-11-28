<?php
require_once __DIR__ . '/../Models/user.php';
require_once __DIR__ . '/../Core/validator.php';

class AuthController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }
    public function register(array $data)
    {
        $validator = new Validator();
        $fullName = is_string($data['full_name'] ?? null) ? trim($data['full_name']) : '';
        $username = is_string($data['username'] ?? null) ? trim($data['username']) : '';
        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        $phone = is_string($data['phone'] ?? null) ? trim($data['phone']) : '';
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        $confirmation = is_string($data['confirm_password'] ?? null) ? $data['confirm_password'] : '';
        $required = [
            'Full name' => $data['full_name'] ?? null,
            'Username' => $data['username'] ?? null,
            'Email' => $data['email'] ?? null,
            'Phone' => $data['phone'] ?? null,
            'Password' => $data['password'] ?? null,
            'Confirm password' => $data['confirm_password'] ?? null,
        ];
        foreach ($required as $label => $value) {
            $validator->required($label, $value);
        }
        $validator->email('Email', $email);

        $validator->minLength('Password', $password, 10);
        if (!hash_equals($password, $confirmation)) {
            $errors = $validator->getErrors();
            $errors[] = 'Passwords do not match.';
            return $errors;
        }
        if (strlen($fullName) > 120 || strlen($username) > 50 ||
            strlen($email) > 254 || strlen($phone) > 30) {
            $errors = $validator->getErrors();
            $errors[] = 'One or more fields exceed the allowed length.';
            return $errors;
        }
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
            $errors = $validator->getErrors();
            $errors[] = 'Username must be 3-50 characters using letters, numbers, dots, underscores or hyphens.';
            return $errors;
        }
        if (!$validator->passed()) {
            return $validator->getErrors();
        }

        try {
            $this->user->createCustomer(
                $username,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $fullName,
                $phone
            );
            return true;
        } catch (PDOException $error) {
            if ($error->getCode() === '23000') {
                return ['That username or email is already in use.'];
            }
            throw $error;
        }
    }

    public function login($login, $password)
    {
        if (!is_string($login) || !is_string($password)) {
            return false;
        }
        $user = $this->user->findByLogin(trim($login));
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        Auth::clearRememberCookie();
        return true;
    }
}
