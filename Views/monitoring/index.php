<?php
$pageTitle = 'Data Monitoring';
require __DIR__ . '/../layouts/header.php';

function statusBadge($s) {
    $map  = ['Lancar' => 'badge-lancar', 'Padat' => 'badge-padat', 'Macet' => 'badge-macet'];
    $icon = ['Lancar' => 'bi-check-circle-fill', 'Padat' => 'bi-exclamation-circle-fill', 'Macet' => 'bi-x-circle-fill'];
    $cls  = $map[$s] ?? 'bg-secondary text-white';
    $ico  = $icon[$s] ?? 'bi-circle';
    return "<span class='badge $cls px-3 py-2 rounded-pill'><i class='bi $ico me-1'></i>$s</span>";
}

if (isset($_SESSION['flash_success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show flash-alert auto-dismiss mb-4"><i class="bi bi-check-circle me-2"></i>' . htmlspecialchars($_SESSION['flash_success']) . '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    unset($_SESSION['flash_success']);
}
?>

<div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h4><i class="bi bi-clipboard-data me-2"></i>Data Monitoring Kemacetan</h4>
        <p>Daftar seluruh data monitoring CCTV yang Anda input.</p>
    </div>
    <a href="<?= BASE_URL ?>?url=monitoring/create" class="btn btn-light fw-semibold">
        <i class="bi bi-plus-circle me-1"></i>Tambah Monitoring
    </a>
</div>

<div class="card main-card">
    <div class="card-body p-0">
        <?php if (empty($list)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                Belum ada data monitoring. <a href="<?= BASE_URL ?>?url=monitoring/create">Tambahkan sekarang</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="tblMonitoring">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Lokasi CCTV</th>
                        <th>Waktu Monitoring</th>
                        <th>Kendaraan</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th>Bukti Foto</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($list as $i => $row): ?>
                    <tr>
                        <td class="ps-4 text-muted"><?= $i + 1 ?></td>
                        <td><strong><i class="bi bi-geo-alt text-primary me-1"></i><?= htmlspecialchars($row['lokasi_cctv']) ?></strong></td>
                        <td><?= date('d/m/Y H:i', strtotime($row['waktu_monitoring'])) ?></td>
                        <td><span class="badge bg-light text-dark border"><i class="bi bi-truck me-1"></i><?= $row['jumlah_kendaraan'] ?></span></td>
                        <td><?= statusBadge($row['status_kemacetan']) ?></td>
                        <td class="text-muted small" style="max-width:200px"><?= htmlspecialchars(substr($row['deskripsi'], 0, 80)) ?><?= strlen($row['deskripsi']) > 80 ? '...' : '' ?></td>
                        <td>
                            <?php if ($row['foto_bukti']): ?>
                                <a href="<?= UPLOAD_URL . $row['foto_bukti'] ?>" target="_blank" title="Lihat foto bukti">
                                    <img src="<?= UPLOAD_URL . $row['foto_bukti'] ?>" class="foto-thumb" alt="bukti">
                                </a>
                            <?php else: ?>
                                <span class="text-muted small"><i class="bi bi-image text-muted"></i> -</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center pe-4">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="<?= BASE_URL ?>?url=monitoring/edit/<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="<?= BASE_URL ?>?url=monitoring/delete/<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger btn-hapus" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
