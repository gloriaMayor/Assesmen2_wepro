-- =============================================
-- SmartTraffic Cam - Database SQL
-- Database: smarttraffic_cam
-- =============================================

CREATE DATABASE IF NOT EXISTS smarttraffic_cam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smarttraffic_cam;

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Monitoring
CREATE TABLE IF NOT EXISTS monitoring (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    lokasi_cctv VARCHAR(150) NOT NULL,
    waktu_monitoring DATETIME NOT NULL,
    jumlah_kendaraan INT NOT NULL DEFAULT 0,
    status_kemacetan ENUM('Lancar','Padat','Macet') NOT NULL DEFAULT 'Lancar',
    deskripsi TEXT,
    foto_bukti VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data dummy users (password: admin123)
INSERT INTO users (nama, email, password) VALUES
('Admin Operator', 'admin@smarttraffic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Budi Santoso', 'budi@smarttraffic.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Data dummy monitoring
INSERT INTO monitoring (user_id, lokasi_cctv, waktu_monitoring, jumlah_kendaraan, status_kemacetan, deskripsi, foto_bukti) VALUES
(1, 'Simpang Lima', '2025-06-10 07:30:00', 15, 'Lancar', 'Arus lalu lintas lancar, tidak ada kemacetan berarti.', NULL),
(1, 'Pasar Kota', '2025-06-10 08:00:00', 45, 'Padat', 'Kepadatan tinggi akibat aktivitas pasar pagi.', NULL),
(1, 'Depan Terminal', '2025-06-10 08:30:00', 75, 'Macet', 'Kemacetan parah, banyak kendaraan menumpuk di depan terminal.', NULL),
(1, 'Depan Sekolah SMA 1', '2025-06-10 06:45:00', 30, 'Padat', 'Penumpukan kendaraan saat jam masuk sekolah.', NULL),
(1, 'Jalan Protokol Utama', '2025-06-10 09:00:00', 10, 'Lancar', 'Jalan protokol relatif lancar di atas jam 9 pagi.', NULL),
(2, 'Bundaran HI', '2025-06-10 07:00:00', 60, 'Macet', 'Kemacetan di bundaran akibat demo warga.', NULL),
(2, 'Simpang Lima', '2025-06-10 12:00:00', 25, 'Padat', 'Jam makan siang menyebabkan peningkatan kendaraan.', NULL);
