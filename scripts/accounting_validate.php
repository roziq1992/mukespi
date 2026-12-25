<?php
/**
 * Validasi read-only modul Sistem Akuntansi.
 *
 * Pemakaian (dari root proyek):
 *   C:\xampp8.5\php\php.exe scripts\accounting_validate.php
 *
 * Koneksi default dibaca dari application/config/database.php.
 * Override opsional lewat environment:
 *   ACCOUNTING_DB_HOST, ACCOUNTING_DB_PORT, ACCOUNTING_DB_USER,
 *   ACCOUNTING_DB_PASS, ACCOUNTING_DB_NAME
 *
 * Script ini tidak mengubah data. Exit code 0 = semua pemeriksaan lolos.
 */

if (PHP_SAPI !== 'cli') {
    echo "Script hanya dapat dijalankan dari CLI.\n";
    exit(2);
}

if (in_array('--help', $argv, true) || in_array('-h', $argv, true)) {
    echo "Validasi read-only modul akuntansi.\n";
    echo "Pemakaian: php scripts/accounting_validate.php\n";
    echo "Override koneksi: ACCOUNTING_DB_HOST, ACCOUNTING_DB_PORT, ACCOUNTING_DB_USER, ACCOUNTING_DB_PASS, ACCOUNTING_DB_NAME\n";
    exit(0);
}

/**
 * @return array
 */
function accounting_validate_db_config()
{
    if (!defined('BASEPATH')) {
        define('BASEPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'system' . DIRECTORY_SEPARATOR);
    }
    if (!defined('ENVIRONMENT')) {
        define('ENVIRONMENT', 'production');
    }
    $config_file = dirname(__DIR__) . '/application/config/database.php';
    if (!is_file($config_file)) {
        throw new RuntimeException('File konfigurasi database tidak ditemukan: ' . $config_file);
    }
    $active_group = 'default';
    $db = array();
    include $config_file;
    if (empty($db[$active_group])) {
        throw new RuntimeException('Grup database default tidak ditemukan di database.php.');
    }
    $c = $db[$active_group];
    $host = getenv('ACCOUNTING_DB_HOST');
    $port = getenv('ACCOUNTING_DB_PORT');
    $user = getenv('ACCOUNTING_DB_USER');
    $pass = getenv('ACCOUNTING_DB_PASS');
    $name = getenv('ACCOUNTING_DB_NAME');
    if ($pass === false) {
        $pass = isset($c['password']) ? $c['password'] : '';
    }
    return array(
        'host' => $host !== false && $host !== '' ? $host : (isset($c['hostname']) ? $c['hostname'] : 'localhost'),
        'port' => $port !== false && $port !== '' ? $port : (!empty($c['port']) ? $c['port'] : '3306'),
        'user' => $user !== false && $user !== '' ? $user : (isset($c['username']) ? $c['username'] : 'root'),
        'pass' => (string) $pass,
        'name' => $name !== false && $name !== '' ? $name : (isset($c['database']) ? $c['database'] : 'mukespi_new'),
    );
}

function accounting_validate_scalar(PDO $pdo, $sql, $params = array())
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function accounting_validate_rows(PDO $pdo, $sql, $params = array())
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$passed = 0;
$failed = 0;
$warnings = 0;
$report = function ($ok, $label, $detail = '') use (&$passed, &$failed) {
    if ($ok) {
        $passed++;
        echo "[PASS] " . $label . ($detail !== '' ? ' (' . $detail . ')' : '') . "\n";
    } else {
        $failed++;
        echo "[FAIL] " . $label . ($detail !== '' ? ' (' . $detail . ')' : '') . "\n";
    }
};

try {
    $cfg = accounting_validate_db_config();
    $dsn = 'mysql:host=' . $cfg['host'] . ';port=' . $cfg['port'] . ';dbname=' . $cfg['name'] . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $cfg['user'], $cfg['pass'], array(
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ));
} catch (Throwable $e) {
    echo "[FAIL] Koneksi database: " . $e->getMessage() . "\n";
    exit(1);
}

echo "Database: " . $cfg['name'] . " @ " . $cfg['host'] . ":" . $cfg['port'] . "\n\n";

