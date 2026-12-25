<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Cash_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
        $this->load->library('Accounting_service');
    }

    public function get_accounts($jenis = '', $only_active = TRUE)
    {
        $this->db->select('ca.*, c.kode AS coa_kode, c.nama AS coa_nama, cc.nama AS cost_center_nama');
        $this->db->from('accounting_cash_accounts ca');
        $this->db->join('accounting_coa c', 'c.id = ca.coa_id', 'left');
        $this->db->join('accounting_cost_centers cc', 'cc.id = ca.cost_center_id', 'left');
        if ($only_active) {
            $this->db->where('ca.is_active', 1);
        }
        if (in_array($jenis, array('kas', 'bank'), TRUE)) {
            $this->db->where('ca.jenis', $jenis);
        }
        return $this->db->order_by('ca.jenis', 'ASC')->order_by('ca.kode', 'ASC')->get()->result();
    }

    public function get_account($id)
    {
        return $this->db
            ->select('ca.*, c.kode AS coa_kode, c.nama AS coa_nama, c.saldo_normal, cc.nama AS cost_center_nama')
            ->from('accounting_cash_accounts ca')
            ->join('accounting_coa c', 'c.id = ca.coa_id', 'left')
            ->join('accounting_cost_centers cc', 'cc.id = ca.cost_center_id', 'left')
            ->where('ca.id', (int) $id)
            ->get()->row();
    }

    /**
     * Saldo berjalan akun kas/bank dari jurnal approved.
     */
    public function get_balance($coa_id, $sampai = NULL)
    {
        $this->db->select('COALESCE(SUM(d.debit - d.kredit), 0) AS saldo', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('d.akun_id', (int) $coa_id);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        if ($sampai && accounting_valid_date($sampai)) {
            $this->db->where('h.tanggal <=', $sampai);
        }
        $row = $this->db->get()->row();
        return $row ? (float) $row->saldo : 0.0;
    }

    public function count_transactions($filters = array())
    {
        $this->db->from('accounting_cash_transactions t');
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_transactions($filters = array(), $limit = 20, $offset = 0)
    {
        $this->db->select('t.*, ca.nama AS cash_nama, ca.kode AS cash_kode, ta.nama AS target_nama, '
            . 'c.kode AS lawan_kode, c.nama AS lawan_nama, p.nama AS partner_nama, '
            . 'h.nomor_jurnal, h.status AS journal_status, u.name AS dibuat_nama');
        $this->db->from('accounting_cash_transactions t');
        $this->db->join('accounting_cash_accounts ca', 'ca.id = t.cash_account_id', 'left');
        $this->db->join('accounting_cash_accounts ta', 'ta.id = t.target_cash_account_id', 'left');
        $this->db->join('accounting_coa c', 'c.id = t.coa_lawan_id', 'left');
        $this->db->join('accounting_partners p', 'p.id = t.partner_id', 'left');
        $this->db->join('accounting_journal_headers h', 'h.id = t.journal_id', 'left');
        $this->db->join('users u', 'u.id = t.created_by', 'left');
        $this->_apply_filters($filters);
        $this->db->order_by('t.tanggal', 'DESC')->order_by('t.id', 'DESC');
        if ((int) $limit > 0) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    protected function _apply_filters($filters)
    {
        $this->db->where('t.deleted_at IS NULL', NULL, FALSE);
        if (!empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $this->db->group_start();
            $this->db->like('t.nomor_bukti', $q);
            $this->db->or_like('t.deskripsi', $q);
            $this->db->or_like('t.referensi', $q);
            $this->db->group_end();
        }
        if (!empty($filters['jenis']) && in_array($filters['jenis'], array('penerimaan', 'pengeluaran', 'transfer'), TRUE)) {
            $this->db->where('t.jenis', $filters['jenis']);
        }
        if (!empty($filters['status']) && in_array($filters['status'], array('draft', 'posted', 'void'), TRUE)) {
            $this->db->where('t.status', $filters['status']);
        }
        if (!empty($filters['cash_account_id'])) {
            $this->db->where('t.cash_account_id', (int) $filters['cash_account_id']);
        }
        if (!empty($filters['mulai']) && accounting_valid_date($filters['mulai'])) {
            $this->db->where('t.tanggal >=', $filters['mulai']);
        }
        if (!empty($filters['sampai']) && accounting_valid_date($filters['sampai'])) {
            $this->db->where('t.tanggal <=', $filters['sampai']);
        }
    }

    public function get_transaction($id)
    {
        return $this->db
            ->select('t.*, ca.nama AS cash_nama, ca.kode AS cash_kode, ca.coa_id AS cash_coa_id, ca.jenis AS cash_jenis, '
                . 'ta.nama AS target_nama, ta.kode AS target_kode, ta.coa_id AS target_coa_id, '
                . 'c.kode AS lawan_kode, c.nama AS lawan_nama, p.nama AS partner_nama, '
                . 'h.nomor_jurnal, h.status AS journal_status, u.name AS dibuat_nama')
            ->from('accounting_cash_transactions t')
            ->join('accounting_cash_accounts ca', 'ca.id = t.cash_account_id', 'left')
            ->join('accounting_cash_accounts ta', 'ta.id = t.target_cash_account_id', 'left')
            ->join('accounting_coa c', 'c.id = t.coa_lawan_id', 'left')
            ->join('accounting_partners p', 'p.id = t.partner_id', 'left')
            ->join('accounting_journal_headers h', 'h.id = t.journal_id', 'left')
            ->join('users u', 'u.id = t.created_by', 'left')
            ->where('t.id', (int) $id)
            ->where('t.deleted_at IS NULL', NULL, FALSE)
            ->get()->row();
    }

    /**
     * Buat transaksi kas/bank + jurnal otomatis (status jurnal submitted untuk approval).
     * Return array('id' => cash_trx_id, 'journal_id' => journal_id, 'nomor_bukti' => ...).
     */
    public function post_transaction($data, $user_id)
    {
        $jenis = isset($data['jenis']) ? (string) $data['jenis'] : '';
        $tanggal = isset($data['tanggal']) ? trim((string) $data['tanggal']) : '';
        $deskripsi = isset($data['deskripsi']) ? trim((string) $data['deskripsi']) : '';
        $jumlah = accounting_parse_decimal(isset($data['jumlah']) ? $data['jumlah'] : '');
        $cash_account_id = isset($data['cash_account_id']) ? (int) $data['cash_account_id'] : 0;
        $target_id = !empty($data['target_cash_account_id']) ? (int) $data['target_cash_account_id'] : 0;
        $coa_lawan_id = !empty($data['coa_lawan_id']) ? (int) $data['coa_lawan_id'] : 0;
        $partner_id = !empty($data['partner_id']) ? (int) $data['partner_id'] : 0;

        if (!in_array($jenis, array('penerimaan', 'pengeluaran', 'transfer'), TRUE)) {
            throw new Exception('Jenis transaksi kas/bank tidak valid.');
        }
        if (!accounting_valid_date($tanggal)) {
            throw new Exception('Tanggal transaksi tidak valid.');
        }
        if ($deskripsi === '') {
            throw new Exception('Deskripsi transaksi wajib diisi.');
        }
        if ($jumlah === FALSE || $jumlah <= 0) {
            throw new Exception('Jumlah transaksi harus lebih besar dari 0.');
        }
        $cash = $this->get_account($cash_account_id);
        if (!$cash || (int) $cash->is_active !== 1) {
            throw new Exception('Rekening kas/bank sumber tidak ditemukan atau tidak aktif.');
        }
        $target = NULL;
        if ($jenis === 'transfer') {
            $target = $this->get_account($target_id);
            if (!$target || (int) $target->is_active !== 1) {
                throw new Exception('Rekening tujuan transfer tidak ditemukan atau tidak aktif.');
            }
            if ((int) $target->id === (int) $cash->id) {
                throw new Exception('Rekening sumber dan tujuan transfer tidak boleh sama.');
            }
            if ((int) $target->coa_id === (int) $cash->coa_id) {
                throw new Exception('Akun COA sumber dan tujuan transfer tidak boleh sama.');
            }
        } else {
            if ($coa_lawan_id <= 0) {
                throw new Exception('Akun lawan transaksi wajib dipilih.');
            }
            $lawan = $this->db->where('id', $coa_lawan_id)->get('accounting_coa')->row();
            if (!$lawan || $lawan->deleted_at !== NULL || (int) $lawan->is_active !== 1) {
                throw new Exception('Akun lawan tidak ditemukan atau tidak aktif.');
            }
            if ((int) $lawan->is_posting !== 1) {
                throw new Exception('Akun lawan harus akun posting (bukan akun induk).');
            }
            if ((int) $lawan->id === (int) $cash->coa_id) {
                throw new Exception('Akun lawan tidak boleh sama dengan akun kas/bank.');
            }
            if ((int) $lawan->is_kas === 1 || (int) $lawan->is_bank === 1) {
                throw new Exception('Untuk antar kas/bank gunakan jenis transaksi Transfer.');
            }
        }

        $this->db->trans_begin();
        try {
            $service = $this->accounting_service;
            $period = $service->get_open_period($tanggal);
            $amount = accounting_decimal_db($jumlah);
            $prefix = $jenis === 'penerimaan' ? 'BKM' : ($jenis === 'pengeluaran' ? 'BKK' : 'BKT');
            $nomor_bukti = $service->next_number($prefix, $tanggal);

            $cc_id = !empty($cash->cost_center_id) ? (int) $cash->cost_center_id : NULL;
            $partner = $partner_id > 0 ? $partner_id : NULL;
            if ($jenis === 'penerimaan') {
                $lines = array(
                    array('akun_id' => (int) $cash->coa_id, 'debit' => $amount, 'kredit' => '0.00',
                        'keterangan' => $deskripsi, 'partner_id' => $partner, 'cost_center_id' => $cc_id, 'referensi' => $nomor_bukti),
                    array('akun_id' => $coa_lawan_id, 'debit' => '0.00', 'kredit' => $amount,
                        'keterangan' => $deskripsi, 'partner_id' => $partner, 'cost_center_id' => $cc_id, 'referensi' => $nomor_bukti),
                );
            } elseif ($jenis === 'pengeluaran') {
                $lines = array(
                    array('akun_id' => $coa_lawan_id, 'debit' => $amount, 'kredit' => '0.00',
                        'keterangan' => $deskripsi, 'partner_id' => $partner, 'cost_center_id' => $cc_id, 'referensi' => $nomor_bukti),
                    array('akun_id' => (int) $cash->coa_id, 'debit' => '0.00', 'kredit' => $amount,
                        'keterangan' => $deskripsi, 'partner_id' => $partner, 'cost_center_id' => $cc_id, 'referensi' => $nomor_bukti),
                );
            } else {
                $lines = array(
                    array('akun_id' => (int) $target->coa_id, 'debit' => $amount, 'kredit' => '0.00',
                        'keterangan' => $deskripsi, 'partner_id' => $partner, 'cost_center_id' => $cc_id, 'referensi' => $nomor_bukti),
                    array('akun_id' => (int) $cash->coa_id, 'debit' => '0.00', 'kredit' => $amount,
                        'keterangan' => $deskripsi, 'partner_id' => $partner, 'cost_center_id' => $cc_id, 'referensi' => $nomor_bukti),
                );
            }

            $journal_id = $service->create_journal(array(
                'tanggal' => $tanggal,
                'deskripsi' => $deskripsi,
                'sumber' => 'kas_bank',
                'referensi' => $nomor_bukti,
                'status' => 'submitted',
                'dibuat_oleh' => (int) $user_id,
            ), $lines, FALSE);

            $now = date('Y-m-d H:i:s');
            $this->db->insert('accounting_cash_transactions', array(
                'nomor_bukti' => $nomor_bukti,
                'tanggal' => $tanggal,
                'jenis' => $jenis,
                'cash_account_id' => (int) $cash->id,
                'target_cash_account_id' => $target ? (int) $target->id : NULL,
                'partner_id' => $partner,
                'coa_lawan_id' => $jenis === 'transfer' ? NULL : $coa_lawan_id,
                'jumlah' => $amount,
                'deskripsi' => substr($deskripsi, 0, 500),
                'referensi' => isset($data['referensi']) && trim((string) $data['referensi']) !== '' ? substr(trim((string) $data['referensi']), 0, 120) : NULL,
                'journal_id' => $journal_id,
                'status' => 'posted',
                'created_by' => (int) $user_id ?: NULL,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => NULL,
            ));
            $cash_id = (int) $this->db->insert_id();
            $service->_log($journal_id, 'cash_posted', 'Jurnal otomatis dari transaksi kas/bank ' . $nomor_bukti, $user_id);

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal menyimpan transaksi kas/bank.');
            }
            $this->db->trans_commit();
            return array('id' => $cash_id, 'journal_id' => $journal_id, 'nomor_bukti' => $nomor_bukti);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            throw $e;
        }
    }

    /**
     * Void transaksi: bila jurnal sudah approved dibuat reversal aman,
     * bila belum approved jurnal dihentikan (rejected + soft delete).
     */
    public function void_transaction($id, $user_id, $alasan = '')
    {
        $trx = $this->get_transaction($id);
        if (!$trx) {
            throw new Exception('Transaksi tidak ditemukan.');
        }
        if ($trx->status === 'void') {
            throw new Exception('Transaksi sudah berstatus void.');
        }
        $this->db->trans_begin();
        try {
            $service = $this->accounting_service;
            $now = date('Y-m-d H:i:s');
            $journal = $trx->journal_id
                ? $this->db->where('id', (int) $trx->journal_id)->get('accounting_journal_headers')->row()
                : NULL;
            $info = 'Transaksi ' . $trx->nomor_bukti . ' di-void';
            if ($journal) {
                if ($journal->status === 'approved') {
                    $rev_id = $service->reverse_journal((int) $journal->id, $user_id, date('Y-m-d'), $info . ($alasan !== '' ? ' - ' . $alasan : ''), FALSE);
                    $info .= ' (reversal jurnal ID ' . $rev_id . ')';
                } else {
                    $this->db->where('id', (int) $journal->id)->update('accounting_journal_headers', array(
                        'status' => 'rejected',
                        'updated_at' => $now,
                        'deleted_at' => $now,
                    ));
                    $service->_log((int) $journal->id, 'voided', $info, $user_id);
                }
            }
            $this->db->where('id', (int) $trx->id)->update('accounting_cash_transactions', array(
                'status' => 'void',
                'updated_at' => $now,
            ));
            $service->_log((int) $trx->journal_id, 'cash_void', $info . ($alasan !== '' ? ' - Alasan: ' . $alasan : ''), $user_id);
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Gagal membatalkan transaksi.');
            }
            $this->db->trans_commit();
            return TRUE;
        } catch (Exception $e) {
            $this->db->trans_rollback();
            throw $e;
        }
    }
}
