-- ============================================================
-- Time Management System - Database Schema
-- Compatible: MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS tms_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tms_db;

-- -------------------------------------------------------
-- Table: users
-- -------------------------------------------------------
CREATE TABLE users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    phone       VARCHAR(20) DEFAULT NULL,
    password    VARCHAR(255) NOT NULL,
    university  VARCHAR(150) DEFAULT NULL,
    major       VARCHAR(100) DEFAULT NULL,
    company     VARCHAR(150) DEFAULT NULL,
    job_title   VARCHAR(100) DEFAULT NULL,
    avatar      VARCHAR(255) DEFAULT NULL,
    timezone    VARCHAR(50) DEFAULT 'Asia/Jakarta',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: categories
-- -------------------------------------------------------
CREATE TABLE categories (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name    ENUM('kuliah','kerja','pribadi') NOT NULL,
    label   VARCHAR(50) NOT NULL,
    color   VARCHAR(7) NOT NULL DEFAULT '#6366f1',
    icon    VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO categories (name, label, color, icon) VALUES
('kuliah',  'Kuliah',  '#3b82f6', 'graduation-cap'),
('kerja',   'Kerja',   '#10b981', 'briefcase'),
('pribadi', 'Pribadi', '#f59e0b', 'user');

-- -------------------------------------------------------
-- Table: schedules
-- -------------------------------------------------------
CREATE TABLE schedules (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title       VARCHAR(150) NOT NULL,
    date        DATE NOT NULL,
    start_time  TIME NOT NULL,
    end_time    TIME NOT NULL,
    location    VARCHAR(200) DEFAULT NULL,
    notes       TEXT DEFAULT NULL,
    is_recurring TINYINT(1) DEFAULT 0,
    recur_days  VARCHAR(20) DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_user_date (user_id, date)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: tasks
-- -------------------------------------------------------
CREATE TABLE tasks (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    title       VARCHAR(200) NOT NULL,
    description TEXT DEFAULT NULL,
    deadline    DATETIME DEFAULT NULL,
    priority    ENUM('low','medium','high') DEFAULT 'medium',
    status      ENUM('pending','in_progress','done') DEFAULT 'pending',
    sort_order  INT DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_user_status (user_id, status),
    INDEX idx_deadline (deadline)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Table: time_logs
-- -------------------------------------------------------
CREATE TABLE time_logs (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    activity    VARCHAR(200) NOT NULL,
    started_at  DATETIME NOT NULL,
    ended_at    DATETIME DEFAULT NULL,
    duration    INT UNSIGNED DEFAULT NULL COMMENT 'Duration in seconds',
    notes       TEXT DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id),
    INDEX idx_user_date (user_id, started_at)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- Dummy Data
-- -------------------------------------------------------

-- Password: password123 (bcrypt)
INSERT INTO users (full_name, email, phone, password, university, major, company, job_title) VALUES
('Reza Firmansyah', 'reza@demo.com', '08123456789',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'Universitas Indonesia', 'Teknik Informatika', 'PT Teknologi Nusantara', 'Junior Developer');

-- Sample schedules (adjust dates as needed)
INSERT INTO schedules (user_id, category_id, title, date, start_time, end_time, location, notes) VALUES
(1, 1, 'Pemrograman Web', CURDATE(), '07:00:00', '09:30:00', 'Gedung A Lt.3 - R.301', 'Bawa laptop'),
(1, 2, 'Daily Standup', CURDATE(), '10:00:00', '10:30:00', 'Google Meet', 'https://meet.google.com/xxx'),
(1, 1, 'Basis Data Lanjut', CURDATE(), '13:00:00', '15:30:00', 'Gedung B Lt.2 - R.201', NULL),
(1, 2, 'Sprint Review', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00', '16:00:00', 'Zoom', NULL),
(1, 3, 'Olahraga Pagi', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '05:30:00', '06:30:00', 'GOR Terdekat', NULL);

-- Sample tasks
INSERT INTO tasks (user_id, category_id, title, description, deadline, priority, status) VALUES
(1, 1, 'Kerjakan UTS Pemrograman Web', 'Buat aplikasi CRUD sederhana dengan PHP', DATE_ADD(NOW(), INTERVAL 3 DAY), 'high', 'in_progress'),
(1, 2, 'Dokumentasi API Module User', 'Tulis dokumentasi Swagger untuk endpoint /users', DATE_ADD(NOW(), INTERVAL 1 DAY), 'high', 'pending'),
(1, 1, 'Review Materi Basis Data', 'Pelajari normalisasi 3NF dan BCNF', DATE_ADD(NOW(), INTERVAL 5 DAY), 'medium', 'pending'),
(1, 2, 'Fix Bug Login Mobile', 'Token refresh tidak bekerja di iOS Safari', NOW(), 'high', 'in_progress'),
(1, 3, 'Bayar UKT Semester 5', NULL, DATE_ADD(NOW(), INTERVAL 7 DAY), 'high', 'pending'),
(1, 1, 'Buat Laporan PKL', 'Laporan kegiatan bulan ini', DATE_ADD(NOW(), INTERVAL 10 DAY), 'medium', 'pending'),
(1, 3, 'Beli Buku Algoritma', 'Thomas H. Cormen - Introduction to Algorithms', DATE_ADD(NOW(), INTERVAL 14 DAY), 'low', 'done');

-- Sample time logs
INSERT INTO time_logs (user_id, category_id, activity, started_at, ended_at, duration) VALUES
(1, 1, 'Belajar Pemrograman Web', DATE_SUB(NOW(), INTERVAL 3 HOUR), DATE_SUB(NOW(), INTERVAL 1 HOUR), 7200),
(1, 2, 'Coding - Fix Bug Login', DATE_SUB(NOW(), INTERVAL 28 HOUR), DATE_SUB(NOW(), INTERVAL 25 HOUR), 10800),
(1, 1, 'Review Materi Basis Data', DATE_SUB(NOW(), INTERVAL 52 HOUR), DATE_SUB(NOW(), INTERVAL 50 HOUR), 7200),
(1, 2, 'Sprint Planning', DATE_SUB(NOW(), INTERVAL 52 HOUR), DATE_SUB(NOW(), INTERVAL 51 HOUR), 3600),
(1, 3, 'Olahraga', DATE_SUB(NOW(), INTERVAL 76 HOUR), DATE_SUB(NOW(), INTERVAL 75 HOUR), 3600);

-- -------------------------------------------------------
-- Table: notes (Fitur Catatan)
-- -------------------------------------------------------
CREATE TABLE IF NOT EXISTS notes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    task_id     INT UNSIGNED DEFAULT NULL COMMENT 'Opsional relasi ke task',
    title       VARCHAR(200) NOT NULL,
    content     TEXT DEFAULT NULL,
    color       VARCHAR(7) DEFAULT '#6c8cff',
    is_pinned   TINYINT(1) DEFAULT 0,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE SET NULL,
    INDEX idx_user (user_id)
) ENGINE=InnoDB;

-- Sample notes
INSERT INTO notes (user_id, title, content, color, is_pinned) VALUES
(1, 'Rumus Normalisasi Database', '1NF: Kolom atomic\n2NF: Tidak ada partial dependency\n3NF: Tidak ada transitive dependency\nBCNF: Setiap determinan adalah candidate key', '#60a5fa', 1),
(1, 'Tips Manajemen Waktu', '• Gunakan teknik Pomodoro: 25 menit kerja, 5 menit istirahat\n• Block time untuk kuliah di pagi hari\n• Sisihkan 1 jam/hari untuk review materi\n• Jangan lupa istirahat yang cukup', '#34d399', 0),
(1, 'Link Resource Belajar', 'PHP: https://www.php.net/docs\nMySQL: https://dev.mysql.com/doc\nGit: https://git-scm.com/book', '#fbbf24', 0);
