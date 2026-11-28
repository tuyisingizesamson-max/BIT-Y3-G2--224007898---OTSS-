<?php

require_once '../../Models/Customer.php';

$model = new Customer();

$customer =
$model->getById(
$_GET['id']
);

?>

<!DOCTYPE html>
<html>
<head>

<title>View Customer</title>

<link rel="stylesheet"
href="../../../public/assets/css/style.css">

</head>

<body>

<h2>Customer Details</h2>

<p>
<strong>Name:</strong>

<?= htmlspecialchars(
$customer['full_name']
) ?>
</p>

<p>
<strong>Phone:</strong>

<?= htmlspecialchars(
$customer['phone']
) ?>
</p>

<p>
<strong>Measurements:</strong>

<?= htmlspecialchars(
$customer['measurements']
) ?>
</p>

<a href="index.php">
Back
</a>

</body>
</html>