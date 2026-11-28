<?php

require_once __DIR__ . '/../Core/bootstrap.php';
require_once __DIR__ . '/../Models/customer.php';
require_once __DIR__ . '/../Models/user.php';

class CustomerController
{
    private $customer;
    private $user;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->customer = new Customer();
        $this->user = new User();
    }

    public function index()
    {
        return $this->customer->getAll();
    }

    public function store(array $data)
    {
        $username = is_string($data['username'] ?? null) ? trim($data['username']) : '';
        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        $password = is_string($data['password'] ?? null) ? $data['password'] : '';
        $fullName = is_string($data['full_name'] ?? null) ? trim($data['full_name']) : '';
        $phone = is_string($data['phone'] ?? null) ? trim($data['phone']) : '';
        $measurements = is_string($data['measurements'] ?? null) ? trim($data['measurements']) : '';

        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username) ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 ||
            strlen($password) < 10 || $fullName === '' || strlen($fullName) > 120 ||
            $phone === '' || strlen($phone) > 30 || strlen($measurements) > 10000) {
            throw new InvalidArgumentException('Invalid customer account details.');
        }

        return $this->user->createCustomer(
            $username,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $fullName,
            $phone,
            $measurements
        );
    }

    public function update(array $data)
    {
        $profileUpdated = $this->customer->updateProfile(
            $data['customer_id'],
            $data['full_name'],
            $data['phone']
        );
        $measurementsUpdated = $this->customer->updateMeasurements(
            $data['customer_id'],
            $data['measurements'] ?? null
        );
        return $profileUpdated && $measurementsUpdated;
    }
}