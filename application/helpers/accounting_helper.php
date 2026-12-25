<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Helper modul Sistem Akuntansi.
 * Berisi RBAC permission, format angka/tanggal Indonesia, parsing nominal,
 * dan utilitas validasi yang dipakai controller, model, view, dan CLI test.
 */

function accounting_user_id()
{
    $ci = get_instance();
    return (int) $ci->session->userdata('id');
}

function accounting_role_id()
{
    $ci = get_instance();
    return (int) $ci->session->userdata('role_id');
}

/**
 * Cek permission akuntansi berbasis role.
 * Role 1 (admin) selalu memiliki akses penuh.
 * Mapping tersimpan di accounting_role_permissions (tidak mengubah tabel auth lama).
 */
function accounting_can($permission)
{
    static $cache = array();
    $ci = get_instance();
    $role_id = accounting_role_id();
    if ($role_id === 1) {
        return TRUE;
    }
    if (!$role_id) {
        return FALSE;
    }
    $permission = (string) $permission;
    if (isset($cache[$role_id][$permission])) {
        return $cache[$role_id][$permission];
    }
    if (!isset($cache[$role_id])) {
        $cache[$role_id] = array();
    }
    if (!$ci->db->table_exists('accounting_permissions') || !$ci->db->table_exists('accounting_role_permissions')) {
        $cache[$role_id][$permission] = FALSE;
        return FALSE;
    }
    $found = $ci->db
        ->select('p.permission_key')
        ->from('accounting_permissions p')
        ->join('accounting_role_permissions rp', 'rp.permission_id = p.id')
        ->where('rp.role_id', $role_id)
        ->where('p.permission_key', $permission)
        ->count_all_results() > 0;
    $cache[$role_id][$permission] = $found;
    return $found;
}

/**
 * Wajib memiliki permission. Jika tidak, redirect dengan flashdata.
 */
function accounting_require($permission, $redirect = 'portal')
{
    if (accounting_can($permission)) {
        return TRUE;
    }
    $ci = get_instance();
    $message = '<div class="alert alert-danger" role="alert">Anda tidak memiliki hak akses <strong>'
        . html_escape($permission) . '</strong> pada modul akuntansi.</div>';
    if ($ci->input->is_ajax_request()) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(array('status' => 'error', 'message' => strip_tags($message)));
        exit;
    }
    $ci->session->set_flashdata('message', $message);
    redirect(site_url($redirect));
    return FALSE;
}

/**
 * Format nominal Rupiah Indonesia. Nol ditampilkan sebagai "0".
 */
function accounting_money($value, $decimals = 2)
{
    if ($value === NULL || $value === '') {
        return '0';
    }
    $v = (float) $value;
    if (abs($v) < 0.005) {
        return '0';
    }
    return number_format($v, (int) $decimals, ',', '.');
}

/**
 * Format angka bulat / desimal tanpa simbol mata uang.
 */
function accounting_number($value, $decimals = 0)
{
    if ($value === NULL || $value === '') {
        return '0';
    }
    $v = (float) $value;
    if (abs($v) < 0.0000005) {
        return '0';
    }
    return number_format($v, (int) $decimals, ',', '.');
}

/**
 * Format tanggal Indonesia d/m/Y.
 */
function accounting_date_id($date, $fallback = '-')
{
    if (empty($date) || $date === '0000-00-00' || $date === '0000-00-00 00:00:00') {
        return $fallback;
    }
    $ts = strtotime($date);
    if ($ts === FALSE) {
        return $fallback;
    }
    return date('d/m/Y', $ts);
}

/**
 * Format tanggal & jam Indonesia.
 */
function accounting_datetime_id($datetime, $fallback = '-')
{
    if (empty($datetime) || strpos($datetime, '0000-00-00') === 0) {
        return $fallback;
    }
    $ts = strtotime($datetime);
    if ($ts === FALSE) {
        return $fallback;
    }
    return date('d/m/Y H:i', $ts);
}

/**
 * Validasi tanggal Y-m-d.
 */
