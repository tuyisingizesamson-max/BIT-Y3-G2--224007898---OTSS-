<?php
require_once __DIR__ . '/../Models/Order.php';

class OrderController
{
    private $order;
    public function __construct()
    {
        $this->order = new Order();
    }
    public function index()
    {
        return $this->order->getAll();
    }
    public function store($data)
    {
        return $this->order->create(
            $data['customer_id'],
            $data['tailor_id'],
            $data['garment_type'],
            $data['amount'],
            $data['due_date'],
            $data['status']
        );
    }
}
