<?php
require_once '../../Models/Tailor.php';
$model =
new Tailor();
$model->delete(
$_GET['id']
);
header(
'Location:index.php'
);
exit;
