<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Report_model
 * Semua laporan hanya memakai jurnal berstatus approved dan belum dihapus.
 * Nominal dihitung dari DECIMAL database (bukan float tersimpan).
 */
class Report_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
    }

    // ------------------------------------------------------------------
    // Master filter
    // ------------------------------------------------------------------

    public function get_accounts_for_filter()
    {
        return $this->db
            ->select('id, kode, nama, tipe_akun, is_posting, deleted_at')
            ->order_by('kode', 'ASC')
            ->get('accounting_coa')->result();
    }

    public function get_units()
    {
        if (!$this->db->table_exists('unit')) {
            return array();
        }
        return $this->db->order_by('nm_unit', 'ASC')->get('unit')->result();
    }

    // ------------------------------------------------------------------
    // Internal query helpers
    // ------------------------------------------------------------------

    protected function _movement_query($dari, $sampai, $filters = array())
    {
        $this->db->select('d.akun_id, SUM(d.debit) AS total_debit, SUM(d.kredit) AS total_kredit', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        if ($dari !== NULL && accounting_valid_date($dari)) {
            $this->db->where('h.tanggal >=', $dari);
        }
        if ($sampai !== NULL && accounting_valid_date($sampai)) {
            $this->db->where('h.tanggal <=', $sampai);
        }
        if (!empty($filters['unit_id'])) {
            $this->db->where('d.unit_id', (int) $filters['unit_id']);
        }
        if (!empty($filters['akun_id'])) {
            $this->db->where('d.akun_id', (int) $filters['akun_id']);
        }
        $this->db->group_by('d.akun_id');
        $rows = $this->db->get()->result();
        $out = array();
        foreach ($rows as $r) {
            $out[(int) $r->akun_id] = array(
                'debit' => (float) $r->total_debit,
                'kredit' => (float) $r->total_kredit,
            );
        }
        return $out;
    }

    protected function _normal_amount($saldo_normal, $debit, $kredit)
    {
        return $saldo_normal === 'debit' ? ($debit - $kredit) : ($kredit - $debit);
    }

    /**
     * Data akun lengkap untuk laporan.
     * $mulai NULL berarti saldo kumulatif sejak awal sampai $sampai (tanpa saldo awal terpisah).
     */
    public function get_report_accounts($mulai, $sampai, $filters = array(), $include_zero = FALSE, $types = array())
    {
        $accounts = $this->db->select('*')->order_by('kode', 'ASC')->get('accounting_coa')->result();
        $opening = array();
        if ($mulai !== NULL && accounting_valid_date($mulai)) {
            $before = date('Y-m-d', strtotime($mulai . ' -1 day'));
            $opening = $this->_movement_query(NULL, $before, $filters);
        }
        $period = $this->_movement_query($mulai, $sampai, $filters);

        $rows = array();
        foreach ($accounts as $acc) {
            $id = (int) $acc->id;
            if (!empty($types) && !in_array($acc->tipe_akun, $types, TRUE)) {
                continue;
            }
            $has_movement = isset($opening[$id]) || isset($period[$id]);
            if ((int) $acc->is_posting !== 1 && !$has_movement) {
                continue;
            }
            $open_debit = isset($opening[$id]) ? $opening[$id]['debit'] : 0.0;
            $open_kredit = isset($opening[$id]) ? $opening[$id]['kredit'] : 0.0;
            $mut_debit = isset($period[$id]) ? $period[$id]['debit'] : 0.0;
            $mut_kredit = isset($period[$id]) ? $period[$id]['kredit'] : 0.0;
            $raw_awal = $open_debit - $open_kredit;
            $raw_akhir = $raw_awal + $mut_debit - $mut_kredit;
            if (!$include_zero && abs($raw_awal) < 0.005 && abs($raw_akhir) < 0.005 && abs($mut_debit) < 0.005 && abs($mut_kredit) < 0.005) {
                continue;
            }
            $rows[] = (object) array(
                'id' => $id,
                'kode' => $acc->kode,
                'nama' => $acc->nama,
                'tipe_akun' => $acc->tipe_akun,
                'kelompok_akun' => $acc->kelompok_akun,
                'saldo_normal' => $acc->saldo_normal,
                'is_kontra' => (int) $acc->is_kontra,
                'has_movement' => $has_movement,
                'opening_debit' => $open_debit,
                'opening_kredit' => $open_kredit,
                'mutasi_debit' => $mut_debit,
                'mutasi_kredit' => $mut_kredit,
                'raw_awal' => $raw_awal,
                'raw_akhir' => $raw_akhir,
                'saldo_awal' => $this->_normal_amount($acc->saldo_normal, $open_debit, $open_kredit),
                'mutasi_saldo' => $this->_normal_amount($acc->saldo_normal, $mut_debit, $mut_kredit),
                'saldo_akhir' => $this->_normal_amount($acc->saldo_normal, $open_debit + $mut_debit, $open_kredit + $mut_kredit),
            );
        }
        return $rows;
    }

    // ------------------------------------------------------------------
    // Buku besar / rincian rekening / jurnal per akun
    // ------------------------------------------------------------------

    public function account_sum($akun_id, $dari, $sampai, $unit_id = 0)
    {
        $this->db->select('COALESCE(SUM(d.debit),0) AS total_debit, COALESCE(SUM(d.kredit),0) AS total_kredit', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('d.akun_id', (int) $akun_id);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        if ($dari !== NULL && accounting_valid_date($dari)) {
            $this->db->where('h.tanggal >=', $dari);
        }
        if ($sampai !== NULL && accounting_valid_date($sampai)) {
            $this->db->where('h.tanggal <=', $sampai);
        }
        if ((int) $unit_id > 0) {
            $this->db->where('d.unit_id', (int) $unit_id);
        }
        $row = $this->db->get()->row();
        return array(
            'debit' => $row ? (float) $row->total_debit : 0.0,
            'kredit' => $row ? (float) $row->total_kredit : 0.0,
        );
    }

    public function general_ledger($akun_id, $mulai, $sampai, $unit_id = 0)
    {
        $akun = $this->db->where('id', (int) $akun_id)->get('accounting_coa')->row();
        if (!$akun) {
            return NULL;
        }
        $before = date('Y-m-d', strtotime($mulai . ' -1 day'));
        $open = $this->account_sum($akun_id, NULL, $before, $unit_id);
        $opening = $this->_normal_amount($akun->saldo_normal, $open['debit'], $open['kredit']);

        $this->db->select('d.id, d.debit, d.kredit, d.keterangan, d.referensi, h.tanggal, h.nomor_jurnal, h.deskripsi, h.sumber, '
            . 'p.nama AS partner_nama, u.nm_unit AS unit_nama');
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->join('accounting_partners p', 'p.id = d.partner_id', 'left');
        $this->db->join('unit u', 'u.id_unit = d.unit_id', 'left');
        $this->db->where('d.akun_id', (int) $akun_id);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal >=', $mulai);
        $this->db->where('h.tanggal <=', $sampai);
        if ((int) $unit_id > 0) {
            $this->db->where('d.unit_id', (int) $unit_id);
        }
        $this->db->order_by('h.tanggal', 'ASC')->order_by('h.id', 'ASC')->order_by('d.id', 'ASC');
        $raw = $this->db->get()->result();

        $rows = array();
        $running = $opening;
        $total_debit = 0.0;
        $total_kredit = 0.0;
        foreach ($raw as $r) {
            $debit = (float) $r->debit;
            $kredit = (float) $r->kredit;
            $total_debit += $debit;
            $total_kredit += $kredit;
            $running += $this->_normal_amount($akun->saldo_normal, $debit, $kredit);
            $rows[] = (object) array(
                'tanggal' => $r->tanggal,
                'nomor_jurnal' => $r->nomor_jurnal,
                'sumber' => $r->sumber,
                'deskripsi' => $r->deskripsi,
                'keterangan' => $r->keterangan,
                'referensi' => $r->referensi,
                'partner_nama' => $r->partner_nama,
                'unit_nama' => $r->unit_nama,
                'debit' => $debit,
                'kredit' => $kredit,
                'saldo' => $running,
            );
        }
        return array(
            'akun' => $akun,
            'saldo_awal' => $opening,
            'rows' => $rows,
            'total_debit' => $total_debit,
            'total_kredit' => $total_kredit,
            'saldo_akhir' => $running,
        );
    }

    // ------------------------------------------------------------------
    // Neraca saldo / trial balance
    // ------------------------------------------------------------------

    public function trial_balance($mulai, $sampai, $filters = array())
    {
        $accounts = $this->get_report_accounts($mulai, $sampai, $filters, FALSE);
        $rows = array();
        $tot = array('awal_debit' => 0.0, 'awal_kredit' => 0.0, 'mut_debit' => 0.0, 'mut_kredit' => 0.0, 'akhir_debit' => 0.0, 'akhir_kredit' => 0.0);
        foreach ($accounts as $a) {
            $raw_awal = $a->raw_awal;
            $raw_akhir = $a->raw_akhir;
            $row = (object) array(
                'kode' => $a->kode,
                'nama' => $a->nama,
                'tipe_akun' => $a->tipe_akun,
                'awal_debit' => $raw_awal > 0 ? $raw_awal : 0.0,
                'awal_kredit' => $raw_awal < 0 ? -$raw_awal : 0.0,
                'mut_debit' => $a->mutasi_debit,
                'mut_kredit' => $a->mutasi_kredit,
                'akhir_debit' => $raw_akhir > 0 ? $raw_akhir : 0.0,
                'akhir_kredit' => $raw_akhir < 0 ? -$raw_akhir : 0.0,
            );
            $tot['awal_debit'] += $row->awal_debit;
            $tot['awal_kredit'] += $row->awal_kredit;
            $tot['mut_debit'] += $row->mut_debit;
            $tot['mut_kredit'] += $row->mut_kredit;
            $tot['akhir_debit'] += $row->akhir_debit;
            $tot['akhir_kredit'] += $row->akhir_kredit;
            $rows[] = $row;
        }
        return array('rows' => $rows, 'total' => $tot, 'seimbang' => abs($tot['akhir_debit'] - $tot['akhir_kredit']) < 0.005);
    }

    // ------------------------------------------------------------------
    // Laporan laba rugi
    // ------------------------------------------------------------------

    public function income_statement($mulai, $sampai, $filters = array())
    {
        $accounts = $this->get_report_accounts($mulai, $sampai, $filters, FALSE, array('pendapatan', 'beban'));
        $pendapatan = array();
        $potongan = array();
        $beban = array();
        $tot_pendapatan = 0.0;
        $tot_potongan = 0.0;
        $tot_beban = 0.0;
        foreach ($accounts as $a) {
            $amount = $a->mutasi_saldo;
            if (abs($amount) < 0.005) {
                continue;
            }
            if ($a->tipe_akun === 'pendapatan') {
                if ((int) $a->is_kontra === 1) {
                    $potongan[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                    $tot_potongan += $amount;
                } else {
                    $pendapatan[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                    $tot_pendapatan += $amount;
                }
            } elseif ($a->tipe_akun === 'beban') {
                $beban[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                $tot_beban += $amount;
            }
        }
        $pendapatan_neto = $tot_pendapatan - $tot_potongan;
        return array(
            'pendapatan' => $pendapatan,
            'potongan' => $potongan,
            'beban' => $beban,
            'total_pendapatan' => $tot_pendapatan,
            'total_potongan' => $tot_potongan,
            'pendapatan_neto' => $pendapatan_neto,
            'total_beban' => $tot_beban,
            'laba' => $pendapatan_neto - $tot_beban,
        );
    }

    // ------------------------------------------------------------------
    // Neraca
    // ------------------------------------------------------------------

    public function balance_sheet($sampai, $filters = array())
    {
        $accounts = $this->get_report_accounts(NULL, $sampai, $filters, FALSE);
        $aset = array();
        $aset_kontra = array();
        $kewajiban = array();
        $ekuitas = array();
        $tot_aset = 0.0;
        $tot_aset_kontra = 0.0;
        $tot_kewajiban = 0.0;
        $tot_ekuitas_akun = 0.0;
        $tot_pendapatan = 0.0;
        $tot_potongan = 0.0;
        $tot_beban = 0.0;

        foreach ($accounts as $a) {
            $amount = $a->saldo_akhir;
            if ($a->tipe_akun === 'aset') {
                if ((int) $a->is_kontra === 1) {
                    if (abs($amount) >= 0.005) {
                        $aset_kontra[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                        $tot_aset_kontra += $amount;
                    }
                } else {
                    if (abs($amount) >= 0.005) {
                        $aset[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                        $tot_aset += $amount;
                    }
                }
            } elseif ($a->tipe_akun === 'kewajiban') {
                if (abs($amount) >= 0.005) {
                    $kewajiban[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                    $tot_kewajiban += $amount;
                }
            } elseif ($a->tipe_akun === 'ekuitas') {
                if (abs($amount) >= 0.005) {
                    $ekuitas[] = array('kode' => $a->kode, 'nama' => $a->nama, 'jumlah' => $amount);
                    $tot_ekuitas_akun += $amount;
                }
            } elseif ($a->tipe_akun === 'pendapatan') {
                if ((int) $a->is_kontra === 1) {
                    $tot_potongan += $amount;
                } else {
                    $tot_pendapatan += $amount;
                }
            } elseif ($a->tipe_akun === 'beban') {
                $tot_beban += $amount;
            }
        }
        $laba_berjalan = ($tot_pendapatan - $tot_potongan) - $tot_beban;
        $total_aset_neto = $tot_aset - $tot_aset_kontra;
        $total_ekuitas = $tot_ekuitas_akun + $laba_berjalan;
        $total_kewajiban_ekuitas = $tot_kewajiban + $total_ekuitas;
        return array(
            'aset' => $aset,
            'aset_kontra' => $aset_kontra,
            'total_aset_kotor' => $tot_aset,
            'total_aset_kontra' => $tot_aset_kontra,
            'total_aset' => $total_aset_neto,
            'kewajiban' => $kewajiban,
            'total_kewajiban' => $tot_kewajiban,
            'ekuitas' => $ekuitas,
            'total_ekuitas_akun' => $tot_ekuitas_akun,
            'laba_berjalan' => $laba_berjalan,
            'total_ekuitas' => $total_ekuitas,
            'total_kewajiban_ekuitas' => $total_kewajiban_ekuitas,
            'seimbang' => abs($total_aset_neto - $total_kewajiban_ekuitas) < 0.005,
        );
    }

    // ------------------------------------------------------------------
    // Laporan arus kas (metode langsung sederhana)
    // ------------------------------------------------------------------

    protected function _cash_coa_ids()
    {
        $rows = $this->db
            ->select('id')
            ->where('(is_kas = 1 OR is_bank = 1)', NULL, FALSE)
            ->where('is_posting', 1)
            ->get('accounting_coa')->result();
        $ids = array();
        foreach ($rows as $r) {
            $ids[] = (int) $r->id;
        }
        return $ids;
    }

    public function cash_flow($mulai, $sampai, $filters = array())
    {
        $cash_ids = $this->_cash_coa_ids();
        $cash_before = $this->_cash_total(NULL, date('Y-m-d', strtotime($mulai . ' -1 day')), $cash_ids, $filters);

        $categories = array(
            'operasi' => array('label' => 'Arus Kas dari Aktivitas Operasi', 'rows' => array(), 'total' => 0.0),
            'investasi' => array('label' => 'Arus Kas dari Aktivitas Investasi', 'rows' => array(), 'total' => 0.0),
            'pendanaan' => array('label' => 'Arus Kas dari Aktivitas Pendanaan', 'rows' => array(), 'total' => 0.0),
        );
        if (empty($cash_ids)) {
            return array(
                'categories' => $categories,
                'saldo_awal' => $cash_before,
                'kenaikan' => 0.0,
                'saldo_akhir' => $cash_before,
            );
        }

        // Ambil jurnal yang menyentuh akun kas/bank pada periode
        $this->db->select('h.id AS journal_id, h.tanggal, h.nomor_jurnal, h.deskripsi, d.akun_id, d.debit, d.kredit, '
            . 'c.tipe_akun, c.kelompok_akun, c.kode, c.nama, c.is_kas, c.is_bank');
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->join('accounting_coa c', 'c.id = d.akun_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal >=', $mulai);
        $this->db->where('h.tanggal <=', $sampai);
        if (!empty($filters['unit_id'])) {
            $this->db->where('d.unit_id', (int) $filters['unit_id']);
        }
        $this->db->where(
            'h.id IN (SELECT DISTINCT d2.journal_id FROM accounting_journal_details d2 '
            . 'JOIN accounting_coa c2 ON c2.id = d2.akun_id WHERE (c2.is_kas = 1 OR c2.is_bank = 1))',
            NULL,
            FALSE
        );
        $this->db->order_by('h.tanggal', 'ASC')->order_by('h.id', 'ASC')->order_by('d.id', 'ASC');
        $lines = $this->db->get()->result();

        $journals = array();
        foreach ($lines as $l) {
            $jid = (int) $l->journal_id;
            if (!isset($journals[$jid])) {
                $journals[$jid] = array(
                    'tanggal' => $l->tanggal,
                    'nomor_jurnal' => $l->nomor_jurnal,
                    'deskripsi' => $l->deskripsi,
                    'cash_net' => 0.0,
                    'is_investasi' => FALSE,
                    'is_pendanaan' => FALSE,
                    'counter_label' => array(),
                );
            }
            $is_cash = ((int) $l->is_kas === 1 || (int) $l->is_bank === 1);
            if ($is_cash) {
                $journals[$jid]['cash_net'] += ((float) $l->debit - (float) $l->kredit);
            } else {
                if (!in_array($l->nama, $journals[$jid]['counter_label'], TRUE)) {
                    $journals[$jid]['counter_label'][] = $l->nama;
                }
                $kelompok = strtolower((string) $l->kelompok_akun);
                if ($l->tipe_akun === 'aset' && (strpos($kelompok, 'aset tetap') !== FALSE || strpos($kelompok, 'investasi') !== FALSE)) {
                    $journals[$jid]['is_investasi'] = TRUE;
                }
                if ($l->tipe_akun === 'ekuitas' || (strpos($kelompok, 'jangka panjang') !== FALSE)) {
                    $journals[$jid]['is_pendanaan'] = TRUE;
                }
            }
        }

        foreach ($journals as $j) {
            $net = round($j['cash_net'], 2);
            if (abs($net) < 0.005) {
                continue; // transfer internal kas/bank, net nol
            }
            if ($j['is_investasi']) {
                $cat = 'investasi';
            } elseif ($j['is_pendanaan']) {
                $cat = 'pendanaan';
            } else {
                $cat = 'operasi';
            }
            $categories[$cat]['rows'][] = array(
                'tanggal' => $j['tanggal'],
                'nomor_jurnal' => $j['nomor_jurnal'],
                'deskripsi' => $j['deskripsi'] . ($j['counter_label'] ? ' (' . implode(', ', $j['counter_label']) . ')' : ''),
                'jumlah' => $net,
            );
            $categories[$cat]['total'] += $net;
        }
        $kenaikan = $categories['operasi']['total'] + $categories['investasi']['total'] + $categories['pendanaan']['total'];
        return array(
            'categories' => $categories,
            'saldo_awal' => $cash_before,
            'kenaikan' => $kenaikan,
            'saldo_akhir' => $cash_before + $kenaikan,
        );
    }

    protected function _cash_total($dari, $sampai, $cash_ids, $filters = array())
    {
        if (empty($cash_ids)) {
            return 0.0;
        }
        $this->db->select('COALESCE(SUM(d.debit - d.kredit),0) AS saldo', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where_in('d.akun_id', $cash_ids);
        if ($dari !== NULL && accounting_valid_date($dari)) {
            $this->db->where('h.tanggal >=', $dari);
        }
        if ($sampai !== NULL && accounting_valid_date($sampai)) {
            $this->db->where('h.tanggal <=', $sampai);
        }
        if (!empty($filters['unit_id'])) {
            $this->db->where('d.unit_id', (int) $filters['unit_id']);
        }
        $row = $this->db->get()->row();
        return $row ? (float) $row->saldo : 0.0;
    }

    // ------------------------------------------------------------------
    // Laporan perubahan ekuitas
    // ------------------------------------------------------------------

    public function equity_statement($mulai, $sampai, $filters = array())
    {
        $before = date('Y-m-d', strtotime($mulai . ' -1 day'));
        $open_rows = $this->_movement_query(NULL, $before, $filters);
        $period_rows = $this->_movement_query($mulai, $sampai, $filters);
        $akun_ekuitas = $this->db
            ->where('tipe_akun', 'ekuitas')
            ->where('is_posting', 1)
            ->order_by('kode', 'ASC')
            ->get('accounting_coa')->result();
        $rows = array();
        $tot_awal = 0.0;
        $tot_tambah = 0.0;
        $tot_kurang = 0.0;
        foreach ($akun_ekuitas as $a) {
            $id = (int) $a->id;
            $od = isset($open_rows[$id]) ? $open_rows[$id]['debit'] : 0.0;
            $ok = isset($open_rows[$id]) ? $open_rows[$id]['kredit'] : 0.0;
            $pd = isset($period_rows[$id]) ? $period_rows[$id]['debit'] : 0.0;
            $pk = isset($period_rows[$id]) ? $period_rows[$id]['kredit'] : 0.0;
            $awal = $this->_normal_amount($a->saldo_normal, $od, $ok);
            $tambah = $a->saldo_normal === 'kredit' ? $pk : $pd;
            $kurang = $a->saldo_normal === 'kredit' ? $pd : $pk;
            $akhir = $this->_normal_amount($a->saldo_normal, $od + $pd, $ok + $pk);
            if (abs($awal) < 0.005 && abs($tambah) < 0.005 && abs($kurang) < 0.005 && abs($akhir) < 0.005) {
                continue;
            }
            $rows[] = (object) array(
                'kode' => $a->kode,
                'nama' => $a->nama,
                'saldo_awal' => $awal,
                'penambahan' => $tambah,
                'pengurangan' => $kurang,
                'saldo_akhir' => $akhir,
            );
            $tot_awal += $awal;
            $tot_tambah += $tambah;
            $tot_kurang += $kurang;
        }
        $laba = $this->income_statement($mulai, $sampai, $filters);
        $laba_periode = $laba['laba'];
        return array(
            'rows' => $rows,
            'total_awal' => $tot_awal,
            'total_penambahan' => $tot_tambah,
            'total_pengurangan' => $tot_kurang,
            'laba_periode' => $laba_periode,
            'total_akhir' => $tot_awal + $tot_tambah - $tot_kurang + $laba_periode,
        );
    }

    // ------------------------------------------------------------------
    // Laporan kas/bank dan buku kas harian
    // ------------------------------------------------------------------

    public function cash_bank_accounts()
    {
        return $this->db
            ->select('ca.id, ca.kode, ca.nama, ca.jenis, ca.nomor_rekening, ca.nama_bank, ca.coa_id, c.kode AS coa_kode, c.nama AS coa_nama')
            ->from('accounting_cash_accounts ca')
            ->join('accounting_coa c', 'c.id = ca.coa_id', 'left')
            ->order_by('ca.jenis', 'ASC')->order_by('ca.kode', 'ASC')
            ->get()->result();
    }

    public function cash_bank_report($mulai, $sampai, $cash_account_id = 0, $unit_id = 0)
    {
        $filters = array();
        if ((int) $unit_id > 0) {
            $filters['unit_id'] = (int) $unit_id;
        }
        $accounts = $this->cash_bank_accounts();
        $summary = array();
        $detail = array();
        foreach ($accounts as $acc) {
            if ((int) $cash_account_id > 0 && (int) $acc->id !== (int) $cash_account_id) {
                continue;
            }
            $before = date('Y-m-d', strtotime($mulai . ' -1 day'));
            $open = $this->account_sum($acc->coa_id, NULL, $before, $unit_id);
            $open_balance = $open['debit'] - $open['kredit'];
            $mut = $this->account_sum($acc->coa_id, $mulai, $sampai, $unit_id);
            $masuk = $mut['debit'];
            $keluar = $mut['kredit'];
            $akhir = $open_balance + $masuk - $keluar;
            $summary[] = (object) array(
                'cash_account_id' => (int) $acc->id,
                'kode' => $acc->kode,
                'nama' => $acc->nama,
                'jenis' => $acc->jenis,
                'nomor_rekening' => $acc->nomor_rekening,
                'saldo_awal' => $open_balance,
                'total_masuk' => $masuk,
                'total_keluar' => $keluar,
                'saldo_akhir' => $akhir,
            );
            if ((int) $cash_account_id > 0) {
                $this->db->select('h.tanggal, h.nomor_jurnal, h.deskripsi, h.sumber, d.debit, d.kredit, d.keterangan, d.referensi, '
                    . 'p.nama AS partner_nama, u.nm_unit AS unit_nama');
                $this->db->from('accounting_journal_details d');
                $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
                $this->db->join('accounting_partners p', 'p.id = d.partner_id', 'left');
                $this->db->join('unit u', 'u.id_unit = d.unit_id', 'left');
                $this->db->where('d.akun_id', (int) $acc->coa_id);
                $this->db->where('h.status', 'approved');
                $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
                $this->db->where('h.tanggal >=', $mulai);
                $this->db->where('h.tanggal <=', $sampai);
                if ((int) $unit_id > 0) {
                    $this->db->where('d.unit_id', (int) $unit_id);
                }
                $this->db->order_by('h.tanggal', 'ASC')->order_by('h.id', 'ASC')->order_by('d.id', 'ASC');
                $running = $open_balance;
                foreach ($this->db->get()->result() as $r) {
                    $running += ((float) $r->debit - (float) $r->kredit);
                    $detail[] = (object) array(
                        'tanggal' => $r->tanggal,
                        'nomor_jurnal' => $r->nomor_jurnal,
                        'sumber' => $r->sumber,
                        'deskripsi' => $r->deskripsi,
                        'keterangan' => $r->keterangan,
                        'referensi' => $r->referensi,
                        'partner_nama' => $r->partner_nama,
                        'unit_nama' => $r->unit_nama,
                        'debit' => (float) $r->debit,
                        'kredit' => (float) $r->kredit,
                        'saldo' => $running,
                    );
                }
            }
        }
        return array('summary' => $summary, 'detail' => $detail);
    }

    public function daily_cash_report($mulai, $sampai, $cash_account_id = 0, $unit_id = 0)
    {
        $coa_ids = array();
        $accounts = $this->cash_bank_accounts();
        $selected = NULL;
        foreach ($accounts as $acc) {
            if ((int) $cash_account_id > 0) {
                if ((int) $acc->id === (int) $cash_account_id) {
                    $coa_ids[] = (int) $acc->coa_id;
                    $selected = $acc;
                }
            } else {
                $coa_ids[] = (int) $acc->coa_id;
            }
        }
        if (empty($coa_ids)) {
            return array('rows' => array(), 'saldo_awal' => 0.0, 'selected' => $selected);
        }
        $before = date('Y-m-d', strtotime($mulai . ' -1 day'));
        $this->db->select('COALESCE(SUM(d.debit - d.kredit),0) AS saldo', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where_in('d.akun_id', $coa_ids);
        $this->db->where('h.tanggal <=', $before);
        if ((int) $unit_id > 0) {
            $this->db->where('d.unit_id', (int) $unit_id);
        }
        $row = $this->db->get()->row();
        $opening = $row ? (float) $row->saldo : 0.0;

        $this->db->select('h.tanggal, SUM(d.debit) AS total_debit, SUM(d.kredit) AS total_kredit', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where_in('d.akun_id', $coa_ids);
        $this->db->where('h.tanggal >=', $mulai);
        $this->db->where('h.tanggal <=', $sampai);
        if ((int) $unit_id > 0) {
            $this->db->where('d.unit_id', (int) $unit_id);
        }
        $this->db->group_by('h.tanggal')->order_by('h.tanggal', 'ASC');
        $rows = array();
        $running = $opening;
        foreach ($this->db->get()->result() as $r) {
            $masuk = (float) $r->total_debit;
            $keluar = (float) $r->total_kredit;
            $running += $masuk - $keluar;
            $rows[] = (object) array(
                'tanggal' => $r->tanggal,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'neto' => $masuk - $keluar,
                'saldo' => $running,
            );
        }
        return array('rows' => $rows, 'saldo_awal' => $opening, 'selected' => $selected);
    }

    // ------------------------------------------------------------------
    // Laporan hutang piutang dan umur piutang
    // ------------------------------------------------------------------

    public function receivables_payables($sampai, $filters = array())
    {
        $piutang = array();
        $hutang = array();
        $piutang_total = 0.0;
        $hutang_total = 0.0;

        // Piutang: akun aset dengan nama/kelompok mengandung piutang
        $this->db->select('c.*');
        $this->db->from('accounting_coa c');
        $this->db->where('c.tipe_akun', 'aset');
        $this->db->where('c.is_posting', 1);
        $this->db->group_start();
        $this->db->like('c.nama', 'piutang');
        $this->db->or_like('c.kelompok_akun', 'piutang');
        $this->db->group_end();
        $this->db->order_by('c.kode', 'ASC');
        $piutang_accounts = $this->db->get()->result();

        foreach ($piutang_accounts as $acc) {
            $balance = $this->_account_balance_up_to($acc, $sampai, $filters);
            $partners = $this->_partner_breakdown($acc, $sampai, $filters, 'debit');
            if (abs($balance) < 0.005 && empty($partners)) {
                continue;
            }
            $piutang[] = (object) array('kode' => $acc->kode, 'nama' => $acc->nama, 'saldo' => $balance, 'partners' => $partners);
            $piutang_total += $balance;
        }

        // Hutang: akun kewajiban
        $hutang_accounts = $this->db
            ->where('tipe_akun', 'kewajiban')
            ->where('is_posting', 1)
            ->order_by('kode', 'ASC')
            ->get('accounting_coa')->result();
        foreach ($hutang_accounts as $acc) {
            $balance = $this->_account_balance_up_to($acc, $sampai, $filters);
            $partners = $this->_partner_breakdown($acc, $sampai, $filters, 'kredit');
            if (abs($balance) < 0.005 && empty($partners)) {
                continue;
            }
            $hutang[] = (object) array('kode' => $acc->kode, 'nama' => $acc->nama, 'saldo' => $balance, 'partners' => $partners);
            $hutang_total += $balance;
        }
        return array(
            'piutang' => $piutang,
            'total_piutang' => $piutang_total,
            'hutang' => $hutang,
            'total_hutang' => $hutang_total,
        );
    }

    protected function _account_balance_up_to($acc, $sampai, $filters = array())
    {
        $this->db->select('COALESCE(SUM(d.debit),0) AS total_debit, COALESCE(SUM(d.kredit),0) AS total_kredit', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->where('d.akun_id', (int) $acc->id);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal <=', $sampai);
        if (!empty($filters['unit_id'])) {
            $this->db->where('d.unit_id', (int) $filters['unit_id']);
        }
        $row = $this->db->get()->row();
        $debit = $row ? (float) $row->total_debit : 0.0;
        $kredit = $row ? (float) $row->total_kredit : 0.0;
        return $this->_normal_amount($acc->saldo_normal, $debit, $kredit);
    }

    protected function _partner_breakdown($acc, $sampai, $filters, $normal_side = 'debit')
    {
        $this->db->select('COALESCE(p.nama, "Umum") AS partner_nama, COALESCE(SUM(d.debit),0) AS total_debit, COALESCE(SUM(d.kredit),0) AS total_kredit', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->join('accounting_partners p', 'p.id = d.partner_id', 'left');
        $this->db->where('d.akun_id', (int) $acc->id);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal <=', $sampai);
        if (!empty($filters['unit_id'])) {
            $this->db->where('d.unit_id', (int) $filters['unit_id']);
        }
        $this->db->group_by('partner_nama');
        $out = array();
        foreach ($this->db->get()->result() as $r) {
            $saldo = $normal_side === 'debit' ? ((float) $r->total_debit - (float) $r->total_kredit) : ((float) $r->total_kredit - (float) $r->total_debit);
            if (abs($saldo) < 0.005) {
                continue;
            }
            $out[] = array('partner_nama' => $r->partner_nama, 'saldo' => $saldo);
        }
        return $out;
    }

    public function aging_receivables($sampai, $filters = array())
    {
        $max_days = 30;
        $piutang_accounts = $this->db
            ->select('c.id, c.kode, c.nama')
            ->from('accounting_coa c')
            ->where('c.tipe_akun', 'aset')
            ->where('c.is_posting', 1)
            ->group_start()
            ->like('c.nama', 'piutang')
            ->or_like('c.kelompok_akun', 'piutang')
            ->group_end()
            ->order_by('c.kode', 'ASC')
            ->get()->result();
        if (empty($piutang_accounts)) {
            return array('rows' => array(), 'total' => array('total' => 0, 'b1' => 0, 'b2' => 0, 'b3' => 0, 'b4' => 0));
        }
        $acc_map = array();
        $acc_ids = array();
        foreach ($piutang_accounts as $a) {
            $acc_map[(int) $a->id] = $a;
            $acc_ids[] = (int) $a->id;
        }

        $this->db->select('d.akun_id, d.partner_id, d.debit, d.kredit, h.tanggal, h.id AS journal_id, h.nomor_jurnal, COALESCE(p.nama, "Umum") AS partner_nama', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->join('accounting_partners p', 'p.id = d.partner_id', 'left');
        $this->db->where_in('d.akun_id', $acc_ids);
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal <=', $sampai);
        if (!empty($filters['unit_id'])) {
            $this->db->where('d.unit_id', (int) $filters['unit_id']);
        }
        $this->db->order_by('h.tanggal', 'ASC')->order_by('h.id', 'ASC')->order_by('d.id', 'ASC');
        $lines = $this->db->get()->result();

        // FIFO queue debit per akun+partner; kredit mengurangi debit tertua.
        $queues = array();
        $meta = array();
        foreach ($lines as $l) {
            $acc_id = (int) $l->akun_id;
            $partner_key = (string) $l->partner_nama;
            $key = $acc_id . '|' . $partner_key;
            if (!isset($queues[$key])) {
                $queues[$key] = array();
                $meta[$key] = array('akun_id' => $acc_id, 'partner_nama' => $partner_key, 'unapplied_credit' => 0.0);
            }
            $debit = (float) $l->debit;
            $kredit = (float) $l->kredit;
            if ($debit > 0) {
                $queues[$key][] = array('tanggal' => $l->tanggal, 'sisa' => $debit);
            }
            if ($kredit > 0) {
                $remaining = $kredit;
                while ($remaining > 0.0001 && !empty($queues[$key])) {
                    $idx = 0;
                    if ($queues[$key][$idx]['sisa'] <= $remaining + 0.0001) {
                        $remaining -= $queues[$key][$idx]['sisa'];
                        array_shift($queues[$key]);
                    } else {
                        $queues[$key][$idx]['sisa'] -= $remaining;
                        $remaining = 0;
                    }
                }
                if ($remaining > 0.0001) {
                    $meta[$key]['unapplied_credit'] += $remaining;
                }
            }
        }

        $as_of_ts = strtotime($sampai);
        $rows = array();
        $tot = array('total' => 0.0, 'b1' => 0.0, 'b2' => 0.0, 'b3' => 0.0, 'b4' => 0.0);
        foreach ($queues as $key => $queue) {
            $b1 = $b2 = $b3 = $b4 = 0.0;
            $unapplied = $meta[$key]['unapplied_credit'];
            foreach ($queue as $item) {
                $days = (int) floor(($as_of_ts - strtotime($item['tanggal'])) / 86400);
                $sisa = $item['sisa'];
                if ($days <= 30) {
                    $b1 += $sisa;
                } elseif ($days <= 60) {
                    $b2 += $sisa;
                } elseif ($days <= 90) {
                    $b3 += $sisa;
                } else {
                    $b4 += $sisa;
                }
            }
            if ($unapplied > 0.005) {
                // saldo kredit (uang muka/lebih bayar) disajikan negatif pada bucket berjalan
                $b1 -= $unapplied;
            }
            $total = $b1 + $b2 + $b3 + $b4;
            if (abs($total) < 0.005) {
                continue;
            }
            $acc = $acc_map[$meta[$key]['akun_id']];
            $rows[] = (object) array(
                'partner_nama' => $meta[$key]['partner_nama'],
                'kode' => $acc->kode,
                'nama' => $acc->nama,
                'total' => $total,
                'b1' => $b1,
                'b2' => $b2,
                'b3' => $b3,
                'b4' => $b4,
            );
            $tot['total'] += $total;
            $tot['b1'] += $b1;
            $tot['b2'] += $b2;
            $tot['b3'] += $b3;
            $tot['b4'] += $b4;
        }
        usort($rows, function ($a, $b) {
            return strcmp($a->partner_nama, $b->partner_nama);
        });
        return array('rows' => $rows, 'total' => $tot);
    }

    // ------------------------------------------------------------------
    // Dashboard
    // ------------------------------------------------------------------

    public function dashboard_summary($tahun, $bulan)
    {
        $mulai = sprintf('%04d-%02d-01', (int) $tahun, (int) $bulan);
        $sampai = date('Y-m-t', strtotime($mulai));
        $today = date('Y-m-d');

        $cash_ids = $this->_cash_coa_ids();
        $cash_bank = $this->_cash_total(NULL, $today, $cash_ids, array());

        $pl = $this->income_statement($mulai, $sampai, array());

        $pasien = $this->_sum_accounts_by_name(array('piutang pasien umum'), $today);
        $bpjs = $this->_sum_accounts_by_name(array('piutang pasien bpjs'), $today);
        $hutang_usaha = $this->_sum_accounts_by_name(array('hutang usaha'), $today);
        $hutang_pajak = $this->_sum_accounts_by_name(array('hutang pajak'), $today);

        $period = $this->db
            ->where('tanggal_mulai <=', $today)
            ->where('tanggal_selesai >=', $today)
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('accounting_periods')->row();

        $unapproved = $this->db
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->where_in('status', array('draft', 'submitted', 'rejected'))
            ->count_all_results('accounting_journal_headers');

        $status_counts = array('draft' => 0, 'submitted' => 0, 'approved' => 0, 'rejected' => 0);
        foreach ($this->db->select('status, COUNT(*) AS jumlah')->where('deleted_at IS NULL', NULL, FALSE)->group_by('status')->get('accounting_journal_headers')->result() as $r) {
            $status_counts[$r->status] = (int) $r->jumlah;
        }

        return array(
            'tanggal' => $today,
            'bulan' => (int) $bulan,
            'tahun' => (int) $tahun,
            'mulai' => $mulai,
            'sampai' => $sampai,
            'saldo_kas_bank' => $cash_bank,
            'pendapatan_bulan' => $pl['pendapatan_neto'],
            'beban_bulan' => $pl['total_beban'],
            'laba_bulan' => $pl['laba'],
            'piutang_pasien' => $pasien,
            'piutang_bpjs' => $bpjs,
            'hutang_usaha' => $hutang_usaha,
            'hutang_pajak' => $hutang_pajak,
            'periode' => $period,
            'unapproved' => $unapproved,
            'status_counts' => $status_counts,
            'chart' => $this->monthly_revenue_expense((int) $tahun, (int) $bulan, 12),
        );
    }

    protected function _sum_accounts_by_name($names, $sampai)
    {
        $this->db->select('COALESCE(SUM(CASE WHEN c.saldo_normal = \'kredit\' THEN d.kredit - d.debit ELSE d.debit - d.kredit END),0) AS saldo', FALSE);
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->join('accounting_coa c', 'c.id = d.akun_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal <=', $sampai);
        $this->db->group_start();
        foreach ($names as $i => $name) {
            if ($i === 0) {
                $this->db->like('LOWER(c.nama)', strtolower($name));
            } else {
                $this->db->or_like('LOWER(c.nama)', strtolower($name));
            }
        }
        $this->db->group_end();
        $this->db->where_in('c.tipe_akun', array('aset', 'kewajiban'));
        $this->db->where('c.is_posting', 1);
        $row = $this->db->get()->row();
        return $row ? (float) $row->saldo : 0.0;
    }

    /**
     * Grafik pendapatan & beban 12 bulan terakhir sampai bulan berjalan.
     */
    public function monthly_revenue_expense($tahun, $bulan, $count = 12)
    {
        $end = new DateTime(sprintf('%04d-%02d-01', (int) $tahun, (int) $bulan));
        $start = clone $end;
        $start->modify('-' . ((int) $count - 1) . ' months');
        $from = $start->format('Y-m-d');
        $to = $end->format('Y-m-t');

        $this->db->select('h.tanggal, d.debit, d.kredit, c.tipe_akun, c.is_kontra');
        $this->db->from('accounting_journal_details d');
        $this->db->join('accounting_journal_headers h', 'h.id = d.journal_id', 'inner');
        $this->db->join('accounting_coa c', 'c.id = d.akun_id', 'inner');
        $this->db->where('h.status', 'approved');
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('h.tanggal >=', $from);
        $this->db->where('h.tanggal <=', $to);
        $this->db->where_in('c.tipe_akun', array('pendapatan', 'beban'));
        $lines = $this->db->get()->result();

        $labels = array();
        $keys = array();
        $temp = clone $start;
        for ($i = 0; $i < (int) $count; $i++) {
            $key = $temp->format('Y-m');
            $keys[] = $key;
            $labels[] = accounting_bulan_nama((int) $temp->format('n')) . ' ' . $temp->format('y');
            $temp->modify('+1 month');
        }
        $rev = array_fill_keys($keys, 0.0);
        $exp = array_fill_keys($keys, 0.0);
        foreach ($lines as $l) {
            $key = substr($l->tanggal, 0, 7);
            if (!isset($rev[$key])) {
                continue;
            }
            $debit = (float) $l->debit;
            $kredit = (float) $l->kredit;
            if ($l->tipe_akun === 'pendapatan') {
                if ((int) $l->is_kontra === 1) {
                    $rev[$key] -= ($debit - $kredit);
                } else {
                    $rev[$key] += ($kredit - $debit);
                }
            } else {
                $exp[$key] += ($debit - $kredit);
            }
        }
        return array(
            'labels' => $labels,
            'pendapatan' => array_values($rev),
            'beban' => array_values($exp),
        );
    }
}
