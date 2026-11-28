<?php
require_once __DIR__ . '/../Core/bootstrap.php';
require_once __DIR__ . '/../Models/tailor.php';
require_once __DIR__ . '/../Models/user.php';

class TailorController
{
    private $tailor;
    private $user;

    public function __construct()
    {
        Auth::requireRole('admin');
        $this->tailor = new Tailor();
        $this->user = new User();
    }

    public function index()
    {
        return $this->tailor->getAll();
    }

    public function store(array $data)
    {
        return $this->user->createTailor(
            trim($data['username']),
            trim($data['email']),
            password_hash($data['password'], PASSWORD_DEFAULT),
            trim($data['full_name']),
            trim($data['phone']),
            trim($data['specialization'])
        );
    }

    public function update(array $data)
    {
        return $this->tailor->update(
            $data['tailor_id'],
            $data['full_name'],
            $data['phone'],
            $data['specialization']
        );
    }

    public function delete($id)
    {
        return $this->tailor->delete($id);
    }
}