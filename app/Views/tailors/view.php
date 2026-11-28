<?php
require_once '../../Models/Tailor.php';
$model =
new Tailor();
$tailor =
$model->getById(
$_GET['id']
);
?>
<!DOCTYPE html>
<html>
<head>
<title>Tailor Details</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Tailor Details</h2>
<p>
<strong>Name:</strong>
<?= htmlspecialchars(
$tailor['full_name']
) ?>
</p>
<p>
<strong>Phone:</strong>
<?= htmlspecialchars(
$tailor['phone']
) ?>
</p>
<p>
<strong>Specialization:</strong>
<?= htmlspecialchars(
$tailor['specialization']
) ?>
</p>
<a href="index.php">
Back
</a>
</body>
</html>