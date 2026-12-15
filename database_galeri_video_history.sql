-- ============================================================================
-- GALERI VIDEO DAN FOTO - Riwayat Galeri & Daftar Penonton
-- Aplikasi: RSA One / CodeIgniter 3
--
-- Tabel ini menyimpan riwayat video/foto per pengguna. Satu baris per
-- pengguna-media; membuka ulang memperbarui watched_at dan (setelah jeda
-- 30 menit) menambah watch_count.
--
-- viewer_name menyimpan nama penonton dari session saat membuka media,
-- sehingga halaman "Dilihat oleh" dapat menampilkan nama tanpa join ke
-- tabel user.
--
-- Cara pasang (sesuaikan nama database dengan application/config/database.php):
--   mysql -u root mukespi_new < database_galeri_video_history.sql
--
-- Script aman diulang (idempotent).
-- ============================================================================

CREATE TABLE IF NOT EXISTS `galeri_video_history` (
  `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `owner_key`        VARCHAR(120) NOT NULL COMMENT 'Identitas penonton: u:<user_id> / p:<id_pegawai> / e:<email> / n:<nik>',
  `viewer_name`      VARCHAR(150) NULL COMMENT 'Nama penonton dari session saat menonton',
  `video_id`         BIGINT UNSIGNED NOT NULL,
  `watch_count`      INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Jumlah sesi tonton (refresh < 30 menit tidak dihitung ulang)',
  `first_watched_at` DATETIME NOT NULL,
  `watched_at`       DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gv_history_owner_video` (`owner_key`, `video_id`),
  KEY `idx_gv_history_owner_watched` (`owner_key`, `watched_at`),
  KEY `idx_gv_history_video` (`video_id`),
  KEY `idx_gv_history_video_watched` (`video_id`, `watched_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Untuk database yang tabelnya sudah terpasang sebelum kolom viewer_name ada.
ALTER TABLE `galeri_video_history`
  ADD COLUMN IF NOT EXISTS `viewer_name` VARCHAR(150) NULL
  COMMENT 'Nama penonton dari session saat menonton' AFTER `owner_key`;

-- Isi nama penonton lama dari akun users/pegawai (fallback: "Pengguna").
UPDATE `galeri_video_history` h
LEFT JOIN `users` u   ON h.owner_key COLLATE utf8mb4_unicode_ci = CONCAT('u:', u.id)
LEFT JOIN `pegawai` p ON h.owner_key COLLATE utf8mb4_unicode_ci = CONCAT('p:', p.id_pegawai)
LEFT JOIN `users` ue  ON h.owner_key COLLATE utf8mb4_unicode_ci = CONCAT('e:', LOWER(ue.email))
LEFT JOIN `pegawai` pn ON h.owner_key COLLATE utf8mb4_unicode_ci = CONCAT('n:', pn.nik)
SET h.viewer_name = COALESCE(
        NULLIF(u.name, ''),
        NULLIF(p.nama, ''),
        NULLIF(ue.name, ''),
        NULLIF(pn.nama, ''),
        'Pengguna'
    )
WHERE h.viewer_name IS NULL OR h.viewer_name = '';