// 1. Tabel wajib
$required_tables = array(
    'accounting_coa', 'accounting_currencies', 'accounting_exchange_rates',
    'accounting_fiscal_years', 'accounting_periods', 'accounting_cost_centers',
    'accounting_partners', 'accounting_taxes', 'accounting_cash_accounts',
    'accounting_transaction_templates', 'accounting_transaction_template_lines',
    'accounting_sequences', 'accounting_journal_headers', 'accounting_journal_details',
    'accounting_journal_attachments', 'accounting_journal_logs', 'accounting_cash_transactions',
    'accounting_bank_reconciliations', 'accounting_bank_reconciliation_items',
    'accounting_permissions', 'accounting_role_permissions', 'accounting_integration_events',
);
$existing = array();
foreach (accounting_validate_rows($pdo, 'SHOW TABLES') as $row) {
    $existing[] = reset($row);
}
$missing = array_values(array_diff($required_tables, $existing));
$report(empty($missing), 'Tabel modul akuntansi lengkap', $missing ? 'hilang: ' . implode(', ', $missing) : count($required_tables) . ' tabel');

// 2. RBAC dan menu
$expected_permissions = array(
    'accounting.view', 'accounting.coa.view', 'accounting.coa.manage',
    'accounting.period.view', 'accounting.period.manage', 'accounting.journal.view',
    'accounting.journal.create', 'accounting.journal.edit', 'accounting.journal.approve',
    'accounting.journal.reverse', 'accounting.report.view', 'accounting.cash.manage',
    'accounting.bank.manage', 'accounting.export', 'accounting.master.view',
    'accounting.master.manage',
);
$permissions = array();
foreach (accounting_validate_rows($pdo, 'SELECT permission_key FROM accounting_permissions') as $row) {
    $permissions[] = $row['permission_key'];
}
$missing = array_values(array_diff($expected_permissions, $permissions));
$report(empty($missing), 'Permission akuntansi lengkap', $missing ? 'hilang: ' . implode(', ', $missing) : count($permissions) . ' permission');

$role1 = array();
foreach (accounting_validate_rows($pdo, 'SELECT p.permission_key FROM accounting_role_permissions rp JOIN accounting_permissions p ON p.id = rp.permission_id WHERE rp.role_id = 1') as $row) {
    $role1[] = $row['permission_key'];
}
$missing = array_values(array_diff($expected_permissions, $role1));
$report(empty($missing), 'Role 1 (admin) memiliki semua permission akuntansi', $missing ? 'hilang: ' . implode(', ', $missing) : count($role1) . ' permission');

$director_permissions = array(
    'accounting.view', 'accounting.coa.view', 'accounting.period.view',
    'accounting.journal.view', 'accounting.journal.approve', 'accounting.report.view',
    'accounting.export', 'accounting.master.view',
);
$role4 = array();
foreach (accounting_validate_rows($pdo, 'SELECT p.permission_key FROM accounting_role_permissions rp JOIN accounting_permissions p ON p.id = rp.permission_id WHERE rp.role_id = 4') as $row) {
    $role4[] = $row['permission_key'];
}
$missing = array_values(array_diff($director_permissions, $role4));
$report(empty($missing), 'Role 4 (direktur) memiliki permission lihat/approve/export', $missing ? 'hilang: ' . implode(', ', $missing) : count($role4) . ' permission');

$menu_count = (int) accounting_validate_scalar($pdo, "SELECT COUNT(*) FROM menus WHERE url = 'accounting' AND is_active = 1");
$report($menu_count > 0, 'Menu utama accounting tersedia');
$access_roles = array();
foreach (accounting_validate_rows($pdo, "SELECT u.role_id FROM user_access_menu u JOIN menus m ON m.id = u.menu_id WHERE m.url = 'accounting'") as $row) {
    $access_roles[] = (int) $row['role_id'];
}
$report(in_array(1, $access_roles, true) && in_array(4, $access_roles, true), 'Menu accounting dapat diakses role 1 dan 4');

// 3. COA
$coa_count = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_coa');
$report($coa_count >= 60, 'COA standar tersedia', $coa_count . ' akun');
$bad = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_coa c LEFT JOIN accounting_coa p ON p.id = c.induk_id WHERE c.induk_id IS NOT NULL AND p.id IS NULL');
$report($bad === 0, 'Tidak ada COA dengan induk hilang', $bad . ' baris');
$bad = (int) accounting_validate_scalar($pdo, "SELECT COUNT(*) FROM accounting_coa c WHERE c.is_posting = 1 AND EXISTS (SELECT 1 FROM accounting_coa ch WHERE ch.induk_id = c.id AND ch.deleted_at IS NULL)");
$report($bad === 0, 'Akun posting tidak memiliki sub-akun aktif', $bad . ' akun');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_coa c
    WHERE c.is_kontra = 0 AND (
        (c.tipe_akun = 'aset' AND c.saldo_normal <> 'debit') OR
        (c.tipe_akun IN ('kewajiban','ekuitas','pendapatan') AND c.saldo_normal <> 'kredit') OR
        (c.tipe_akun = 'beban' AND c.saldo_normal <> 'debit')
    )");
