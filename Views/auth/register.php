<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SmartTraffic Cam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>Assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="auth-wrapper">
    <div class="auth-card" style="max-width:460px">
        <div class="auth-logo">
            <div class="logo-icon"><i class="bi bi-camera-video-fill"></i></div>
            <h4 class="fw-bold text-primary mb-1">Daftar Akun Operator</h4>
            <p class="text-muted small">SmartTraffic Cam - Smart City</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show flash-alert auto-dismiss">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= BASE_URL ?>?url=auth/register" novalidate>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="nama" class="form-control" placeholder="Nama Operator"
                           value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="email@contoh.com"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Password <span class="text-muted fw-normal">(min. 6 karakter)</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" id="password" placeholder="••••••" required minlength="6">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePass('password')">
                        <i class="bi bi-eye" id="eye-password"></i>
                    </button>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="konfirmasi_password" class="form-control" id="konfirmasi_password" placeholder="••••••" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePass('konfirmasi_password')">
                        <i class="bi bi-eye" id="eye-konfirmasi_password"></i>
                    </button>
                </div>
            </div>
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                    <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                </button>
            </div>
            <div class="text-center text-muted small">
                Sudah punya akun? <a href="<?= BASE_URL ?>?url=auth/login" class="text-primary fw-semibold">Login di sini</a>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>Assets/js/main.js"></script>
<script>
function togglePass(id) {
    const input = document.getElementById(id);
    const icon  = document.getElementById('eye-' + id);
    if (input.type === 'password') { input.type = 'text'; icon.className = 'bi bi-eye-slash'; }
    else { input.type = 'password'; icon.className = 'bi bi-eye'; }
}
</script>
</body>
</html>
