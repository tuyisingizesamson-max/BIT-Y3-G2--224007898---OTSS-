<?php

require_once '../../Models/Customer.php';

$model = new Customer();

$id = $_GET['id'];

$customer = $model->getById($id);

if($_SERVER['REQUEST_METHOD'] === 'POST')
{
    $model->update(
        $id,
        $_POST['full_name'],
        $_POST['phone'],
        $_POST['measurements']
    );

    header('Location:index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Customer</title>

<link rel="stylesheet"
href="../../../public/assets/css/style.css">

</head>

<body>

<h2>Edit Customer</h2>

<form method="POST">

<input
type="text"
name="full_name"
value="<?= htmlspecialchars($customer['full_name']) ?>"
required>

<input
type="text"
name="phone"
value="<?= htmlspecialchars($customer['phone']) ?>"
required>

<textarea
name="measurements"
required><?= htmlspecialchars($customer['measurements']) ?></textarea>

<button type="submit">
Update Customer
</button>

</form>

</body>
</html>