<?php
// Controllers/AuthController.php

require_once __DIR__ . '/../Models/UserModel.php';

class AuthController {
    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $this->model = new UserModel();
    }

    public function login($param = null) {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?url=dashboard/index');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $errors   = [];

            if (empty($email)) $errors[] = 'Email wajib diisi.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
            if (empty($password)) $errors[] = 'Password wajib diisi.';

            if (empty($errors)) {
                $user = $this->model->findByEmail($email);
                if ($user && password_verify($password, $user['password'])) {
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['user_nama'] = $user['nama'];
                    $_SESSION['user_email']= $user['email'];
                    header('Location: ' . BASE_URL . '?url=dashboard/index');
                    exit;
                } else {
                    $errors[] = 'Email atau password salah.';
                }
            }
            require __DIR__ . '/../Views/auth/login.php';
        } else {
            $errors = [];
            require __DIR__ . '/../Views/auth/login.php';
        }
    }

    public function register($param = null) {
        if (isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '?url=dashboard/index');
            exit;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama     = trim($_POST['nama'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $konfirm  = $_POST['konfirmasi_password'] ?? '';
            $errors   = [];

            if (empty($nama)) $errors[] = 'Nama wajib diisi.';
            if (empty($email)) $errors[] = 'Email wajib diisi.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
            if (empty($password)) $errors[] = 'Password wajib diisi.';
            elseif (strlen($password) < 6) $errors[] = 'Password minimal 6 karakter.';
            if ($password !== $konfirm) $errors[] = 'Konfirmasi password tidak cocok.';

            if (empty($errors)) {
                if ($this->model->emailExists($email)) {
                    $errors[] = 'Email sudah terdaftar.';
                } else {
                    $this->model->create($nama, $email, $password);
                    $_SESSION['flash_success'] = 'Registrasi berhasil! Silakan login.';
                    header('Location: ' . BASE_URL . '?url=auth/login');
                    exit;
                }
            }
            require __DIR__ . '/../Views/auth/register.php';
        } else {
            $errors = [];
            require __DIR__ . '/../Views/auth/register.php';
        }
    }

    public function logout($param = null) {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '?url=auth/login');
        exit;
    }
}
