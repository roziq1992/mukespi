-- Integrasi SI Office (Surat) -> SI PASRDI (Bukti EP)
-- Aman dijalankan berulang kali pada MariaDB/MySQL XAMPP.
-- Tidak mengubah data surat maupun lampiran asli.

-- 1. Kolom metadata sumber pada upload_bukti_ep
SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `source_module` VARCHAR(30) NULL DEFAULT NULL AFTER `uploaded_at`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'source_module');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `source_label` VARCHAR(100) NULL DEFAULT NULL AFTER `source_module`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'source_label');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `source_ref_type` VARCHAR(40) NULL DEFAULT NULL AFTER `source_label`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'source_ref_type');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `source_ref_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `source_ref_type`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'source_ref_id');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `id_surat` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `source_ref_id`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'id_surat');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `no_surat` VARCHAR(100) NULL DEFAULT NULL AFTER `id_surat`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'no_surat');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `judul_surat` VARCHAR(255) NULL DEFAULT NULL AFTER `no_surat`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'judul_surat');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `nama_dokumen_asli` VARCHAR(255) NULL DEFAULT NULL AFTER `judul_surat`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'nama_dokumen_asli');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `tanggal_surat` DATE NULL DEFAULT NULL AFTER `nama_dokumen_asli`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'tanggal_surat');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD COLUMN `uploaded_by_name` VARCHAR(255) NULL DEFAULT NULL AFTER `tanggal_surat`',
    'DO 0')
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND COLUMN_NAME = 'uploaded_by_name');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 2. Index pencarian sumber + unique key anti duplikat.
--    Baris manual lama memiliki source_module/source_ref_type/source_ref_id NULL,
--    sehingga tidak terpengaruh unique key (MySQL mengizinkan banyak NULL).
SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD KEY `idx_bukti_source` (`source_module`, `source_ref_type`, `source_ref_id`)',
    'DO 0')
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND INDEX_NAME = 'idx_bukti_source');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(COUNT(*) = 0,
    'ALTER TABLE `upload_bukti_ep` ADD UNIQUE KEY `uq_bukti_source` (`source_module`, `source_ref_type`, `source_ref_id`, `id_penilaian`)',
    'DO 0')
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'upload_bukti_ep' AND INDEX_NAME = 'uq_bukti_source');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3. Tabel relasi/tracking sumber dokumen SI Office -> SI PASRDI
CREATE TABLE IF NOT EXISTS `upload_bukti_ep_source` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_upload` INT(11) NOT NULL,
  `id_penilaian` INT(11) NOT NULL,
  `id_surat` BIGINT UNSIGNED NOT NULL,
  `id_lampiran` BIGINT UNSIGNED NULL DEFAULT NULL,
  `source_ref_type` VARCHAR(40) NOT NULL,
  `source_ref_id` BIGINT UNSIGNED NOT NULL,
  `id_pokja` INT(2) NOT NULL,
  `id_standar` INT(6) NOT NULL,
  `id_ep` INT(8) NOT NULL,
  `source_module` VARCHAR(30) NOT NULL DEFAULT 'si_office',
  `source_label` VARCHAR(100) NOT NULL DEFAULT 'SI Office',
  `no_surat` VARCHAR(100) NULL DEFAULT NULL,
  `judul_surat` VARCHAR(255) NULL DEFAULT NULL,
  `nama_dokumen_asli` VARCHAR(255) NOT NULL,
  `path_dokumen_asli` VARCHAR(255) NOT NULL,
  `tanggal_surat` DATE NULL DEFAULT NULL,
  `uploaded_by_user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `uploaded_by_name` VARCHAR(255) NULL DEFAULT NULL,
  `uploaded_by_email` VARCHAR(255) NULL DEFAULT NULL,
  `created_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_source_upload` (`id_upload`),
  UNIQUE KEY `uq_source_relasi` (`source_module`, `source_ref_type`, `source_ref_id`, `id_penilaian`),
  KEY `idx_source_surat` (`id_surat`),
  KEY `idx_source_ep` (`id_ep`),
  CONSTRAINT `fk_source_upload` FOREIGN KEY (`id_upload`) REFERENCES `upload_bukti_ep` (`id_upload`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
