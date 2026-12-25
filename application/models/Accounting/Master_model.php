<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Master_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
    }

    // ------------------------------------------------------------------
    // Mata uang & kurs
    // ------------------------------------------------------------------

    public function get_currencies($only_active = FALSE)
    {
        if ($only_active) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('is_base', 'DESC')->order_by('kode', 'ASC')->get('accounting_currencies')->result();
    }

    public function get_currency($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_currencies')->row();
    }

    public function save_currency($data, $id = 0)
    {
        $id = (int) $id;
        $kode = strtoupper(trim((string) $data['kode']));
        $nama = trim((string) $data['nama']);
        if ($kode === '' || strlen($kode) > 10) {
            return 'Kode mata uang wajib diisi (maks 10 karakter).';
        }
        if ($nama === '') {
            return 'Nama mata uang wajib diisi.';
        }
        $this->db->where('kode', $kode);
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        if ($this->db->count_all_results('accounting_currencies') > 0) {
            return 'Kode mata uang sudah digunakan.';
        }
        $is_base = !empty($data['is_base']) ? 1 : 0;
        $now = date('Y-m-d H:i:s');
        $row = array(
            'kode' => $kode,
            'nama' => $nama,
            'simbol' => isset($data['simbol']) ? substr(trim((string) $data['simbol']), 0, 10) : NULL,
            'is_base' => $is_base,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );
        $this->db->trans_begin();
        if ($is_base === 1) {
            $this->db->where('id !=', $id)->update('accounting_currencies', array('is_base' => 0));
        }
        if ($id > 0) {
            $this->db->where('id', $id)->update('accounting_currencies', $row);
        } else {
            $row['created_at'] = $now;
            $this->db->insert('accounting_currencies', $row);
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return 'Gagal menyimpan mata uang.';
        }
        $this->db->trans_commit();
        return NULL;
    }

    public function get_rates($limit = 100)
    {
        return $this->db
            ->select('r.*, c.kode AS currency_kode, c.nama AS currency_nama')
            ->from('accounting_exchange_rates r')
            ->join('accounting_currencies c', 'c.id = r.currency_id', 'left')
            ->order_by('r.tanggal', 'DESC')->order_by('r.id', 'DESC')
            ->limit((int) $limit)
            ->get()->result();
    }

    public function save_rate($data)
    {
        $currency_id = (int) $data['currency_id'];
        $tanggal = trim((string) $data['tanggal']);
        $kurs = accounting_parse_decimal(isset($data['kurs']) ? $data['kurs'] : '');
        if (!$this->get_currency($currency_id)) {
            return 'Mata uang tidak ditemukan.';
        }
        if (!accounting_valid_date($tanggal)) {
            return 'Tanggal kurs tidak valid.';
        }
        if ($kurs === FALSE || $kurs <= 0) {
            return 'Kurs harus lebih besar dari 0.';
        }
        $exists = $this->db->where('currency_id', $currency_id)->where('tanggal', $tanggal)->count_all_results('accounting_exchange_rates') > 0;
        if ($exists) {
            return 'Kurs untuk mata uang dan tanggal tersebut sudah ada.';
        }
        $now = date('Y-m-d H:i:s');
        $this->db->insert('accounting_exchange_rates', array(
            'currency_id' => $currency_id,
            'tanggal' => $tanggal,
            'kurs' => number_format($kurs, 6, '.', ''),
            'created_at' => $now,
            'updated_at' => $now,
        ));
        return NULL;
    }

    public function delete_rate($id)
    {
        $this->db->where('id', (int) $id)->delete('accounting_exchange_rates');
    }

    // ------------------------------------------------------------------
    // Cost center
    // ------------------------------------------------------------------

    public function get_cost_centers($only_active = FALSE)
    {
        $this->db->select('cc.*, u.nm_unit AS unit_nama');
        $this->db->from('accounting_cost_centers cc');
        $this->db->join('unit u', 'u.id_unit = cc.unit_id', 'left');
        if ($only_active) {
            $this->db->where('cc.is_active', 1);
        }
        return $this->db->order_by('cc.kode', 'ASC')->get()->result();
    }

    public function get_cost_center($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_cost_centers')->row();
    }

    public function save_cost_center($data, $id = 0)
    {
        $id = (int) $id;
        $kode = strtoupper(trim((string) $data['kode']));
        $nama = trim((string) $data['nama']);
        if ($kode === '' || $nama === '') {
            return 'Kode dan nama cost center wajib diisi.';
        }
        $this->db->where('kode', $kode);
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        if ($this->db->count_all_results('accounting_cost_centers') > 0) {
            return 'Kode cost center sudah digunakan.';
        }
        $now = date('Y-m-d H:i:s');
        $row = array(
            'kode' => $kode,
            'nama' => $nama,
            'unit_id' => !empty($data['unit_id']) ? (int) $data['unit_id'] : NULL,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );
        if ($id > 0) {
            $this->db->where('id', $id)->update('accounting_cost_centers', $row);
        } else {
            $row['created_at'] = $now;
            $this->db->insert('accounting_cost_centers', $row);
        }
        return NULL;
    }

    public function toggle_cost_center($id)
    {
        $row = $this->get_cost_center($id);
        if (!$row) {
            return 'Cost center tidak ditemukan.';
        }
        $this->db->where('id', (int) $id)->update('accounting_cost_centers', array(
            'is_active' => ((int) $row->is_active === 1) ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }

    // ------------------------------------------------------------------
    // Partner / pembayar & penerima
    // ------------------------------------------------------------------

    public function get_partners($only_active = FALSE)
    {
        if ($only_active) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('nama', 'ASC')->get('accounting_partners')->result();
    }

    public function get_partner($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_partners')->row();
    }

    public function save_partner($data, $id = 0)
    {
        $id = (int) $id;
        $kode = strtoupper(trim((string) $data['kode']));
        $nama = trim((string) $data['nama']);
        $tipe = isset($data['tipe']) ? $data['tipe'] : 'keduanya';
        if ($kode === '' || $nama === '') {
            return 'Kode dan nama partner wajib diisi.';
        }
        if (!in_array($tipe, array('pembayar', 'penerima', 'keduanya'), TRUE)) {
            return 'Tipe partner tidak valid.';
        }
        $this->db->where('kode', $kode);
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        if ($this->db->count_all_results('accounting_partners') > 0) {
            return 'Kode partner sudah digunakan.';
        }
        $now = date('Y-m-d H:i:s');
        $row = array(
            'kode' => $kode,
            'nama' => $nama,
            'tipe' => $tipe,
            'npwp' => isset($data['npwp']) ? trim((string) $data['npwp']) : NULL,
            'telepon' => isset($data['telepon']) ? trim((string) $data['telepon']) : NULL,
            'email' => isset($data['email']) ? trim((string) $data['email']) : NULL,
            'alamat' => isset($data['alamat']) ? trim((string) $data['alamat']) : NULL,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );
        if ($id > 0) {
            $this->db->where('id', $id)->update('accounting_partners', $row);
        } else {
            $row['created_at'] = $now;
            $this->db->insert('accounting_partners', $row);
        }
        return NULL;
    }

    public function toggle_partner($id)
    {
        $row = $this->get_partner($id);
        if (!$row) {
            return 'Partner tidak ditemukan.';
        }
        $this->db->where('id', (int) $id)->update('accounting_partners', array(
            'is_active' => ((int) $row->is_active === 1) ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }

    // ------------------------------------------------------------------
    // Pajak
    // ------------------------------------------------------------------

    public function get_taxes($only_active = FALSE)
    {
        $this->db->select('t.*, c.kode AS akun_kode, c.nama AS akun_nama');
        $this->db->from('accounting_taxes t');
        $this->db->join('accounting_coa c', 'c.id = t.akun_id', 'left');
        if ($only_active) {
            $this->db->where('t.is_active', 1);
        }
        return $this->db->order_by('t.kode', 'ASC')->get()->result();
    }

    public function get_tax($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_taxes')->row();
    }

    public function save_tax($data, $id = 0)
    {
        $id = (int) $id;
        $kode = strtoupper(trim((string) $data['kode']));
        $nama = trim((string) $data['nama']);
        $tarif = accounting_parse_decimal(isset($data['tarif']) ? $data['tarif'] : '');
        if ($kode === '' || $nama === '') {
            return 'Kode dan nama pajak wajib diisi.';
        }
        if ($tarif === FALSE || $tarif < 0 || $tarif > 100) {
            return 'Tarif pajak harus antara 0 dan 100.';
        }
        $this->db->where('kode', $kode);
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        if ($this->db->count_all_results('accounting_taxes') > 0) {
            return 'Kode pajak sudah digunakan.';
        }
        $now = date('Y-m-d H:i:s');
        $row = array(
            'kode' => $kode,
            'nama' => $nama,
            'tarif' => number_format($tarif, 2, '.', ''),
            'akun_id' => !empty($data['akun_id']) ? (int) $data['akun_id'] : NULL,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );
        if ($id > 0) {
            $this->db->where('id', $id)->update('accounting_taxes', $row);
        } else {
            $row['created_at'] = $now;
            $this->db->insert('accounting_taxes', $row);
        }
        return NULL;
    }

    public function toggle_tax($id)
    {
        $row = $this->get_tax($id);
        if (!$row) {
            return 'Pajak tidak ditemukan.';
        }
        $this->db->where('id', (int) $id)->update('accounting_taxes', array(
            'is_active' => ((int) $row->is_active === 1) ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }

    // ------------------------------------------------------------------
    // Rekening kas & bank (dari COA)
    // ------------------------------------------------------------------

    public function get_cash_accounts($only_active = FALSE)
    {
        $this->db->select('ca.*, c.kode AS coa_kode, c.nama AS coa_nama, cc.nama AS cost_center_nama');
        $this->db->from('accounting_cash_accounts ca');
        $this->db->join('accounting_coa c', 'c.id = ca.coa_id', 'left');
        $this->db->join('accounting_cost_centers cc', 'cc.id = ca.cost_center_id', 'left');
        if ($only_active) {
            $this->db->where('ca.is_active', 1);
        }
        return $this->db->order_by('ca.jenis', 'ASC')->order_by('ca.kode', 'ASC')->get()->result();
    }

    public function get_cash_account($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_cash_accounts')->row();
    }

    public function save_cash_account($data, $id = 0)
    {
        $id = (int) $id;
        $kode = strtoupper(trim((string) $data['kode']));
        $nama = trim((string) $data['nama']);
        $jenis = isset($data['jenis']) ? (string) $data['jenis'] : '';
        $coa_id = (int) $data['coa_id'];
        if ($kode === '' || $nama === '') {
            return 'Kode dan nama rekening wajib diisi.';
        }
        if (!in_array($jenis, array('kas', 'bank'), TRUE)) {
            return 'Jenis rekening tidak valid.';
        }
        $this->db->where('kode', $kode);
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        if ($this->db->count_all_results('accounting_cash_accounts') > 0) {
            return 'Kode rekening sudah digunakan.';
        }
        $coa = $this->db->where('id', $coa_id)->get('accounting_coa')->row();
        if (!$coa || $coa->deleted_at !== NULL || (int) $coa->is_active !== 1) {
            return 'Akun COA tidak ditemukan atau tidak aktif.';
        }
        if ((int) $coa->is_posting !== 1) {
            return 'Rekening harus menggunakan akun COA posting.';
        }
        if ($jenis === 'kas' && (int) $coa->is_kas !== 1) {
            return 'Akun COA yang dipilih belum ditandai sebagai akun kas.';
        }
        if ($jenis === 'bank' && (int) $coa->is_bank !== 1) {
            return 'Akun COA yang dipilih belum ditandai sebagai akun bank.';
        }
        $now = date('Y-m-d H:i:s');
        $row = array(
            'kode' => $kode,
            'nama' => $nama,
            'coa_id' => $coa_id,
            'jenis' => $jenis,
            'nomor_rekening' => isset($data['nomor_rekening']) ? trim((string) $data['nomor_rekening']) : NULL,
            'nama_bank' => isset($data['nama_bank']) ? trim((string) $data['nama_bank']) : NULL,
            'cost_center_id' => !empty($data['cost_center_id']) ? (int) $data['cost_center_id'] : NULL,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );
        if ($id > 0) {
            $this->db->where('id', $id)->update('accounting_cash_accounts', $row);
        } else {
            $row['created_at'] = $now;
            $this->db->insert('accounting_cash_accounts', $row);
        }
        return NULL;
    }

    public function toggle_cash_account($id)
    {
        $row = $this->get_cash_account($id);
        if (!$row) {
            return 'Rekening tidak ditemukan.';
        }
        $this->db->where('id', (int) $id)->update('accounting_cash_accounts', array(
            'is_active' => ((int) $row->is_active === 1) ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }

    // ------------------------------------------------------------------
    // Template transaksi
    // ------------------------------------------------------------------

    public function get_templates($only_active = FALSE)
    {
        if ($only_active) {
            $this->db->where('is_active', 1);
        }
        return $this->db->order_by('nama', 'ASC')->get('accounting_transaction_templates')->result();
    }

    public function get_template($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_transaction_templates')->row();
    }

    public function get_template_lines($id)
    {
        return $this->db
            ->select('tl.*, c.kode, c.nama, c.tipe_akun')
            ->from('accounting_transaction_template_lines tl')
            ->join('accounting_coa c', 'c.id = tl.akun_id', 'left')
            ->where('tl.template_id', (int) $id)
            ->order_by('tl.id', 'ASC')
            ->get()->result();
    }

    public function save_template($data, $lines, $id = 0)
    {
        $id = (int) $id;
        $kode = strtoupper(trim((string) $data['kode']));
        $nama = trim((string) $data['nama']);
        if ($kode === '' || $nama === '') {
            return 'Kode dan nama template wajib diisi.';
        }
        $this->db->where('kode', $kode);
        if ($id > 0) {
            $this->db->where('id !=', $id);
        }
        if ($this->db->count_all_results('accounting_transaction_templates') > 0) {
            return 'Kode template sudah digunakan.';
        }
        if (!is_array($lines)) {
            return 'Baris template tidak valid.';
        }
        $clean = array();
        $has_debit = FALSE;
        $has_kredit = FALSE;
        foreach ($lines as $l) {
            $akun_id = isset($l['akun_id']) ? (int) $l['akun_id'] : 0;
            $posisi = isset($l['posisi']) ? $l['posisi'] : '';
            if ($akun_id <= 0 || !in_array($posisi, array('debit', 'kredit'), TRUE)) {
                continue;
            }
            $acc = $this->db->where('id', $akun_id)->get('accounting_coa')->row();
            if (!$acc || $acc->deleted_at !== NULL || (int) $acc->is_posting !== 1) {
                return 'Semua akun template harus akun posting yang aktif.';
            }
            $clean[] = array(
                'akun_id' => $akun_id,
                'posisi' => $posisi,
                'keterangan' => isset($l['keterangan']) ? substr(trim((string) $l['keterangan']), 0, 255) : NULL,
            );
            if ($posisi === 'debit') {
                $has_debit = TRUE;
            } else {
                $has_kredit = TRUE;
            }
        }
        if (count($clean) < 2 || !$has_debit || !$has_kredit) {
            return 'Template minimal memiliki satu baris debit dan satu baris kredit.';
        }
        $now = date('Y-m-d H:i:s');
        $this->db->trans_begin();
        $row = array(
            'kode' => $kode,
            'nama' => $nama,
            'sumber' => isset($data['sumber']) ? substr(trim((string) $data['sumber']), 0, 80) : 'manual',
            'deskripsi' => isset($data['deskripsi']) ? substr(trim((string) $data['deskripsi']), 0, 500) : NULL,
            'is_active' => !empty($data['is_active']) ? 1 : 0,
            'updated_at' => $now,
        );
        if ($id > 0) {
            $this->db->where('id', $id)->update('accounting_transaction_templates', $row);
        } else {
            $row['created_at'] = $now;
            $this->db->insert('accounting_transaction_templates', $row);
            $id = (int) $this->db->insert_id();
        }
        $this->db->where('template_id', $id)->delete('accounting_transaction_template_lines');
        foreach ($clean as $c) {
            $this->db->insert('accounting_transaction_template_lines', array(
                'template_id' => $id,
                'akun_id' => $c['akun_id'],
                'posisi' => $c['posisi'],
                'keterangan' => $c['keterangan'],
                'created_at' => $now,
            ));
        }
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return 'Gagal menyimpan template transaksi.';
        }
        $this->db->trans_commit();
        return NULL;
    }

    public function toggle_template($id)
    {
        $row = $this->get_template($id);
        if (!$row) {
            return 'Template tidak ditemukan.';
        }
        $this->db->where('id', (int) $id)->update('accounting_transaction_templates', array(
            'is_active' => ((int) $row->is_active === 1) ? 0 : 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }
}
