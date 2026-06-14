<?php
$pageTitle = 'Edit Monitoring';
require __DIR__ . '/../layouts/header.php';
$val = function($field) use ($record) {
    return htmlspecialchars($_POST[$field] ?? $record[$field] ?? '');
};
?>

<div class="page-header">
    <h4><i class="bi bi-pencil-square me-2"></i>Edit Data Monitoring CCTV</h4>
    <p>Perbarui informasi hasil pemantauan CCTV.</p>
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
        <form method="POST" action="<?= BASE_URL ?>?url=monitoring/edit/<?= $record['id'] ?>" enctype="multipart/form-data" novalidate>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label fw-semibold">Lokasi CCTV <span class="text-danger">*</span></label>
                    <input type="text" name="lokasi_cctv" class="form-control"
                           value="<?= $val('lokasi_cctv') ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Waktu Monitoring <span class="text-danger">*</span></label>
                    <?php
                    $wkt = $_POST['waktu_monitoring'] ?? $record['waktu_monitoring'] ?? '';
                    $wkt = date('Y-m-d\TH:i', strtotime($wkt));
                    ?>
                    <input type="datetime-local" name="waktu_monitoring" class="form-control"
                           value="<?= htmlspecialchars($wkt) ?>" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Jumlah Kendaraan <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah_kendaraan" id="jumlah_kendaraan" class="form-control"
                           min="0" value="<?= $val('jumlah_kendaraan') ?>" required>
                    <div class="mt-2">
                        Status otomatis: <span id="status_kemacetan_display" class="badge bg-secondary">-</span>
                        <small class="text-muted ms-1">0–20: Lancar | 21–50: Padat | &gt;50: Macet</small>
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?= $val('deskripsi') ?></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Foto Bukti CCTV</label>
                    <?php if ($record['foto_bukti']): ?>
                        <div class="mb-2 p-3 bg-light rounded border d-flex align-items-center gap-3">
                            <img src="<?= UPLOAD_URL . $record['foto_bukti'] ?>" alt="foto saat ini" 
                                 class="rounded" style="height:64px; width:auto; object-fit:cover;">
                            <div>
                                <div class="fw-semibold small">Foto saat ini:</div>
                                <a href="<?= UPLOAD_URL . $record['foto_bukti'] ?>" target="_blank" class="small text-primary">
                                    <i class="bi bi-eye me-1"></i><?= htmlspecialchars($record['foto_bukti']) ?>
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto_bukti" id="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti foto. Format: JPG, JPEG, PNG</small>
                    <div class="mt-2">
                        <img id="foto-preview" src="" alt="Preview" class="img-thumbnail"
                             style="max-height:160px; display:none;">
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 pt-2">
                    <button type="submit" class="btn btn-primary px-4 fw-semibold">
                        <i class="bi bi-save me-2"></i>Perbarui Data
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
