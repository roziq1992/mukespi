<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Coa extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper(array('accounting', 'form'));
        $this->load->library(array('form_validation', 'pagination'));
        $this->load->model('Accounting/Coa_model', 'coa_model');
        $this->load->model('Accounting/Master_model', 'master_model');
    }

    public function index()
    {
        accounting_require('accounting.coa.view');
        $filters = array(
            'q' => trim((string) $this->input->get('q', TRUE)),
            'tipe' => trim((string) $this->input->get('tipe', TRUE)),
            'status' => trim((string) $this->input->get('status', TRUE)),
            'posting' => trim((string) $this->input->get('posting', TRUE)),
        );
        $per_page = 50;
        $start = max(0, (int) $this->input->get('start'));
        $total = $this->coa_model->count_all($filters);

        $config = array(
            'base_url' => site_url('accounting/coa'),
            'first_url' => site_url('accounting/coa'),
            'per_page' => $per_page,
            'page_query_string' => TRUE,
            'total_rows' => $total,
        );
        $query = array_filter($filters, function ($v) { return $v !== ''; });
        if ($query) {
            $config['base_url'] .= '?' . http_build_query($query);
            $config['first_url'] = $config['base_url'];
        }
        $this->pagination->initialize($config);
        $rows = $this->coa_model->get_all($filters, $per_page, $start);

        $data = array(
            'title' => 'Chart of Accounts (COA)',
            'rows' => $rows,
            'filters' => $filters,
            'total' => $total,
            'pagination' => $this->pagination->create_links(),
            'stats' => $this->coa_model->count_by_type(),
            'can_manage' => accounting_can('accounting.coa.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/coa/index', $data);
        $this->load->view('template/footer');
    }

    public function create()
    {
        accounting_require('accounting.coa.manage');
        $this->_render_form(0, NULL);
    }

    public function store()
    {
        accounting_require('accounting.coa.manage');
        $this->_rules();
        if ($this->form_validation->run() === FALSE) {
            $this->_render_form(0, $this->_post_object());
            return;
        }
        $data = $this->_collect();
        $error = $this->coa_model->validate_account($data, 0);
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
            $this->_render_form(0, $this->_post_object());
            return;
        }
        $data['level'] = $this->coa_model->calculate_level($data['induk_id']);
        $this->coa_model->insert_account($data, accounting_user_id());
        $this->session->set_flashdata('message', '<div class="alert alert-success">Akun COA <strong>' . html_escape($data['kode']) . '</strong> berhasil ditambahkan.</div>');
        redirect(site_url('accounting/coa'));
    }

    public function edit($id)
    {
        accounting_require('accounting.coa.manage');
        $account = $this->coa_model->get_by_id($id);
        if (!$account || $account->deleted_at !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Akun COA tidak ditemukan.</div>');
            redirect(site_url('accounting/coa'));
            return;
        }
        $this->_render_form((int) $id, $account);
    }

    public function update($id)
    {
        accounting_require('accounting.coa.manage');
        $id = (int) $id;
        $account = $this->coa_model->get_by_id($id);
        if (!$account || $account->deleted_at !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Akun COA tidak ditemukan.</div>');
            redirect(site_url('accounting/coa'));
            return;
        }
        $this->_rules();
        if ($this->form_validation->run() === FALSE) {
            $this->_render_form($id, $this->_post_object($id));
            return;
        }
        $data = $this->_collect();
        $error = $this->coa_model->validate_account($data, $id);
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
            $this->_render_form($id, $this->_post_object($id));
            return;
        }
        $data['level'] = $this->coa_model->calculate_level($data['induk_id']);
        $this->coa_model->update_account($id, $data, accounting_user_id());
        $this->session->set_flashdata('message', '<div class="alert alert-success">Akun COA <strong>' . html_escape($data['kode']) . '</strong> berhasil diperbarui.</div>');
        redirect(site_url('accounting/coa'));
    }

    public function delete($id)
    {
        accounting_require('accounting.coa.manage');
        if ($this->input->method() !== 'post') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Aksi hapus harus melalui form POST.</div>');
            redirect(site_url('accounting/coa'));
            return;
        }
        $error = $this->coa_model->soft_delete($id, accounting_user_id());
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Akun berhasil dihapus (soft delete). Riwayat jurnal tetap utuh.</div>');
        }
        redirect(site_url('accounting/coa'));
    }

    public function toggle($id)
    {
        accounting_require('accounting.coa.manage');
        if ($this->input->method() !== 'post') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Aksi ubah status harus melalui form POST.</div>');
            redirect(site_url('accounting/coa'));
            return;
        }
        $error = $this->coa_model->toggle_active($id, accounting_user_id());
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Status aktif akun berhasil diubah.</div>');
        }
        redirect(site_url('accounting/coa'));
    }

    protected function _rules()
    {
        $this->form_validation->set_rules('kode', 'Kode akun', 'required|trim|max_length[30]');
        $this->form_validation->set_rules('nama', 'Nama akun', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('tipe_akun', 'Tipe akun', 'required|in_list[aset,kewajiban,ekuitas,pendapatan,beban]');
        $this->form_validation->set_rules('saldo_normal', 'Saldo normal', 'required|in_list[debit,kredit]');
        $this->form_validation->set_rules('mata_uang', 'Mata uang', 'required|trim|max_length[10]');
        $this->form_validation->set_rules('kelompok_akun', 'Kelompok akun', 'trim|max_length[100]');
        $this->form_validation->set_rules('induk_id', 'Akun induk', 'trim|integer');
    }

    protected function _collect()
    {
        return array(
            'kode' => strtoupper(trim((string) $this->input->post('kode', TRUE))),
            'nama' => trim((string) $this->input->post('nama', TRUE)),
            'tipe_akun' => (string) $this->input->post('tipe_akun', TRUE),
            'kelompok_akun' => trim((string) $this->input->post('kelompok_akun', TRUE)) ?: NULL,
            'induk_id' => ((int) $this->input->post('induk_id')) > 0 ? (int) $this->input->post('induk_id') : NULL,
            'saldo_normal' => (string) $this->input->post('saldo_normal', TRUE),
            'mata_uang' => strtoupper(trim((string) $this->input->post('mata_uang', TRUE))),
            'is_kas' => $this->input->post('is_kas') ? 1 : 0,
            'is_bank' => $this->input->post('is_bank') ? 1 : 0,
            'is_posting' => $this->input->post('is_posting') ? 1 : 0,
            'is_active' => $this->input->post('is_active') ? 1 : 0,
            'is_kontra' => $this->input->post('is_kontra') ? 1 : 0,
        );
    }

    protected function _post_object($id = 0)
    {
        $obj = (object) $this->_collect();
        $obj->id = (int) $id;
        $obj->deleted_at = NULL;
        return $obj;
    }

    protected function _render_form($id, $account)
    {
        $data = array(
            'title' => $id > 0 ? 'Ubah Akun COA' : 'Tambah Akun COA',
            'action' => $id > 0 ? site_url('accounting/coa/update/' . (int) $id) : site_url('accounting/coa/store'),
            'account' => $account,
            'parents' => $this->coa_model->get_group_accounts($id),
            'currencies' => $this->master_model->get_currencies(TRUE),
            'has_children' => $id > 0 ? $this->coa_model->has_children($id) : FALSE,
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/coa/form', $data);
        $this->load->view('template/footer');
    }
}
