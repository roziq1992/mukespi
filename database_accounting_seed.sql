-- =====================================================================
-- Modul Sistem Akuntansi Rumah Sakit - Mukespi
-- Seed data awal: COA standar RS, mata uang, periode, RBAC, menu
-- Jalankan SETELAH database_accounting.sql
-- mysql -u root mukespi_new < database_accounting_seed.sql
-- Aman dijalankan berulang (INSERT IGNORE / NOT EXISTS).
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 1. COA - akun induk (grouping, tidak boleh diposting)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_coa`
(`kode`,`nama`,`tipe_akun`,`kelompok_akun`,`induk_id`,`level`,`saldo_normal`,`mata_uang`,`is_kas`,`is_bank`,`is_posting`,`is_active`,`is_kontra`,`created_at`,`updated_at`) VALUES
('1','ASET','aset','Aset',NULL,1,'debit','IDR',0,0,0,1,0,NOW(),NOW()),
('2','KEWAJIBAN','kewajiban','Kewajiban',NULL,1,'kredit','IDR',0,0,0,1,0,NOW(),NOW()),
('3','EKUITAS','ekuitas','Ekuitas',NULL,1,'kredit','IDR',0,0,0,1,0,NOW(),NOW()),
('4','PENDAPATAN','pendapatan','Pendapatan',NULL,1,'kredit','IDR',0,0,0,1,0,NOW(),NOW()),
('5','BEBAN','beban','Beban',NULL,1,'debit','IDR',0,0,0,1,0,NOW(),NOW());

-- ---------------------------------------------------------------------
-- 2. COA - akun standar rumah sakit Indonesia
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_coa`
(`kode`,`nama`,`tipe_akun`,`kelompok_akun`,`induk_id`,`level`,`saldo_normal`,`mata_uang`,`is_kas`,`is_bank`,`is_posting`,`is_active`,`is_kontra`,`created_at`,`updated_at`) VALUES
-- ASET
('1-1000','Kas','aset','Aset Lancar',NULL,2,'debit','IDR',1,0,1,1,0,NOW(),NOW()),
('1-1100','Kas Kecil','aset','Aset Lancar',NULL,2,'debit','IDR',1,0,1,1,0,NOW(),NOW()),
('1-1200','Bank Operasional','aset','Aset Lancar',NULL,2,'debit','IDR',0,1,1,1,0,NOW(),NOW()),
('1-1300','Deposito','aset','Aset Lancar',NULL,2,'debit','IDR',0,1,1,1,0,NOW(),NOW()),
('1-1400','Piutang Pasien Umum','aset','Piutang',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-1500','Piutang Pasien BPJS','aset','Piutang',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-1600','Piutang Asuransi','aset','Piutang',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-1700','Piutang Lain-lain','aset','Piutang',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-1800','Persediaan Obat','aset','Persediaan',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-1900','Persediaan BHP','aset','Persediaan',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-2000','Uang Muka dan Persekot','aset','Aset Lancar',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3000','Tanah','aset','Aset Tetap',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3100','Gedung','aset','Aset Tetap',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3200','Kendaraan','aset','Aset Tetap',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3300','Peralatan Medis','aset','Aset Tetap',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3400','Peralatan Kantor','aset','Aset Tetap',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3500','Furniture dan Instalasi','aset','Aset Tetap',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('1-3600','Akumulasi Penyusutan','aset','Aset Tetap',NULL,2,'kredit','IDR',0,0,1,1,1,NOW(),NOW()),
-- KEWAJIBAN
('2-1000','Hutang Usaha','kewajiban','Kewajiban Jangka Pendek',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('2-1100','Hutang Obat dan Alkes','kewajiban','Kewajiban Jangka Pendek',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('2-1200','Hutang Gaji','kewajiban','Kewajiban Jangka Pendek',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('2-1300','Hutang Pajak','kewajiban','Kewajiban Jangka Pendek',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('2-1400','Hutang BPJS','kewajiban','Kewajiban Jangka Pendek',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('2-1500','Pendapatan Diterima di Muka','kewajiban','Kewajiban Jangka Pendek',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('2-1600','Hutang Jangka Panjang','kewajiban','Kewajiban Jangka Panjang',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
-- EKUITAS
('3-1000','Modal YAYASAN','ekuitas','Ekuitas',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('3-1100','Saldo Laba Tahun Berjalan','ekuitas','Ekuitas',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('3-1200','Saldo Laba Ditahan','ekuitas','Ekuitas',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('3-1300','Hibah','ekuitas','Ekuitas',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('3-1400','Dana Pembangunan','ekuitas','Ekuitas',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
-- PENDAPATAN
('4-1000','Pendapatan Pelayanan Rawat Jalan','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1100','Pendapatan Pelayanan Rawat Inap','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1200','Pendapatan Pelayanan IGD','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1300','Pendapatan Operasi','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1400','Pendapatan Laboratorium','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1500','Pendapatan Radiologi','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1600','Pendapatan Farmasi','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1700','Pendapatan Ambulans','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1800','Pendapatan Lain-lain','pendapatan','Pendapatan',NULL,2,'kredit','IDR',0,0,1,1,0,NOW(),NOW()),
('4-1900','Potongan dan Retur Pendapatan','pendapatan','Pendapatan',NULL,2,'debit','IDR',0,0,1,1,1,NOW(),NOW()),
-- BEBAN
('5-1000','Beban Gaji dan Tunjangan','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1100','Beban Listrik dan Air','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1200','Beban Telekomunikasi','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1300','Beban Obat','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1400','Beban BHP dan Alkes','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1500','Beban Pemeliharaan Gedung','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1600','Beban Pemeliharaan Peralatan Medis','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1700','Beban Penyusutan','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1800','Beban Administrasi dan Umum','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-1900','Beban Marketing','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-2000','Beban Transportasi','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-2100','Beban Pajak','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-2200','Beban Bunga','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-2300','Beban Penyusutan dan Amortisasi','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW()),
('5-2400','Beban lain-lain','beban','Beban',NULL,2,'debit','IDR',0,0,1,1,0,NOW(),NOW());

-- Set induk & level berdasarkan prefiks tipe (1-xxxx => induk kode '1', dst.)
UPDATE `accounting_coa` c
JOIN `accounting_coa` p ON p.`kode` = LEFT(c.`kode`, 1) AND CHAR_LENGTH(p.`kode`) = 1
SET c.`induk_id` = p.`id`, c.`level` = 2
WHERE c.`kode` LIKE '1-%' OR c.`kode` LIKE '2-%' OR c.`kode` LIKE '3-%'
   OR c.`kode` LIKE '4-%' OR c.`kode` LIKE '5-%';

-- ---------------------------------------------------------------------
-- 3. Mata uang & kurs
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_currencies` (`kode`,`nama`,`simbol`,`is_base`,`is_active`,`created_at`,`updated_at`) VALUES
('IDR','Rupiah Indonesia','Rp',1,1,NOW(),NOW()),
('USD','Dolar Amerika Serikat','$',0,1,NOW(),NOW()),
('SGD','Dolar Singapura','S$',0,1,NOW(),NOW());
INSERT IGNORE INTO `accounting_exchange_rates` (`currency_id`,`tanggal`,`kurs`,`created_at`,`updated_at`)
SELECT id, CURDATE(), 1.000000, NOW(), NOW() FROM `accounting_currencies` WHERE `kode` = 'IDR';

-- ---------------------------------------------------------------------
-- 4. Tahun fiskal & periode akuntansi (2025-2027)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_fiscal_years` (`kode`,`nama`,`tanggal_mulai`,`tanggal_selesai`,`is_closed`,`created_at`,`updated_at`) VALUES
('FY2025','Tahun Fiskal 2025','2025-01-01','2025-12-31',0,NOW(),NOW()),
('FY2026','Tahun Fiskal 2026','2026-01-01','2026-12-31',0,NOW(),NOW()),
('FY2027','Tahun Fiskal 2027','2027-01-01','2027-12-31',0,NOW(),NOW());

INSERT IGNORE INTO `accounting_periods`
(`fiscal_year_id`,`kode`,`nama`,`tanggal_mulai`,`tanggal_selesai`,`status`,`created_at`,`updated_at`)
SELECT
  fy.id,
  CONCAT(LEFT(fy.kode, 2), YEAR(fy.tanggal_mulai), '-', LPAD(m.n, 2, '0')),
  CONCAT('Periode ', LPAD(m.n, 2, '0'), '/', YEAR(fy.tanggal_mulai)),
  DATE_ADD(STR_TO_DATE(CONCAT(YEAR(fy.tanggal_mulai), '-', LPAD(m.n, 2, '0'), '-01'), '%Y-%m-%d'), INTERVAL 0 DAY),
  LAST_DAY(STR_TO_DATE(CONCAT(YEAR(fy.tanggal_mulai), '-', LPAD(m.n, 2, '0'), '-01'), '%Y-%m-%d')),
  'open', NOW(), NOW()
FROM `accounting_fiscal_years` fy
JOIN (
  SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6
  UNION ALL SELECT 7 UNION ALL SELECT 8 UNION ALL SELECT 9 UNION ALL SELECT 10 UNION ALL SELECT 11 UNION ALL SELECT 12
) m
WHERE fy.kode IN ('FY2025','FY2026','FY2027');

-- ---------------------------------------------------------------------
-- 5. Cost center, mitra, pajak
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_cost_centers` (`kode`,`nama`,`unit_id`,`is_active`,`created_at`,`updated_at`) VALUES
('CC-UMUM','Rumah Sakit (Umum)',NULL,1,NOW(),NOW()),
('CC-RJ','Rawat Jalan',NULL,1,NOW(),NOW()),
('CC-RI','Rawat Inap',NULL,1,NOW(),NOW()),
('CC-IGD','Instalasi Gawat Darurat',NULL,1,NOW(),NOW());

INSERT IGNORE INTO `accounting_partners` (`kode`,`nama`,`tipe`,`telepon`,`email`,`is_active`,`created_at`,`updated_at`) VALUES
('P-0001','Pasien Umum','pembayar',NULL,NULL,1,NOW(),NOW()),
('P-0002','BPJS Kesehatan','pembayar',NULL,NULL,1,NOW(),NOW()),
('P-0003','Asuransi Mitra','pembayar',NULL,NULL,1,NOW(),NOW()),
('V-0001','Pemasok Umum','penerima',NULL,NULL,1,NOW(),NOW());

INSERT IGNORE INTO `accounting_taxes` (`kode`,`nama`,`tarif`,`akun_id`,`is_active`,`created_at`,`updated_at`)
SELECT 'PPN11','PPN 11%',11.00,id,1,NOW(),NOW() FROM `accounting_coa` WHERE `kode` = '2-1300';

-- ---------------------------------------------------------------------
-- 6. Rekening kas & bank (terhubung ke COA)
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_cash_accounts`
(`kode`,`nama`,`coa_id`,`jenis`,`nomor_rekening`,`nama_bank`,`cost_center_id`,`is_active`,`created_at`,`updated_at`)
SELECT 'KAS-001','Kas Utama',c.id,'kas',NULL,NULL,cc.id,1,NOW(),NOW()
FROM `accounting_coa` c
LEFT JOIN `accounting_cost_centers` cc ON cc.kode = 'CC-UMUM'
WHERE c.kode = '1-1000';

INSERT IGNORE INTO `accounting_cash_accounts`
(`kode`,`nama`,`coa_id`,`jenis`,`nomor_rekening`,`nama_bank`,`cost_center_id`,`is_active`,`created_at`,`updated_at`)
SELECT 'KAS-002','Kas Kecil',c.id,'kas',NULL,NULL,cc.id,1,NOW(),NOW()
FROM `accounting_coa` c
LEFT JOIN `accounting_cost_centers` cc ON cc.kode = 'CC-UMUM'
WHERE c.kode = '1-1100';

INSERT IGNORE INTO `accounting_cash_accounts`
(`kode`,`nama`,`coa_id`,`jenis`,`nomor_rekening`,`nama_bank`,`cost_center_id`,`is_active`,`created_at`,`updated_at`)
SELECT 'BANK-001','Bank Operasional',c.id,'bank','000-000-000','Bank Operasional',cc.id,1,NOW(),NOW()
FROM `accounting_coa` c
LEFT JOIN `accounting_cost_centers` cc ON cc.kode = 'CC-UMUM'
WHERE c.kode = '1-1200';

INSERT IGNORE INTO `accounting_cash_accounts`
(`kode`,`nama`,`coa_id`,`jenis`,`nomor_rekening`,`nama_bank`,`cost_center_id`,`is_active`,`created_at`,`updated_at`)
SELECT 'BANK-002','Deposito',c.id,'bank',NULL,'Bank Operasional',cc.id,1,NOW(),NOW()
FROM `accounting_coa` c
LEFT JOIN `accounting_cost_centers` cc ON cc.kode = 'CC-UMUM'
WHERE c.kode = '1-1300';

-- ---------------------------------------------------------------------
-- 7. Template transaksi standar
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_transaction_templates` (`kode`,`nama`,`sumber`,`deskripsi`,`is_active`,`created_at`,`updated_at`) VALUES
('TPL-RJ','Penerimaan Pendapatan Rawat Jalan','pendaftaran','Kas/bank bertambah, pendapatan rawat jalan diakui',1,NOW(),NOW()),
('TPL-RI','Penerimaan Pendapatan Rawat Inap','pendaftaran','Kas/bank bertambah, pendapatan rawat inap diakui',1,NOW(),NOW()),
('TPL-IGD','Penerimaan Pendapatan IGD','pendaftaran','Kas/bank bertambah, pendapatan IGD diakui',1,NOW(),NOW()),
('TPL-BPJS','Penerimaan Piutang BPJS','bpjs','Kas/bank bertambah, piutang BPJS berkurang',1,NOW(),NOW()),
('TPL-OBAT','Pembelian Obat dan Alkes','pembelian','Persediaan obat/alkes bertambah, hutang usaha bertambah',1,NOW(),NOW()),
('TPL-GAJI','Pembayaran Gaji','kepegawaian','Beban gaji bertambah, kas/bank berkurang',1,NOW(),NOW()),
('TPL-HUTANG','Pembayaran Hutang Usaha','pembelian','Hutang usaha berkurang, kas/bank berkurang',1,NOW(),NOW());

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Kas/bank bertambah', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1200' WHERE t.kode = 'TPL-RJ';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Pendapatan rawat jalan', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '4-1000' WHERE t.kode = 'TPL-RJ';

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Kas/bank bertambah', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1200' WHERE t.kode = 'TPL-RI';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Pendapatan rawat inap', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '4-1100' WHERE t.kode = 'TPL-RI';

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Kas/bank bertambah', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1200' WHERE t.kode = 'TPL-IGD';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Pendapatan IGD', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '4-1200' WHERE t.kode = 'TPL-IGD';

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Kas/bank bertambah', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1200' WHERE t.kode = 'TPL-BPJS';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Piutang BPJS berkurang', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1500' WHERE t.kode = 'TPL-BPJS';

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Persediaan obat/alkes', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1800' WHERE t.kode = 'TPL-OBAT';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Hutang obat dan alkes', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '2-1100' WHERE t.kode = 'TPL-OBAT';

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Beban gaji dan tunjangan', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '5-1000' WHERE t.kode = 'TPL-GAJI';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Kas/bank berkurang', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1200' WHERE t.kode = 'TPL-GAJI';

INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'debit', 'Hutang usaha berkurang', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '2-1000' WHERE t.kode = 'TPL-HUTANG';
INSERT IGNORE INTO `accounting_transaction_template_lines` (`template_id`,`akun_id`,`posisi`,`keterangan`,`created_at`)
SELECT t.id, c.id, 'kredit', 'Kas/bank berkurang', NOW()
FROM `accounting_transaction_templates` t JOIN `accounting_coa` c ON c.kode = '1-1200' WHERE t.kode = 'TPL-HUTANG';

-- ---------------------------------------------------------------------
-- 8. RBAC permission modul akuntansi
-- ---------------------------------------------------------------------
INSERT IGNORE INTO `accounting_permissions` (`permission_key`,`nama`,`modul`,`created_at`) VALUES
('accounting.view','Melihat dashboard akuntansi','accounting',NOW()),
('accounting.coa.view','Melihat Chart of Accounts','accounting',NOW()),
('accounting.coa.manage','Mengelola Chart of Accounts','accounting',NOW()),
('accounting.period.view','Melihat periode akuntansi','accounting',NOW()),
('accounting.period.manage','Mengelola/buka-tutup periode akuntansi','accounting',NOW()),
('accounting.journal.view','Melihat jurnal umum','accounting',NOW()),
('accounting.journal.create','Membuat jurnal umum','accounting',NOW()),
('accounting.journal.edit','Mengubah jurnal umum','accounting',NOW()),
('accounting.journal.approve','Menyetujui jurnal umum','accounting',NOW()),
('accounting.journal.reverse','Membalik (reversal) jurnal','accounting',NOW()),
('accounting.report.view','Melihat laporan akuntansi','accounting',NOW()),
('accounting.cash.manage','Mengelola transaksi kas','accounting',NOW()),
('accounting.bank.manage','Mengelola transaksi bank dan rekonsiliasi','accounting',NOW()),
('accounting.export','Export laporan akuntansi (Excel/PDF)','accounting',NOW()),
('accounting.master.view','Melihat master pendukung akuntansi','accounting',NOW()),
('accounting.master.manage','Mengelola master pendukung akuntansi','accounting',NOW());

-- Role 1 (admin): semua permission
INSERT IGNORE INTO `accounting_role_permissions` (`role_id`,`permission_id`,`created_at`)
SELECT 1, id, NOW() FROM `accounting_permissions`;

-- Role 4 (direktur): lihat laporan, approve jurnal, export
INSERT IGNORE INTO `accounting_role_permissions` (`role_id`,`permission_id`,`created_at`)
SELECT 4, id, NOW() FROM `accounting_permissions`
WHERE permission_key IN (
  'accounting.view','accounting.coa.view','accounting.period.view',
  'accounting.journal.view','accounting.journal.approve',
  'accounting.report.view','accounting.export','accounting.master.view'
);

-- ---------------------------------------------------------------------
-- 9. Menu aplikasi (menu utama + akses role admin)
-- ---------------------------------------------------------------------
INSERT INTO `menus` (`nama_menu`,`url`,`icon`,`sequence`,`is_active`)
SELECT 'Sistem Akuntansi','accounting','fas fa-calculator',22,1
WHERE NOT EXISTS (SELECT 1 FROM `menus` WHERE `url` = 'accounting');

INSERT INTO `user_access_menu` (`role_id`,`menu_id`)
SELECT r.id, m.id
FROM `roles` r
JOIN `menus` m ON m.url = 'accounting'
WHERE r.id IN (1,4)
  AND NOT EXISTS (
    SELECT 1 FROM `user_access_menu` u WHERE u.role_id = r.id AND u.menu_id = m.id
  );
