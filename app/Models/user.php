<?php
require_once __DIR__ . '/../Core/Database.php';

class User
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    public function createCustomer($username, $email, $passwordHash, $fullName, $phone, $measurements = null)
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO users (username, email, password_hash, role)
                 VALUES (?, ?, ?, 'customer')"
            );
            $stmt->execute([$username, $email, $passwordHash]);
            $userId = (int) $this->conn->lastInsertId();

            $stmt = $this->conn->prepare(
                'INSERT INTO customers (user_id, full_name, phone, measurements)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([
                $userId,
                $fullName,
                $phone,
                $measurements !== '' ? $measurements : null,
            ]);
            $this->conn->commit();
            return $userId;
        } catch (Throwable $error) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $error;
        }
    }

    public function createAdmin($username, $email, $passwordHash)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (username, email, password_hash, role)
             VALUES (?, ?, ?, 'admin')"
        );
        $stmt->execute([$username, $email, $passwordHash]);
        return (int) $this->conn->lastInsertId();
    }

    public function createTailor($username, $email, $passwordHash, $fullName, $phone, $specialization)
    {
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO users (username, email, password_hash, role)
                 VALUES (?, ?, ?, 'tailor')"
            );
            $stmt->execute([$username, $email, $passwordHash]);
            $userId = (int) $this->conn->lastInsertId();

            $stmt = $this->conn->prepare(
                'INSERT INTO tailors (user_id, full_name, phone, specialization)
                 VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$userId, $fullName, $phone, $specialization]);
            $this->conn->commit();
            return $userId;
        } catch (Throwable $error) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $error;
        }
    }

    public function findByLogin($login)
    {
        $stmt = $this->conn->prepare(
            'SELECT user_id, username, email, password_hash, role
             FROM users
             WHERE email = ? OR username = ?
             LIMIT 1'
        );
        $stmt->execute([$login, $login]);
        return $stmt->fetch();
    }

    public function getAll()
    {
        return $this->conn->query(
            'SELECT user_id, username, email, role, created_at
             FROM users ORDER BY user_id DESC'
        )->fetchAll();
    }

    public function getById($userId)
    {
        $stmt = $this->conn->prepare(
            'SELECT user_id, username, email, password_hash, role, created_at
             FROM users WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function updateCredentials($userId, $username, $email)
    {
        $stmt = $this->conn->prepare(
            'UPDATE users SET username = ?, email = ? WHERE user_id = ?'
        );
        return $stmt->execute([$username, $email, $userId]);
    }

    public function updatePassword($userId, $passwordHash)
    {
        $stmt = $this->conn->prepare(
            'UPDATE users SET password_hash = ? WHERE user_id = ?'
        );
        return $stmt->execute([$passwordHash, $userId]);
    }

    public function countAll()
    {
        return (int) $this->conn->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
