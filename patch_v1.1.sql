-- ============================================================
-- TimeSync — Patch v1.1 Migration
-- Jalankan ini jika sudah install versi sebelumnya
-- ============================================================

USE tms_db;

-- Tambah tabel notes (jika belum ada)
CREATE TABLE IF NOT EXISTS notes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    task_id     INT UNSIGNED DEFAULT NULL,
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

-- Contoh data notes untuk user demo
INSERT IGNORE INTO notes (user_id, title, content, color, is_pinned)
SELECT id, 'Rumus Normalisasi Database',
    '1NF: Kolom atomic\n2NF: Tidak ada partial dependency\n3NF: Tidak ada transitive dependency',
    '#60a5fa', 1
FROM users WHERE email = 'reza@demo.com' LIMIT 1;

INSERT IGNORE INTO notes (user_id, title, content, color, is_pinned)
SELECT id, 'Tips Pomodoro',
    '25 menit fokus kerja, 5 menit istirahat. Setiap 4 sesi → istirahat panjang 15-30 menit.',
    '#34d399', 0
FROM users WHERE email = 'reza@demo.com' LIMIT 1;
