<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenis_berkas_pegawai extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();

        if (!$this->_is_admin()) {
            redirect('auth/blocked');
        }

        $this->load->model('Pegawai_jenis_berkas_model');
        $this->load->library('form_validation');
        $this->load->helper('form');
    }

    private function _is_admin()
    {
        return in_array((int) $this->session->userdata('role_id'), array(1, 6), TRUE);
    }

    private function _flash($type, $message)
    {
        $class = $type === 'danger' ? 'alert-danger' : 'alert-success';
        $this->session->set_flashdata(
            'message',
            '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">'
                . html_escape($message)
                . '<button type="button" class="close" data-dismiss="alert" aria-label="Close">'
                . '<span aria-hidden="true">&times;</span></button></div>'
        );
    }

    private function _get_query_state()
    {
        $q = trim((string) $this->input->get('q', TRUE));
        $status = (string) $this->input->get('status', TRUE);
        if (!in_array($status, array('semua', 'aktif', 'nonaktif'), TRUE) || $status === '') {
            $status = 'semua';
        }

        $sort = (string) $this->input->get('sort', TRUE);
        if (!in_array($sort, array('urutan', 'nama_berkas', 'is_active', 'created_at', 'updated_at'), TRUE)) {
            $sort = 'urutan';
        }

        $order = strtolower((string) $this->input->get('order', TRUE));
        $order = $order === 'desc' ? 'desc' : 'asc';

        return array(
            'q' => $q,
            'status' => $status,
            'sort' => $sort,
            'order' => $order,
            'start' => max(0, (int) $this->input->get('start')),
        );
    }

    public function index()
    {
        $state = $this->_get_query_state();
        $per_page = 10;

        $params = array(
            'q' => $state['q'],
            'status' => $state['status'],
            'sort' => $state['sort'],
            'order' => $state['order'],
        );
        $query_params = array_filter($params, function ($value, $key) {
            if ($key === 'status' && $value === 'semua') {
                return FALSE;
            }
            return $value !== '' && $value !== NULL;
        }, ARRAY_FILTER_USE_BOTH);

        $base_url = site_url('jenis_berkas_pegawai');
        if (!empty($query_params)) {
            $base_url .= '?' . http_build_query($query_params);
        }

        $config = array(
            'base_url' => $base_url,
            'first_url' => $base_url,
            'per_page' => $per_page,
            'page_query_string' => TRUE,
            'query_string_segment' => 'start',
            'total_rows' => $this->Pegawai_jenis_berkas_model->total_rows($state['q'], $state['status']),
        );

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'jenis_berkas_data' => $this->Pegawai_jenis_berkas_model->get_limit_data(
                $per_page,
                $state['start'],
                $state['q'],
                $state['status'],
                $state['sort'],
                $state['order']
            ),
            'q' => $state['q'],
            'status_filter' => $state['status'],
            'sort' => $state['sort'],
            'order' => $state['order'],
            'start' => $state['start'],
            'total_rows' => $config['total_rows'],
            'pagination' => $this->pagination->create_links(),
        );

        $this->load->view('template/header', $data);
        $this->load->view('pegawai_berkas/jenis_berkas_list', $data);
        $this->load->view('template/footer');
    }

    public function create()
    {
        $data = array(
            'button' => 'Simpan',
            'action' => site_url('jenis_berkas_pegawai/create_action'),
            'id_jenis_berkas' => '',
            'nama_berkas' => set_value('nama_berkas'),
            'keterangan' => set_value('keterangan'),
            'urutan' => set_value('urutan', 0),
            'is_active' => set_value('is_active', 1),
        );

        $this->load->view('template/header', $data);
        $this->load->view('pegawai_berkas/jenis_berkas_form', $data);
        $this->load->view('template/footer');
    }

    public function create_action()
    {
        $this->_rules();

        if ($this->form_validation->run() === FALSE) {
            $this->create();
            return;
        }

        $now = date('Y-m-d H:i:s');
        $keterangan = trim((string) $this->input->post('keterangan', TRUE));

        $data = array(
            'nama_berkas' => trim((string) $this->input->post('nama_berkas', TRUE)),
            'keterangan' => $keterangan !== '' ? $keterangan : NULL,
            'urutan' => (int) $this->input->post('urutan', TRUE),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
            'created_at' => $now,
            'updated_at' => $now,
        );

        $this->Pegawai_jenis_berkas_model->insert($data);
        $this->_flash('success', 'Jenis berkas pegawai berhasil ditambahkan.');
        redirect(site_url('jenis_berkas_pegawai'));
    }

    public function update($id)
    {
        $row = $this->Pegawai_jenis_berkas_model->get_by_id((int) $id);
        if (!$row) {
            $this->_flash('danger', 'Jenis berkas pegawai tidak ditemukan.');
            redirect(site_url('jenis_berkas_pegawai'));
        }

        $data = array(
            'button' => 'Perbarui',
            'action' => site_url('jenis_berkas_pegawai/update_action'),
            'id_jenis_berkas' => set_value('id_jenis_berkas', $row->id_jenis_berkas),
            'nama_berkas' => set_value('nama_berkas', $row->nama_berkas),
            'keterangan' => set_value('keterangan', $row->keterangan),
            'urutan' => set_value('urutan', $row->urutan),
            'is_active' => set_value('is_active', (int) $row->is_active),
        );

        $this->load->view('template/header', $data);
        $this->load->view('pegawai_berkas/jenis_berkas_form', $data);
        $this->load->view('template/footer');
    }

    public function update_action()
    {
        $id = (int) $this->input->post('id_jenis_berkas', TRUE);
        $row = $this->Pegawai_jenis_berkas_model->get_by_id($id);
        if (!$row) {
            $this->_flash('danger', 'Jenis berkas pegawai tidak ditemukan.');
            redirect(site_url('jenis_berkas_pegawai'));
        }

        $this->_rules();

        if ($this->form_validation->run() === FALSE) {
            $this->update($id);
            return;
        }

        $keterangan = trim((string) $this->input->post('keterangan', TRUE));

        $data = array(
            'nama_berkas' => trim((string) $this->input->post('nama_berkas', TRUE)),
            'keterangan' => $keterangan !== '' ? $keterangan : NULL,
            'urutan' => (int) $this->input->post('urutan', TRUE),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        );

        $this->Pegawai_jenis_berkas_model->update($id, $data);
        $this->_flash('success', 'Jenis berkas pegawai berhasil diperbarui.');
        redirect(site_url('jenis_berkas_pegawai'));
    }

    public function toggle($id)
    {
        if (strtolower($this->input->method(TRUE)) !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $row = $this->Pegawai_jenis_berkas_model->get_by_id((int) $id);
        if (!$row) {
            $this->_flash('danger', 'Jenis berkas pegawai tidak ditemukan.');
            redirect(site_url('jenis_berkas_pegawai'));
        }

        $new_status = ((int) $row->is_active === 1) ? 0 : 1;
        $this->Pegawai_jenis_berkas_model->update((int) $row->id_jenis_berkas, array(
            'is_active' => $new_status,
            'updated_at' => date('Y-m-d H:i:s'),
        ));

        $this->_flash(
            'success',
            'Jenis berkas "' . $row->nama_berkas . '" berhasil ' . ($new_status ? 'diaktifkan.' : 'dinonaktifkan.')
        );
        redirect(site_url('jenis_berkas_pegawai'));
    }

    public function delete($id)
    {
        if (strtolower($this->input->method(TRUE)) !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
        }

        $row = $this->Pegawai_jenis_berkas_model->get_by_id((int) $id);
        if (!$row) {
            $this->_flash('danger', 'Jenis berkas pegawai tidak ditemukan.');
            redirect(site_url('jenis_berkas_pegawai'));
        }

        if ($this->Pegawai_jenis_berkas_model->count_usage((int) $row->id_jenis_berkas) > 0) {
            $this->_flash(
                'danger',
                'Jenis berkas "' . $row->nama_berkas . '" sudah digunakan oleh data pegawai sehingga tidak dapat dihapus. Nonaktifkan saja agar tidak muncul pada form unggah.'
            );
            redirect(site_url('jenis_berkas_pegawai'));
        }

        $this->Pegawai_jenis_berkas_model->delete((int) $row->id_jenis_berkas);
        $this->_flash('success', 'Jenis berkas "' . $row->nama_berkas . '" berhasil dihapus.');
        redirect(site_url('jenis_berkas_pegawai'));
    }

    public function nama_unik($nama)
    {
        $id = (int) $this->input->post('id_jenis_berkas');
        if ($this->Pegawai_jenis_berkas_model->nama_exists($nama, $id)) {
            $this->form_validation->set_message('nama_unik', 'Nama jenis berkas sudah digunakan.');
            return FALSE;
        }
        return TRUE;
    }

    private function _rules()
    {
        $this->form_validation->set_rules('nama_berkas', 'Nama Jenis Berkas', 'trim|required|max_length[150]|callback_nama_unik');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[500]');
        $this->form_validation->set_rules('urutan', 'Urutan', 'trim|required|integer|greater_than_equal_to[0]|less_than_equal_to[9999]');
        $this->form_validation->set_error_delimiters('<span class="text-danger small d-block">', '</span>');
    }
}
