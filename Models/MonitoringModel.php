<?php
// Models/MonitoringModel.php

require_once __DIR__ . '/../config/database.php';

class MonitoringModel {
    private $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Tentukan status otomatis berdasarkan jumlah kendaraan
    public static function tentukanStatus($jumlah) {
        $jumlah = (int)$jumlah;
        if ($jumlah <= 20) return 'Lancar';
        if ($jumlah <= 50) return 'Padat';
        return 'Macet';
    }

    public function getAll() {
        $result = $this->db->query("SELECT m.*, u.nama as nama_user FROM monitoring m JOIN users u ON m.user_id = u.id ORDER BY m.waktu_monitoring DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByUser($user_id) {
        $stmt = $this->db->prepare("SELECT m.*, u.nama as nama_user FROM monitoring m JOIN users u ON m.user_id = u.id WHERE m.user_id = ? ORDER BY m.waktu_monitoring DESC");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM monitoring WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getByIdAndUser($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM monitoring WHERE id = ? AND user_id = ? LIMIT 1");
        $stmt->bind_param("ii", $id, $user_id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $status = self::tentukanStatus($data['jumlah_kendaraan']);
        $stmt   = $this->db->prepare("INSERT INTO monitoring (user_id, lokasi_cctv, waktu_monitoring, jumlah_kendaraan, status_kemacetan, deskripsi, foto_bukti) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $uid  = (int)$data['user_id'];
        $lok  = $data['lokasi_cctv'];
        $wkt  = $data['waktu_monitoring'];
        $jml  = (int)$data['jumlah_kendaraan'];
        $sts  = $status;
        $dsk  = $data['deskripsi'];
        $foto = $data['foto_bukti'];
        $stmt->bind_param("ississs", $uid, $lok, $wkt, $jml, $sts, $dsk, $foto);
        $res  = $stmt->execute();
        return $res ? $this->db->insert_id : false;
    }

    public function update($id, $data) {
        $status = self::tentukanStatus($data['jumlah_kendaraan']);
        $stmt   = $this->db->prepare("UPDATE monitoring SET lokasi_cctv=?, waktu_monitoring=?, jumlah_kendaraan=?, status_kemacetan=?, deskripsi=?, foto_bukti=? WHERE id=? AND user_id=?");
        $lok    = $data['lokasi_cctv'];
        $wkt    = $data['waktu_monitoring'];
        $jml    = (int)$data['jumlah_kendaraan'];
        $dsk    = $data['deskripsi'];
        $foto   = $data['foto_bukti'];
        $idInt  = (int)$id;
        $uid    = (int)$data['user_id'];
        $stmt->bind_param("ssisssii", $lok, $wkt, $jml, $status, $dsk, $foto, $idInt, $uid);
        return $stmt->execute();
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM monitoring WHERE id=? AND user_id=?");
        $stmt->bind_param("ii", $id, $user_id);
        return $stmt->execute();
    }

    public function countByUser($user_id) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM monitoring WHERE user_id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['total'];
    }

    public function countByStatus($user_id, $status) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM monitoring WHERE user_id=? AND status_kemacetan=?");
        $stmt->bind_param("is", $user_id, $status);
        $stmt->execute();
        return (int)$stmt->get_result()->fetch_assoc()['total'];
    }

    public function getLatestByUser($user_id, $limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM monitoring WHERE user_id=? ORDER BY waktu_monitoring DESC LIMIT ?");
        $stmt->bind_param("ii", $user_id, $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // API methods
    public function getAllForApi() {
        $result = $this->db->query("SELECT m.*, u.nama as nama_user FROM monitoring m JOIN users u ON m.user_id = u.id ORDER BY m.waktu_monitoring DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getByIdForApi($id) {
        $stmt = $this->db->prepare("SELECT m.*, u.nama as nama_user FROM monitoring m JOIN users u ON m.user_id = u.id WHERE m.id=? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createApi($data) {
        $status = self::tentukanStatus($data['jumlah_kendaraan']);
        $stmt   = $this->db->prepare("INSERT INTO monitoring (user_id, lokasi_cctv, waktu_monitoring, jumlah_kendaraan, status_kemacetan, deskripsi, foto_bukti) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $uid  = (int)$data['user_id'];
        $lok  = $data['lokasi_cctv'];
        $wkt  = $data['waktu_monitoring'];
        $jml  = (int)$data['jumlah_kendaraan'];
        $dsk  = $data['deskripsi'] ?? '';
        $foto = $data['foto_bukti'] ?? null;
        $stmt->bind_param("ississs", $uid, $lok, $wkt, $jml, $status, $dsk, $foto);
        $res  = $stmt->execute();
        return $res ? $this->db->insert_id : false;
    }

    public function updateApi($id, $data) {
        $status = self::tentukanStatus($data['jumlah_kendaraan']);
        $stmt   = $this->db->prepare("UPDATE monitoring SET lokasi_cctv=?, waktu_monitoring=?, jumlah_kendaraan=?, status_kemacetan=?, deskripsi=?, foto_bukti=? WHERE id=?");
        $lok    = $data['lokasi_cctv'];
        $wkt    = $data['waktu_monitoring'];
        $jml    = (int)$data['jumlah_kendaraan'];
        $dsk    = $data['deskripsi'] ?? '';
        $foto   = $data['foto_bukti'] ?? null;
        $idInt  = (int)$id;
        $stmt->bind_param("ssisssi", $lok, $wkt, $jml, $status, $dsk, $foto, $idInt);
        return $stmt->execute();
    }

    public function deleteApi($id) {
        $stmt = $this->db->prepare("DELETE FROM monitoring WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
