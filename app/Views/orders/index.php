<?php
require_once '../../Controllers/OrderController.php';
$controller = new OrderController();
$orders = $controller->index();
?>
<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Orders List</h2>
<a href="create.php">
Create Order
</a>
<br><br>
<table>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Tailor</th>
<th>Garment</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php foreach($orders as $order): ?>
<tr>
<td>
<?= htmlspecialchars($order['order_id']) ?>
</td>
<td>
<?= htmlspecialchars($order['customer_name']) ?>
</td>
<td>
<?= htmlspecialchars($order['tailor_name']) ?>
</td>
<td>
<?= htmlspecialchars($order['garment_type']) ?>
</td>
<td>
<?= htmlspecialchars($order['amount']) ?>
</td>
<td>
<?= htmlspecialchars($order['status']) ?>
</td>
<td>
<a href="view.php?id=<?= $order['order_id'] ?>">
View
</a>
</td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>