# TimeSync — Time Management System
**Untuk Mahasiswa yang Bekerja Kuliah Sambil Kerja**

---

## Tech Stack
- PHP 7.4+ Native (tanpa framework)
- MySQL 5.7+ / MariaDB 10.3+
- PDO (Prepared Statements)
- HTML5, CSS3, Vanilla JavaScript

---

## Instalasi di XAMPP / Localhost

### 1. Clone / Extract Project
```
C:\xampp\htdocs\tms\
```
Pastikan struktur folder ada di dalam `htdocs/tms/`

### 2. Setup Database

Buka **phpMyAdmin** → `http://localhost/phpmyadmin`

Buat database baru (opsional, SQL sudah include `CREATE DATABASE`):
```sql
-- Sudah include di database.sql
```

Import file SQL:
1. Klik **Import** di phpMyAdmin
2. Pilih file `database.sql`
3. Klik **Go / Execute**

### 3. Konfigurasi Database

Edit file `config/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'tms_db');
define('DB_USER', 'root');        // sesuaikan username MySQL kamu
define('DB_PASS', '');            // sesuaikan password MySQL kamu
define('APP_URL', 'http://localhost/tms');
```

### 4. Jalankan Aplikasi

Buka browser → `http://localhost/tms`

---

## Akun Demo

| Field    | Value              |
|----------|--------------------|
| Email    | reza@demo.com      |
| Password | password           |

> Password di database menggunakan hash bcrypt. Ganti `password` dengan password yang lebih kuat di production.

---

## Struktur Folder

```
tms/
├── auth/
│   ├── Auth.php            # Session management
│   └── helpers.php         # Global helper functions
├── config/
│   ├── config.php          # App & DB configuration
│   └── database.php        # PDO Singleton
├── controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   ├── ScheduleController.php
│   ├── TaskController.php
│   ├── TrackerController.php
│   ├── CalendarController.php
│   ├── ReportController.php
│   └── ProfileController.php
├── models/
│   ├── BaseModel.php
│   ├── UserModel.php
│   ├── ScheduleModel.php
│   ├── TaskModel.php
│   └── TimeLogModel.php
├── views/
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── dashboard/index.php
│   ├── schedule/index.php
│   ├── tasks/index.php
│   ├── tracker/index.php
│   ├── calendar/index.php
│   ├── reports/index.php
│   ├── profile/index.php
│   └── partials/
│       ├── header.php
│       └── footer.php
├── assets/
│   ├── css/app.css
│   └── js/
│       ├── app.js
│       ├── dashboard.js
│       ├── schedule.js
│       ├── tasks.js
│       ├── tracker.js
│       ├── calendar.js
│       └── reports.js
├── bootstrap.php           # Autoloader + session init
├── index.php               # Front controller / router
├── .htaccess               # Security & routing rules
└── database.sql            # Database schema + dummy data
```

---

## Fitur Lengkap

| Fitur               | Keterangan                                              |
|---------------------|---------------------------------------------------------|
| Authentication      | Login (email/HP), Register, Logout, bcrypt hash         |
| Dashboard           | Ringkasan jadwal, tasks, timer aktif, produktivitas     |
| Manajemen Jadwal    | CRUD jadwal, validasi overlap waktu, filter per tanggal |
| Task Management     | CRUD task, prioritas, status, filter multi-column       |
| Time Tracker        | Start/Stop timer, log aktivitas, rekap harian           |
| Kalender            | Tampilan bulanan, klik tanggal lihat detail jadwal      |
| Laporan             | Chart mingguan (bar), distribusi waktu (donut), stats   |
| Profil              | Edit data diri, ganti password                          |

---

## Keamanan

- PDO Prepared Statements (SQL Injection proof)
- CSRF Token pada semua form POST
- Password hashing dengan bcrypt (cost 12)
- Session `httponly` & `SameStrict`
- Sanitasi output dengan `htmlspecialchars`
- Akses langsung ke folder controller/model/config diblokir via `.htaccess`

---

## Troubleshooting

**Blank page / error 500:**
- Aktifkan error reporting sementara: tambah `ini_set('display_errors', 1);` di `index.php`
- Pastikan PHP 7.4+ aktif di XAMPP
- Cek file `config/config.php` sudah sesuai

**Database error:**
- Pastikan MySQL service berjalan di XAMPP Control Panel
- Cek nama database, username, password di `config/config.php`
- Jalankan ulang `database.sql`

**CSS/JS tidak muncul:**
- Pastikan `APP_URL` di `config/config.php` sudah benar
- Contoh: `http://localhost/tms` (tanpa trailing slash)

**Session tidak bekerja:**
- Pastikan folder `sessions` writable (XAMPP biasanya sudah otomatis)
- Cek `session.save_path` di `php.ini`

---

## Pengembangan Lanjutan (Roadmap)

- [ ] Export laporan ke PDF
- [ ] Notifikasi push (Service Worker)
- [ ] Mode recurring schedule (jadwal berulang)
- [ ] Integrasi Google Calendar
- [ ] Dark/light theme toggle
- [ ] Mobile app wrapper (Capacitor)
- [ ] REST API untuk mobile client
