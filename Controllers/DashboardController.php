<?php
// Controllers/DashboardController.php

require_once __DIR__ . '/../Models/MonitoringModel.php';

class DashboardController {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->checkLogin();
        $this->model = new MonitoringModel();
    }

    private function checkLogin() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?url=auth/login');
            exit;
        }
    }

    public function index($param = null) {
        $userId = $_SESSION['user_id'];
        $total   = $this->model->countByUser($userId);
        $lancar  = $this->model->countByStatus($userId, 'Lancar');
        $padat   = $this->model->countByStatus($userId, 'Padat');
        $macet   = $this->model->countByStatus($userId, 'Macet');
        $terbaru = $this->model->getLatestByUser($userId, 5);
        require __DIR__ . '/../Views/dashboard/index.php';
    }
}
