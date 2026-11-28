<?php
session_start();
require_once '../../Controllers/TailorController.php';
$message = '';
if($_SERVER['REQUEST_METHOD']
=== 'POST')
{
$controller =
new TailorController();
$controller->store($_POST);
$message =
"Tailor added successfully";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Add Tailor</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Add Tailor</h2>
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
<input
type="text"
name="specialization"
placeholder="Specialization"
required>
<button type="submit">
Save Tailor
</button>
</form>
</body>
</html>