$report($bad === 0, 'Saldo normal COA sesuai tipe akun', $bad . ' akun');
$bad = (int) accounting_validate_scalar($pdo, "SELECT COUNT(*) FROM accounting_coa c WHERE c.is_kontra = 1 AND c.saldo_normal = CASE c.tipe_akun WHEN 'aset' THEN 'debit' WHEN 'beban' THEN 'debit' ELSE 'kredit' END");
$report($bad === 0, 'Saldo normal akun kontra terbalik dari default', $bad . ' akun');
$base_currency = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_currencies WHERE is_base = 1 AND is_active = 1');
$report($base_currency === 1, 'Tepat satu mata uang dasar aktif', $base_currency . ' mata uang');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_cash_accounts ca
    LEFT JOIN accounting_coa c ON c.id = ca.coa_id
    WHERE ca.is_active = 1 AND (
        c.id IS NULL OR c.is_active <> 1 OR c.is_posting <> 1 OR c.deleted_at IS NOT NULL OR
        (ca.jenis = 'kas' AND c.is_kas <> 1) OR (ca.jenis = 'bank' AND c.is_bank <> 1)
    )");
$report($bad === 0, 'Rekening kas/bank aktif menunjuk COA kas/bank aktif dan posting', $bad . ' rekening');
$template_count = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_transaction_templates');
$report($template_count >= 7, 'Template transaksi standar tersedia', $template_count . ' template');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_transaction_templates t
    WHERE t.is_active = 1 AND (
        (SELECT COUNT(*) FROM accounting_transaction_template_lines l JOIN accounting_coa c ON c.id = l.akun_id
         WHERE l.template_id = t.id AND l.posisi = 'debit' AND c.is_posting = 1 AND c.is_active = 1 AND c.deleted_at IS NULL) = 0
        OR
        (SELECT COUNT(*) FROM accounting_transaction_template_lines l JOIN accounting_coa c ON c.id = l.akun_id
         WHERE l.template_id = t.id AND l.posisi = 'kredit' AND c.is_posting = 1 AND c.is_active = 1 AND c.deleted_at IS NULL) = 0
    )");
$report($bad === 0, 'Template aktif memiliki minimal satu baris debit dan kredit valid', $bad . ' template');

// 4. Tahun fiskal dan periode
$fy_count = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_fiscal_years');
$report($fy_count >= 1, 'Tahun fiskal tersedia', $fy_count . ' tahun');
$bad = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_fiscal_years WHERE tanggal_mulai > tanggal_selesai');
$report($bad === 0, 'Rentang tanggal tahun fiskal valid', $bad . ' baris');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_fiscal_years a
    JOIN accounting_fiscal_years b ON a.id < b.id
      AND a.tanggal_mulai <= b.tanggal_selesai AND a.tanggal_selesai >= b.tanggal_mulai");
$report($bad === 0, 'Tidak ada tahun fiskal yang tumpang tindih', $bad . ' pasang');
$bad = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_periods WHERE tanggal_mulai > tanggal_selesai');
$report($bad === 0, 'Rentang tanggal periode valid', $bad . ' baris');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_periods a
    JOIN accounting_periods b ON a.id < b.id
      AND a.tanggal_mulai <= b.tanggal_selesai AND a.tanggal_selesai >= b.tanggal_mulai");
$report($bad === 0, 'Tidak ada periode yang tumpang tindih', $bad . ' pasang');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_periods p
    JOIN accounting_fiscal_years fy ON fy.id = p.fiscal_year_id
    WHERE p.tanggal_mulai < fy.tanggal_mulai OR p.tanggal_selesai > fy.tanggal_selesai");
$report($bad === 0, 'Semua periode berada di dalam rentang tahun fiskal', $bad . ' periode');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_periods p
    JOIN accounting_fiscal_years fy ON fy.id = p.fiscal_year_id
    WHERE p.kode <> CONCAT(LEFT(fy.kode, 2), DATE_FORMAT(p.tanggal_mulai, '%Y-%m'))");
$report($bad === 0, 'Kode periode konsisten dengan prefix tahun fiskal dan bulan', $bad . ' periode');

// 5. Jurnal, reversal, integrasi
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM (
        SELECT h.id FROM accounting_journal_headers h
        LEFT JOIN accounting_journal_details d ON d.journal_id = h.id
        WHERE h.deleted_at IS NULL
        GROUP BY h.id
        HAVING COUNT(d.id) < 2 OR ABS(COALESCE(SUM(d.debit),0) - COALESCE(SUM(d.kredit),0)) > 0.004
    ) x");
