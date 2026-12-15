<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Log_akses_ep extends CI_Controller
{
    private $ROLE_ID_ADMIN = 1;
    private $per_page = 25;

    public function __construct()
    {
        parent::__construct();
        is_logged_in();

        if ((int) $this->session->userdata('role_id') !== $this->ROLE_ID_ADMIN) {
            redirect('auth/blocked');
            return;
        }

        $this->load->model('Log_akses_ep_model');
    }

    public function index()
    {
        $filters = $this->_filters();
        $params = $this->_query_params($filters);
        $qs = http_build_query($params);

        $table_ready = $this->db->table_exists('log_akses_ep');
        $total_rows = $table_ready ? $this->Log_akses_ep_model->count_logs($filters) : 0;

        $config = array();
        $config['base_url'] = site_url('log_akses_ep') . ($qs !== '' ? '?' . $qs : '');
        $config['first_url'] = $config['base_url'];
        $config['per_page'] = $this->per_page;
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'start';
        $config['total_rows'] = $total_rows;

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $start = (int) $this->input->get('start');
        if ($start < 0) {
            $start = 0;
        }

        $logs = $table_ready
            ? $this->Log_akses_ep_model->get_logs($this->per_page, $start, $filters)
            : array();

        $data = array(
            'title' => 'Log Akses EP',
            'logs' => $logs,
            'filters' => $filters,
            'pagination' => $table_ready ? $this->pagination->create_links() : '',
            'total_rows' => $total_rows,
            'users' => $table_ready ? $this->Log_akses_ep_model->get_users() : array(),
            'roles' => $table_ready ? $this->Log_akses_ep_model->get_roles() : array(),
            'export_url' => site_url('log_akses_ep/export') . ($qs !== '' ? '?' . $qs : ''),
            'reset_url' => site_url('log_akses_ep'),
            'table_ready' => $table_ready,
        );

        $this->load->view('template/header', $data);
        $this->load->view('log_akses_ep/list', $data);
        $this->load->view('template/footer');
    }

    public function detail($id = 0)
    {
        if (!$this->db->table_exists('log_akses_ep')) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">Tabel log_akses_ep belum tersedia. Jalankan migrasi database_log_akses_ep.sql.</div>');
            redirect(site_url('log_akses_ep'));
            return;
        }

        $log = $this->Log_akses_ep_model->get_log((int) $id);
        if (!$log) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Log akses EP tidak ditemukan.</div>');
            redirect(site_url('log_akses_ep'));
            return;
        }

        $data = array(
            'title' => 'Detail Log Akses EP',
            'log' => $log,
        );

        $this->load->view('template/header', $data);
        $this->load->view('log_akses_ep/detail', $data);
        $this->load->view('template/footer');
    }

    public function export()
    {
        if (!$this->db->table_exists('log_akses_ep')) {
            $this->session->set_flashdata('message', '<div class="alert alert-warning" role="alert">Tabel log_akses_ep belum tersedia. Jalankan migrasi database_log_akses_ep.sql.</div>');
            redirect(site_url('log_akses_ep'));
            return;
        }

        $filters = $this->_filters();
        $rows = $this->Log_akses_ep_model->get_logs(NULL, 0, $filters);
        $filename = 'log_akses_ep_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");

        fputcsv($out, array(
            'No',
            'Waktu Akses',
            'Nama User',
            'Username',
            'Role',
            'Unit / Konteks',
            'Kode EP',
            'ID EP',
            'Nama EP',
            'Aksi',
            'Halaman',
            'Route',
            'Controller',
            'Method',
            'IP Address',
            'User Agent',
            'Referrer',
        ), ',', '"', '');

        $no = 1;
        foreach ($rows as $row) {
            fputcsv($out, array(
                $no++,
                $this->_csv_cell($row->accessed_at),
                $this->_csv_cell($row->nama_user),
                $this->_csv_cell($row->username),
                $this->_csv_cell($row->role),
                $this->_csv_cell($row->unit),
                $this->_csv_cell($row->kode_ep),
                $this->_csv_cell($row->id_ep),
                $this->_csv_cell($row->nama_ep),
                $this->_csv_cell($row->aksi),
                $this->_csv_cell($row->halaman),
                $this->_csv_cell($row->route),
                $this->_csv_cell($row->controller),
                $this->_csv_cell($row->method),
                $this->_csv_cell($row->ip_address),
                $this->_csv_cell($row->user_agent),
                $this->_csv_cell($row->referrer),
            ), ',', '"', '');
        }

        fclose($out);
        exit;
    }

    private function _filters()
    {
        return array(
            'q' => trim((string) $this->input->get('q', TRUE)),
            'id_user' => (int) $this->input->get('user_id', TRUE),
            'role_id' => (int) $this->input->get('role_id', TRUE),
            'ep' => trim((string) $this->input->get('ep', TRUE)),
            'tanggal_dari' => $this->_valid_date($this->input->get('tanggal_dari', TRUE)),
            'tanggal_sampai' => $this->_valid_date($this->input->get('tanggal_sampai', TRUE)),
        );
    }

    private function _query_params($filters)
    {
        $params = array();
        if ($filters['q'] !== '') {
            $params['q'] = $filters['q'];
        }
        if ($filters['id_user'] > 0) {
            $params['user_id'] = $filters['id_user'];
        }
        if ($filters['role_id'] > 0) {
            $params['role_id'] = $filters['role_id'];
        }
        if ($filters['ep'] !== '') {
            $params['ep'] = $filters['ep'];
        }
        if ($filters['tanggal_dari'] !== '') {
            $params['tanggal_dari'] = $filters['tanggal_dari'];
        }
        if ($filters['tanggal_sampai'] !== '') {
            $params['tanggal_sampai'] = $filters['tanggal_sampai'];
        }
        return $params;
    }

    private function _valid_date($value)
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        $date = DateTime::createFromFormat('!Y-m-d', $value);
        $errors = DateTime::getLastErrors();
        if (!$date || ($errors && ($errors['warning_count'] || $errors['error_count'])) || $date->format('Y-m-d') !== $value) {
            return '';
        }

        return $value;
    }

    private function _csv_cell($value)
    {
        $value = str_replace(array("\r\n", "\r", "\n"), ' ', (string) $value);
        if ($value !== '' && in_array($value[0], array('=', '+', '-', '@', "\t"), TRUE)) {
            $value = "'" . $value;
        }
        return $value;
    }
}

/* End of file Log_akses_ep.php */
