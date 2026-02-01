<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/User.php';

class ControllerUser extends Controller {
    private $model;
    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new User($pdo);
    }

    public function view($id = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }

        if ($_SESSION['role'] !== 'owner') {
            header('Location: /toko/barang');
            exit;
        }

        $data = $this->model->getAll();
        include __DIR__ . '/../views/User.php';
    }

    public function edit($id = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }
        if ($_SESSION['role'] !== 'owner') {
            header('Location: /toko/barang');
            exit;
        }

        if (empty($id) && !empty($_POST['id'])) {
            $id = $_POST['id'];
        }

        if (empty($id)) {
            http_response_code(400);
            echo "User tidak ditemukan.";
            exit;
        }

        $user = $this->model->getById($id);
        if (!$user) {
            http_response_code(404);
            echo "User tidak ditemukan.";
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pw = trim($_POST['password'] ?? '');
            if ($pw === '') {
                echo "<script>alert('Password tidak boleh kosong!');history.back();</script>";
                exit;
            }

            $ok = $this->model->updatePassword($id, $pw);
            if ($ok) {
            
                header('Location: /toko/user');
                exit;
            } else {
                echo "<script>alert('Gagal menyimpan password.');history.back();</script>";
                exit;
            }
        }

        include __DIR__ . '/../views/UserEdit.php';
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: /toko/login');
        exit;
    }
}
