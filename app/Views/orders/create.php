<?php
require_once '../../Controllers/OrderController.php';
require_once '../../Models/Customer.php';
require_once '../../Models/Tailor.php';
$message = '';
$customerModel = new Customer();
$tailorModel = new Tailor();
$customers = $customerModel->getAll();
$tailors = $tailorModel->getAll();
if($_SERVER['REQUEST_METHOD'] === 'POST')
{
$controller = new OrderController();
$controller->store($_POST);
$message = "Order created successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Create Order</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Create Order</h2>
<p><?= $message ?></p>
<form method="POST">
<label>Customer</label>
<select
name="customer_id"
required>
<?php foreach($customers as $customer): ?>
<option
value="<?= $customer['customer_id'] ?>">
<?= htmlspecialchars(
$customer['full_name']
) ?>
</option>
<?php endforeach; ?>
</select>
<label>Tailor</label>
<select
name="tailor_id"
required>
<?php foreach($tailors as $tailor): ?>
<option
value="<?= $tailor['tailor_id'] ?>">
<?= htmlspecialchars(
$tailor['full_name']
) ?>
</option>
<?php endforeach; ?>
</select>
<input
type="text"
name="garment_type"
placeholder="Garment Type"
required>
<input
type="number"
name="amount"
placeholder="Amount"
required>
<input
type="date"
name="due_date"
required>
<select
name="status">
<option value="Pending">
Pending
</option>
<option value="In Progress">
In Progress
</option>
<option value="Completed">
Completed
</option>
<option value="Delivered">
Delivered
</option>
</select>
<button type="submit">
Save Order
</button>
</form>
</body>
</html>