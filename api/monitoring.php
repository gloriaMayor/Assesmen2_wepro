<?php
// api/monitoring.php - RESTful API untuk data monitoring

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../Models/MonitoringModel.php';

$model  = new MonitoringModel();
$method = $_SERVER['REQUEST_METHOD'];

// Ambil ID dari URL: /api/monitoring atau /api/monitoring/{id}
$requestUri = $_SERVER['REQUEST_URI'];
preg_match('/\/api\/monitoring\/?(\d+)?/', $requestUri, $matches);
$id = $matches[1] ?? null;

function jsonResponse($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function getRequestBody() {
    $body = file_get_contents('php://input');
    $data = json_decode($body, true);
    if ($data === null && !empty($_POST)) return $_POST;
    return $data ?? [];
}

switch ($method) {

    // GET /api/monitoring atau GET /api/monitoring/{id}
    case 'GET':
        if ($id) {
            $row = $model->getByIdForApi($id);
            if (!$row) jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
            jsonResponse(['success' => true, 'data' => $row]);
        } else {
            $rows = $model->getAllForApi();
            jsonResponse(['success' => true, 'total' => count($rows), 'data' => $rows]);
        }
        break;

    // POST /api/monitoring
    case 'POST':
        $data = getRequestBody();
        $required = ['user_id', 'lokasi_cctv', 'waktu_monitoring', 'jumlah_kendaraan'];
        foreach ($required as $r) {
            if (empty($data[$r]) && $data[$r] !== '0') {
                jsonResponse(['success' => false, 'message' => "Field '$r' wajib diisi"], 422);
            }
        }
        if ((int)$data['jumlah_kendaraan'] < 0) {
            jsonResponse(['success' => false, 'message' => 'Jumlah kendaraan tidak boleh negatif'], 422);
        }
        $data['foto_bukti'] = $data['foto_bukti'] ?? null;
        $insertId = $model->createApi($data);
        if ($insertId) {
            $created = $model->getByIdForApi($insertId);
            jsonResponse(['success' => true, 'message' => 'Data monitoring berhasil ditambahkan', 'data' => $created], 201);
        }
        jsonResponse(['success' => false, 'message' => 'Gagal menyimpan data'], 500);
        break;

    // PUT/PATCH /api/monitoring/{id}
    case 'PUT':
    case 'PATCH':
        if (!$id) jsonResponse(['success' => false, 'message' => 'ID diperlukan'], 400);
        $existing = $model->getByIdForApi($id);
        if (!$existing) jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        $data = getRequestBody();
        $required = ['lokasi_cctv', 'waktu_monitoring', 'jumlah_kendaraan'];
        foreach ($required as $r) {
            if (!isset($data[$r]) || $data[$r] === '') {
                jsonResponse(['success' => false, 'message' => "Field '$r' wajib diisi"], 422);
            }
        }
        $data['foto_bukti'] = $data['foto_bukti'] ?? $existing['foto_bukti'];
        $ok = $model->updateApi($id, $data);
        if ($ok) {
            $updated = $model->getByIdForApi($id);
            jsonResponse(['success' => true, 'message' => 'Data monitoring berhasil diperbarui', 'data' => $updated]);
        }
        jsonResponse(['success' => false, 'message' => 'Gagal memperbarui data'], 500);
        break;

    // DELETE /api/monitoring/{id}
    case 'DELETE':
        if (!$id) jsonResponse(['success' => false, 'message' => 'ID diperlukan'], 400);
        $existing = $model->getByIdForApi($id);
        if (!$existing) jsonResponse(['success' => false, 'message' => 'Data tidak ditemukan'], 404);

        // Hapus file fisik
        if ($existing['foto_bukti']) {
            $filePath = UPLOAD_PATH . $existing['foto_bukti'];
            if (file_exists($filePath)) unlink($filePath);
        }

        $ok = $model->deleteApi($id);
        if ($ok) jsonResponse(['success' => true, 'message' => 'Data monitoring berhasil dihapus']);
        jsonResponse(['success' => false, 'message' => 'Gagal menghapus data'], 500);
        break;

    default:
        jsonResponse(['success' => false, 'message' => 'Method tidak didukung'], 405);
}
