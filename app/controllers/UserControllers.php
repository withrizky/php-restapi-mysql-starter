<?php
require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../core/Response.php';

class UserController {
    private $service;

    public function __construct(UserService $service) {
        $this->service = $service;
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        if (!$data['name'] || !$data['email'] || !$data['password']) {
            return Response::json(["error" => "Invalid input"], 400);
        }

        $this->service->createUser($data['name'], $data['email'], $data['password']);
        return Response::json(["message" => "User created successfully"], 201);
    }

    public function getAll() {
        $users = $this->service->listUsers();
        return Response::json($users);
    }
}
