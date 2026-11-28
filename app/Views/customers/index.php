<?php
require_once '../../Controllers/CustomerController.php';
$controller = new CustomerController();
$customers = $controller->index();
?>
<!DOCTYPE html>
<html>
<head>
<title>Customers</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Customer List</h2>
<a href="create.php">
Add Customer
</a>
<br><br>
<input
type="text"
id="searchCustomer"
placeholder="Search customer...">
<br><br>
<table>
<thead>
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="results">
<?php foreach($customers as $customer): ?>
<tr>
<td>
<?= htmlspecialchars(
$customer['customer_id']
) ?>
</td>
<td>
<?= htmlspecialchars(
$customer['full_name']
) ?>
</td>
<td>
<?= htmlspecialchars(
$customer['phone']
) ?>
</td>
<td>
<a href="view.php?id=<?= $customer['customer_id'] ?>">
View
</a>
<a href="edit.php?id=<?= $customer['customer_id'] ?>">
Edit
</a>
<a href="delete.php?id=<?= $customer['customer_id'] ?>"
onclick="return confirm('Delete Customer?')">
Delete
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<script src="../../../public/assets/js/search.js"></script>
</body>
</html>