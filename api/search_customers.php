<?php

require_once '../app/Models/Customer.php';

header('Content-Type: application/json');

$keyword = $_GET['q'] ?? '';

$customer = new Customer();

$result = $customer->search($keyword);

echo json_encode($result);