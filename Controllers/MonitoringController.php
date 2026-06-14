<?php
// Controllers/MonitoringController.php

require_once __DIR__ . '/../Models/MonitoringModel.php';

class MonitoringController {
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
        $list   = $this->model->getByUser($userId);
        require __DIR__ . '/../Views/monitoring/index.php';
    }

    public function create($param = null) {
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validateForm();
            if (empty($errors)) {
                $foto = $this->handleUpload();
                if ($foto === false) {
                    $errors[] = 'Gagal upload file atau format tidak didukung (jpg/jpeg/png).';
                } else {
                    $data = [
                        'user_id'          => $_SESSION['user_id'],
                        'lokasi_cctv'      => trim($_POST['lokasi_cctv']),
                        'waktu_monitoring' => $_POST['waktu_monitoring'],
                        'jumlah_kendaraan' => (int)$_POST['jumlah_kendaraan'],
                        'deskripsi'        => trim($_POST['deskripsi'] ?? ''),
                        'foto_bukti'       => $foto,
                    ];
                    $this->model->create($data);
                    $_SESSION['flash_success'] = 'Data monitoring berhasil ditambahkan!';
                    header('Location: ' . BASE_URL . '?url=monitoring/index');
                    exit;
                }
            }
        }
        require __DIR__ . '/../Views/monitoring/create.php';
    }

    public function edit($id = null) {
        $userId = $_SESSION['user_id'];
        if (!$id) { header('Location: ' . BASE_URL . '?url=monitoring/index'); exit; }
        $record = $this->model->getByIdAndUser($id, $userId);
        if (!$record) { header('Location: ' . BASE_URL . '?url=monitoring/index'); exit; }

        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $errors = $this->validateForm();
            if (empty($errors)) {
                $foto = $this->handleUpload($record['foto_bukti']);
                if ($foto === false) {
                    $errors[] = 'Format file tidak didukung (jpg/jpeg/png).';
                } else {
                    $data = [
                        'user_id'          => $userId,
                        'lokasi_cctv'      => trim($_POST['lokasi_cctv']),
                        'waktu_monitoring' => $_POST['waktu_monitoring'],
                        'jumlah_kendaraan' => (int)$_POST['jumlah_kendaraan'],
                        'deskripsi'        => trim($_POST['deskripsi'] ?? ''),
                        'foto_bukti'       => $foto,
                    ];
                    $this->model->update($id, $data);
                    $_SESSION['flash_success'] = 'Data monitoring berhasil diperbarui!';
                    header('Location: ' . BASE_URL . '?url=monitoring/index');
                    exit;
                }
            }
        }
        require __DIR__ . '/../Views/monitoring/edit.php';
    }

    public function delete($id = null) {
        $userId = $_SESSION['user_id'];
        if (!$id) { header('Location: ' . BASE_URL . '?url=monitoring/index'); exit; }
        $record = $this->model->getByIdAndUser($id, $userId);
        if ($record) {
            // Hapus file fisik
            if ($record['foto_bukti']) {
                $filePath = UPLOAD_PATH . $record['foto_bukti'];
                if (file_exists($filePath)) unlink($filePath);
            }
            $this->model->delete($id, $userId);
            $_SESSION['flash_success'] = 'Data monitoring berhasil dihapus!';
        }
        header('Location: ' . BASE_URL . '?url=monitoring/index');
        exit;
    }

    private function validateForm() {
        $errors = [];
        if (empty(trim($_POST['lokasi_cctv'] ?? ''))) $errors[] = 'Lokasi CCTV wajib diisi.';
        if (empty($_POST['waktu_monitoring'] ?? '')) $errors[] = 'Waktu monitoring wajib diisi.';
        if (!isset($_POST['jumlah_kendaraan']) || $_POST['jumlah_kendaraan'] === '') $errors[] = 'Jumlah kendaraan wajib diisi.';
        elseif ((int)$_POST['jumlah_kendaraan'] < 0) $errors[] = 'Jumlah kendaraan tidak boleh negatif.';
        return $errors;
    }

    private function handleUpload($oldFile = null) {
        if (!isset($_FILES['foto_bukti']) || $_FILES['foto_bukti']['error'] === UPLOAD_ERR_NO_FILE) {
            return $oldFile; // tidak ada file baru, gunakan yang lama
        }
        $file      = $_FILES['foto_bukti'];
        $allowed   = ['jpg','jpeg','png'];
        $ext       = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) return false;
        if ($file['error'] !== UPLOAD_ERR_OK) return false;

        // Hapus file lama jika ada
        if ($oldFile && file_exists(UPLOAD_PATH . $oldFile)) {
            unlink(UPLOAD_PATH . $oldFile);
        }

        $newName = uniqid('cctv_', true) . '.' . $ext;
        if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0755, true);
        if (move_uploaded_file($file['tmp_name'], UPLOAD_PATH . $newName)) {
            return $newName;
        }
        return false;
    }
}
