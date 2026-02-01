<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Login.php';

class ControllerLogin extends Controller {
    private $model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new Login($pdo);
    }

    public function view($id = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role = trim($_POST['role'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($role === '' || $password === '') {
                $_SESSION['login_error'] = 'Lengkapi data!';
                header('Location: /toko/login');
                exit;
            }

            $user = $this->model->authenticate($role, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                header('Location: /toko/dashboard');
                exit;
            }

            $_SESSION['login_error'] = 'Password salah!';
            header('Location: /toko/login');
            exit;
        }

        include __DIR__ . '/../views/Login.php';
    }
}
