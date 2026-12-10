-- ============================================================================
-- Seed 10 literatur kesehatan untuk E-Library
-- Database: mukespi
-- Sifat: idempotent (aman dijalankan berulang kali)
-- Tidak mengubah file PDF atau data literatur lama.
-- ============================================================================

START TRANSACTION;

INSERT IGNORE INTO el_sources
  (nama, penerbit, deskripsi, homepage_url, aktif, created_at, updated_at)
VALUES
  (
    'World Health Organization',
    'World Health Organization',
    'Organisasi kesehatan global Perserikatan Bangsa-Bangsa.',
    'https://www.who.int',
    1,
    NOW(),
    NOW()
  ),
  (
    'Kementerian Kesehatan Republik Indonesia',
    'Kementerian Kesehatan Republik Indonesia',
    'Sumber regulasi, pedoman, dan referensi kesehatan nasional.',
    'https://sehatnegeriku.kemkes.go.id',
    1,
    NOW(),
    NOW()
  ),
  (
    'Centers for Disease Control and Prevention',
    'United States Department of Health and Human Services',
    'Sumber pedoman pencegahan dan pengendalian infeksi serta kesehatan masyarakat.',
    'https://www.cdc.gov',
    1,
    NOW(),
    NOW()
  );

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'Global Patient Safety Action Plan 2021-2030',
  'World Health Organization',
  'Rencana aksi global untuk menghapus bahaya yang dapat dicegah dan mengurangi cedera pasien, dengan sasaran, strategi, serta indikasi peran pemangku kepentingan dalam sistem kesehatan.',
  2021, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/9789240032705',
  'keselamatan pasien; kualitas pelayanan; rencana aksi; akreditasi',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Global Patient Safety Action Plan 2021-2030'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'WHO Guidelines on Hand Hygiene in Health Care',
  'World Health Organization',
  'Pedoman berbasis bukti untuk meningkatkan praktik kebersihan tangan pada pelayanan kesehatan, termasuk rekomendasi untuk rumah sakit dan fasilitas kesehatan.',
  2009, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/9789241597906',
  'cuci tangan; pencegahan infeksi; higiene tangan; keselamatan pasien',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'WHO Guidelines on Hand Hygiene in Health Care'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'Global Action Plan on Antimicrobial Resistance',
  'World Health Organization',
  'Kerangka aksi global untuk memperlambat perkembangan dan penyebaran resistensi antimikroba melalui pendekatan One Health dan lima tujuan strategis utama.',
  2015, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/9789241509763',
  'resistensi antimikroba; antibiotik; pengendalian infeksi; stewardship',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Global Action Plan on Antimicrobial Resistance'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'Core Components of Infection Prevention and Control Programs',
  'World Health Organization',
  'Pedoman minimum untuk membangun dan menguatkan program pencegahan dan pengendalian infeksi di tingkat nasional dan fasilitas kesehatan.',
  2016, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/9789241549928',
  'PPI; IPC; program infeksi; sistem kesehatan',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Core Components of Infection Prevention and Control Programs'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'Mental Health Gap Action Programme Intervention Guide',
  'World Health Organization',
  'Panduan untuk membantu tenaga kesehatan non-spesialis mengenali, mengelola, dan merujuk gangguan kesehatan mental, neurologis, dan penyalahgunaan zat.',
  2016, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/9789241549799',
  'kesehatan jiwa; depresi; gangguan mental; tenaga kesehatan',
  'buku', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Mental Health Gap Action Programme Intervention Guide'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'Standards for Improving Quality of Maternal and Newborn Care in Health Facilities',
  'World Health Organization',
  'Standar mutu berbasis bukti untuk meningkatkan keselamatan dan kualitas pelayanan ibu serta bayi baru lahir di fasilitas kesehatan.',
  2016, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/9789241510424',
  'mutu pelayanan; ibu; bayi baru lahir; neonatus; keselamatan',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Standards for Improving Quality of Maternal and Newborn Care in Health Facilities'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'World Health Organization' LIMIT 1),
  'WHO Model List of Essential Medicines 2023',
  'World Health Organization',
  'Daftar obat esensial yang direkomendasikan untuk memenuhi kebutuhan utama pengobatan masyarakat serta mendukung kebijakan pengelolaan farmasi.',
  2023, NULL, NULL, NULL, NULL,
  'World Health Organization',
  'https://www.who.int/publications/i/item/WHO-MHP-HPS-EML-2023.02',
  'obat esensial; farmasi; pengelolaan obat; formulary',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'WHO Model List of Essential Medicines 2023'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'Kementerian Kesehatan Republik Indonesia' LIMIT 1),
  'Permenkes Nomor 24 Tahun 2022 tentang Rekam Medis',
  'Kementerian Kesehatan Republik Indonesia',
  'Regulasi nasional mengenai penyelenggaraan rekam medis, termasuk pengelolaan dokumen, akses informasi, keamanan, retensi, dan pertanggungjawaban pelayanan kesehatan.',
  2022, NULL, NULL, NULL, NULL,
  'Permenkes Republik Indonesia',
  'https://peraturan.bpk.go.id/Details/221756/permenkes-no-24-tahun-2022',
  'rekam medis; dokumentasi; privasi; hukum kesehatan',
  'lainnya', 'Indonesia',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Permenkes Nomor 24 Tahun 2022 tentang Rekam Medis'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'Kementerian Kesehatan Republik Indonesia' LIMIT 1),
  'Permenkes Nomor 27 Tahun 2017 tentang Pencegahan dan Pengendalian Infeksi di Fasilitas Pelayanan Kesehatan',
  'Kementerian Kesehatan Republik Indonesia',
  'Pedoman nasional PPI di fasilitas pelayanan kesehatan yang mencakup organisasi, pengawasan, pendidikan, surveilans, dan implementasi praktik pencegahan infeksi.',
  2017, NULL, NULL, NULL, NULL,
  'Permenkes Republik Indonesia',
  'https://peraturan.bpk.go.id/Details/112103/permenkes-no-27-tahun-2017',
  'PPI; HAIs; surveilans; antimikroba; fasilitas pelayanan kesehatan',
  'lainnya', 'Indonesia',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Permenkes Nomor 27 Tahun 2017 tentang Pencegahan dan Pengendalian Infeksi di Fasilitas Pelayanan Kesehatan'
);

