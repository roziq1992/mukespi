<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Model Galeri Video.
 *
 * Modul hanya menyimpan URL video (Google Drive, YouTube, atau video langsung),
 * bukan berkas video. Semua query memakai Query Builder CodeIgniter 3.
 */
class Galeri_video_model extends CI_Model
{
    public $table = 'galeri_video';
    public $history_table = 'galeri_video_history';
    public $id = 'id';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Ambil daftar video.
     *
     * @param array    $filters    q (judul/deskripsi)
     * @param int|null $limit
     * @param int      $offset
     * @param bool     $only_active
     */
    public function get_videos($filters = array(), $limit = NULL, $offset = 0, $only_active = FALSE)
    {
        $this->db->from($this->table);

        $this->_apply_filters($filters, $only_active);

        $this->db->order_by($this->table . '.urutan', 'ASC');
        $this->db->order_by($this->table . '.created_at', 'DESC');
        $this->db->order_by($this->table . '.id', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Total video sesuai filter (untuk pagination).
     */
    public function count_videos($filters = array(), $only_active = FALSE)
    {
        $this->db->from($this->table);

        $this->_apply_filters($filters, $only_active);

        return $this->db->count_all_results();
    }

    /**
     * Ambil satu video.
     */
    public function get_by_id($id, $only_active = FALSE)
    {
        $this->db->from($this->table);
        $this->db->where($this->table . '.id', (int) $id);

        if ($only_active) {
            $this->db->where($this->table . '.status', 1);
        }

        return $this->db->get()->row();
    }

    /**
     * Simpan video baru.
     */
    public function insert_video($data)
    {
        $this->db->insert($this->table, $data);

        return (int) $this->db->insert_id();
    }

    /**
     * Ubah video.
     */
    public function update_video($id, $data)
    {
        $this->db->where('id', (int) $id);
        $this->db->update($this->table, $data);

        return $this->db->affected_rows();
    }

    /**
     * Hapus video beserta riwayat tontonannya.
     */
    public function delete_video($id)
    {
        $this->delete_history_by_video((int) $id);

        $this->db->where('id', (int) $id);
        $this->db->delete($this->table);

        return $this->db->affected_rows();
    }

    /**
     * Aktif/nonaktifkan video.
     */
    public function toggle_status($id)
    {
        $row = $this->get_by_id($id);

        if (!$row) {
            return FALSE;
        }

        $status = ((int) $row->status === 1) ? 0 : 1;

        $this->db->where('id', (int) $row->id);
        $this->db->update($this->table, array(
            'status' => $status,
            'updated_by' => (int) $this->session->userdata('id'),
            'updated_at' => date('Y-m-d H:i:s'),
        ));

        return $status;
    }

    /**
     * Daftar kategori yang sudah dipakai (untuk filter/ringkasan).
     */
    public function get_categories($only_active = FALSE)
    {
        $this->db->distinct();
        $this->db->select('kategori');
        $this->db->from($this->table);
        $this->db->where('kategori IS NOT NULL', NULL, FALSE);
        $this->db->where('kategori !=', '');

        if ($only_active) {
            $this->db->where('status', 1);
        }

        $this->db->order_by('kategori', 'ASC');

        $result = array();

        foreach ($this->db->get()->result() as $row) {
            $kategori = trim((string) $row->kategori);
            if ($kategori !== '') {
                $result[] = $kategori;
            }
        }

        return $result;
    }

    /* =====================================================================
     * RIWAYAT TONTONAN
     * ================================================================== */

    /**
     * Apakah tabel riwayat sudah terpasang.
     */
    public function history_available()
    {
        return $this->db->table_exists($this->history_table);
    }

    /**
     * Catat/segarkan riwayat tontonan.
     *
     * Satu baris per owner-video. watch_count hanya bertambah bila tontonan
     * terakhir lebih dari 30 menit lalu, sehingga refresh berulang tidak
     * menggelembungkan angka.
     */
    public function record_history($owner_key, $video_id, $viewer_name = '')
    {
        $owner_key = trim((string) $owner_key);
        $viewer_name = trim((string) $viewer_name);

        if ($owner_key === '' || !$this->history_available()) {
            return FALSE;
        }

        if ($viewer_name === '') {
            $viewer_name = 'Pengguna';
        }

        $now = date('Y-m-d H:i:s');

        $sql = "INSERT INTO `{$this->history_table}`
                    (`owner_key`, `viewer_name`, `video_id`, `watch_count`, `first_watched_at`, `watched_at`)
                VALUES (?, ?, ?, 1, ?, ?)
                ON DUPLICATE KEY UPDATE
                    `viewer_name` = VALUES(`viewer_name`),
                    `watch_count` = IF(`watched_at` < DATE_SUB(NOW(), INTERVAL 30 MINUTE), `watch_count` + 1, `watch_count`),
                    `watched_at`  = VALUES(`watched_at`)";

        $this->db->query($sql, array($owner_key, $viewer_name, (int) $video_id, $now, $now));

        return TRUE;
    }

    /**
     * Daftar penonton sebuah video (nama dari session, terbaru lebih dahulu).
     */
    public function get_viewers($video_id, $limit = NULL, $offset = 0)
    {
        if (!$this->history_available()) {
            return array();
        }

        $this->db->select('owner_key, viewer_name, watch_count, first_watched_at, watched_at');
        $this->db->from($this->history_table);
        $this->db->where('video_id', (int) $video_id);
        $this->db->order_by('watched_at', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Total penonton sebuah video.
     */
    public function count_viewers($video_id)
    {
        if (!$this->history_available()) {
            return 0;
        }

        $this->db->where('video_id', (int) $video_id);

        return (int) $this->db->count_all_results($this->history_table);
    }

    /**
     * Peta jumlah penonton untuk sekumpulan video (menghindari N+1 query).
     *
     * @return array video_id => jumlah penonton
     */
    public function get_viewer_counts($video_ids)
    {
        if (!$this->history_available() || empty($video_ids)) {
            return array();
        }

        $ids = array();

        foreach ($video_ids as $id) {
            $id = (int) $id;
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }

        if (empty($ids)) {
            return array();
        }

        $this->db->select('video_id, COUNT(*) AS total', FALSE);
        $this->db->from($this->history_table);
        $this->db->where_in('video_id', array_values($ids));
        $this->db->group_by('video_id');

        $map = array();

        foreach ($this->db->get()->result() as $row) {
            $map[(int) $row->video_id] = (int) $row->total;
        }

        return $map;
    }

    /**
     * Ambil satu baris riwayat milik penonton untuk video tertentu.
     */
    public function get_history_item($owner_key, $video_id)
    {
        if (!$this->history_available()) {
            return NULL;
        }

        return $this->db->get_where($this->history_table, array(
            'owner_key' => (string) $owner_key,
            'video_id'  => (int) $video_id,
        ))->row();
    }

    /**
     * Daftar riwayat tontonan (join dengan data video).
     */
    public function get_history($owner_key, $limit = NULL, $offset = 0, $only_active = TRUE)
    {
        if (!$this->history_available()) {
            return array();
        }

        $this->db->select('h.id AS history_id, h.video_id, h.watch_count, h.first_watched_at, h.watched_at,'
            . ' v.judul, v.jenis, v.deskripsi, v.url_video, v.sumber, v.kategori, v.thumbnail_url, v.status, v.created_at');
        $this->db->from($this->history_table . ' h');
        $this->db->join($this->table . ' v', 'v.id = h.video_id', 'inner');
        $this->db->where('h.owner_key', (string) $owner_key);

        if ($only_active) {
            $this->db->where('v.status', 1);
        }

        $this->db->order_by('h.watched_at', 'DESC');

        if ($limit !== NULL) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Total riwayat tontonan (untuk pagination).
     */
    public function count_history($owner_key, $only_active = TRUE)
    {
        if (!$this->history_available()) {
            return 0;
        }

        $this->db->from($this->history_table . ' h');
        $this->db->join($this->table . ' v', 'v.id = h.video_id', 'inner');
        $this->db->where('h.owner_key', (string) $owner_key);

        if ($only_active) {
            $this->db->where('v.status', 1);
        }

        return $this->db->count_all_results();
    }

    /**
     * Hapus satu video dari riwayat penonton.
     */
    public function delete_history_item($owner_key, $video_id)
    {
        if (!$this->history_available()) {
            return 0;
        }

        $this->db->where('owner_key', (string) $owner_key);
        $this->db->where('video_id', (int) $video_id);
        $this->db->delete($this->history_table);

        return $this->db->affected_rows();
    }

    /**
     * Hapus seluruh riwayat penonton.
     */
    public function clear_history($owner_key)
    {
        if (!$this->history_available()) {
            return 0;
        }

        $this->db->where('owner_key', (string) $owner_key);
        $this->db->delete($this->history_table);

        return $this->db->affected_rows();
    }

    /**
     * Hapus seluruh riwayat saat video dihapus.
     */
    public function delete_history_by_video($video_id)
    {
        if (!$this->history_available()) {
            return 0;
        }

        $this->db->where('video_id', (int) $video_id);
        $this->db->delete($this->history_table);

        return $this->db->affected_rows();
    }

    /**
     * Video lain untuk sidebar "Video lainnya".
     * Video dengan kategori sama diprioritaskan, lalu urutan/terbaru.
     */
    public function get_related_videos($video_id, $kategori = NULL, $limit = 8, $only_active = TRUE)
    {
        $this->db->from($this->table);
        $this->db->where($this->table . '.id !=', (int) $video_id);

        if ($only_active) {
            $this->db->where($this->table . '.status', 1);
        }

        $kategori = trim((string) $kategori);

        if ($kategori !== '') {
            $this->db->order_by(
                'CASE WHEN ' . $this->table . '.kategori = ' . $this->db->escape($kategori) . ' THEN 0 ELSE 1 END',
                '',
                FALSE
            );
        }

        $this->db->order_by($this->table . '.urutan', 'ASC');
        $this->db->order_by($this->table . '.created_at', 'DESC');
        $this->db->limit((int) $limit);

        return $this->db->get()->result();
    }

    /**
     * Susun kondisi WHERE berdasarkan filter.
     */
    protected function _apply_filters($filters = array(), $only_active = FALSE)
    {
        $filters = array_merge(array('q' => '', 'kategori' => '', 'jenis' => ''), $filters);

        if ($only_active) {
            $this->db->where($this->table . '.status', 1);
        }

        $jenis = strtolower(trim((string) $filters['jenis']));

        if (in_array($jenis, array('video', 'foto'), TRUE)) {
            $this->db->where($this->table . '.jenis', $jenis);
        }

        $kategori = trim((string) $filters['kategori']);

        if ($kategori !== '') {
            $this->db->where($this->table . '.kategori', $kategori);
        }

        $q = trim((string) $filters['q']);

        if ($q !== '') {
            $this->db->group_start();
            $this->db->like($this->table . '.judul', $q);
            $this->db->or_like($this->table . '.deskripsi', $q);
            $this->db->group_end();
        }
    }
}
