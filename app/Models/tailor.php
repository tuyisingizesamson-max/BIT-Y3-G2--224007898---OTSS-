<?php
require_once __DIR__ . '/../Core/Database.php';

class Tailor
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    public function getAll()
    {
        return $this->conn->query(
            'SELECT t.*,
                    (SELECT COUNT(*) FROM orders o
                     WHERE o.tailor_id = t.tailor_id
                       AND o.status IN (\'Assigned\', \'In Progress\')) AS active_orders
             FROM tailors t ORDER BY t.tailor_id DESC'
        )->fetchAll();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare(
            'SELECT COUNT(*) FROM orders
             WHERE tailor_id = ? AND status NOT IN (\'Delivered\', \'Cancelled\')'
        );
        $stmt->execute([$id]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->conn->prepare(
            'DELETE FROM tailors WHERE tailor_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->rowCount() === 1;
    }

    public function getAssignable()
    {
        return $this->conn->query(
            'SELECT tailor_id, full_name, specialization
             FROM tailors ORDER BY full_name'
        )->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            'SELECT * FROM tailors WHERE tailor_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByUserId($userId)
    {
        $stmt = $this->conn->prepare(
            "SELECT t.* FROM tailors t
             JOIN users u ON u.user_id = t.user_id AND u.role = 'tailor'
             WHERE t.user_id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }

    public function update($id, $name, $phone, $specialization)
    {
        $stmt = $this->conn->prepare(
            'UPDATE tailors SET full_name = ?, phone = ?, specialization = ?
             WHERE tailor_id = ?'
        );
        return $stmt->execute([$name, $phone, $specialization, $id]);
    }

    public function countAll()
    {
        return (int) $this->conn->query('SELECT COUNT(*) FROM tailors')->fetchColumn();
    }
}
