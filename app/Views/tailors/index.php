<?php

session_start();

require_once '../../Controllers/TailorController.php';

$controller =
new TailorController();

$tailors =
$controller->index();

?>

<!DOCTYPE html>
<html>
<head>

<title>Tailors</title>

<link rel="stylesheet"
href="../../../public/assets/css/style.css">

</head>
<body>

<h2>Tailors List</h2>

<a href="create.php">
Add Tailor
</a>

<br><br>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Specialization</th>
<th>Actions</th>
</tr>

<?php foreach($tailors as $tailor): ?>

<tr>

<td>
<?= htmlspecialchars(
$tailor['tailor_id']
) ?>
</td>

<td>
<?= htmlspecialchars(
$tailor['full_name']
) ?>
</td>

<td>
<?= htmlspecialchars(
$tailor['phone']
) ?>
</td>

<td>
<?= htmlspecialchars(
$tailor['specialization']
) ?>
</td>

<td>

<a href="view.php?id=<?= $tailor['tailor_id'] ?>">
View
</a>

<a href="edit.php?id=<?= $tailor['tailor_id'] ?>">
Edit
</a>

<a
href="delete.php?id=<?= $tailor['tailor_id'] ?>"
onclick="return confirm('Delete Tailor?')"
>
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</table>

</body>
</html>