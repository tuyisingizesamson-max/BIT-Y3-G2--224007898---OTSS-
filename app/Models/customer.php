<?php
require_once __DIR__ . '/../Core/Database.php';

class Customer
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    public function getAll()
    {
        return $this->conn->query(
            'SELECT c.*
             FROM customers c ORDER BY c.customer_id DESC'
        )->fetchAll();
    }

    public function search($keyword, $limit = 20)
    {
        $stmt = $this->conn->prepare(
            'SELECT customer_id, full_name, phone
             FROM customers
             WHERE full_name LIKE ? OR phone LIKE ?
             ORDER BY full_name LIMIT ?'
        );
        $stmt->bindValue(1, '%' . $keyword . '%', PDO::PARAM_STR);
        $stmt->bindValue(2, '%' . $keyword . '%', PDO::PARAM_STR);
        $stmt->bindValue(3, (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            'SELECT c.*
             FROM customers c WHERE c.customer_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByUserId($userId)
    {
        $stmt = $this->conn->prepare(
            "SELECT c.* FROM customers c
             JOIN users u ON u.user_id = c.user_id AND u.role = 'customer'
             WHERE c.user_id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function updateMeasurements($customerId, $measurements)
    {
        $stmt = $this->conn->prepare(
            'UPDATE customers SET measurements = ? WHERE customer_id = ?'
        );
        return $stmt->execute([$measurements !== '' ? $measurements : null, $customerId]);
    }

    public function updateProfile($customerId, $fullName, $phone)
    {
        $stmt = $this->conn->prepare(
            'UPDATE customers SET full_name = ?, phone = ? WHERE customer_id = ?'
        );
        return $stmt->execute([$fullName, $phone, $customerId]);
    }

    public function countAll()
    {
        return (int) $this->conn->query('SELECT COUNT(*) FROM customers')->fetchColumn();
    }
}
