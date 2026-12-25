<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Master extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper(array('accounting', 'form'));
        $this->load->model('Accounting/Master_model', 'master_model');
        $this->load->model('Accounting/Coa_model', 'coa_model');
    }

    public function index()
    {
        accounting_require('accounting.master.view');
        $data = array(
            'title' => 'Master Data Akuntansi',
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/index', $data);
        $this->load->view('template/footer');
    }

    // ---------------- Mata uang & kurs ----------------

    public function currencies()
    {
        accounting_require('accounting.master.view');
        $edit = NULL;
        $edit_id = (int) $this->input->get('edit');
        if ($edit_id > 0) {
            $edit = $this->master_model->get_currency($edit_id);
        }
        $data = array(
            'title' => 'Master Mata Uang',
            'rows' => $this->master_model->get_currencies(FALSE),
            'edit' => $edit,
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/currencies', $data);
        $this->load->view('template/footer');
    }

    public function save_currency($id = 0)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/currencies'));
            return;
        }
        $error = $this->master_model->save_currency(array(
            'kode' => $this->input->post('kode', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'simbol' => $this->input->post('simbol', TRUE),
            'is_base' => $this->input->post('is_base'),
            'is_active' => $this->input->post('is_active'),
        ), (int) $id);
        $this->_flash_result($error, 'Mata uang berhasil disimpan.');
        redirect(site_url('accounting/master/currencies'));
    }

    public function rates()
    {
        accounting_require('accounting.master.view');
        $data = array(
            'title' => 'Kurs Mata Uang',
            'rows' => $this->master_model->get_rates(200),
            'currencies' => $this->master_model->get_currencies(FALSE),
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/rates', $data);
        $this->load->view('template/footer');
    }

    public function save_rate()
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/rates'));
            return;
        }
        $error = $this->master_model->save_rate(array(
            'currency_id' => $this->input->post('currency_id'),
            'tanggal' => $this->input->post('tanggal', TRUE),
            'kurs' => $this->input->post('kurs', TRUE),
        ));
        $this->_flash_result($error, 'Kurs berhasil disimpan.');
        redirect(site_url('accounting/master/rates'));
    }

    public function delete_rate($id)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/rates'));
            return;
        }
        $this->master_model->delete_rate((int) $id);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Kurs dihapus.</div>');
        redirect(site_url('accounting/master/rates'));
    }

    // ---------------- Cost center ----------------

    public function cost_centers()
    {
        accounting_require('accounting.master.view');
        $edit = NULL;
        $edit_id = (int) $this->input->get('edit');
        if ($edit_id > 0) {
            $edit = $this->master_model->get_cost_center($edit_id);
        }
        $data = array(
            'title' => 'Master Cost Center',
            'rows' => $this->master_model->get_cost_centers(FALSE),
            'units' => $this->db->order_by('nm_unit', 'ASC')->get('unit')->result(),
            'edit' => $edit,
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/cost_centers', $data);
        $this->load->view('template/footer');
    }

    public function save_cost_center($id = 0)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/cost_centers'));
            return;
        }
        $error = $this->master_model->save_cost_center(array(
            'kode' => $this->input->post('kode', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'unit_id' => $this->input->post('unit_id'),
            'is_active' => $this->input->post('is_active'),
        ), (int) $id);
        $this->_flash_result($error, 'Cost center berhasil disimpan.');
        redirect(site_url('accounting/master/cost_centers'));
    }

    public function toggle_cost_center($id)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/cost_centers'));
            return;
        }
        $this->_flash_result($this->master_model->toggle_cost_center((int) $id), 'Status cost center berhasil diubah.');
        redirect(site_url('accounting/master/cost_centers'));
    }

    // ---------------- Partner ----------------

    public function partners()
    {
        accounting_require('accounting.master.view');
        $edit = NULL;
        $edit_id = (int) $this->input->get('edit');
        if ($edit_id > 0) {
            $edit = $this->master_model->get_partner($edit_id);
        }
        $data = array(
            'title' => 'Master Partner',
            'rows' => $this->master_model->get_partners(FALSE),
            'edit' => $edit,
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/partners', $data);
        $this->load->view('template/footer');
    }

    public function save_partner($id = 0)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/partners'));
            return;
        }
        $error = $this->master_model->save_partner(array(
            'kode' => $this->input->post('kode', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'tipe' => $this->input->post('tipe', TRUE),
            'npwp' => $this->input->post('npwp', TRUE),
            'telepon' => $this->input->post('telepon', TRUE),
            'email' => $this->input->post('email', TRUE),
            'alamat' => $this->input->post('alamat', TRUE),
            'is_active' => $this->input->post('is_active'),
        ), (int) $id);
        $this->_flash_result($error, 'Partner berhasil disimpan.');
        redirect(site_url('accounting/master/partners'));
    }

    public function toggle_partner($id)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/partners'));
            return;
        }
        $this->_flash_result($this->master_model->toggle_partner((int) $id), 'Status partner berhasil diubah.');
        redirect(site_url('accounting/master/partners'));
    }

    // ---------------- Pajak ----------------

    public function taxes()
    {
        accounting_require('accounting.master.view');
        $edit = NULL;
        $edit_id = (int) $this->input->get('edit');
        if ($edit_id > 0) {
            $edit = $this->master_model->get_tax($edit_id);
        }
        $data = array(
            'title' => 'Master Pajak',
            'rows' => $this->master_model->get_taxes(FALSE),
            'accounts' => $this->coa_model->get_posting_accounts(),
            'edit' => $edit,
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/taxes', $data);
        $this->load->view('template/footer');
    }

    public function save_tax($id = 0)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/taxes'));
            return;
        }
        $error = $this->master_model->save_tax(array(
            'kode' => $this->input->post('kode', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'tarif' => $this->input->post('tarif', TRUE),
            'akun_id' => $this->input->post('akun_id'),
            'is_active' => $this->input->post('is_active'),
        ), (int) $id);
        $this->_flash_result($error, 'Pajak berhasil disimpan.');
        redirect(site_url('accounting/master/taxes'));
    }

    public function toggle_tax($id)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/taxes'));
            return;
        }
        $this->_flash_result($this->master_model->toggle_tax((int) $id), 'Status pajak berhasil diubah.');
        redirect(site_url('accounting/master/taxes'));
    }

    // ---------------- Rekening kas/bank ----------------

    public function cash_accounts()
    {
        accounting_require('accounting.master.view');
        $edit = NULL;
        $edit_id = (int) $this->input->get('edit');
        if ($edit_id > 0) {
            $edit = $this->master_model->get_cash_account($edit_id);
        }
        $data = array(
            'title' => 'Master Rekening Kas & Bank',
            'rows' => $this->master_model->get_cash_accounts(FALSE),
            'accounts' => $this->coa_model->get_posting_accounts(),
            'cost_centers' => $this->master_model->get_cost_centers(TRUE),
            'edit' => $edit,
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/cash_accounts', $data);
        $this->load->view('template/footer');
    }

    public function save_cash_account($id = 0)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/cash_accounts'));
            return;
        }
        $error = $this->master_model->save_cash_account(array(
            'kode' => $this->input->post('kode', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'coa_id' => $this->input->post('coa_id'),
            'jenis' => $this->input->post('jenis', TRUE),
            'nomor_rekening' => $this->input->post('nomor_rekening', TRUE),
            'nama_bank' => $this->input->post('nama_bank', TRUE),
            'cost_center_id' => $this->input->post('cost_center_id'),
            'is_active' => $this->input->post('is_active'),
        ), (int) $id);
        $this->_flash_result($error, 'Rekening kas/bank berhasil disimpan.');
        redirect(site_url('accounting/master/cash_accounts'));
    }

    public function toggle_cash_account($id)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/cash_accounts'));
            return;
        }
        $this->_flash_result($this->master_model->toggle_cash_account((int) $id), 'Status rekening berhasil diubah.');
        redirect(site_url('accounting/master/cash_accounts'));
    }

    // ---------------- Template transaksi ----------------

    public function templates()
    {
        accounting_require('accounting.master.view');
        $data = array(
            'title' => 'Template Transaksi',
            'rows' => $this->master_model->get_templates(FALSE),
            'can_manage' => accounting_can('accounting.master.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/templates', $data);
        $this->load->view('template/footer');
    }

    public function template_form($id = 0)
    {
        accounting_require('accounting.master.manage');
        $template = NULL;
        $lines = array();
        if ((int) $id > 0) {
            $template = $this->master_model->get_template((int) $id);
            if (!$template) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Template tidak ditemukan.</div>');
                redirect(site_url('accounting/master/templates'));
                return;
            }
            $lines = $this->master_model->get_template_lines((int) $id);
        }
        if (empty($lines)) {
            $lines = array(
                (object) array('akun_id' => '', 'posisi' => 'debit', 'keterangan' => ''),
                (object) array('akun_id' => '', 'posisi' => 'kredit', 'keterangan' => ''),
            );
        }
        $data = array(
            'title' => $template ? 'Ubah Template Transaksi' : 'Template Transaksi Baru',
            'action' => $template ? site_url('accounting/master/save_template/' . (int) $template->id) : site_url('accounting/master/save_template'),
            'template' => $template,
            'lines' => $lines,
            'accounts' => $this->coa_model->get_posting_accounts(),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/master/template_form', $data);
        $this->load->view('template/footer');
    }

    public function save_template($id = 0)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/templates'));
            return;
        }
        $akun = (array) $this->input->post('akun_id');
        $posisi = (array) $this->input->post('posisi');
        $ket = (array) $this->input->post('keterangan');
        $lines = array();
        $n = max(count($akun), count($posisi), count($ket));
        for ($i = 0; $i < $n; $i++) {
            if (empty($akun[$i]) && !isset($posisi[$i])) {
                continue;
            }
            $lines[] = array(
                'akun_id' => isset($akun[$i]) ? (int) $akun[$i] : 0,
                'posisi' => isset($posisi[$i]) ? $posisi[$i] : '',
                'keterangan' => isset($ket[$i]) ? $ket[$i] : '',
            );
        }
        $error = $this->master_model->save_template(array(
            'kode' => $this->input->post('kode', TRUE),
            'nama' => $this->input->post('nama', TRUE),
            'sumber' => $this->input->post('sumber', TRUE),
            'deskripsi' => $this->input->post('deskripsi', TRUE),
            'is_active' => $this->input->post('is_active'),
        ), $lines, (int) $id);
        $this->_flash_result($error, 'Template transaksi berhasil disimpan.');
        redirect(site_url('accounting/master/templates'));
    }

    public function toggle_template($id)
    {
        accounting_require('accounting.master.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/master/templates'));
            return;
        }
        $this->_flash_result($this->master_model->toggle_template((int) $id), 'Status template berhasil diubah.');
        redirect(site_url('accounting/master/templates'));
    }

    protected function _flash_result($error, $success)
    {
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">' . html_escape($success) . '</div>');
        }
    }
}