$report($bad === 0, 'Semua jurnal aktif memiliki minimal dua baris dan seimbang', $bad . ' jurnal');
$bad = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_journal_details WHERE debit < 0 OR kredit < 0 OR (debit > 0 AND kredit > 0) OR (debit <= 0 AND kredit <= 0)');
$report($bad === 0, 'Detail jurnal hanya berisi satu sisi debit/kredit positif', $bad . ' baris');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_journal_headers h
    JOIN accounting_periods p ON p.id = h.periode_id
    WHERE h.tanggal < p.tanggal_mulai OR h.tanggal > p.tanggal_selesai");
$report($bad === 0, 'Tanggal jurnal sesuai periode yang dipilih', $bad . ' jurnal');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_journal_headers r
    LEFT JOIN accounting_journal_headers o ON o.id = r.reversal_of_id
    WHERE r.reversal_of_id IS NOT NULL AND r.deleted_at IS NULL
      AND (r.status <> 'approved' OR o.id IS NULL OR o.status <> 'approved' OR o.deleted_at IS NOT NULL)");
$report($bad === 0, 'Jurnal reversal valid dan merujuk jurnal approved', $bad . ' reversal');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM (
        SELECT reversal_of_id FROM accounting_journal_headers
        WHERE reversal_of_id IS NOT NULL AND deleted_at IS NULL
        GROUP BY reversal_of_id HAVING COUNT(*) > 1
    ) x");
$report($bad === 0, 'Tidak ada reversal ganda untuk jurnal yang sama', $bad . ' jurnal');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_integration_events e
    LEFT JOIN accounting_journal_headers h ON h.id = e.journal_id
    WHERE e.status = 'posted' AND (e.journal_id IS NULL OR h.id IS NULL)");
$report($bad === 0, 'Event integrasi posted memiliki jurnal yang valid', $bad . ' event');
$bad = (int) accounting_validate_scalar($pdo, "SELECT COUNT(*) FROM accounting_integration_events WHERE status = 'failed' AND (error_message IS NULL OR error_message = '')");
$report($bad === 0, 'Event integrasi failed memiliki pesan error', $bad . ' event');

// 6. Kas/bank dan rekonsiliasi
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_cash_transactions ct
    LEFT JOIN accounting_journal_headers h ON h.id = ct.journal_id
    WHERE ct.status = 'posted' AND (ct.journal_id IS NULL OR h.id IS NULL)");
$report($bad === 0, 'Transaksi kas/bank posted memiliki jurnal', $bad . ' transaksi');
$bad = (int) accounting_validate_scalar($pdo, "
    SELECT COUNT(*) FROM accounting_cash_transactions ct
    JOIN accounting_journal_headers h ON h.id = ct.journal_id
    WHERE ct.status = 'void' AND h.status = 'approved' AND h.deleted_at IS NULL
      AND NOT EXISTS (SELECT 1 FROM accounting_journal_headers r WHERE r.reversal_of_id = h.id AND r.deleted_at IS NULL)");
$report($bad === 0, 'Transaksi kas/bank void atas jurnal approved memiliki reversal', $bad . ' transaksi');
$bad = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_bank_reconciliations WHERE tanggal_mulai > tanggal_selesai');
$report($bad === 0, 'Rentang tanggal rekonsiliasi bank valid', $bad . ' rekonsiliasi');
$bad = (int) accounting_validate_scalar($pdo, "SELECT COUNT(*) FROM accounting_bank_reconciliations WHERE status = 'selesai' AND ABS(selisih - (saldo_buku - saldo_statement)) > 0.004");
$report($bad === 0, 'Rekonsiliasi selesai memiliki selisih yang konsisten', $bad . ' rekonsiliasi');

// 7. File lampiran jurnal
$base = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'accounting' . DIRECTORY_SEPARATOR . 'journal';
$base_real = realpath($base);
$bad_files = 0;
$att_count = (int) accounting_validate_scalar($pdo, 'SELECT COUNT(*) FROM accounting_journal_attachments');
if ($att_count > 0) {
    foreach (accounting_validate_rows($pdo, 'SELECT id, path_file FROM accounting_journal_attachments') as $att) {
        $rel = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, (string) $att['path_file']);
        $abs = dirname(__DIR__) . DIRECTORY_SEPARATOR . $rel;
        $real = realpath($abs);
        if ($base_real === false || $real === false || strpos($real, $base_real . DIRECTORY_SEPARATOR) !== 0 || !is_file($real)) {
            $bad_files++;
        }
    }
}
$report($bad_files === 0, 'File lampiran jurnal tersedia di folder upload', $att_count . ' lampiran, ' . $bad_files . ' bermasalah');

echo "\nRingkasan: " . $passed . " lolos, " . $failed . " gagal.\n";
exit($failed > 0 ? 1 : 0);
