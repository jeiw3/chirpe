<?php

require_once __DIR__ . '/../../services/UserService.php';
require_once __DIR__ . '/../../app/models/User.php';
require_once __DIR__ . '/../../config/Database.php';

class UserController
{
    private UserService $service;

    public function __construct()
    {
        $db = new Database('root', '');
        $this->service = new UserService($db);
    }

    public function index()
    {
        $user = new User();
        $users = $this->service->getAllUsers($user);

        require __DIR__ . '/../views/users.php';
    }


    public function create()
    {
        require __DIR__ . '/../views/create-user.php';
    }


    public function store()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';

        $user = new User();

        $this->service->createUser($user, $name, $email);

        header('Location: /chirpe/users');
        exit;
    }

    public function show(int $id){
        $user = new User();

        $userFind= $this->service->findUserId($user,$id);
        require __DIR__ .'/../views/userSingle.php';
    }
}
