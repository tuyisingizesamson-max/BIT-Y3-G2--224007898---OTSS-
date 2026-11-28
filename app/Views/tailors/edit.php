<?php
require_once '../../Models/Tailor.php';
$model =
new Tailor();
$id =
$_GET['id'];
$tailor =
$model->getById($id);
if(
$_SERVER['REQUEST_METHOD']
=== 'POST'
)
{
$model->update(
$id,
$_POST['full_name'],
$_POST['phone'],
$_POST['specialization']
);
header(
'Location:index.php'
);
exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Tailor</title>
<link rel="stylesheet"
href="../../../public/assets/css/style.css">
</head>
<body>
<h2>Edit Tailor</h2>
<form method="POST">
<input
type="text"
name="full_name"
value="<?= htmlspecialchars($tailor['full_name']) ?>"
required>
<input
type="text"
name="phone"
value="<?= htmlspecialchars($tailor['phone']) ?>"
required>
<input
type="text"
name="specialization"
value="<?= htmlspecialchars($tailor['specialization']) ?>"
required>
<button type="submit">
Update
</button>
</form>
</body>
</html>