-- =====================================================================
-- AKSES USER PER POKJA — MODUL PENILAIAN EP (SIPARDI)
-- ---------------------------------------------------------------------
-- Fungsi:
--   Admin menentukan user mana saja yang boleh menilai EP di tiap Pokja.
--   - is_penilai = 1  -> boleh menilai skor, upload bukti, hapus bukti, DAN download dokumen
--   - is_penilai = 0  -> hanya boleh LIHAT dokumen di browser (tidak bisa download,
--                        tidak bisa menilai skor, tidak bisa upload/hapus bukti)
--   User yang tidak ada di tabel ini: tetap bisa membuka halaman penilaian_ep
--   dan melihat dokumen, tapi read-only (menyesuaikan permintaan).
--
-- Admin (role_id = 1) tidak dibatasi tabel ini.
-- Surveior (role_id = 3) dapat melihat semua dokumen, tetapi penilaian
-- hanya aktif pada Pokja yang ditugaskan dan diizinkan pengaturan global.
--
-- CARA PAKAI:
--   1. Import file ini ke database mukespi.
--   2. Buka menu SIPARDI > "Akses Pokja Penilaian" (khusus admin).
--   3. Pilih user, centang pokja + tandai mana yang jadi Penilai.
-- =====================================================================

CREATE TABLE IF NOT EXISTS `user_pokja_ep` (
  `id`         bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_user`    bigint(20) unsigned NOT NULL,
  `id_pokja`   int(2) NOT NULL,
  `is_penilai` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_pokja` (`id_user`, `id_pokja`),
  KEY `idx_id_pokja` (`id_pokja`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Pengaturan global Penilaian EP: hak Surveior memberi skor dan tampilan Summary.
CREATE TABLE IF NOT EXISTS `settings` (
  `nama` VARCHAR(100) NOT NULL,
  `nilai` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`nama`, `nilai`) VALUES
  ('penilaian_ep_surveior_can_score', '1'),
  ('penilaian_ep_summary_visible', '1')
ON DUPLICATE KEY UPDATE `nama` = VALUES(`nama`);

-- ---------------------------------------------------------------------
-- Jadwal edit master Standar & EP per Pokja.
-- Admin mengatur periode; user yang sudah ditugaskan ke Pokja dapat
-- mengubah Standar/EP hanya selama starts_at sampai ends_at.
-- starts_at dan ends_at NULL berarti akses edit ditutup.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `penilaian_ep_master_edit_window` (
  `id_pokja`   int(2) NOT NULL,
  `starts_at`  datetime DEFAULT NULL,
  `ends_at`    datetime DEFAULT NULL,
  `updated_by` bigint(20) unsigned NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id_pokja`),
  KEY `idx_edit_window` (`starts_at`, `ends_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ---------------------------------------------------------------------
-- Menu: Akses Pokja Penilaian (hanya admin yang boleh kelola)
-- CATATAN: tabel menus tidak AUTO_INCREMENT, jadi id diisi manual = max+1
-- ---------------------------------------------------------------------
INSERT INTO `menus` (`id`, `nama_menu`, `url`, `icon`, `sequence`, `is_active`)
SELECT
  (SELECT COALESCE(MAX(`id`), 0) + 1 FROM `menus`),
  'Akses Pokja Penilaian',
  'user_pokja_ep',
  'fas fa-user-shield',
  (SELECT COALESCE(MAX(`sequence`), 0) + 1 FROM `menus`),
  1
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `menus` WHERE `url` = 'user_pokja_ep'
);

-- Beri akses ke role admin (role_id = 1) supaya tidak perlu cek manual
INSERT INTO `user_access_menu` (`role_id`, `menu_id`)
SELECT 1, m.`id`
FROM `menus` m
WHERE m.`url` = 'user_pokja_ep'
  AND NOT EXISTS (
    SELECT 1 FROM `user_access_menu` uam WHERE uam.`role_id` = 1 AND uam.`menu_id` = m.`id`
  );

-- ---------------------------------------------------------------------
-- Cache saran "Ket. Dokumen / Data Dukung" per EP.
-- Diisi otomatis oleh Penilaian_ep::data_dukung(). Tanpa foreign key agar
-- cache tidak ikut terhapus saat master EP diubah/dinonaktifkan.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ep_data_dukung` (
  `id_ep`      int(8) NOT NULL,
  `hash_ep`    char(40) NOT NULL,
  `konten`     longtext NOT NULL,
  `sumber`     varchar(20) NOT NULL DEFAULT 'gemini',
  `model`      varchar(80) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id_ep`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
