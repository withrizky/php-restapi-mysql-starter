<?php
require_once __DIR__ . '/../repositories/UserRepository.php';

class UserService {
    private $repo;

    public function __construct(UserRepository $repo) {
        $this->repo = $repo;
    }

    public function createUser($name, $email, $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $user = new User(null, $name, $email, $hashed);
        return $this->repo->create($user);
    }

    public function listUsers() {
        return $this->repo->getAll();
    }
}
