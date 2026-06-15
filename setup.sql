-- ============================================
-- MENFES APP - Setup Database
-- Jalankan file ini di phpMyAdmin atau MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS menfes_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE menfes_db;

CREATE TABLE IF NOT EXISTS menfes (
    id         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    nickname   VARCHAR(50)     NULL DEFAULT NULL,
    message    TEXT            NOT NULL,
    created_at TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_visible TINYINT(1)      NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    INDEX idx_created_at (created_at DESC),
    INDEX idx_visible (is_visible)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample data biar langsung ada isi
INSERT INTO menfes (nickname, message) VALUES
('Anonim Kesepian', 'Gue suka sama seseorang di kelas sebelah, tapi gue terlalu takut buat ngomong. Semoga dia bisa baca ini 😭'),
('Si Pemalu', 'Sebenarnya gue udah resign mental dari sekolah ini sejak bulan lalu, tapi masih harus dateng tiap hari.'),
(NULL, 'Nilai ujian gue jelek banget tapi gue bilang ke orang tua nilai gue bagus. Udah setahun lebih bohong. Maafin gue...'),
('Kawan Lama', 'Kangen banget sama temen SD gue yang sekarang beda sekolah. Kalau kamu baca ini, gue mau kita ketemu lagi!'),
(NULL, 'Gue punya hobi rahasia yaitu nulis puisi, tapi gue malu banget kalau sampai ada yang tau.'),
('Introvert Akut', 'Tiap hari pura-pura baik-baik aja padahal di dalam lagi chaos banget. Capek acting terus.'),
('Pemimpi Malam', 'Impian gue jadi musisi, tapi keluarga minta jadi dokter. Sampai sekarang masih bingung harus pilih yang mana.'),
(NULL, 'Ada seseorang yang selalu bikin hari gue lebih cerah tanpa dia tau. Terima kasih ya, walau kamu gak tau siapa kamu.');
