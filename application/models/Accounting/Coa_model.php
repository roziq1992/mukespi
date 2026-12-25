<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Coa_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
    }

    public function count_all($filters = array())
    {
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results('accounting_coa c');
    }

    public function get_all($filters = array(), $limit = 0, $offset = 0)
    {
        $this->_apply_filters($filters);
        $this->db->select('c.*, p.kode AS induk_kode, p.nama AS induk_nama');
        $this->db->from('accounting_coa c');
        $this->db->join('accounting_coa p', 'p.id = c.induk_id', 'left');
        $this->db->order_by('c.kode', 'ASC');
        if ((int) $limit > 0) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    protected function _apply_filters($filters)
    {
        $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
        $tipe = isset($filters['tipe']) ? trim((string) $filters['tipe']) : '';
        $status = isset($filters['status']) ? trim((string) $filters['status']) : '';
        $posting = isset($filters['posting']) ? trim((string) $filters['posting']) : '';

        $this->db->where('c.deleted_at IS NULL', NULL, FALSE);
        if ($q !== '') {
            $this->db->group_start();
            $this->db->like('c.kode', $q);
            $this->db->or_like('c.nama', $q);
            $this->db->or_like('c.kelompok_akun', $q);
            $this->db->group_end();
        }
        if (in_array($tipe, array('aset', 'kewajiban', 'ekuitas', 'pendapatan', 'beban'), TRUE)) {
            $this->db->where('c.tipe_akun', $tipe);
        }
        if ($status === 'aktif' || $status === 'nonaktif') {
            $this->db->where('c.is_active', $status === 'aktif' ? 1 : 0);
        }
        if ($posting === 'posting') {
            $this->db->where('c.is_posting', 1);
        } elseif ($posting === 'induk') {
            $this->db->where('c.is_posting', 0);
        }
    }

    public function get_by_id($id)
    {
        return $this->db
            ->select('c.*, p.kode AS induk_kode, p.nama AS induk_nama')
            ->from('accounting_coa c')
            ->join('accounting_coa p', 'p.id = c.induk_id', 'left')
            ->where('c.id', (int) $id)
            ->get()->row();
    }

    public function get_by_kode($kode)
    {
        return $this->db->where('kode', trim((string) $kode))->get('accounting_coa')->row();
    }

    public function get_posting_accounts($q = '')
    {
        $this->db->select('c.id, c.kode, c.nama, c.tipe_akun, c.saldo_normal, c.is_kas, c.is_bank, c.kelompok_akun');
        $this->db->from('accounting_coa c');
        $this->db->where('c.deleted_at IS NULL', NULL, FALSE);
        $this->db->where('c.is_active', 1);
        $this->db->where('c.is_posting', 1);
        $this->db->where('NOT EXISTS (SELECT 1 FROM accounting_coa ch WHERE ch.induk_id = c.id AND ch.deleted_at IS NULL)', NULL, FALSE);
        if (trim((string) $q) !== '') {
            $this->db->group_start();
            $this->db->like('c.kode', trim((string) $q));
            $this->db->or_like('c.nama', trim((string) $q));
            $this->db->group_end();
        }
        return $this->db->order_by('c.kode', 'ASC')->get()->result();
    }

    public function get_group_accounts($except_id = 0)
    {
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        $this->db->where('is_posting', 0);
        if ((int) $except_id > 0) {
            $this->db->where('id !=', (int) $except_id);
        }
        return $this->db->order_by('kode', 'ASC')->get('accounting_coa')->result();
    }

    public function kode_exists($kode, $except_id = 0)
    {
        $this->db->where('kode', trim((string) $kode));
        if ((int) $except_id > 0) {
            $this->db->where('id !=', (int) $except_id);
        }
        return $this->db->count_all_results('accounting_coa') > 0;
    }

    public function has_children($id)
    {
        return $this->db
            ->where('induk_id', (int) $id)
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->count_all_results('accounting_coa') > 0;
    }

    public function has_journal_usage($id)
    {
        return $this->db->where('akun_id', (int) $id)->count_all_results('accounting_journal_details') > 0;
    }

    /**
     * Cek apakah $candidate_id adalah turunan (descendant) dari $node_id.
     * Dipakai mencegah parent cycle saat mengubah induk.
     */
    public function is_descendant($candidate_id, $node_id)
    {
        $candidate_id = (int) $candidate_id;
        $node_id = (int) $node_id;
        if ($candidate_id <= 0 || $node_id <= 0) {
            return FALSE;
        }
        $current = $candidate_id;
        $guard = 0;
        while ($current > 0 && $guard < 100) {
            $row = $this->db->select('induk_id')->where('id', $current)->get('accounting_coa')->row();
            if (!$row || $row->induk_id === NULL) {
                return FALSE;
            }
            if ((int) $row->induk_id === $node_id) {
                return TRUE;
            }
            $current = (int) $row->induk_id;
            $guard++;
        }
        return FALSE;
    }

    /**
     * Validasi aturan bisnis COA. Return string error atau NULL bila valid.
     * $data berisi field: kode, nama, tipe_akun, kelompok_akun, induk_id,
     * saldo_normal, mata_uang, is_kas, is_bank, is_posting, is_active, is_kontra
     */
    public function validate_account($data, $id = 0)
    {
        $id = (int) $id;
        $kode = trim((string) $data['kode']);
        $nama = trim((string) $data['nama']);
        $tipe = (string) $data['tipe_akun'];
        $saldo_normal = (string) $data['saldo_normal'];
        $is_kontra = !empty($data['is_kontra']) ? 1 : 0;
        $is_posting = !empty($data['is_posting']) ? 1 : 0;
        $is_kas = !empty($data['is_kas']) ? 1 : 0;
        $is_bank = !empty($data['is_bank']) ? 1 : 0;
        $induk_id = !empty($data['induk_id']) ? (int) $data['induk_id'] : NULL;

        if ($kode === '' || !preg_match('/^[0-9A-Za-z\.\-]+$/', $kode)) {
            return 'Kode akun wajib diisi dan hanya boleh berisi angka, huruf, titik, atau tanda hubung.';
        }
        if (strlen($kode) > 30) {
            return 'Kode akun maksimal 30 karakter.';
        }
        if ($nama === '') {
            return 'Nama akun wajib diisi.';
        }
        if (!in_array($tipe, array('aset', 'kewajiban', 'ekuitas', 'pendapatan', 'beban'), TRUE)) {
            return 'Tipe akun tidak valid.';
        }
        if (!accounting_saldo_normal_valid($tipe, $saldo_normal, $is_kontra)) {
            return 'Saldo normal tidak sesuai dengan tipe akun. Untuk akun kontra, saldo normal harus berlawanan dengan tipe akunnya.';
        }
        if ($this->kode_exists($kode, $id)) {
            return 'Kode akun ' . $kode . ' sudah digunakan.';
        }
        if ($is_kas && $is_bank) {
            return 'Akun tidak boleh ditandai sebagai kas dan bank sekaligus.';
        }
        if (($is_kas || $is_bank) && $tipe !== 'aset') {
            return 'Flag kas/bank hanya boleh untuk akun bertipe aset.';
        }
        if ($id > 0) {
            $current = $this->get_by_id($id);
            if (!$current || $current->deleted_at !== NULL) {
                return 'Akun tidak ditemukan.';
            }
            if ($this->has_children($id) && $is_posting === 1) {
                return 'Akun yang memiliki sub-akun harus bersifat non-posting (hanya untuk grouping).';
            }
            if ($is_posting === 1 && $this->has_journal_usage($id) && $induk_id !== NULL) {
                // boleh, hanya penanda; tidak memblokir
            }
        }
        if ($induk_id !== NULL) {
            if ($id > 0 && $induk_id === $id) {
                return 'Akun tidak boleh menjadi induk bagi dirinya sendiri.';
            }
            $parent = $this->get_by_id($induk_id);
            if (!$parent || $parent->deleted_at !== NULL) {
                return 'Akun induk tidak ditemukan.';
            }
            if ($parent->tipe_akun !== $tipe) {
                return 'Akun induk harus memiliki tipe akun yang sama.';
            }
            if ((int) $parent->is_posting === 1) {
                return 'Akun induk harus non-posting (hanya untuk grouping). Nonaktifkan status posting akun induk terlebih dahulu.';
            }
            if ($id > 0 && $this->is_descendant($induk_id, $id)) {
                return 'Relasi induk tidak valid (terdeteksi siklus hierarki).';
            }
        }
        return NULL;
    }

    public function insert_account($data, $user_id)
    {
        $now = date('Y-m-d H:i:s');
        $data['created_by'] = (int) $user_id ?: NULL;
        $data['created_at'] = $now;
        $data['updated_by'] = (int) $user_id ?: NULL;
        $data['updated_at'] = $now;
        $data['deleted_at'] = NULL;
        $this->db->insert('accounting_coa', $data);
        return (int) $this->db->insert_id();
    }

    public function update_account($id, $data, $user_id)
    {
        $data['updated_by'] = (int) $user_id ?: NULL;
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', (int) $id)->update('accounting_coa', $data);
        return TRUE;
    }

    public function calculate_level($induk_id)
    {
        if (empty($induk_id)) {
            return 1;
        }
        $parent = $this->db->select('level')->where('id', (int) $induk_id)->get('accounting_coa')->row();
        return $parent ? ((int) $parent->level + 1) : 1;
    }

    /**
     * Soft delete. Riwayat jurnal tetap utuh karena baris COA tidak dihapus fisik.
     * Ditolak bila masih ada sub-akun aktif.
     */
    public function soft_delete($id, $user_id)
    {
        $id = (int) $id;
        $row = $this->get_by_id($id);
        if (!$row || $row->deleted_at !== NULL) {
            return 'Akun tidak ditemukan.';
        }
        if ($this->has_children($id)) {
            return 'Akun masih memiliki sub-akun. Hapus/nonaktifkan sub-akun terlebih dahulu.';
        }
        $now = date('Y-m-d H:i:s');
        $this->db->where('id', $id)->update('accounting_coa', array(
            'is_active' => 0,
            'is_posting' => 0,
            'updated_by' => (int) $user_id ?: NULL,
            'updated_at' => $now,
            'deleted_at' => $now,
        ));
        return NULL;
    }

    public function toggle_active($id, $user_id)
    {
        $row = $this->get_by_id($id);
        if (!$row || $row->deleted_at !== NULL) {
            return 'Akun tidak ditemukan.';
        }
        $new = ((int) $row->is_active === 1) ? 0 : 1;
        $this->db->where('id', (int) $id)->update('accounting_coa', array(
            'is_active' => $new,
            'updated_by' => (int) $user_id ?: NULL,
            'updated_at' => date('Y-m-d H:i:s'),
        ));
        return NULL;
    }

    public function count_by_type()
    {
        $rows = $this->db
            ->select('tipe_akun, COUNT(*) AS jumlah')
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->group_by('tipe_akun')
            ->get('accounting_coa')->result();
        $out = array('aset' => 0, 'kewajiban' => 0, 'ekuitas' => 0, 'pendapatan' => 0, 'beban' => 0);
        foreach ($rows as $r) {
            $out[$r->tipe_akun] = (int) $r->jumlah;
        }
        return $out;
    }
}
