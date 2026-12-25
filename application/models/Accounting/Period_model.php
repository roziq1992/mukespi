<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Period_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
    }

    // ---------------- Fiscal Year ----------------

    public function get_fiscal_years()
    {
        return $this->db->order_by('tanggal_mulai', 'DESC')->get('accounting_fiscal_years')->result();
    }

    public function get_fiscal_year($id)
    {
        return $this->db->where('id', (int) $id)->get('accounting_fiscal_years')->row();
    }

    public function fiscal_kode_exists($kode, $except_id = 0)
    {
        $this->db->where('kode', trim((string) $kode));
        if ((int) $except_id > 0) {
            $this->db->where('id !=', (int) $except_id);
        }
        return $this->db->count_all_results('accounting_fiscal_years') > 0;
    }

    /**
     * Buat tahun fiskal beserta periode bulanan otomatis.
     */
    public function create_fiscal_year($data, $user_id)
    {
        $kode = trim((string) $data['kode']);
        $nama = trim((string) $data['nama']);
        $mulai = trim((string) $data['tanggal_mulai']);
        $selesai = trim((string) $data['tanggal_selesai']);
        if ($kode === '' || $nama === '') {
            return 'Kode dan nama tahun fiskal wajib diisi.';
        }
        if (!accounting_valid_date($mulai) || !accounting_valid_date($selesai)) {
            return 'Tanggal tahun fiskal tidak valid.';
        }
        if ($mulai > $selesai) {
            return 'Tanggal mulai tidak boleh melebihi tanggal selesai.';
        }
        if ($this->fiscal_kode_exists($kode)) {
            return 'Kode tahun fiskal sudah digunakan.';
        }
        $overlap = $this->db
            ->where('tanggal_mulai <=', $selesai)
            ->where('tanggal_selesai >=', $mulai)
            ->count_all_results('accounting_fiscal_years');
        if ($overlap > 0) {
            return 'Rentang tahun fiskal bertabrakan dengan tahun fiskal lain.';
        }

        $this->db->trans_begin();
        $now = date('Y-m-d H:i:s');
        $this->db->insert('accounting_fiscal_years', array(
            'kode' => $kode,
            'nama' => $nama,
            'tanggal_mulai' => $mulai,
            'tanggal_selesai' => $selesai,
            'is_closed' => 0,
            'created_at' => $now,
            'updated_at' => $now,
        ));
        $fy_id = (int) $this->db->insert_id();

        $start = new DateTime($mulai);
        $end = new DateTime($selesai);
        $cursor = new DateTime($start->format('Y-m-01'));
        $end_month = new DateTime($end->format('Y-m-01'));
        $guard = 0;
        while ($cursor <= $end_month && $guard < 240) {
            $p_start = new DateTime($cursor->format('Y-m-01'));
            $p_end = new DateTime($cursor->format('Y-m-t'));
            if ($p_start < $start) {
                $p_start = clone $start;
            }
            if ($p_end > $end) {
                $p_end = clone $end;
            }
            $pkode = substr($kode, 0, 2) . $cursor->format('Y-m');
            if (!$this->period_kode_exists($pkode)) {
                $this->db->insert('accounting_periods', array(
                    'fiscal_year_id' => $fy_id,
                    'kode' => $pkode,
                    'nama' => 'Periode ' . $cursor->format('m/Y'),
                    'tanggal_mulai' => $p_start->format('Y-m-d'),
                    'tanggal_selesai' => $p_end->format('Y-m-d'),
                    'status' => 'open',
                    'created_at' => $now,
                    'updated_at' => $now,
                ));
            }
            $cursor->modify('+1 month');
            $guard++;
        }

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            return 'Gagal membuat tahun fiskal.';
        }
        $this->db->trans_commit();
        return NULL;
    }

    // ---------------- Period ----------------

    public function period_kode_exists($kode, $except_id = 0)
    {
        $this->db->where('kode', trim((string) $kode));
        if ((int) $except_id > 0) {
            $this->db->where('id !=', (int) $except_id);
        }
        return $this->db->count_all_results('accounting_periods') > 0;
    }

    public function get_periods($filters = array())
    {
        $this->db->select('p.*, fy.kode AS fiscal_kode, fy.nama AS fiscal_nama');
        $this->db->from('accounting_periods p');
        $this->db->join('accounting_fiscal_years fy', 'fy.id = p.fiscal_year_id', 'left');
        if (!empty($filters['fiscal_year_id'])) {
            $this->db->where('p.fiscal_year_id', (int) $filters['fiscal_year_id']);
        }
        if (!empty($filters['status']) && in_array($filters['status'], array('open', 'closed'), TRUE)) {
            $this->db->where('p.status', $filters['status']);
        }
        if (!empty($filters['tahun'])) {
            $this->db->where('YEAR(p.tanggal_mulai)', (int) $filters['tahun']);
        }
        return $this->db->order_by('p.tanggal_mulai', 'ASC')->get()->result();
    }

    public function get_period($id)
    {
        return $this->db->select('p.*, fy.kode AS fiscal_kode, fy.nama AS fiscal_nama')
            ->from('accounting_periods p')
            ->join('accounting_fiscal_years fy', 'fy.id = p.fiscal_year_id', 'left')
            ->where('p.id', (int) $id)
            ->get()->row();
    }

    public function get_by_date($date)
    {
        if (!accounting_valid_date($date)) {
            return NULL;
        }
        return $this->db
            ->where('tanggal_mulai <=', $date)
            ->where('tanggal_selesai >=', $date)
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('accounting_periods')->row();
    }

    public function is_open($date)
    {
        $period = $this->get_by_date($date);
        return $period && $period->status === 'open';
    }

    public function insert_period($data)
    {
        $now = date('Y-m-d H:i:s');
        $data['created_at'] = $now;
        $data['updated_at'] = $now;
        $this->db->insert('accounting_periods', $data);
        return (int) $this->db->insert_id();
    }

    public function close_period($id, $user_id)
    {
        $period = $this->get_period($id);
        if (!$period) {
            return 'Periode tidak ditemukan.';
        }
        if ($period->status === 'closed') {
            return 'Periode sudah ditutup.';
        }
        $earlier_open = $this->db
            ->where('status', 'open')
            ->where('tanggal_mulai <', $period->tanggal_mulai)
            ->count_all_results('accounting_periods');
        if ($earlier_open > 0) {
            return 'Masih ada periode sebelumnya yang terbuka. Tutup periode secara berurutan.';
        }
        $pending = $this->db
            ->from('accounting_journal_headers h')
            ->where('h.periode_id', (int) $period->id)
            ->where('h.deleted_at IS NULL', NULL, FALSE)
            ->where_in('h.status', array('draft', 'submitted', 'rejected'))
            ->count_all_results();
        if ($pending > 0) {
            return 'Masih ada ' . $pending . ' jurnal belum approved pada periode ini. Selesaikan persetujuan sebelum menutup periode.';
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', (int) $period->id)->update('accounting_periods', array(
            'status' => 'closed',
            'closed_by' => (int) $user_id ?: NULL,
            'closed_at' => $now,
            'updated_at' => $now,
        ));

        $open_in_fy = $this->db->where('fiscal_year_id', (int) $period->fiscal_year_id)
            ->where('status', 'open')->count_all_results('accounting_periods');
        if ($open_in_fy === 0) {
            $this->db->where('id', (int) $period->fiscal_year_id)->update('accounting_fiscal_years', array(
                'is_closed' => 1,
                'updated_at' => $now,
            ));
        }
        return NULL;
    }

    public function open_period($id, $user_id)
    {
        $period = $this->get_period($id);
        if (!$period) {
            return 'Periode tidak ditemukan.';
        }
        if ($period->status === 'open') {
            return 'Periode sudah terbuka.';
        }
        $later_closed = $this->db
            ->where('status', 'closed')
            ->where('tanggal_mulai >', $period->tanggal_mulai)
            ->count_all_results('accounting_periods');
        if ($later_closed > 0) {
            return 'Masih ada periode setelah periode ini yang sudah ditutup. Buka secara berurutan dari periode terakhir.';
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', (int) $period->id)->update('accounting_periods', array(
            'status' => 'open',
            'closed_by' => NULL,
            'closed_at' => NULL,
            'updated_at' => $now,
        ));
        $this->db->where('id', (int) $period->fiscal_year_id)->update('accounting_fiscal_years', array(
            'is_closed' => 0,
            'updated_at' => $now,
        ));
        return NULL;
    }

    public function pending_period_summary()
    {
        $total = (int) $this->db->count_all('accounting_periods');
        $open = (int) $this->db->where('status', 'open')->count_all_results('accounting_periods');
        $closed = $total - $open;
        $current = $this->get_by_date(date('Y-m-d'));
        return array(
            'total' => $total,
            'open' => $open,
            'closed' => $closed,
            'current' => $current,
        );
    }
}
