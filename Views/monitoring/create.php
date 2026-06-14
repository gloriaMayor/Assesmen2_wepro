<?php
$pageTitle = 'Tambah Monitoring';
require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <h4><i class="bi bi-plus-circle me-2"></i>Tambah Data Monitoring CCTV</h4>
    <p>Isi formulir berikut untuk mencatat hasil pemantauan CCTV.</p>
</div>

<div class="row justify-content-center">
<div class="col-lg-8">

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show flash-alert auto-dismiss">
        <i class="bi bi-exclamation-triangle me-2"></i>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card main-card">
    <div class="card-body p-4">
        <form method="POST" action="<?= BASE_URL ?>?url=monitoring/create" enctype="multipart/form-data" novalidate>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Lokasi CCTV <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_cctv" class="form-control" 
                           placeholder="cth: Simpang Lima, Pasar Kota, Depan Terminal"
                           value="<?= htmlspecialchars($_POST['lokasi_cctv'] ?? '') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Waktu Monitoring <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="waktu_monitoring" class="form-control"
                           value="<?= htmlspecialchars($_POST['waktu_monitoring'] ?? date('Y-m-d\TH:i')) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jumlah Kendaraan <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah_kendaraan" id="jumlah_kendaraan" class="form-control"
                           min="0" placeholder="0"
                           value="<?= htmlspecialchars($_POST['jumlah_kendaraan'] ?? '') ?>" required>
                    <div class="mt-2">
                        Status otomatis: <span id="status_kemacetan_display" class="badge bg-secondary">-</span>
                        <small class="text-muted ms-1">0–20: Lancar | 21–50: Padat | &gt;50: Macet</small>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi Kondisi Lalu Lintas</label>
                    <textarea name="deskripsi" class="form-control" rows="3"
                              placeholder="Keterangan kondisi jalan saat ini..."><?= htmlspecialchars($_POST['deskripsi'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Bukti CCTV <span class="text-danger">*</span></label>
                    <input type="file" name="foto_bukti" id="foto_bukti" class="form-control" 
                           accept=".jpg,.jpeg,.png" required>
                    <small class="text-muted">Format: JPG, JPEG, PNG</small>
                    <div class="mt-2">
                        <img id="foto-preview" src="" alt="Preview" class="img-thumbnail" 
                             style="max-height:160px; display:none;">
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Simpan Data
                    </button>
                    <a href="<?= BASE_URL ?>?url=monitoring/index" class="btn btn-outline-secondary px-4">
                        <i class="bi bi-arrow-left me-1"></i>Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

</div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
