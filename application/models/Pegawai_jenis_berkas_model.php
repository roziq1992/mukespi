<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai_jenis_berkas_model extends CI_Model
{
    protected $table = 'pegawai_jenis_berkas';

    public function get_all($only_active = FALSE)
    {
        if ($only_active) {
            $this->db->where('is_active', 1);
        }
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('nama_berkas', 'ASC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id_jenis_berkas' => (int) $id))->row();
    }

    public function nama_exists($nama, $ignore_id = 0)
    {
        $this->db->where('nama_berkas', trim((string) $nama));
        $this->db->where('id_jenis_berkas !=', (int) $ignore_id);
        return $this->db->count_all_results($this->table) > 0;
    }

    private function _apply_filters($q = '', $status = 'semua')
    {
        if (trim((string) $q) !== '') {
            $q = trim((string) $q);
            $this->db->group_start();
            $this->db->like('nama_berkas', $q);
            $this->db->or_like('keterangan', $q);
            $this->db->group_end();
        }

        if ($status === 'aktif') {
            $this->db->where('is_active', 1);
        } elseif ($status === 'nonaktif') {
            $this->db->where('is_active', 0);
        }
    }

    public function total_rows($q = '', $status = 'semua')
    {
        $this->_apply_filters($q, $status);
        return $this->db->count_all_results($this->table);
    }

    public function get_limit_data($per_page = 10, $start = 0, $q = '', $status = 'semua', $sort = 'urutan', $order = 'asc')
    {
        $allowed_sort = array('urutan', 'nama_berkas', 'is_active', 'created_at', 'updated_at');
        if (!in_array($sort, $allowed_sort, TRUE)) {
            $sort = 'urutan';
        }
        $order = strtolower((string) $order) === 'desc' ? 'DESC' : 'ASC';

        $this->_apply_filters($q, $status);
        $this->db->order_by($sort, $order);
        if ($sort !== 'urutan') {
            $this->db->order_by('urutan', 'ASC');
        }
        $this->db->order_by('id_jenis_berkas', 'ASC');
        return $this->db->get($this->table, max(1, (int) $per_page), max(0, (int) $start))->result();
    }

    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return (int) $this->db->insert_id();
    }

    public function update($id, $data)
    {
        $this->db->where('id_jenis_berkas', (int) $id);
        return $this->db->update($this->table, $data);
    }

    public function delete($id)
    {
        $this->db->where('id_jenis_berkas', (int) $id);
        return $this->db->delete($this->table);
    }

    public function count_usage($id)
    {
        $this->db->where('id_jenis_berkas', (int) $id);
        return (int) $this->db->count_all_results('pegawai_berkas');
    }
}
