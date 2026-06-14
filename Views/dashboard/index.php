<?php
$pageTitle = 'Dashboard';
require __DIR__ . '/../layouts/header.php';

// Flash message
if (isset($_SESSION['flash_success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show flash-alert auto-dismiss mb-4"><i class="bi bi-check-circle me-2"></i>' . htmlspecialchars($_SESSION['flash_success']) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['flash_success']);
}

function statusBadge($s) {
    $map = ['Lancar' => 'badge-lancar', 'Padat' => 'badge-padat', 'Macet' => 'badge-macet'];
    $icon = ['Lancar' => 'bi-check-circle-fill', 'Padat' => 'bi-exclamation-circle-fill', 'Macet' => 'bi-x-circle-fill'];
    $cls  = $map[$s] ?? 'bg-secondary text-white';
    $ico  = $icon[$s] ?? 'bi-circle';
    return "<span class='badge $cls px-3 py-2 rounded-pill'><i class='bi $ico me-1'></i>$s</span>";
}
?>

<!-- Page Header -->
<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4><i class="bi bi-speedometer2 me-2"></i>Dashboard Monitoring</h4>
        <p>Selamat datang, <strong><?= htmlspecialchars($_SESSION['user_nama']) ?></strong>! Berikut ringkasan data monitoring Anda.</p>
    </div>
    <a href="<?= BASE_URL ?>?url=monitoring/create" class="btn btn-light fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Tambah Monitoring
    </a>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-total d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?= $total ?></div>
                <div class="stat-label">Total Monitoring</div>
            </div>
            <div class="stat-icon"><i class="bi bi-collection-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-lancar d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?= $lancar ?></div>
                <div class="stat-label">Status Lancar</div>
            </div>
            <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-padat d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?= $padat ?></div>
                <div class="stat-label">Status Padat</div>
            </div>
            <div class="stat-icon"><i class="bi bi-exclamation-circle-fill"></i></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card stat-macet d-flex justify-content-between align-items-center">
            <div>
                <div class="stat-number"><?= $macet ?></div>
                <div class="stat-label">Status Macet</div>
            </div>
            <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
        </div>
    </div>
</div>

<!-- Data Terbaru -->
<div class="card main-card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Data Monitoring Terbaru</h6>
        <a href="<?= BASE_URL ?>?url=monitoring/index" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($terbaru)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1"></i>
                <p class="mt-2">Belum ada data monitoring. <a href="<?= BASE_URL ?>?url=monitoring/create">Tambahkan sekarang</a></p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Lokasi CCTV</th>
                        <th>Waktu</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                        <th class="pe-4">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($terbaru as $row): ?>
                    <tr>
                        <td class="ps-4 fw-semibold"><i class="bi bi-geo-alt text-primary me-1"></i><?= htmlspecialchars($row['lokasi_cctv']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_monitoring'])) ?></td>
                        <td><span class="badge bg-light text-dark border"><?= $row['jumlah_kendaraan'] ?> kendaraan</span></td>
                        <td><?= statusBadge($row['status_kemacetan']) ?></td>
                        <td class="pe-4 text-muted small"><?= htmlspecialchars(substr($row['deskripsi'], 0, 60)) ?><?= strlen($row['deskripsi']) > 60 ? '...' : '' ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
