<?php

require_once '../../Models/Customer.php';

$model = new Customer();

$model->delete(
$_GET['id']
);

header('Location:index.php');

exit;