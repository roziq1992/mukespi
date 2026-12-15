<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Log_akses_ep_model extends CI_Model
{
    private $table = 'log_akses_ep';
    private static $table_exists = NULL;
    private static $roles = NULL;

    public function __construct()
    {
        parent::__construct();
    }

    public function insert_log($data)
    {
        if (!$this->table_exists()) {
            log_message('error', 'Tabel log_akses_ep belum tersedia; akses EP tidak dicatat.');
            return FALSE;
        }

        $previous_debug = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        try {
            $ok = $this->db->insert($this->table, $data);
        } catch (Throwable $e) {
            $ok = FALSE;
            log_message('error', 'Gagal mencatat log akses EP: ' . $e->getMessage());
        }

        $this->db->db_debug = $previous_debug;
        return (bool) $ok;
    }

    public function get_logs($limit = 50, $offset = 0, $filters = array())
    {
        $this->db->from($this->table);
        $this->_apply_filters($filters);
        $this->db->order_by('accessed_at', 'DESC');
        $this->db->order_by('id_log', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result();
    }

    public function count_logs($filters = array())
    {
        $this->db->from($this->table);
        $this->_apply_filters($filters);
        return $this->db->count_all_results();
    }

    public function get_log($id)
    {
        return $this->db->where('id_log', (int) $id)->get($this->table)->row();
    }

    public function get_users()
    {
        return $this->db->select('id, name, email')
            ->from('users')
            ->order_by('name', 'ASC')
            ->get()
            ->result();
    }

    public function get_roles()
    {
        if (self::$roles === NULL) {
            self::$roles = $this->db->select('id, name')
                ->from('roles')
                ->order_by('id', 'ASC')
                ->get()
                ->result();
        }
        return self::$roles;
    }

    public function get_ep_meta($id_ep)
    {
        return $this->db->select('ep.id_ep, ep.no_ep, ep.isi_ep, s.no_standar, s.bab, p.id AS id_pokja, p.ket AS pokja_ket')
            ->from('elemen_penilaian ep')
            ->join('standar s', 's.id_standar = ep.id_standar', 'left')
            ->join('pokja p', 'p.bab = s.bab', 'left')
            ->where('ep.id_ep', (int) $id_ep)
            ->limit(1)
            ->get()
            ->row();
    }

    private function _apply_filters($filters)
    {
        if (!is_array($filters)) {
            return;
        }

        $q = isset($filters['q']) ? trim((string) $filters['q']) : '';
        if ($q !== '') {
            $this->db->group_start();
            $this->db->like('nama_user', $q);
            $this->db->or_like('username', $q);
            $this->db->or_like('role', $q);
            $this->db->or_like('unit', $q);
            $this->db->or_like('kode_ep', $q);
            $this->db->or_like('nama_ep', $q);
            $this->db->or_like('halaman', $q);
            $this->db->or_like('route', $q);
            $this->db->or_like('ip_address', $q);
            $this->db->or_like('user_agent', $q);
            $this->db->group_end();
        }

        $id_user = isset($filters['id_user']) ? (int) $filters['id_user'] : 0;
        if ($id_user > 0) {
            $this->db->where('id_user', $id_user);
        }

        $role_id = isset($filters['role_id']) ? (int) $filters['role_id'] : 0;
        if ($role_id > 0) {
            $this->db->where('role_id', $role_id);
        }

        $ep = isset($filters['ep']) ? trim((string) $filters['ep']) : '';
        if ($ep !== '') {
            $this->db->group_start();
            $this->db->like('kode_ep', $ep);
            $this->db->or_like('nama_ep', $ep);
            if (ctype_digit($ep)) {
                $this->db->or_where('id_ep', (int) $ep);
            }
            $this->db->group_end();
        }

        $dari = isset($filters['tanggal_dari']) ? trim((string) $filters['tanggal_dari']) : '';
        if ($dari !== '') {
            $this->db->where('accessed_at >=', $dari . ' 00:00:00');
        }

        $sampai = isset($filters['tanggal_sampai']) ? trim((string) $filters['tanggal_sampai']) : '';
        if ($sampai !== '') {
            $this->db->where('accessed_at <=', $sampai . ' 23:59:59');
        }
    }

    private function table_exists()
    {
        if (self::$table_exists === NULL) {
            self::$table_exists = $this->db->table_exists($this->table);
        }
        return self::$table_exists;
    }
}

/* End of file Log_akses_ep_model.php */
