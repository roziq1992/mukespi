<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Accounting_service
 * -----------------------------------------------------------------
 * Service inti double-entry accounting:
 * - validasi jurnal (min 2 baris, akun posting, debit = kredit)
 * - validasi periode terbuka
 * - generate nomor jurnal unik (row lock pada accounting_sequences)
 * - create/update/submit/approve/reject/reverse/delete draft
 * - hook integrasi idempotent untuk modul sumber lain
 *
 * Semua operasi uang memakai DECIMAL(18,2) dan pembandingan integer sen.
 */
class Accounting_service
{
    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->database();
        $this->CI->load->helper('accounting');
    }

    // ------------------------------------------------------------------
    // Numbering
    // ------------------------------------------------------------------

    /**
     * Buat nomor unik berikutnya. Harus dipanggil di dalam transaksi DB.
     * Format: PREFIX-YYYYMM-000001
     */
    public function next_number($prefix, $date, $pad = 6)
    {
        $prefix = strtoupper(preg_replace('/[^A-Za-z0-9\-]/', '', (string) $prefix));
        if ($prefix === '') {
            throw new Exception('Prefiks nomor tidak valid.');
        }
        $ts = strtotime($date);
        if ($ts === FALSE) {
            $ts = time();
        }
        $key = $prefix . '-' . date('Ym', $ts);

        $this->CI->db->query(
            'INSERT IGNORE INTO accounting_sequences (sequence_key, last_number, updated_at) VALUES (?, 0, NOW())',
            array($key)
        );
        $sql = $this->CI->db
            ->select('id, last_number')
            ->where('sequence_key', $key)
            ->get_compiled_select('accounting_sequences') . ' FOR UPDATE';
        $row = $this->CI->db->query($sql)->row();
        if (!$row) {
            throw new Exception('Gagal mengunci sequence nomor ' . $key);
        }
        $next = (int) $row->last_number + 1;
        $this->CI->db->where('id', (int) $row->id)->update('accounting_sequences', array(
            'last_number' => $next,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return $key . '-' . str_pad((string) $next, (int) $pad, '0', STR_PAD_LEFT);
    }

    // ------------------------------------------------------------------
    // Validasi
    // ------------------------------------------------------------------

    public function get_open_period($tanggal)
    {
        if (!accounting_valid_date($tanggal)) {
            throw new Exception('Tanggal jurnal tidak valid.');
        }
        $period = $this->CI->db
            ->where('tanggal_mulai <=', $tanggal)
            ->where('tanggal_selesai >=', $tanggal)
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('accounting_periods')
            ->row();
        if (!$period) {
            throw new Exception('Periode akuntansi untuk tanggal ' . accounting_date_id($tanggal) . ' belum dibuat.');
        }
        if ($period->status !== 'open') {
            throw new Exception('Periode ' . $period->nama . ' sudah ditutup. Transaksi tidak diizinkan.');
        }
        return $period;
    }

    /**
     * @return array baris jurnal yang sudah dinormalisasi (string DECIMAL)
     */
    public function validate_lines($lines)
    {
        if (!is_array($lines) || count($lines) < 2) {
            throw new Exception('Jurnal minimal memiliki dua baris detail.');
        }
        $normalized = array();
        $total_debit = 0;
        $total_kredit = 0;
        $account_ids = array();

        foreach ($lines as $idx => $line) {
            $akun_id = isset($line['akun_id']) ? (int) $line['akun_id'] : 0;
            if ($akun_id <= 0) {
                throw new Exception('Baris ' . ($idx + 1) . ': akun belum dipilih.');
            }
            $debit = accounting_parse_decimal(isset($line['debit']) ? $line['debit'] : '0');
            $kredit = accounting_parse_decimal(isset($line['kredit']) ? $line['kredit'] : '0');
            if ($debit === FALSE || $kredit === FALSE) {
                throw new Exception('Baris ' . ($idx + 1) . ': nominal debit/kredit tidak valid.');
            }
            if ($debit < 0 || $kredit < 0) {
                throw new Exception('Baris ' . ($idx + 1) . ': nominal tidak boleh negatif.');
            }
            if ($debit > 0 && $kredit > 0) {
                throw new Exception('Baris ' . ($idx + 1) . ': satu baris hanya boleh berisi debit atau kredit.');
            }
            if ($debit <= 0 && $kredit <= 0) {
                throw new Exception('Baris ' . ($idx + 1) . ': nominal debit/kredit harus lebih dari 0.');
            }
            $debit_str = accounting_decimal_db($debit);
            $kredit_str = accounting_decimal_db($kredit);
            $total_debit += $this->_to_cents($debit_str);
            $total_kredit += $this->_to_cents($kredit_str);
            $account_ids[$akun_id] = TRUE;
            $normalized[] = array(
                'akun_id' => $akun_id,
                'keterangan' => isset($line['keterangan']) ? trim((string) $line['keterangan']) : '',
                'debit' => $debit_str,
                'kredit' => $kredit_str,
                'unit_id' => !empty($line['unit_id']) ? (int) $line['unit_id'] : NULL,
                'partner_id' => !empty($line['partner_id']) ? (int) $line['partner_id'] : NULL,
                'cost_center_id' => !empty($line['cost_center_id']) ? (int) $line['cost_center_id'] : NULL,
                'referensi' => isset($line['referensi']) ? trim((string) $line['referensi']) : '',
            );
        }

        if ($total_debit <= 0 || $total_kredit <= 0) {
            throw new Exception('Total debit dan kredit harus lebih dari 0.');
        }
        if ($total_debit !== $total_kredit) {
            throw new Exception(
                'Jurnal tidak seimbang: total debit ' . accounting_money($total_debit / 100)
                . ' tidak sama dengan total kredit ' . accounting_money($total_kredit / 100) . '.'
            );
        }

        $accounts = $this->CI->db
            ->where_in('id', array_keys($account_ids))
            ->get('accounting_coa')
            ->result();

        if (count($accounts) !== count($account_ids)) {
            throw new Exception('Terdapat akun COA yang tidak ditemukan.');
        }
        foreach ($accounts as $acc) {
            if ($acc->deleted_at !== NULL) {
                throw new Exception('Akun ' . $acc->kode . ' telah dihapus dan tidak dapat diposting.');
            }
            if ((int) $acc->is_active !== 1) {
                throw new Exception('Akun ' . $acc->kode . ' tidak aktif.');
            }
            if ((int) $acc->is_posting !== 1) {
                throw new Exception('Akun ' . $acc->kode . ' - ' . $acc->nama . ' adalah akun induk/non-posting dan tidak boleh diposting.');
            }
            $has_child = $this->CI->db
                ->where('induk_id', (int) $acc->id)
                ->where('deleted_at IS NULL', NULL, FALSE)
                ->count_all_results('accounting_coa') > 0;
            if ($has_child) {
                throw new Exception('Akun ' . $acc->kode . ' memiliki sub-akun sehingga tidak boleh diposting.');
            }
        }

        return $normalized;
    }

    protected function _to_cents($decimal_string)
    {
        $s = str_replace('.', '', (string) $decimal_string);
        if ($s === '' || !preg_match('/^\d+$/', $s)) {
            return 0;
        }
        return (int) $s;
    }

    // ------------------------------------------------------------------
    // Create / update
    // ------------------------------------------------------------------

    public function create_journal($data, $lines, $manage_transaction = TRUE)
    {
        if ($manage_transaction) {
            $this->CI->db->trans_begin();
        }
        try {
            $id = $this->_create_journal_internal($data, $lines);
            if ($manage_transaction) {
                if ($this->CI->db->trans_status() === FALSE) {
                    throw new Exception('Terjadi kesalahan database saat menyimpan jurnal.');
                }
                $this->CI->db->trans_commit();
            }
            return $id;
        } catch (Exception $e) {
            if ($manage_transaction) {
                $this->CI->db->trans_rollback();
            }
            throw $e;
        }
    }

    protected function _create_journal_internal($data, $lines)
    {
        $tanggal = isset($data['tanggal']) ? trim((string) $data['tanggal']) : '';
        $period = $this->get_open_period($tanggal);
        $deskripsi = isset($data['deskripsi']) ? trim((string) $data['deskripsi']) : '';
        if ($deskripsi === '') {
            throw new Exception('Deskripsi jurnal wajib diisi.');
        }
        if (function_exists('mb_substr')) {
            $deskripsi = mb_substr($deskripsi, 0, 500);
        } else {
            $deskripsi = substr($deskripsi, 0, 500);
        }

        $normalized = $this->validate_lines($lines);
        $now = date('Y-m-d H:i:s');
        $user_id = !empty($data['dibuat_oleh']) ? (int) $data['dibuat_oleh'] : (int) $this->CI->session->userdata('id');

        $status = isset($data['status']) ? strtolower((string) $data['status']) : 'draft';
        if (!in_array($status, array('draft', 'submitted', 'approved'), TRUE)) {
            $status = 'draft';
        }
        $nomor = isset($data['nomor_jurnal']) && trim((string) $data['nomor_jurnal']) !== ''
            ? trim((string) $data['nomor_jurnal'])
            : $this->next_number('JU', $tanggal);

        $exists = $this->CI->db->where('nomor_jurnal', $nomor)->count_all_results('accounting_journal_headers') > 0;
        if ($exists) {
            throw new Exception('Nomor jurnal ' . $nomor . ' sudah digunakan.');
        }

        $header = array(
            'nomor_jurnal' => $nomor,
            'tanggal' => $tanggal,
            'periode_id' => (int) $period->id,
            'sumber' => isset($data['sumber']) && trim((string) $data['sumber']) !== '' ? substr(trim((string) $data['sumber']), 0, 80) : 'manual',
            'referensi' => isset($data['referensi']) && trim((string) $data['referensi']) !== '' ? substr(trim((string) $data['referensi']), 0, 120) : NULL,
            'deskripsi' => $deskripsi,
            'status' => $status,
            'dibuat_oleh' => $user_id ?: NULL,
            'disetujui_oleh' => $status === 'approved' ? ($user_id ?: NULL) : NULL,
            'tanggal_disetujui' => $status === 'approved' ? $now : NULL,
            'reversal_of_id' => !empty($data['reversal_of_id']) ? (int) $data['reversal_of_id'] : NULL,
            'created_at' => $now,
            'updated_at' => $now,
            'deleted_at' => NULL,
        );
        $this->CI->db->insert('accounting_journal_headers', $header);
        $journal_id = (int) $this->CI->db->insert_id();
        if ($journal_id <= 0) {
            throw new Exception('Gagal menyimpan header jurnal.');
        }
        $this->_insert_details($journal_id, $normalized, $now);
        $this->_log($journal_id, 'created', 'Jurnal dibuat dengan status ' . $status, $user_id);
        return $journal_id;
    }

    protected function _insert_details($journal_id, $normalized, $now)
    {
        foreach ($normalized as $line) {
            $this->CI->db->insert('accounting_journal_details', array(
                'journal_id' => (int) $journal_id,
                'akun_id' => (int) $line['akun_id'],
                'keterangan' => $line['keterangan'] !== '' ? substr($line['keterangan'], 0, 255) : NULL,
                'debit' => $line['debit'],
                'kredit' => $line['kredit'],
                'unit_id' => $line['unit_id'],
                'partner_id' => $line['partner_id'],
                'cost_center_id' => $line['cost_center_id'],
                'referensi' => $line['referensi'] !== '' ? substr($line['referensi'], 0, 120) : NULL,
                'created_at' => $now,
                'updated_at' => $now,
            ));
        }
    }

    public function update_draft($id, $data, $lines, $user_id, $manage_transaction = TRUE)
    {
        if ($manage_transaction) {
            $this->CI->db->trans_begin();
        }
        try {
            $header = $this->_lock_header($id);
            if (!$header) {
                throw new Exception('Jurnal tidak ditemukan.');
            }
            if ($header->deleted_at !== NULL) {
                throw new Exception('Jurnal sudah dihapus.');
            }
            if (!in_array($header->status, array('draft', 'rejected'), TRUE)) {
                throw new Exception('Jurnal berstatus ' . $header->status . ' tidak dapat diubah.');
            }
            $old_period = $this->CI->db->get_where('accounting_periods', array('id' => (int) $header->periode_id))->row();
            if ($old_period && $old_period->status !== 'open') {
                throw new Exception('Periode jurnal sudah ditutup. Jurnal tidak dapat diubah.');
            }
            $tanggal = isset($data['tanggal']) ? trim((string) $data['tanggal']) : '';
            $period = $this->get_open_period($tanggal);
            $deskripsi = isset($data['deskripsi']) ? trim((string) $data['deskripsi']) : '';
            if ($deskripsi === '') {
                throw new Exception('Deskripsi jurnal wajib diisi.');
            }
            $normalized = $this->validate_lines($lines);
            $now = date('Y-m-d H:i:s');

            $this->CI->db->where('id', (int) $header->id)->update('accounting_journal_headers', array(
                'tanggal' => $tanggal,
                'periode_id' => (int) $period->id,
                'sumber' => isset($data['sumber']) && trim((string) $data['sumber']) !== '' ? substr(trim((string) $data['sumber']), 0, 80) : $header->sumber,
                'referensi' => isset($data['referensi']) && trim((string) $data['referensi']) !== '' ? substr(trim((string) $data['referensi']), 0, 120) : NULL,
                'deskripsi' => substr($deskripsi, 0, 500),
                'status' => 'draft',
                'updated_at' => $now,
            ));
            $this->CI->db->where('journal_id', (int) $header->id)->delete('accounting_journal_details');
            $this->_insert_details((int) $header->id, $normalized, $now);
            $this->_log((int) $header->id, 'updated', 'Jurnal diperbarui', $user_id);

            if ($manage_transaction) {
                if ($this->CI->db->trans_status() === FALSE) {
                    throw new Exception('Terjadi kesalahan database saat memperbarui jurnal.');
                }
                $this->CI->db->trans_commit();
            }
            return TRUE;
        } catch (Exception $e) {
            if ($manage_transaction) {
                $this->CI->db->trans_rollback();
            }
            throw $e;
        }
    }

    // ------------------------------------------------------------------
    // Workflow status
    // ------------------------------------------------------------------

    public function submit_journal($id, $user_id)
    {
        $this->CI->db->trans_begin();
        try {
            $header = $this->_lock_header($id);
            if (!$header || $header->deleted_at !== NULL) {
                throw new Exception('Jurnal tidak ditemukan.');
            }
            if (!in_array($header->status, array('draft', 'rejected'), TRUE)) {
                throw new Exception('Hanya jurnal draft/rejected yang dapat diajukan.');
            }
            $period = $this->CI->db->get_where('accounting_periods', array('id' => (int) $header->periode_id))->row();
            if (!$period || $period->status !== 'open') {
                throw new Exception('Periode jurnal sudah ditutup.');
            }
            $this->_assert_balanced($header->id);
            $this->CI->db->where('id', (int) $header->id)->update('accounting_journal_headers', array(
                'status' => 'submitted',
                'updated_at' => date('Y-m-d H:i:s'),
            ));
            $this->_log((int) $header->id, 'submitted', 'Jurnal diajukan untuk persetujuan', $user_id);
            if ($this->CI->db->trans_status() === FALSE) {
                throw new Exception('Gagal mengajukan jurnal.');
            }
            $this->CI->db->trans_commit();
            return TRUE;
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            throw $e;
        }
    }

    public function approve_journal($id, $user_id)
    {
        $this->CI->db->trans_begin();
        try {
            $header = $this->_lock_header($id);
            if (!$header || $header->deleted_at !== NULL) {
                throw new Exception('Jurnal tidak ditemukan.');
            }
            if ($header->status !== 'submitted') {
                throw new Exception('Hanya jurnal berstatus submitted yang dapat disetujui.');
            }
            $period = $this->CI->db->get_where('accounting_periods', array('id' => (int) $header->periode_id))->row();
            if (!$period || $period->status !== 'open') {
                throw new Exception('Periode jurnal sudah ditutup. Jurnal tidak dapat disetujui.');
            }
            $details = $this->CI->db
                ->where('journal_id', (int) $header->id)
                ->get('accounting_journal_details')->result_array();
            $lines = array();
            foreach ($details as $d) {
                $lines[] = array(
                    'akun_id' => $d['akun_id'],
                    'debit' => $d['debit'],
                    'kredit' => $d['kredit'],
                );
            }
            $this->validate_lines($lines);

            $now = date('Y-m-d H:i:s');
            $this->CI->db->where('id', (int) $header->id)->update('accounting_journal_headers', array(
                'status' => 'approved',
                'disetujui_oleh' => (int) $user_id ?: NULL,
                'tanggal_disetujui' => $now,
                'updated_at' => $now,
            ));
            $this->_log((int) $header->id, 'approved', 'Jurnal disetujui', $user_id);
            if ($this->CI->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyetujui jurnal.');
            }
            $this->CI->db->trans_commit();
            return TRUE;
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            throw $e;
        }
    }

    public function reject_journal($id, $user_id, $alasan = '')
    {
        $this->CI->db->trans_begin();
        try {
            $header = $this->_lock_header($id);
            if (!$header || $header->deleted_at !== NULL) {
                throw new Exception('Jurnal tidak ditemukan.');
            }
            if ($header->status !== 'submitted') {
                throw new Exception('Hanya jurnal berstatus submitted yang dapat ditolak.');
            }
            $this->CI->db->where('id', (int) $header->id)->update('accounting_journal_headers', array(
                'status' => 'rejected',
                'updated_at' => date('Y-m-d H:i:s'),
            ));
            $this->_log((int) $header->id, 'rejected', trim($alasan) !== '' ? substr(trim($alasan), 0, 500) : 'Jurnal ditolak', $user_id);
            if ($this->CI->db->trans_status() === FALSE) {
                throw new Exception('Gagal menolak jurnal.');
            }
            $this->CI->db->trans_commit();
            return TRUE;
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            throw $e;
        }
    }

    /**
     * Reversal aman: membuat jurnal baru dengan debit/kredit ditukar.
     * Jurnal asli tetap approved (riwayat tidak dihapus), reversal juga approved
     * sehingga secara neto saldo menjadi 0 dan laporan tetap seimbang.
     */
    public function reverse_journal($id, $user_id, $tanggal = NULL, $alasan = '', $manage_transaction = TRUE)
    {
        if ($manage_transaction) {
            $this->CI->db->trans_begin();
        }
        try {
            $orig = $this->_lock_header($id);
            if (!$orig || $orig->deleted_at !== NULL) {
                throw new Exception('Jurnal asli tidak ditemukan.');
            }
            if ($orig->status !== 'approved') {
                throw new Exception('Hanya jurnal approved yang dapat dibalik (reversal).');
            }
            $exists = $this->CI->db
                ->where('reversal_of_id', (int) $orig->id)
                ->where('deleted_at IS NULL', NULL, FALSE)
                ->count_all_results('accounting_journal_headers') > 0;
            if ($exists) {
                throw new Exception('Jurnal ini sudah pernah dibalik.');
            }
            if ($tanggal === NULL || trim((string) $tanggal) === '') {
                $tanggal = date('Y-m-d');
            }
            $period = $this->get_open_period($tanggal);

            $details = $this->CI->db->where('journal_id', (int) $orig->id)->order_by('id', 'ASC')->get('accounting_journal_details')->result_array();
            if (count($details) < 2) {
                throw new Exception('Detail jurnal asli tidak lengkap.');
            }
            $now = date('Y-m-d H:i:s');
            $nomor = $this->next_number('RV', $tanggal);
            $header = array(
                'nomor_jurnal' => $nomor,
                'tanggal' => $tanggal,
                'periode_id' => (int) $period->id,
                'sumber' => 'reversal',
                'referensi' => 'REV-' . $orig->nomor_jurnal,
                'deskripsi' => 'Pembalikan jurnal ' . $orig->nomor_jurnal . ($alasan !== '' ? ' - ' . substr($alasan, 0, 300) : ''),
                'status' => 'approved',
                'dibuat_oleh' => (int) $user_id ?: NULL,
                'disetujui_oleh' => (int) $user_id ?: NULL,
                'tanggal_disetujui' => $now,
                'reversal_of_id' => (int) $orig->id,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            );
            $this->CI->db->insert('accounting_journal_headers', $header);
            $new_id = (int) $this->CI->db->insert_id();
            foreach ($details as $d) {
                $this->CI->db->insert('accounting_journal_details', array(
                    'journal_id' => $new_id,
                    'akun_id' => (int) $d['akun_id'],
                    'keterangan' => 'Reversal: ' . (string) $d['keterangan'],
                    'debit' => $d['kredit'],
                    'kredit' => $d['debit'],
                    'unit_id' => $d['unit_id'] !== NULL ? (int) $d['unit_id'] : NULL,
                    'partner_id' => $d['partner_id'] !== NULL ? (int) $d['partner_id'] : NULL,
                    'cost_center_id' => $d['cost_center_id'] !== NULL ? (int) $d['cost_center_id'] : NULL,
                    'referensi' => 'REV-' . $orig->nomor_jurnal,
                    'created_at' => $now,
                    'updated_at' => $now,
                ));
            }
            $this->_log((int) $orig->id, 'reversed', 'Dibalik dengan jurnal ' . $nomor, $user_id);
            $this->_log($new_id, 'reversal_created', 'Reversal dari jurnal ' . $orig->nomor_jurnal, $user_id);

            if ($manage_transaction) {
                if ($this->CI->db->trans_status() === FALSE) {
                    throw new Exception('Gagal membuat jurnal reversal.');
                }
                $this->CI->db->trans_commit();
            }
            return $new_id;
        } catch (Exception $e) {
            if ($manage_transaction) {
                $this->CI->db->trans_rollback();
            }
            throw $e;
        }
    }

    public function delete_draft($id, $user_id)
    {
        $this->CI->db->trans_begin();
        try {
            $header = $this->_lock_header($id);
            if (!$header || $header->deleted_at !== NULL) {
                throw new Exception('Jurnal tidak ditemukan.');
            }
            if (!in_array($header->status, array('draft', 'rejected'), TRUE)) {
                throw new Exception('Hanya jurnal draft/rejected yang dapat dihapus.');
            }
            $period = $this->CI->db->get_where('accounting_periods', array('id' => (int) $header->periode_id))->row();
            if ($period && $period->status !== 'open') {
                throw new Exception('Periode jurnal sudah ditutup. Jurnal tidak dapat dihapus.');
            }
            $now = date('Y-m-d H:i:s');
            $this->CI->db->where('id', (int) $header->id)->update('accounting_journal_headers', array(
                'deleted_at' => $now,
                'updated_at' => $now,
            ));
            $this->_log((int) $header->id, 'deleted', 'Jurnal draft dihapus (soft delete)', $user_id);
            if ($this->CI->db->trans_status() === FALSE) {
                throw new Exception('Gagal menghapus jurnal.');
            }
            $this->CI->db->trans_commit();
            return TRUE;
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            throw $e;
        }
    }

    // ------------------------------------------------------------------
    // Integrasi modul sumber lain (idempotent)
    // ------------------------------------------------------------------

    /**
     * Terima event dari modul lain dan buat jurnal otomatis.
     * Idempotent berdasarkan (sumber, referensi). Event dicatat di
     * accounting_integration_events. Status jurnal default submitted.
     *
     * @param string $sumber  contoh: pembayaran_pasien, bpjs, pembelian_obat
     * @param string $referensi nomor/referensi unik dari modul sumber
     * @param string $tanggal Y-m-d
     * @param string $deskripsi
     * @param array  $lines format sama dengan create_journal
     * @param array  $options (status, dibuat_oleh, nomor_jurnal)
     */
    public function post_integration($sumber, $referensi, $tanggal, $deskripsi, $lines, $options = array())
    {
        $sumber = substr(trim((string) $sumber), 0, 80);
        $referensi = substr(trim((string) $referensi), 0, 120);
        if ($sumber === '' || $referensi === '') {
            throw new Exception('Sumber dan referensi integrasi wajib diisi.');
        }
        $now = date('Y-m-d H:i:s');
        $user_id = !empty($options['dibuat_oleh']) ? (int) $options['dibuat_oleh'] : (int) $this->CI->session->userdata('id');
        $existing = $this->CI->db
            ->where('sumber', $sumber)
            ->where('referensi', $referensi)
            ->get('accounting_integration_events')->row();
        if ($existing && $existing->status === 'posted' && $existing->journal_id) {
            return (int) $existing->journal_id;
        }
        if ($existing) {
            $event_id = (int) $existing->id;
            $this->CI->db->where('id', $event_id)->update('accounting_integration_events', array(
                'tanggal' => $tanggal,
                'payload' => json_encode($lines),
                'status' => 'pending',
                'journal_id' => NULL,
                'error_message' => NULL,
                'updated_at' => $now,
            ));
        } else {
            $this->CI->db->insert('accounting_integration_events', array(
                'sumber' => $sumber,
                'referensi' => $referensi,
                'tanggal' => $tanggal,
                'payload' => json_encode($lines),
                'status' => 'pending',
                'created_by' => $user_id ?: NULL,
                'created_at' => $now,
                'updated_at' => $now,
            ));
            $event_id = (int) $this->CI->db->insert_id();
        }
        if ($event_id <= 0) {
            throw new Exception('Gagal mencatat event integrasi.');
        }

        $this->CI->db->trans_begin();
        try {
            $data = array(
                'tanggal' => $tanggal,
                'deskripsi' => $deskripsi,
                'sumber' => $sumber,
                'referensi' => $referensi,
                'status' => isset($options['status']) ? $options['status'] : 'submitted',
                'dibuat_oleh' => $user_id,
            );
            if (!empty($options['nomor_jurnal'])) {
                $data['nomor_jurnal'] = $options['nomor_jurnal'];
            }
            $journal_id = $this->_create_journal_internal($data, $lines);

            $this->CI->db->where('id', $event_id)->update('accounting_integration_events', array(
                'status' => 'posted',
                'journal_id' => $journal_id,
                'error_message' => NULL,
                'updated_at' => date('Y-m-d H:i:s'),
            ));
            if ($this->CI->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyimpan event integrasi.');
            }
            $this->CI->db->trans_commit();
            return $journal_id;
        } catch (Exception $e) {
            $this->CI->db->trans_rollback();
            $this->CI->db->where('id', $event_id)->update('accounting_integration_events', array(
                'status' => 'failed',
                'error_message' => substr($e->getMessage(), 0, 500),
                'updated_at' => date('Y-m-d H:i:s'),
            ));
            throw $e;
        }
    }

    // ------------------------------------------------------------------
    // Internal helpers
    // ------------------------------------------------------------------

    protected function _lock_header($id)
    {
        $sql = $this->CI->db
            ->where('id', (int) $id)
            ->get_compiled_select('accounting_journal_headers') . ' FOR UPDATE';
        return $this->CI->db->query($sql)->row();
    }

    protected function _assert_balanced($journal_id)
    {
        $details = $this->CI->db
            ->select('akun_id, debit, kredit')
            ->where('journal_id', (int) $journal_id)
            ->get('accounting_journal_details')->result_array();
        $lines = array();
        foreach ($details as $d) {
            $lines[] = array('akun_id' => $d['akun_id'], 'debit' => $d['debit'], 'kredit' => $d['kredit']);
        }
        $this->validate_lines($lines);
    }

    public function _log($journal_id, $aksi, $keterangan, $user_id)
    {
        $this->CI->db->insert('accounting_journal_logs', array(
            'journal_id' => (int) $journal_id,
            'aksi' => substr((string) $aksi, 0, 50),
            'keterangan' => substr((string) $keterangan, 0, 500),
            'user_id' => (int) $user_id ?: NULL,
            'created_at' => date('Y-m-d H:i:s'),
        ));
    }
}
