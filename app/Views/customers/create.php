<?php

require_once '../../Controllers/CustomerController.php';

$message = '';

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $controller = new CustomerController();

    $controller->store($_POST);

    $message =
    "Customer added successfully";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Customer</title>

<link rel="stylesheet"
href="../../../public/assets/css/style.css">

</head>

<body>

<h2>Add Customer</h2>

<p><?= $message ?></p>

<form method="POST">

<input
type="text"
name="full_name"
placeholder="Full Name"
required>

<input
type="text"
name="phone"
placeholder="Phone"
required>

<textarea
name="measurements"
placeholder="Measurements"
required>
</textarea>

<button type="submit">
Save Customer
</button>

</form>

</body>
</html>