<?php
require_once __DIR__ . '/../models/User.php';

class UserRepository {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create(User $user) {
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
        $stmt->bindParam(':name', $user->name);
        $stmt->bindParam(':email', $user->email);
        $stmt->bindParam(':password', $user->password);
        return $stmt->execute();
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
