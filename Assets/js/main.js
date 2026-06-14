// Assets/js/main.js

// Auto dismiss alerts after 4 seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.auto-dismiss');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    // Preview foto sebelum upload
    const fotoInput = document.getElementById('foto_bukti');
    const preview   = document.getElementById('foto-preview');
    if (fotoInput && preview) {
        fotoInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        });
    }

    // Auto-set status kemacetan berdasarkan jumlah kendaraan
    const jmlInput    = document.getElementById('jumlah_kendaraan');
    const statusInput = document.getElementById('status_kemacetan_display');
    if (jmlInput && statusInput) {
        jmlInput.addEventListener('input', function () {
            const n = parseInt(this.value, 10);
            let status = '-';
            let cls    = 'secondary';
            if (!isNaN(n)) {
                if (n <= 20)       { status = 'Lancar'; cls = 'success'; }
                else if (n <= 50)  { status = 'Padat';  cls = 'warning'; }
                else               { status = 'Macet';  cls = 'danger'; }
            }
            statusInput.textContent  = status;
            statusInput.className    = 'badge bg-' + cls;
        });
        // trigger on load if value exists
        if (jmlInput.value) jmlInput.dispatchEvent(new Event('input'));
    }

    // Konfirmasi hapus
    document.querySelectorAll('.btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Yakin ingin menghapus data ini?\nFile bukti juga akan ikut dihapus.')) {
                e.preventDefault();
            }
        });
    });
});
