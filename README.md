# SmartTraffic Cam - Sistem Monitoring Kemacetan CCTV

## Cara Instalasi

### 1. Copy Project
Letakkan folder `smarttraffic_cam` di dalam folder `htdocs` XAMPP:
```
C:\xampp\htdocs\smarttraffic_cam\
```

### 2. Import Database
1. Buka phpMyAdmin: http://localhost/phpmyadmin
2. Klik **Import** → pilih file `smarttraffic_cam.sql`
3. Klik **Go**

### 3. Konfigurasi Database
Edit file `config/database.php` jika diperlukan:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // isi password MySQL jika ada
define('DB_NAME', 'smarttraffic_cam');
```

### 4. Aktifkan mod_rewrite
Pastikan Apache mod_rewrite aktif di XAMPP.

### 5. Akses Aplikasi
Buka browser: **http://localhost/smarttraffic_cam**

## Akun Default (dari data dummy)
| Email | Password |
|-------|----------|
| admin@smarttraffic.com | password |
| budi@smarttraffic.com | password |

> Password "password" menggunakan hash bcrypt dari Laravel default.
> Silakan daftar akun baru atau ganti hash di database.

## Struktur Project
```
smarttraffic_cam/
├── config/
│   └── database.php         # Konfigurasi database & konstanta
├── Controllers/
│   ├── AuthController.php   # Login, Register, Logout
│   ├── DashboardController.php
│   └── MonitoringController.php
├── Models/
│   ├── UserModel.php
│   └── MonitoringModel.php
├── Views/
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   ├── monitoring/
│   │   ├── index.php
│   │   ├── create.php
│   │   └── edit.php
│   └── layouts/
│       ├── header.php
│       └── footer.php
├── api/
│   ├── monitoring.php       # RESTful API
│   └── .htaccess
├── Assets/
│   ├── css/style.css
│   └── js/main.js
├── Uploads/                 # Folder penyimpanan foto bukti
├── .htaccess
├── index.php                # Router utama
└── smarttraffic_cam.sql     # File SQL database
```

## RESTful API

Base URL: `http://localhost/smarttraffic_cam/api`

| Method | Endpoint | Keterangan |
|--------|----------|------------|
| GET | /monitoring | Ambil semua data |
| GET | /monitoring/{id} | Ambil data by ID |
| POST | /monitoring | Tambah data baru |
| PUT | /monitoring/{id} | Update data |
| DELETE | /monitoring/{id} | Hapus data |

### Contoh POST body (JSON):
```json
{
  "user_id": 1,
  "lokasi_cctv": "Simpang Lima",
  "waktu_monitoring": "2025-06-14 10:00:00",
  "jumlah_kendaraan": 35,
  "deskripsi": "Kondisi padat saat jam kerja",
  "foto_bukti": null
}
```

## Logika Status Kemacetan (Otomatis)
- **0 – 20 kendaraan** → Lancar
- **21 – 50 kendaraan** → Padat  
- **> 50 kendaraan** → Macet
