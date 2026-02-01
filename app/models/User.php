<?php

class User {
    private $pdo;
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $sql = "SELECT id, role, password FROM user ORDER BY id ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT id, role, password FROM user WHERE id = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword($id, $pw) {
        $sql = "UPDATE user SET password = :pw WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        try {
            return $stmt->execute([':pw' => $pw, ':id' => $id]);
        } catch (PDOException $e) {
            return false;
        }
    }
}
