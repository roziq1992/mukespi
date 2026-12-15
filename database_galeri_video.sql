-- ============================================================================
-- GALERI VIDEO DAN FOTO - Skema Basis Data
-- Aplikasi: RSA One / CodeIgniter 3 (database `mukespi`)
--
-- Modul ini hanya menyimpan URL/link video (Google Drive, YouTube, atau
-- tautan langsung mp4/webm/ogg) dan foto (Google Drive atau URL gambar
-- langsung). Tidak ada berkas media yang diunggah ke folder uploads/ dan
-- tidak ada API key pihak ketiga.
--
-- Cara pasang:
--   mysql -u root mukespi < database_galeri_video.sql
--
-- Script aman diulang (idempotent).
-- ============================================================================

-- ----------------------------------------------------------------------------
-- 1. galeri_video - data video dan foto
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `galeri_video` (
  `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `judul`         VARCHAR(255) NOT NULL,
  `jenis`         VARCHAR(10) NOT NULL DEFAULT 'video' COMMENT 'video|foto',
  `deskripsi`     TEXT NULL,
  `url_video`     VARCHAR(1000) NOT NULL COMMENT 'URL sumber: Google Drive / YouTube / video langsung / foto langsung',
  `sumber`        VARCHAR(30) NOT NULL DEFAULT 'link' COMMENT 'youtube|google_drive|direct|link',
  `kategori`      VARCHAR(100) NULL,
  `thumbnail_url` VARCHAR(1000) NULL COMMENT 'URL gambar thumbnail (opsional, bukan upload)',
  `urutan`        INT NOT NULL DEFAULT 0 COMMENT 'Urutan tampil (kecil lebih dahulu)',
  `status`        TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=aktif, 0=nonaktif',
  `created_by`    BIGINT UNSIGNED NULL,
  `updated_by`    BIGINT UNSIGNED NULL,
  `created_at`    DATETIME NOT NULL,
  `updated_at`    DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_galeri_video_jenis` (`jenis`),
  KEY `idx_galeri_video_status` (`status`),
  KEY `idx_galeri_video_urutan` (`urutan`),
  KEY `idx_galeri_video_kategori` (`kategori`),
  KEY `idx_galeri_video_created` (`created_at`),
  KEY `idx_galeri_video_judul` (`judul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `galeri_video`
  ADD COLUMN IF NOT EXISTS `jenis` VARCHAR(10) NOT NULL DEFAULT 'video'
  COMMENT 'video|foto' AFTER `judul`;

ALTER TABLE `galeri_video`
  ADD INDEX IF NOT EXISTS `idx_galeri_video_jenis` (`jenis`);

-- ----------------------------------------------------------------------------
-- 2. Menu sidebar + hak akses
-- Catatan: tabel `menus` pada database yang berjalan tidak memakai
-- AUTO_INCREMENT, jadi id dihitung manual (MAX(id)+1).
-- ----------------------------------------------------------------------------
INSERT INTO `menus` (`id`, `nama_menu`, `url`, `icon`, `sequence`, `is_active`)
SELECT (SELECT COALESCE(MAX(m.id), 0) + 1 FROM (SELECT id FROM `menus`) m),
       'Galeri Video dan Foto', 'galeri_video', 'fas fa-photo-video', 11, 1
WHERE NOT EXISTS (SELECT 1 FROM `menus` WHERE `url` = 'galeri_video');

UPDATE `menus`
SET `nama_menu` = 'Galeri Video dan Foto', `icon` = 'fas fa-photo-video'
WHERE `url` = 'galeri_video';

-- Grants untuk seluruh role supaya semua pengguna dapat membuka katalog.
-- Tabel `user_access_menu.id` tidak AUTO_INCREMENT, jadi id dihitung per
-- pernyataan (MAX(id)+1) dan disisipkan satu role per pernyataan agar unik.
INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 1
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 2
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 3
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 4
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 5
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 6
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

INSERT INTO `user_access_menu` (`id`, `role_id`, `menu_id`)
SELECT (SELECT COALESCE(MAX(id), 0) + 1 FROM (SELECT id FROM `user_access_menu`) u),
       r.id, mm.id
FROM `roles` r
CROSS JOIN (SELECT id FROM `menus` WHERE `url` = 'galeri_video') mm
WHERE r.id = 7
  AND NOT EXISTS (SELECT 1 FROM `user_access_menu` x WHERE x.role_id = r.id AND x.menu_id = mm.id);

-- ----------------------------------------------------------------------------
-- 3. Riwayat tontonan (viewer history)
-- Tabel yang sama juga tersedia di database_galeri_video_history.sql untuk
-- pemasangan pada database yang sudah berjalan. Aman dijalankan berulang.
-- ----------------------------------------------------------------------------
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

-- ============================================================================
-- CONTOH DATA (opsional, hapus tanda komentar bila ingin mencoba)
-- ============================================================================
-- INSERT INTO `galeri_video`
--   (`judul`, `deskripsi`, `url_video`, `sumber`, `kategori`, `urutan`, `status`, `created_at`, `updated_at`)
-- VALUES
--   ('Contoh YouTube', 'Video contoh dari YouTube.',
--    'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'youtube', 'Edukasi', 1, 1, NOW(), NOW()),
--   ('Contoh Google Drive', 'Video contoh dari Google Drive.',
--    'https://drive.google.com/file/d/CONTOH_FILE_ID/view?usp=sharing', 'google_drive', 'Sosialisasi', 2, 1, NOW(), NOW()),
--   ('Contoh Video Langsung', 'Video contoh mp4 langsung.',
--    'https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4', 'direct', 'Dokumentasi', 3, 1, NOW(), NOW());
