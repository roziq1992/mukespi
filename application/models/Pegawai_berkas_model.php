<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai_berkas_model extends CI_Model
{
    protected $table = 'pegawai_berkas';
    protected $jenis_table = 'pegawai_jenis_berkas';

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, array('id_berkas' => (int) $id))->row();
    }

    public function get_by_pair($id_pegawai, $id_jenis_berkas)
    {
        return $this->db->get_where($this->table, array(
            'id_pegawai' => (int) $id_pegawai,
            'id_jenis_berkas' => (int) $id_jenis_berkas,
        ))->row();
    }

    public function get_by_pegawai($id_pegawai)
    {
        $this->db->select('pb.*, jb.nama_berkas, jb.keterangan, jb.urutan, jb.is_active AS jenis_is_active');
        $this->db->from($this->table . ' pb');
        $this->db->join($this->jenis_table . ' jb', 'jb.id_jenis_berkas = pb.id_jenis_berkas', 'inner');
        $this->db->where('pb.id_pegawai', (int) $id_pegawai);
        $this->db->order_by('jb.urutan', 'ASC');
        $this->db->order_by('jb.nama_berkas', 'ASC');
        return $this->db->get()->result();
    }

    public function get_active_jenis()
    {
        $this->db->where('is_active', 1);
        $this->db->order_by('urutan', 'ASC');
        $this->db->order_by('nama_berkas', 'ASC');
        return $this->db->get($this->jenis_table)->result();
    }

    public function get_panel_data($id_pegawai)
    {
        $active_jenis = $this->get_active_jenis();
        $rows = $this->get_by_pegawai($id_pegawai);

        $by_jenis = array();
        foreach ($rows as $row) {
            $by_jenis[(int) $row->id_jenis_berkas] = $row;
        }

        $cards = array();
        $active_ids = array();
        $filled = 0;

        foreach ($active_jenis as $jenis) {
            $jid = (int) $jenis->id_jenis_berkas;
            $active_ids[$jid] = TRUE;
            $berkas = isset($by_jenis[$jid]) ? $by_jenis[$jid] : NULL;
            if ($berkas) {
                $filled++;
            }
            $cards[] = array(
                'jenis' => $jenis,
                'berkas' => $berkas,
                'is_active_type' => TRUE,
            );
        }

        $archive = array();
        foreach ($rows as $row) {
            $jid = (int) $row->id_jenis_berkas;
            if (isset($active_ids[$jid]) || (int) $row->jenis_is_active === 1) {
                continue;
            }
            $archive[] = array(
                'jenis' => (object) array(
                    'id_jenis_berkas' => $jid,
                    'nama_berkas' => $row->nama_berkas,
                    'keterangan' => $row->keterangan,
                    'urutan' => $row->urutan,
                    'is_active' => 0,
                ),
                'berkas' => $row,
                'is_active_type' => FALSE,
            );
        }

        $total_active = count($cards);
        $percent = $total_active > 0 ? (int) round(($filled / $total_active) * 100) : 0;

        return array(
            'active_cards' => $cards,
            'archive_cards' => $archive,
            'total_active' => $total_active,
            'total_filled' => $filled,
            'percent' => $percent,
            'is_complete' => ($total_active > 0 && $filled === $total_active),
        );
    }

    public function save_for_pair($id_pegawai, $id_jenis_berkas, $data)
    {
        $this->db->trans_begin();

        $existing = $this->db->query(
            'SELECT * FROM `' . $this->table . '` WHERE id_pegawai = ? AND id_jenis_berkas = ? FOR UPDATE',
            array((int) $id_pegawai, (int) $id_jenis_berkas)
        )->row();

        $now = date('Y-m-d H:i:s');
        if ($existing) {
            unset($data['created_at']);
            if (!isset($data['updated_at'])) {
                $data['updated_at'] = $now;
            }
            $this->db->where('id_berkas', $existing->id_berkas);
            $this->db->update($this->table, $data);
            $id_berkas = (int) $existing->id_berkas;
        } else {
            $data['id_pegawai'] = (int) $id_pegawai;
            $data['id_jenis_berkas'] = (int) $id_jenis_berkas;
            if (!isset($data['created_at'])) {
                $data['created_at'] = $now;
            }
            if (!isset($data['updated_at'])) {
                $data['updated_at'] = $now;
            }
            $this->db->insert($this->table, $data);
            $id_berkas = (int) $this->db->insert_id();
        }

        if ($this->db->trans_status() === FALSE || !$id_berkas) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();

        return array(
            'id_berkas' => $id_berkas,
            'existing' => $existing,
        );
    }

    public function delete_by_id($id_berkas)
    {
        $this->db->trans_begin();
        $this->db->where('id_berkas', (int) $id_berkas);
        $this->db->delete($this->table);

        if ($this->db->trans_status() === FALSE || $this->db->affected_rows() < 1) {
            $this->db->trans_rollback();
            return FALSE;
        }

        $this->db->trans_commit();
        return TRUE;
    }
}
