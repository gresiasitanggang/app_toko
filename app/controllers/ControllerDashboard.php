<?php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Dashboard.php';

class ControllerDashboard extends Controller {
    private $model;

    public function __construct($pdo) {
        parent::__construct($pdo);
        $this->model = new Dashboard($pdo);
    }

    public function view($id = null) {

        if (!isset($_SESSION['user_id'])) {
            header('Location: /toko/login');
            exit;
        }

        $counts = $this->model->getCounts();
        $transactions = $this->model->getTransactionsByDate(29);    
        include __DIR__ . '/../views/Dashboard.php';
    }
}