function accounting_valid_date($date)
{
    if (!is_string($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return FALSE;
    }
    $dt = DateTime::createFromFormat('!Y-m-d', $date);
    return $dt && $dt->format('Y-m-d') === $date;
}

/**
 * Parse nominal dari input form (mendukung "1.500.000,50", "1500000.50", "1,500.50").
 * Mengembalikan float atau FALSE jika bukan angka valid.
 */
function accounting_parse_decimal($value)
{
    if (is_int($value) || is_float($value)) {
        return round((float) $value, 2);
    }
    $s = trim((string) $value);
    if ($s === '') {
        return 0.0;
    }
    $s = preg_replace('/\s+/', '', $s);
    $s = preg_replace('/^rp\.?/i', '', $s);
    $s = preg_replace('/[^0-9,\.\-]/', '', $s);
    if ($s === '' || !preg_match('/^-?\d/', $s)) {
        return FALSE;
    }
    $has_dot = strpos($s, '.') !== FALSE;
    $has_comma = strpos($s, ',') !== FALSE;
    if ($has_dot && $has_comma) {
        if (strrpos($s, ',') > strrpos($s, '.')) {
            $s = str_replace('.', '', $s);
            $s = str_replace(',', '.', $s);
        } else {
            $s = str_replace(',', '', $s);
        }
    } elseif ($has_comma) {
        $s = str_replace(',', '.', $s);
    } elseif ($has_dot) {
        if (preg_match('/^-?\d{1,3}(\.\d{3})+$/', $s)) {
            $s = str_replace('.', '', $s);
        }
    }
    if (!is_numeric($s)) {
        return FALSE;
    }
    return round((float) $s, 2);
}

/**
 * Konversi nominal ke string DECIMAL(18,2) yang aman untuk query builder.
 */
function accounting_decimal_db($value)
{
    $v = is_string($value) ? accounting_parse_decimal($value) : (float) $value;
    if ($v === FALSE) {
        return '0.00';
    }
    return number_format(round((float) $v, 2), 2, '.', '');
}

/**
 * Saldo normal standar berdasarkan tipe akun.
 */
function accounting_default_saldo_normal($tipe)
{
    $map = array(
        'aset' => 'debit',
        'kewajiban' => 'kredit',
        'ekuitas' => 'kredit',
        'pendapatan' => 'kredit',
        'beban' => 'debit',
    );
    return isset($map[$tipe]) ? $map[$tipe] : NULL;
}

/**
 * Validasi saldo normal terhadap tipe akun (kontra dibalik).
 */
function accounting_saldo_normal_valid($tipe, $saldo_normal, $is_kontra = 0)
{
    $default = accounting_default_saldo_normal($tipe);
    if (!$default) {
        return FALSE;
    }
    if ((int) $is_kontra === 1) {
        return $saldo_normal === ($default === 'debit' ? 'kredit' : 'debit');
    }
    return $saldo_normal === $default;
}

function accounting_tipe_label($tipe)
{
    $map = array(
        'aset' => 'ASET',
        'kewajiban' => 'KEWAJIBAN',
        'ekuitas' => 'EKUITAS',
        'pendapatan' => 'PENDAPATAN',
        'beban' => 'BEBAN',
    );
    return isset($map[$tipe]) ? $map[$tipe] : strtoupper((string) $tipe);
}

function accounting_status_badge($status)
{
    $map = array(
        'draft' => array('secondary', 'Draft'),
        'submitted' => array('warning', 'Submitted'),
        'approved' => array('success', 'Approved'),
        'rejected' => array('danger', 'Rejected'),
        'open' => array('success', 'Open'),
        'closed' => array('secondary', 'Closed'),
        'posted' => array('success', 'Posted'),
        'void' => array('danger', 'Void'),
        'selesai' => array('success', 'Selesai'),
        'pending' => array('warning', 'Pending'),
        'failed' => array('danger', 'Failed'),
        'active' => array('success', 'Active'),
        'inactive' => array('secondary', 'Inactive'),
    );
    $key = strtolower((string) $status);
    if (isset($map[$key])) {
        return '<span class="badge badge-' . $map[$key][0] . '">' . html_escape($map[$key][1]) . '</span>';
    }
    return '<span class="badge badge-light">' . html_escape($status) . '</span>';
}

/**
 * Ekstensi lampiran jurnal yang diizinkan.
 */
function accounting_allowed_attachment_ext()
{
    return array('pdf', 'jpg', 'jpeg', 'png');
}

function accounting_upload_error_message($code)
{
    $map = array(
        UPLOAD_ERR_INI_SIZE => 'Ukuran file melebihi batas upload server.',
        UPLOAD_ERR_FORM_SIZE => 'Ukuran file melebihi batas form.',
        UPLOAD_ERR_PARTIAL => 'File hanya terunggah sebagian.',
        UPLOAD_ERR_NO_FILE => 'Tidak ada file yang diunggah.',
        UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara upload tidak tersedia.',
        UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk.',
        UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP.',
    );
    return isset($map[$code]) ? $map[$code] : 'Terjadi kesalahan upload.';
}

/**
 * Nama bulan Indonesia.
 */
function accounting_bulan_nama($bulan)
{
    $nama = array(
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    );
    return isset($nama[(int) $bulan]) ? $nama[(int) $bulan] : '';
}
