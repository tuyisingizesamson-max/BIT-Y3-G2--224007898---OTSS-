<?php
require_once __DIR__ . '/../Core/Database.php';

class Order
{
    private $conn;

    public function __construct()
    {
        $this->conn = (new Database())->connect();
    }

    private function selectWithNames()
    {
        return 'SELECT o.*, c.full_name AS customer_name, c.phone AS customer_phone,
                       c.customer_id, c.measurements,
                       t.full_name AS tailor_name
                FROM orders o
                JOIN customers c ON c.customer_id = o.customer_id
                LEFT JOIN tailors t ON t.tailor_id = o.tailor_id';
    }

    public function getAll()
    {
        return $this->conn->query(
            $this->selectWithNames() . ' ORDER BY o.order_id DESC'
        )->fetchAll();
    }

    public function getForCustomer($customerId)
    {
        $stmt = $this->conn->prepare(
            $this->selectWithNames() . ' WHERE o.customer_id = ? ORDER BY o.order_id DESC'
        );
        $stmt->execute([$customerId]);
        return $stmt->fetchAll();
    }

    public function getForTailor($tailorId)
    {
        $stmt = $this->conn->prepare(
            $this->selectWithNames() . ' WHERE o.tailor_id = ? ORDER BY o.due_date ASC'
        );
        $stmt->execute([$tailorId]);
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $stmt = $this->conn->prepare(
            $this->selectWithNames() . ' WHERE o.order_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($customerId, $garmentType, $dueDate)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO orders (customer_id, garment_type, due_date, status)
             VALUES (?, ?, ?, 'Pending')"
        );
        $stmt->execute([$customerId, $garmentType, $dueDate]);
        return (int) $this->conn->lastInsertId();
    }

    public function updateAdmin($id, $garmentType, $amount, $dueDate)
    {
        $stmt = $this->conn->prepare(
            'UPDATE orders SET garment_type = ?, amount = ?, due_date = ?
             WHERE order_id = ? AND status NOT IN (\'Delivered\', \'Cancelled\')'
        );
        return $stmt->execute([
            $garmentType,
            $amount === '' ? null : $amount,
            $dueDate,
            $id,
        ]);
    }

    public function assign($orderId, $tailorId)
    {
        $stmt = $this->conn->prepare(
            "UPDATE orders o
             JOIN tailors t ON t.tailor_id = ?
             SET o.tailor_id = ?, o.status = 'Assigned'
             WHERE o.order_id = ? AND o.status IN ('Pending', 'Assigned')"
        );
        $stmt->execute([$tailorId, $tailorId, $orderId]);
        return $stmt->rowCount() === 1;
    }

    public function updateStatus($orderId, $status, $role, $userId)
    {
        $validStatuses = ['Pending', 'Assigned', 'In Progress', 'Completed', 'Delivered', 'Cancelled'];
        if (!in_array($status, $validStatuses, true)) {
            return false;
        }

        $allowedTransitions = [
            'Pending' => ['Cancelled'],
            'Assigned' => ['In Progress', 'Cancelled'],
            'In Progress' => ['Completed'],
            'Completed' => ['Delivered'],
            'Delivered' => [],
            'Cancelled' => [],
        ];
        if (!isset($allowedTransitions[$status])) {
            return false;
        }

        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare(
                'SELECT order_id, customer_id, tailor_id, status
                 FROM orders WHERE order_id = ? FOR UPDATE'
            );
            $stmt->execute([$orderId]);
            $order = $stmt->fetch();
            if (!$order) {
                $this->conn->rollBack();
                return false;
            }

            if ($role !== 'admin' && !in_array($status, $allowedTransitions[$order['status']], true)) {
                $this->conn->rollBack();
                return false;
            }

            if ($role === 'tailor') {
                $stmt = $this->conn->prepare(
                    'SELECT tailor_id FROM tailors WHERE user_id = ? FOR UPDATE'
                );
                $stmt->execute([$userId]);
                $tailorId = $stmt->fetchColumn();
                if ($tailorId === false || (int) $order['tailor_id'] !== (int) $tailorId ||
                    !in_array($status, ['In Progress', 'Completed'], true)) {
                    $this->conn->rollBack();
                    return false;
                }
            } elseif ($role === 'customer') {
                $stmt = $this->conn->prepare(
                    'SELECT customer_id FROM customers WHERE user_id = ? FOR UPDATE'
                );
                $stmt->execute([$userId]);
                $customerId = $stmt->fetchColumn();
                if ($customerId === false || (int) $order['customer_id'] !== (int) $customerId ||
                    $status !== 'Cancelled' ||
                    !in_array($order['status'], ['Pending', 'Assigned'], true)) {
                    $this->conn->rollBack();
                    return false;
                }
            } elseif ($role === 'admin') {
                if ($status === 'Assigned' && $order['tailor_id'] === null) {
                    $this->conn->rollBack();
                    return false;
                }
            } else {
                $this->conn->rollBack();
                return false;
            }

            if ($order['status'] === $status
                && !($role === 'admin' && $status === 'Pending' && $order['tailor_id'] !== null)) {
                $this->conn->commit();
                return true;
            }

            if ($role === 'admin' && $status === 'Pending') {
                $stmt = $this->conn->prepare(
                    "UPDATE orders SET status = ?, tailor_id = NULL
                     WHERE order_id = ? AND status = ?"
                );
            } else {
                $stmt = $this->conn->prepare(
                    'UPDATE orders SET status = ? WHERE order_id = ? AND status = ?'
                );
            }
            $stmt->execute([$status, $orderId, $order['status']]);
            $updated = $stmt->rowCount() === 1;
            $this->conn->commit();
            return $updated;
        } catch (Throwable $error) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $error;
        }
    }

    public function countAll()
    {
        return (int) $this->conn->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    }

    public function countByStatus($status, $customerId = null, $tailorId = null)
    {
        $sql = 'SELECT COUNT(*) FROM orders WHERE status = ?';
        $values = [$status];
        if ($customerId !== null) {
            $sql .= ' AND customer_id = ?';
            $values[] = $customerId;
        }
        if ($tailorId !== null) {
            $sql .= ' AND tailor_id = ?';
            $values[] = $tailorId;
        }
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($values);
        return (int) $stmt->fetchColumn();
    }

    public function countOverdue()
    {
        return (int) $this->conn->query(
            "SELECT COUNT(*) FROM orders
             WHERE due_date < CURRENT_DATE AND status NOT IN ('Delivered', 'Cancelled')"
        )->fetchColumn();
    }

    public function countDueSoon()
    {
        return (int) $this->conn->query(
            "SELECT COUNT(*) FROM orders
             WHERE due_date BETWEEN CURRENT_DATE AND DATE_ADD(CURRENT_DATE, INTERVAL 3 DAY)
               AND status NOT IN ('Delivered', 'Cancelled')"
        )->fetchColumn();
    }
}
