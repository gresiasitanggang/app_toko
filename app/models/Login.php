<?php

class Login {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function authenticate($role, $password) {
        $sql = "SELECT id, role, password FROM user 
                WHERE role = :role AND password = :pw LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':role' => $role,
            ':pw'   => $password
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: false;
    }
}
