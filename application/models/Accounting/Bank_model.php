<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bank_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
    }

    public function get_bank_accounts($only_active = TRUE)
    {
        $this->db->select('ca.*, c.kode AS coa_kode, c.nama AS coa_nama, cc.nama AS cost_center_nama');
        $this->db->from('accounting_cash_accounts ca');
        $this->db->join('accounting_coa c', 'c.id = ca.coa_id', 'left');
        $this->db->join('accounting_cost_centers cc', 'cc.id = ca.cost_center_id', 'left');
        $this->db->where('ca.jenis', 'bank');
        if ($only_active) {
            $this->db->where('ca.is_active', 1);
        }
        return $this->db->order_by('ca.kode', 'ASC')->get()->result();
    }

    public function get_account($id)
    {
        return $this->db
            ->select('ca.*, c.kode AS coa_kode, c.nama AS coa_nama')
            ->from('accounting_cash_accounts ca')
            ->join('accounting_coa c', 'c.id = ca.coa_id', 'left')
            ->where('ca.id', (int) $id)
            ->get()->row();
    }

    public function book_balance($coa_id, $sampai)
    {
        $this->db->select('COALESCE(SUM(d.debit - d.kredit), 0) AS saldo', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('d.akun_id', (int) $coa_id);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal <=', $sampai);
        $row = $this->db->get()->row();
        return $row ? (float) $row->saldo : 0.0;
    }

    public function count_reconciliations($filters = array())
    {
        $this->db->from('accounting_bank_reconciliations r');
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function get_reconciliations($filters = array(), $limit = 20, $offset = 0)
    {
        $this->db->select('r.*, ca.kode AS cash_kode, ca.nama AS cash_nama, ca.nomor_rekening, '
            . 'p.nama AS periode_nama, u.name AS dibuat_nama');
        $this->db->from('accounting_bank_reconciliations r');
        $this->db->join('accounting_cash_accounts ca', 'ca.id = r.cash_account_id', 'left');
        $this->db->join('accounting_periods p', 'p.id = r.periode_id', 'left');
        $this->db->join('users u', 'u.id = r.created_by', 'left');
        $this->_apply_filters($filters);
        $this->db->order_by('r.tanggal_selesai', 'DESC')->order_by('r.id', 'DESC');
        if ((int) $limit > 0) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    protected function _apply_filters($filters)
    {
        if (!empty($filters['cash_account_id'])) {
            $this->db->where('r.cash_account_id', (int) $filters['cash_account_id']);
        }
        if (!empty($filters['status']) && in_array($filters['status'], array('draft', 'selesai'), TRUE)) {
            $this->db->where('r.status', $filters['status']);
        }
        if (!empty($filters['mulai']) && accounting_valid_date($filters['mulai'])) {
            $this->db->where('r.tanggal_selesai >=', $filters['mulai']);
        }
        if (!empty($filters['sampai']) && accounting_valid_date($filters['sampai'])) {
            $this->db->where('r.tanggal_mulai <=', $filters['sampai']);
        }
    }

    public function get_reconciliation($id)
    {
        return $this->db
            ->select('r.*, ca.kode AS cash_kode, ca.nama AS cash_nama, ca.nomor_rekening, ca.nama_bank, ca.coa_id, '
                . 'p.nama AS periode_nama, u.name AS dibuat_nama')
            ->from('accounting_bank_reconciliations r')
            ->join('accounting_cash_accounts ca', 'ca.id = r.cash_account_id', 'left')
            ->join('accounting_periods p', 'p.id = r.periode_id', 'left')
            ->join('users u', 'u.id = r.created_by', 'left')
            ->where('r.id', (int) $id)
            ->get()->row();
    }

    public function get_items($reconciliation_id)
    {
        return $this->db
            ->where('reconciliation_id', (int) $reconciliation_id)
            ->order_by('id', 'ASC')
            ->get('accounting_bank_reconciliation_items')->result();
    }

    public function create_reconciliation($data, $user_id)
    {
        $cash_account_id = isset($data['cash_account_id']) ? (int) $data['cash_account_id'] : 0;
        $mulai = isset($data['tanggal_mulai']) ? trim((string) $data['tanggal_mulai']) : '';
        $selesai = isset($data['tanggal_selesai']) ? trim((string) $data['tanggal_selesai']) : '';
        $saldo_statement = accounting_parse_decimal(isset($data['saldo_statement']) ? $data['saldo_statement'] : '');
        $account = $this->get_account($cash_account_id);
        if (!$account || $account->jenis !== 'bank') {
            return 'Rekening bank tidak ditemukan.';
        }
        if (!accounting_valid_date($mulai) || !accounting_valid_date($selesai)) {
            return 'Tanggal mulai dan selesai rekonsiliasi tidak valid.';
        }
        if ($mulai > $selesai) {
            return 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
        }
        if ($saldo_statement === FALSE) {
            return 'Saldo statement bank tidak valid.';
        }
        $period = $this->db
            ->where('tanggal_mulai <=', $selesai)
            ->where('tanggal_selesai >=', $selesai)
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('accounting_periods')->row();
        if (!$period) {
            return 'Periode akuntansi untuk tanggal selesai rekonsiliasi belum dibuat.';
        }

        $saldo_buku = $this->book_balance((int) $account->coa_id, $selesai);
        $selisih = round($saldo_buku - $saldo_statement, 2);

        $this->db->trans_begin();
        $now = date('Y-m-d H:i:s');
        $this->db->insert('accounting_bank_reconciliations', array(
            'cash_account_id' => (int) $account->id,
            'periode_id' => (int) $period->id,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'saldo_buku' => accounting_decimal_db($saldo_buku),
            'saldo_statement' => accounting_decimal_db($saldo_statement),
            'selisih' => accounting_decimal_db($selisih),
            'status' => 'draft',
            'catatan' => isset($data['catatan']) ? trim((string) $data['catatan']) : NULL,
            'created_by' => (int) $user_id ?: NULL,
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $id = (int) $this->db->insert_id();

        $items = isset($data['items']) && is_array($data['items']) ? $data['items'] : array();
        foreach ($items as $item) {
            $ket = isset($item['keterangan']) ? trim((string) $item['keterangan']) : '';
            if ($ket === '') {
                continue;
            }
            $jumlah = accounting_parse_decimal(isset($item['jumlah']) ? $item['jumlah'] : '0');
            if ($jumlah === FALSE) {
                $this->db->trans_rollback();
                return 'Jumlah item rekonsiliasi tidak valid.';
            }
            $this->db->insert('accounting_bank_reconciliation_items', array(
                'reconciliation_id' => $id,
                'tanggal' => !empty($item['tanggal']) && accounting_valid_date($item['tanggal']) ? $item['tanggal'] : $selesai,
                'keterangan' => substr($ket, 0, 255),
                'tipe' => (isset($item['tipe']) && $item['tipe'] === 'bank') ? 'bank' : 'buku',
                'referensi' => !empty($item['referensi']) ? substr(trim((string) $item['referensi']), 0, 120) : NULL,
                'jumlah' => accounting_decimal_db($jumlah),
                'is_matched' => !empty($item['is_matched']) ? 1 : 0,
                'created_at' => $now,
            ));
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return 'Gagal menyimpan rekonsiliasi bank.';
        }
        $this->db->trans_commit();
        return (int) $id;
    }

    public function add_item($reconciliation_id, $item)
    {
        $rec = $this->get_reconciliation($reconciliation_id);
        if (!$rec) {
            return 'Rekonsiliasi tidak ditemukan.';
        }
        if ($rec->status !== 'draft') {
            return 'Rekonsiliasi yang sudah selesai tidak dapat diubah.';
        }
        $ket = isset($item['keterangan']) ? trim((string) $item['keterangan']) : '';
        if ($ket === '') {
            return 'Keterangan item wajib diisi.';
        }
        $jumlah = accounting_parse_decimal(isset($item['jumlah']) ? $item['jumlah'] : '');
        if ($jumlah === FALSE) {
            return 'Jumlah item tidak valid.';
        }
        $this->db->insert('accounting_bank_reconciliation_items', array(
            'reconciliation_id' => (int) $reconciliation_id,
            'tanggal' => !empty($item['tanggal']) && accounting_valid_date($item['tanggal']) ? $item['tanggal'] : $rec->tanggal_selesai,
            'keterangan' => substr($ket, 0, 255),
            'tipe' => (isset($item['tipe']) && $item['tipe'] === 'bank') ? 'bank' : 'buku',
            'referensi' => !empty($item['referensi']) ? substr(trim((string) $item['referensi']), 0, 120) : NULL,
            'jumlah' => accounting_decimal_db($jumlah),
            'is_matched' => !empty($item['is_matched']) ? 1 : 0,
            'created_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }

    public function delete_item($item_id)
    {
        $item = $this->db->where('id', (int) $item_id)->get('accounting_bank_reconciliation_items')->row();
        if (!$item) {
            return 'Item tidak ditemukan.';
        }
        $rec = $this->get_reconciliation($item->reconciliation_id);
        if ($rec && $rec->status !== 'draft') {
            return 'Rekonsiliasi yang sudah selesai tidak dapat diubah.';
        }
        $this->db->where('id', (int) $item_id)->delete('accounting_bank_reconciliation_items');
        return NULL;
    }

    public function complete_reconciliation($id, $user_id)
    {
        $rec = $this->get_reconciliation($id);
        if (!$rec) {
            return 'Rekonsiliasi tidak ditemukan.';
        }
        if ($rec->status !== 'draft') {
            return 'Rekonsiliasi sudah selesai.';
        }
        $account = $this->get_account($rec->cash_account_id);
        if ($account) {
            $saldo_buku = $this->book_balance((int) $account->coa_id, $rec->tanggal_selesai);
            $this->db->where('id', (int) $rec->id)->update('accounting_bank_reconciliations', array(
                'saldo_buku' => accounting_decimal_db($saldo_buku),
                'selisih' => accounting_decimal_db(round($saldo_buku - (float) $rec->saldo_statement, 2)),
                'updated_at' => date('Y-m-d H:i:s'),
            ));
        }
        $this->db->where('id', (int) $rec->id)->update('accounting_bank_reconciliations', array(
            'status' => 'selesai',
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }
}
