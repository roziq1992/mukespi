-- =====================================================================
-- Modul Sistem Akuntansi Rumah Sakit - Mukespi
-- Skema database (CodeIgniter 3 / MySQL / MariaDB)
-- Database aktif aplikasi: mukespi_new
-- File ini hanya MENAMBAH tabel, tidak menghapus/mengubah tabel lama.
-- Jalankan: mysql -u root mukespi_new < database_accounting.sql
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 1. Chart of Accounts (COA)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_coa` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(255) NOT NULL,
  `tipe_akun` ENUM('aset','kewajiban','ekuitas','pendapatan','beban') NOT NULL,
  `kelompok_akun` VARCHAR(100) DEFAULT NULL,
  `induk_id` BIGINT UNSIGNED DEFAULT NULL,
  `level` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `saldo_normal` ENUM('debit','kredit') NOT NULL,
  `mata_uang` VARCHAR(10) NOT NULL DEFAULT 'IDR',
  `is_kas` TINYINT(1) NOT NULL DEFAULT 0,
  `is_bank` TINYINT(1) NOT NULL DEFAULT 0,
  `is_posting` TINYINT(1) NOT NULL DEFAULT 1,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `is_kontra` TINYINT(1) NOT NULL DEFAULT 0,
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_by` BIGINT UNSIGNED DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_coa_kode` (`kode`),
  KEY `idx_coa_tipe` (`tipe_akun`),
  KEY `idx_coa_induk` (`induk_id`),
  KEY `idx_coa_aktif` (`is_active`, `deleted_at`),
  KEY `idx_coa_posting` (`is_posting`, `is_kas`, `is_bank`),
  CONSTRAINT `fk_coa_induk` FOREIGN KEY (`induk_id`) REFERENCES `accounting_coa` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Master pendukung
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_currencies` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(10) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `simbol` VARCHAR(10) DEFAULT NULL,
  `is_base` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_currency_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_exchange_rates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `currency_id` BIGINT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `kurs` DECIMAL(18,6) NOT NULL DEFAULT 1.000000,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_kurs_tanggal` (`currency_id`, `tanggal`),
  KEY `idx_kurs_tanggal` (`tanggal`),
  CONSTRAINT `fk_kurs_currency` FOREIGN KEY (`currency_id`) REFERENCES `accounting_currencies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_fiscal_years` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(20) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `is_closed` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_fiscal_kode` (`kode`),
  KEY `idx_fiscal_tanggal` (`tanggal_mulai`, `tanggal_selesai`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_periods` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `fiscal_year_id` BIGINT UNSIGNED NOT NULL,
  `kode` VARCHAR(20) NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `status` ENUM('open','closed') NOT NULL DEFAULT 'open',
  `closed_by` BIGINT UNSIGNED DEFAULT NULL,
  `closed_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_period_kode` (`kode`),
  KEY `idx_period_tanggal` (`tanggal_mulai`, `tanggal_selesai`),
  KEY `idx_period_status` (`status`),
  KEY `idx_period_fiscal` (`fiscal_year_id`),
  CONSTRAINT `fk_period_fiscal` FOREIGN KEY (`fiscal_year_id`) REFERENCES `accounting_fiscal_years` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_cost_centers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `unit_id` INT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cost_center_kode` (`kode`),
  KEY `idx_cost_center_unit` (`unit_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_partners` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(200) NOT NULL,
  `tipe` ENUM('pembayar','penerima','keduanya') NOT NULL DEFAULT 'keduanya',
  `npwp` VARCHAR(50) DEFAULT NULL,
  `telepon` VARCHAR(50) DEFAULT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `alamat` TEXT DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_partner_kode` (`kode`),
  KEY `idx_partner_nama` (`nama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_taxes` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `tarif` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  `akun_id` BIGINT UNSIGNED DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_tax_kode` (`kode`),
  KEY `idx_tax_akun` (`akun_id`),
  CONSTRAINT `fk_tax_akun` FOREIGN KEY (`akun_id`) REFERENCES `accounting_coa` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_cash_accounts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `coa_id` BIGINT UNSIGNED NOT NULL,
  `jenis` ENUM('kas','bank') NOT NULL DEFAULT 'kas',
  `nomor_rekening` VARCHAR(80) DEFAULT NULL,
  `nama_bank` VARCHAR(120) DEFAULT NULL,
  `cost_center_id` BIGINT UNSIGNED DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cash_account_kode` (`kode`),
  KEY `idx_cash_account_coa` (`coa_id`),
  KEY `idx_cash_account_jenis` (`jenis`),
  CONSTRAINT `fk_cash_account_coa` FOREIGN KEY (`coa_id`) REFERENCES `accounting_coa` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_cash_account_cc` FOREIGN KEY (`cost_center_id`) REFERENCES `accounting_cost_centers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_transaction_templates` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode` VARCHAR(30) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `sumber` VARCHAR(80) NOT NULL DEFAULT 'manual',
  `deskripsi` VARCHAR(500) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_template_kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_transaction_template_lines` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `template_id` BIGINT UNSIGNED NOT NULL,
  `akun_id` BIGINT UNSIGNED NOT NULL,
  `posisi` ENUM('debit','kredit') NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_template_line_template` (`template_id`),
  KEY `idx_template_line_akun` (`akun_id`),
  CONSTRAINT `fk_template_line_template` FOREIGN KEY (`template_id`) REFERENCES `accounting_transaction_templates` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_template_line_akun` FOREIGN KEY (`akun_id`) REFERENCES `accounting_coa` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Auto number / sequence
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_sequences` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sequence_key` VARCHAR(100) NOT NULL,
  `last_number` BIGINT UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_sequence_key` (`sequence_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. Jurnal umum (double-entry)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_journal_headers` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_jurnal` VARCHAR(50) NOT NULL,
  `tanggal` DATE NOT NULL,
  `periode_id` BIGINT UNSIGNED NOT NULL,
  `sumber` VARCHAR(80) NOT NULL DEFAULT 'manual',
  `referensi` VARCHAR(120) DEFAULT NULL,
  `deskripsi` VARCHAR(500) NOT NULL,
  `status` ENUM('draft','submitted','approved','rejected') NOT NULL DEFAULT 'draft',
  `dibuat_oleh` BIGINT UNSIGNED DEFAULT NULL,
  `disetujui_oleh` BIGINT UNSIGNED DEFAULT NULL,
  `tanggal_disetujui` DATETIME DEFAULT NULL,
  `reversal_of_id` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_journal_nomor` (`nomor_jurnal`),
  UNIQUE KEY `uk_journal_reversal_of` (`reversal_of_id`),
  KEY `idx_journal_tanggal` (`tanggal`),
  KEY `idx_journal_periode` (`periode_id`),
  KEY `idx_journal_status` (`status`),
  KEY `idx_journal_sumber_ref` (`sumber`, `referensi`),
  KEY `idx_journal_deleted` (`deleted_at`),
  CONSTRAINT `fk_journal_periode` FOREIGN KEY (`periode_id`) REFERENCES `accounting_periods` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_journal_reversal` FOREIGN KEY (`reversal_of_id`) REFERENCES `accounting_journal_headers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_journal_details` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `journal_id` BIGINT UNSIGNED NOT NULL,
  `akun_id` BIGINT UNSIGNED NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `debit` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `kredit` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `unit_id` INT DEFAULT NULL,
  `partner_id` BIGINT UNSIGNED DEFAULT NULL,
  `cost_center_id` BIGINT UNSIGNED DEFAULT NULL,
  `referensi` VARCHAR(120) DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_detail_journal` (`journal_id`),
  KEY `idx_detail_akun` (`akun_id`),
  KEY `idx_detail_unit` (`unit_id`),
  KEY `idx_detail_partner` (`partner_id`),
  CONSTRAINT `fk_detail_journal` FOREIGN KEY (`journal_id`) REFERENCES `accounting_journal_headers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detail_akun` FOREIGN KEY (`akun_id`) REFERENCES `accounting_coa` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_detail_partner` FOREIGN KEY (`partner_id`) REFERENCES `accounting_partners` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_journal_attachments` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `journal_id` BIGINT UNSIGNED NOT NULL,
  `nama_file` VARCHAR(255) NOT NULL,
  `path_file` VARCHAR(500) NOT NULL,
  `ukuran` INT UNSIGNED NOT NULL DEFAULT 0,
  `mime_type` VARCHAR(100) DEFAULT NULL,
  `uploaded_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_attachment_journal` (`journal_id`),
  CONSTRAINT `fk_attachment_journal` FOREIGN KEY (`journal_id`) REFERENCES `accounting_journal_headers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_journal_logs` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `journal_id` BIGINT UNSIGNED NOT NULL,
  `aksi` VARCHAR(50) NOT NULL,
  `keterangan` VARCHAR(500) DEFAULT NULL,
  `user_id` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_log_journal` (`journal_id`),
  CONSTRAINT `fk_log_journal` FOREIGN KEY (`journal_id`) REFERENCES `accounting_journal_headers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. Kas dan bank
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_cash_transactions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_bukti` VARCHAR(50) NOT NULL,
  `tanggal` DATE NOT NULL,
  `jenis` ENUM('penerimaan','pengeluaran','transfer') NOT NULL,
  `cash_account_id` BIGINT UNSIGNED NOT NULL,
  `target_cash_account_id` BIGINT UNSIGNED DEFAULT NULL,
  `partner_id` BIGINT UNSIGNED DEFAULT NULL,
  `coa_lawan_id` BIGINT UNSIGNED DEFAULT NULL,
  `jumlah` DECIMAL(18,2) NOT NULL,
  `deskripsi` VARCHAR(500) NOT NULL,
  `referensi` VARCHAR(120) DEFAULT NULL,
  `journal_id` BIGINT UNSIGNED DEFAULT NULL,
  `status` ENUM('draft','posted','void') NOT NULL DEFAULT 'draft',
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  `deleted_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_cash_nomor` (`nomor_bukti`),
  KEY `idx_cash_tanggal` (`tanggal`),
  KEY `idx_cash_account` (`cash_account_id`),
  KEY `idx_cash_status` (`status`),
  KEY `idx_cash_journal` (`journal_id`),
  CONSTRAINT `fk_cash_account` FOREIGN KEY (`cash_account_id`) REFERENCES `accounting_cash_accounts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_cash_target` FOREIGN KEY (`target_cash_account_id`) REFERENCES `accounting_cash_accounts` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cash_partner` FOREIGN KEY (`partner_id`) REFERENCES `accounting_partners` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cash_lawan` FOREIGN KEY (`coa_lawan_id`) REFERENCES `accounting_coa` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_cash_journal` FOREIGN KEY (`journal_id`) REFERENCES `accounting_journal_headers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_bank_reconciliations` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `cash_account_id` BIGINT UNSIGNED NOT NULL,
  `periode_id` BIGINT UNSIGNED DEFAULT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `saldo_buku` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `saldo_statement` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `selisih` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `status` ENUM('draft','selesai') NOT NULL DEFAULT 'draft',
  `catatan` TEXT DEFAULT NULL,
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rekon_account` (`cash_account_id`),
  KEY `idx_rekon_periode` (`periode_id`),
  CONSTRAINT `fk_rekon_account` FOREIGN KEY (`cash_account_id`) REFERENCES `accounting_cash_accounts` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_rekon_periode` FOREIGN KEY (`periode_id`) REFERENCES `accounting_periods` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_bank_reconciliation_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `reconciliation_id` BIGINT UNSIGNED NOT NULL,
  `tanggal` DATE DEFAULT NULL,
  `keterangan` VARCHAR(255) NOT NULL,
  `tipe` ENUM('buku','bank') NOT NULL DEFAULT 'buku',
  `referensi` VARCHAR(120) DEFAULT NULL,
  `jumlah` DECIMAL(18,2) NOT NULL DEFAULT 0.00,
  `is_matched` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rekon_item` (`reconciliation_id`),
  CONSTRAINT `fk_rekon_item` FOREIGN KEY (`reconciliation_id`) REFERENCES `accounting_bank_reconciliations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. RBAC permission per modul akuntansi (tidak mengubah tabel auth lama)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `permission_key` VARCHAR(100) NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `modul` VARCHAR(80) NOT NULL DEFAULT 'accounting',
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_perm_key` (`permission_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `accounting_role_permissions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `permission_id` BIGINT UNSIGNED NOT NULL,
  `created_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_role_permission` (`role_id`, `permission_id`),
  KEY `idx_rp_permission` (`permission_id`),
  CONSTRAINT `fk_rp_permission` FOREIGN KEY (`permission_id`) REFERENCES `accounting_permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. Antrean/log integrasi modul lain -> jurnal
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `accounting_integration_events` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `sumber` VARCHAR(80) NOT NULL,
  `referensi` VARCHAR(120) NOT NULL,
  `tanggal` DATE NOT NULL,
  `payload` TEXT DEFAULT NULL,
  `status` ENUM('pending','posted','failed') NOT NULL DEFAULT 'pending',
  `journal_id` BIGINT UNSIGNED DEFAULT NULL,
  `error_message` VARCHAR(500) DEFAULT NULL,
  `created_by` BIGINT UNSIGNED DEFAULT NULL,
  `created_at` DATETIME DEFAULT NULL,
  `updated_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_integration_source_ref` (`sumber`, `referensi`),
  KEY `idx_integration_status` (`status`),
  CONSTRAINT `fk_integration_journal` FOREIGN KEY (`journal_id`) REFERENCES `accounting_journal_headers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
