# Modul Sistem Akuntansi

Modul akuntansi rumah sakit untuk Mukespi (CodeIgniter 3, PHP 7.4+, MySQL/MariaDB, tema SB Admin 2). Modul mencakup COA, jurnal umum double-entry, transaksi kas/bank, rekonsiliasi bank, periode akuntansi, master pendukung, laporan, export Excel/PDF, lampiran jurnal, dan hook integrasi modul lain.

## Instalasi

1. Pastikan database aplikasi sudah ada dan `application/config/database.php` sudah terkonfigurasi.
2. Import skema lalu seed (keduanya aman dijalankan berulang; skema memakai `CREATE TABLE IF NOT EXISTS`, seed memakai `INSERT IGNORE`/guard):

```powershell
& "C:\xampp8.5\mysql\bin\mysql.exe" -u root mukespi_new < database_accounting.sql
& "C:\xampp8.5\mysql\bin\mysql.exe" -u root mukespi_new < database_accounting_seed.sql
```

3. Pastikan folder `uploads/accounting/journal/` dapat ditulis web server (dibuat otomatis saat upload pertama bila belum ada).
4. Jalankan validasi read-only:

```powershell
& "C:\xampp8.5\php\php.exe" scripts\accounting_validate.php
```

Semua pemeriksaan harus berstatus `PASS` dan exit code `0`. Koneksi script dibaca dari `application/config/database.php`; dapat dioverride lewat environment `ACCOUNTING_DB_HOST`, `ACCOUNTING_DB_PORT`, `ACCOUNTING_DB_USER`, `ACCOUNTING_DB_PASS`, `ACCOUNTING_DB_NAME`.

### Komponen pendukung

- PDF: `vendor/setasign/fpdf/fpdf.php` (sudah tersedia di repo).
- Excel: library internal `application/libraries/Excel_io.php`. Bila ekstensi PHP `zip`/`ZipArchive` tidak aktif (default XAMPP saat ini), export XLSX memakai fallback pure-PHP; import XLSX memerlukan `ZipArchive`.
- Database: seluruh tabel modul berawalan `accounting_`; menu memakai tabel lama `menus` dan `user_access_menu`.

## Hak Akses

Permission disimpan di `accounting_permissions` dan dipetakan ke role lewat `accounting_role_permissions`. Role `1` (admin) selalu memiliki akses penuh di helper; seed juga memberi role `1` seluruh permission dan role `4` (direktur) permission lihat/approve/export.

| Permission | Fungsi | Role 4 |
|---|---|---|
| `accounting.view` | Dashboard | Ya |
| `accounting.coa.view` / `accounting.coa.manage` | Lihat / kelola COA | Lihat saja |
| `accounting.period.view` / `accounting.period.manage` | Lihat / kelola dan buka-tutup periode | Lihat saja |
| `accounting.journal.view` | Lihat jurnal | Ya |
| `accounting.journal.create` / `accounting.journal.edit` | Buat / ubah, submit, hapus draft, lampiran | Tidak |
| `accounting.journal.approve` | Setujui / tolak jurnal submitted | Ya |
| `accounting.journal.reverse` | Reversal jurnal approved | Tidak |
| `accounting.cash.manage` | Transaksi kas/bank | Tidak |
| `accounting.bank.manage` | Rekonsiliasi bank | Tidak |
| `accounting.master.view` / `accounting.master.manage` | Lihat / kelola master | Lihat saja |
| `accounting.report.view` | Lihat seluruh laporan | Ya |
| `accounting.export` | Export laporan Excel/PDF | Ya |

Role selain 1 dan 4 perlu diberi permission melalui `accounting_role_permissions` dan akses menu `accounting` di `user_access_menu`. Tanpa permission, request diarahkan kembali ke portal dengan pesan flash; pengguna juga tetap harus login.

## URL Utama

Gunakan `index.php` pada URL (konfigurasi `index_page = index.php`), misalnya `http://localhost/mukespi/index.php/accounting`. Pengguna dengan permission `accounting.view` juga melihat kartu **AKUNTANSI** di halaman Portal Sistem.

| Modul | URL |
|---|---|
| Dashboard | `/accounting` |
| COA | `/accounting/coa`, `/accounting/coa/create`, `/accounting/coa/edit/{id}` |
| Jurnal umum | `/accounting/journal`, `/accounting/journal/create`, `/accounting/journal/detail/{id}`, `/accounting/journal/edit/{id}` |
| PDF jurnal | `/accounting/journal/pdf/{id}` |
| Transaksi kas/bank | `/accounting/cash`, `/accounting/cash/create`, `/accounting/cash/detail/{id}` |
| Rekonsiliasi bank | `/accounting/bank`, `/accounting/bank/create`, `/accounting/bank/detail/{id}` |
| Periode | `/accounting/period`, `/accounting/period/create` |
| Laporan | `/accounting/report`, `/accounting/report/{nama_laporan}` |
| Master | `/accounting/master` dan submenu `currencies`, `rates`, `cost_centers`, `partners`, `taxes`, `cash_accounts`, `templates` |

Aksi yang mengubah data menggunakan `POST`; aksi destruktif memakai konfirmasi `data-confirm`.

## Alur Kerja

