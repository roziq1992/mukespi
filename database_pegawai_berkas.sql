-- ============================================================
-- Fitur Manajemen Berkas Pegawai
-- Tabel master jenis berkas + relasi berkas per pegawai.
-- Aman dijalankan berulang (idempotent) untuk tabel & seed.
-- ============================================================

CREATE TABLE IF NOT EXISTS `pegawai_jenis_berkas` (
    `id_jenis_berkas` int(10) unsigned NOT NULL AUTO_INCREMENT,
    `nama_berkas` varchar(150) NOT NULL,
    `keterangan` varchar(500) DEFAULT NULL,
    `urutan` int(11) NOT NULL DEFAULT 0,
    `is_active` tinyint(1) NOT NULL DEFAULT 1,
    `created_at` datetime NOT NULL,
    `updated_at` datetime NOT NULL,
    PRIMARY KEY (`id_jenis_berkas`),
    UNIQUE KEY `uq_pegawai_jenis_berkas_nama` (`nama_berkas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai_berkas` (
    `id_berkas` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
    `id_pegawai` int(11) NOT NULL,
    `id_jenis_berkas` int(10) unsigned NOT NULL,
    `sumber` enum('upload','google_drive') NOT NULL DEFAULT 'upload',
    `nama_file` varchar(255) DEFAULT NULL,
    `path_file` varchar(255) DEFAULT NULL,
    `url_drive` text NULL,
    `mime_type` varchar(100) DEFAULT NULL,
    `ukuran_file` int(10) unsigned DEFAULT NULL,
    `diupload_oleh` bigint(20) unsigned DEFAULT NULL,
    `diupload_nama` varchar(150) DEFAULT NULL,
    `created_at` datetime NOT NULL,
    `updated_at` datetime NOT NULL,
    PRIMARY KEY (`id_berkas`),
    UNIQUE KEY `uq_pegawai_berkas_pegawai_jenis` (`id_pegawai`,`id_jenis_berkas`),
    KEY `idx_pegawai_berkas_jenis` (`id_jenis_berkas`),
    KEY `idx_pegawai_berkas_updated` (`updated_at`),
    CONSTRAINT `fk_pegawai_berkas_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pegawai_berkas_jenis` FOREIGN KEY (`id_jenis_berkas`) REFERENCES `pegawai_jenis_berkas` (`id_jenis_berkas`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed 16 jenis berkas awal. ID tetap + INSERT IGNORE agar aman saat dijalankan ulang
-- dan tidak menimpa perubahan yang sudah dilakukan admin.
INSERT IGNORE INTO `pegawai_jenis_berkas`
    (`id_jenis_berkas`, `nama_berkas`, `keterangan`, `urutan`, `is_active`, `created_at`, `updated_at`)
VALUES
    (1, 'KTP', 'Kartu Tanda Penduduk pegawai.', 1, 1, NOW(), NOW()),
    (2, 'Kartu Keluarga', 'Kartu Keluarga pegawai.', 2, 1, NOW(), NOW()),
    (3, 'NPWP', 'Nomor Pokok Wajib Pajak.', 3, 1, NOW(), NOW()),
    (4, 'Ijazah Pendidikan Terakhir', 'Ijazah pendidikan terakhir yang dimiliki.', 4, 1, NOW(), NOW()),
    (5, 'Transkrip Nilai', 'Transkrip nilai pendidikan terakhir.', 5, 1, NOW(), NOW()),
    (6, 'STR (Surat Tanda Registrasi)', 'Surat Tanda Registrasi tenaga kesehatan.', 6, 1, NOW(), NOW()),
    (7, 'SIP (Surat Izin Praktik)', 'Surat Izin Praktik tenaga kesehatan.', 7, 1, NOW(), NOW()),
    (8, 'Sertifikat Kompetensi', 'Sertifikat kompetensi profesi.', 8, 1, NOW(), NOW()),
    (9, 'Pas Foto', 'Pas foto terbaru pegawai.', 9, 1, NOW(), NOW()),
    (10, 'CV / Daftar Riwayat Hidup', 'Curriculum vitae atau daftar riwayat hidup.', 10, 1, NOW(), NOW()),
    (11, 'Surat Lamaran', 'Surat lamaran kerja pegawai.', 11, 1, NOW(), NOW()),
    (12, 'SK Pengangkatan', 'Surat Keputusan pengangkatan pegawai.', 12, 1, NOW(), NOW()),
    (13, 'Kontrak Kerja', 'Perjanjian atau kontrak kerja pegawai.', 13, 1, NOW(), NOW()),
    (14, 'Sertifikat Pelatihan', 'Sertifikat kegiatan pelatihan atau pengembangan.', 14, 1, NOW(), NOW()),
    (15, 'Surat Keterangan Sehat', 'Surat keterangan sehat dari fasilitas kesehatan.', 15, 1, NOW(), NOW()),
    (16, 'BPJS Kesehatan / Ketenagakerjaan', 'Bukti kepesertaan BPJS Kesehatan atau Ketenagakerjaan.', 16, 1, NOW(), NOW());