INSERT INTO el_entries
  (source_id, judul, penulis, abstrak, tahun, volume, nomor, halaman, doi,
   nama_jurnal, url_asli, kata_kunci, jenis, bahasa,
   sitasi, tanggal_masuk, created_by, updated_by, created_at, updated_at)
SELECT
  (SELECT id FROM el_sources WHERE nama = 'Centers for Disease Control and Prevention' LIMIT 1),
  'Guideline for Isolation Precautions: Preventing Transmission of Infectious Agents in Healthcare Settings',
  'Siegel JD; Rhinehart E; Jackson M; Chiarello L',
  'Pedoman asuhan infeksius di lingkungan pelayanan kesehatan yang membahas tindakan standar, transmisi berbasis, praktik lingkungan, serta prinsip pelindungan petugas.',
  2007, NULL, NULL, NULL, NULL,
  'Healthcare Infection Control Practices Advisory Committee',
  'https://www.cdc.gov/infection-control/hcp/basics/standard-precautions.html',
  'isolasi; kewaspadaan standar; kewaspadaan transmisi; IPC',
  'laporan', 'Inggris',
  0, CURDATE(), NULL, NULL, NOW(), NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM el_entries
  WHERE judul = 'Guideline for Isolation Precautions: Preventing Transmission of Infectious Agents in Healthcare Settings'
);

-- ============================================================================
-- Relasi subjek untuk 10 literatur
-- ============================================================================

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('keselamatan-pasien', 'manajemen-mutu-kesehatan', 'pelayanan-pasien')
WHERE e.judul = 'Global Patient Safety Action Plan 2021-2030';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('ppi', 'keperawatan', 'keselamatan-pasien')
WHERE e.judul = 'WHO Guidelines on Hand Hygiene in Health Care';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('ppi', 'farmasi', 'kebijakan-kesehatan')
WHERE e.judul = 'Global Action Plan on Antimicrobial Resistance';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('ppi', 'keselamatan-pasien', 'manajemen-mutu-kesehatan')
WHERE e.judul = 'Core Components of Infection Prevention and Control Programs';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('pelayanan-pasien', 'kesehatan-masyarakat', 'keperawatan')
WHERE e.judul = 'Mental Health Gap Action Programme Intervention Guide';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('manajemen-mutu-kesehatan', 'keselamatan-pasien', 'pelayanan-pasien')
WHERE e.judul = 'Standards for Improving Quality of Maternal and Newborn Care in Health Facilities';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('farmasi', 'kebijakan-kesehatan')
WHERE e.judul = 'WHO Model List of Essential Medicines 2023';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('rekam-medis', 'kebijakan-kesehatan')
WHERE e.judul = 'Permenkes Nomor 24 Tahun 2022 tentang Rekam Medis';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('ppi', 'keselamatan-pasien', 'kebijakan-kesehatan')
WHERE e.judul = 'Permenkes Nomor 27 Tahun 2017 tentang Pencegahan dan Pengendalian Infeksi di Fasilitas Pelayanan Kesehatan';

INSERT IGNORE INTO el_entry_subjects (entry_id, subject_id)
SELECT e.id, s.id
FROM el_entries e
JOIN el_subjects s
  ON s.slug IN ('ppi', 'keselamatan-pasien', 'keperawatan')
WHERE e.judul = 'Guideline for Isolation Precautions: Preventing Transmission of Infectious Agents in Healthcare Settings';

-- Verifikasi hasil seed sebelum transaksi dibatalkan/dikirim.
SELECT COUNT(*) AS jumlah_literatur_kesehatan
FROM el_entries
WHERE judul IN (
  'Global Patient Safety Action Plan 2021-2030',
  'WHO Guidelines on Hand Hygiene in Health Care',
  'Global Action Plan on Antimicrobial Resistance',
  'Core Components of Infection Prevention and Control Programs',
  'Mental Health Gap Action Programme Intervention Guide',
  'Standards for Improving Quality of Maternal and Newborn Care in Health Facilities',
  'WHO Model List of Essential Medicines 2023',
  'Permenkes Nomor 24 Tahun 2022 tentang Rekam Medis',
  'Permenkes Nomor 27 Tahun 2017 tentang Pencegahan dan Pengendalian Infeksi di Fasilitas Pelayanan Kesehatan',
  'Guideline for Isolation Precautions: Preventing Transmission of Infectious Agents in Healthcare Settings'
);

COMMIT;