### 1. Tahun fiskal dan periode
- Buat tahun fiskal dari menu Periode. Sistem otomatis membuat periode bulanan dalam rentang tanggal dengan status `open`.
- Kode periode mengikuti seed: dua karakter prefix kode tahun fiskal + `YYYY-MM` (contoh `FY2026-01`).
- Tahun fiskal tidak boleh tumpang tindih.
- Tutup periode secara berurutan dari periode paling awal. Penutupan ditolak bila masih ada jurnal `draft`/`submitted`/`rejected` pada periode tersebut.
- Buka kembali periode secara berurutan dari periode paling akhir.
- Tahun fiskal otomatis ditandai `is_closed` saat semua periodenya ditutup.

### 2. Master dan COA
- COA mendukung hierarki induk/anak. Hanya akun aktif, posting, tidak dihapus, dan tidak memiliki sub-akun yang dapat dipakai di jurnal.
- Akun kontra memakai saldo normal berlawanan dari default tipe akun.
- Master pendukung: mata uang dan kurs, cost center/unit, partner, pajak, rekening kas/bank, dan template transaksi.
- Template transaksi menyimpan akun dan posisi debit/kredit tanpa nominal; nominal diisi saat membuat jurnal.

### 3. Jurnal umum
- Jurnal wajib minimal dua baris, satu sisi debit atau kredit per baris, total debit = total kredit, dan tanggal harus berada di periode `open`.
- Status: `draft` -> `submitted` -> `approved` atau `rejected`. Jurnal `draft`/`rejected` dapat diubah, diajukan ulang, atau dihapus (soft delete).
- Jurnal `approved` tidak dapat diedit atau dihapus. Gunakan reversal untuk membalik: sistem membuat jurnal baru `RV-...` berstatus `approved` dengan debit/kredit ditukar dan `reversal_of_id`; satu jurnal hanya dapat dibalik satu kali.
- Lampiran PDF/JPG/PNG (maks. 5 MB) hanya dapat ditambahkan/dihapus selama jurnal belum `approved`.
- Jurnal dapat dicetak ke PDF dan diunduh lampirannya.

### 4. Kas/bank dan rekonsiliasi
- Transaksi penerimaan, pengeluaran, atau transfer antar rekening membuat jurnal otomatis berstatus `submitted` dengan nomor `BKM`/`BKK`/`BKT`; persetujuan dilakukan di menu jurnal.
- Void transaksi kas/bank: bila jurnal sudah `approved`, sistem membuat reversal; bila belum, jurnal dijadikan `rejected` dan di-soft-delete.
- Rekonsiliasi bank dibuat per rekening dan rentang tanggal, berisi item `bank`/`buku` yang cocok atau belum. Rekonsiliasi berstatus `draft` dapat ditambah/hapus item; aksi Selesai menghitung ulang saldo buku dan mengunci item.

### 5. Laporan
Laporan hanya mengambil jurnal `approved` yang belum dihapus:

- Buku Besar, Neraca Saldo, Laba Rugi, Neraca
- Arus Kas, Perubahan Ekuitas
- Kas & Bank, Buku Kas Harian
- Hutang & Piutang, Umur Piutang

Filter tanggal dan unit tersedia di halaman laporan. Export `format=excel` dan `format=pdf` membutuhkan permission `accounting.export`.

## Integrasi Modul Lain

Modul lain dapat membuat jurnal otomatis melalui `Accounting_service::post_integration()`:

```php
$this->load->library('Accounting_service');
$journal_id = $this->accounting_service->post_integration(
    'pembayaran_pasien',          // sumber
    'KW-2026-000123',             // referensi unik
    date('Y-m-d'),
    'Penerimaan pembayaran pasien',
    array(
        array('akun_id' => 6, 'debit' => '150000', 'kredit' => '0'),
        array('akun_id' => 36, 'debit' => '0', 'kredit' => '150000'),
    ),
    array('dibuat_oleh' => 1)     // opsional: status, nomor_jurnal
);
```

Sifat integrasi:

- Idempotent berdasarkan pasangan `(sumber, referensi)`: bila event sudah `posted`, pemanggilan ulang mengembalikan `journal_id` yang sama.
- Status jurnal default `submitted` (dapat dioverride lewat `options.status`).
- Event dicatat di `accounting_integration_events` dengan status `pending`, `posted`, atau `failed`. Kegagalan validasi/posting di-rollback pada jurnal dan event ditandai `failed` beserta pesan errornya, sehingga percobaan ulang dengan referensi sama tetap aman.

## Validasi dan Troubleshooting

- Jalankan `scripts\accounting_validate.php` setelah import, deploy, atau pemeliharaan data. Script memeriksa tabel, RBAC, menu, COA, template, periode, keseimbangan jurnal, reversal, event integrasi, kas/bank, rekonsiliasi, dan keberadaan file lampiran tanpa mengubah data.
- HTTP 404 pada `/accounting`: pastikan URL memakai `index.php` dan Apache `mod_rewrite` aktif bila memakai URL tanpa `index.php`.
- Export Excel gagal di server tanpa `zip`: fallback pure-PHP tetap menghasilkan XLSX; import XLSX membutuhkan `ZipArchive`.
- Transaksi ditolak karena periode: buat periode untuk tanggal transaksi atau buka kembali periode terkait dengan urutan yang benar.
- Jurnal tidak dapat diedit/dihapus setelah `approved`: buat reversal, bukan mengubah riwayat.
