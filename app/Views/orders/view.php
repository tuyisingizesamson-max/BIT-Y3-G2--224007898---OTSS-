<?php
require_once '../../Models/Order.php';
$model = new Order();
$order = $model->getById(
$_GET['id']
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Order Details</h2>
<p>
<strong>Customer:</strong>
<?= htmlspecialchars($order['customer_name']) ?>
</p>
<p>
<strong>Tailor:</strong>
<?= htmlspecialchars($order['tailor_name']) ?>
</p>
<p>
<strong>Garment:</strong>
<?= htmlspecialchars($order['garment_type']) ?>
</p>
<p>
<strong>Amount:</strong>
<?= htmlspecialchars($order['amount']) ?>
</p>
<p>
<strong>Due Date:</strong>
<?= htmlspecialchars($order['due_date']) ?>
</p>
<p>
<strong>Status:</strong>
<?= htmlspecialchars($order['status']) ?>
</p>
<a href="index.php">
Back
</a>
</body>
</html>