<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Cuci_tangan_model extends CI_Model
{

    public $table = 'cuci_tangan';
    public $id = 'id';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    // get all
    function get_all()
    {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
    }
    function unit()
    {
        $this->db->where('status', 'aktif');
        return $this->db->get('unit')->result();
    }
    function moment()
    {
        
        return $this->db->get('moment')->result();
    }
     function mutu()
    {
        
        return $this->db->get('list_indikator')->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->get($this->table)->row();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->like('id', $q);
	$this->db->or_like('nm', $q);
	$this->db->or_like('profesi', $q);
	$this->db->or_like('unit', $q);
	$this->db->or_like('kesempatan', $q);
	$this->db->or_like('cucitangan', $q);
	$this->db->or_like('ketcuci', $q);
	$this->db->or_like('tanggal', $q);
	$this->db->or_like('moment', $q);
	$this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL) {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('id', $q);
	$this->db->or_like('nm', $q);
	$this->db->or_like('profesi', $q);
	$this->db->or_like('unit', $q);
	$this->db->or_like('kesempatan', $q);
	$this->db->or_like('cucitangan', $q);
	$this->db->or_like('ketcuci', $q);
	$this->db->or_like('tanggal', $q);
	$this->db->or_like('moment', $q);
	$this->db->limit($limit, $start);
    $this->db->join('unit', 'unit.id_unit = cuci_tangan.unit');
    $this->db->join('moment', 'moment.id_moment = cuci_tangan.moment');
        return $this->db->get($this->table)->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    function insert_range($tanggal_awal, $tanggal_akhir, $data)
    {
        $rows = array();
        $current = new DateTime($tanggal_awal);
        $end = new DateTime($tanggal_akhir);
        $end->modify('+1 day');

        foreach (new DatePeriod($current, new DateInterval('P1D'), $end) as $tanggal) {
            $row = $data;
            $row['tanggal'] = $tanggal->format('Y-m-d');
            $rows[] = $row;
        }

        if (empty($rows)) {
            return 0;
        }

        $this->db->trans_start();
        $this->db->insert_batch($this->table, $rows);
        $this->db->trans_complete();

        return $this->db->trans_status() ? count($rows) : 0;
    }

    function get_years()
    {
        $this->db->select("DISTINCT YEAR(tanggal) AS tahun", FALSE)
            ->where('tanggal IS NOT NULL', NULL, FALSE)
            ->order_by('tahun', 'DESC');
        $rows = $this->db->get($this->table)->result();

        $years = array();
        foreach ($rows as $row) {
            $year = (int) $row->tahun;
            if ($year > 0) {
                $years[] = $year;
            }
        }
        return $years;
    }

    function copy_year($source_year, $target_year)
    {
        $source_year = (int) $source_year;
        $target_year = (int) $target_year;
        if ($source_year < 1900 || $target_year < 1900 || $source_year === $target_year) {
            return array('inserted' => 0, 'skipped' => 0);
        }

        $this->db->select('nm, profesi, unit, kesempatan, cucitangan, ketcuci, tanggal, moment')
            ->where('YEAR(tanggal) =', $source_year, FALSE);
        $source_rows = $this->db->get($this->table)->result_array();

        $inserted = 0;
        $skipped = 0;

        $this->db->trans_start();
        foreach ($source_rows as $row) {
            $source_date = DateTime::createFromFormat('!Y-m-d', $row['tanggal']);
            if (!$source_date) {
                $skipped++;
                continue;
            }

            $month = (int) $source_date->format('n');
            $day = (int) $source_date->format('j');
            $last_day = (int) date('t', strtotime(sprintf('%04d-%02d-01', $target_year, $month)));
            $row['tanggal'] = sprintf('%04d-%02d-%02d', $target_year, $month, min($day, $last_day));

            $exists = $this->db->where('nm', $row['nm'])
                ->where('profesi', $row['profesi'])
                ->where('unit', $row['unit'])
                ->where('kesempatan', $row['kesempatan'])
                ->where('cucitangan', $row['cucitangan'])
                ->where('ketcuci', $row['ketcuci'])
                ->where('tanggal', $row['tanggal'])
                ->where('moment', $row['moment'])
                ->limit(1)
                ->get($this->table)
                ->row();

            if ($exists) {
                $skipped++;
                continue;
            }

            $this->db->insert($this->table, $row);
            $inserted++;
        }
        $this->db->trans_complete();

        if (!$this->db->trans_status()) {
            return array('inserted' => 0, 'skipped' => count($source_rows), 'error' => TRUE);
        }

        return array('inserted' => $inserted, 'skipped' => $skipped, 'error' => FALSE);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where($this->id, $id);
        $this->db->delete($this->table);
    }

}

/* End of file Cuci_tangan_model.php */
/* Location: ./application/models/Cuci_tangan_model.php */
/* Please DO NOT modify this information : */
/* Generated by Harviacode Codeigniter CRUD Generator 2022-12-13 01:30:14 */
/* http://harviacode.com */