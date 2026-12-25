<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Period extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper(array('accounting', 'form'));
        $this->load->model('Accounting/Period_model', 'period_model');
    }

    public function index()
    {
        accounting_require('accounting.period.view');
        $filters = array(
            'fiscal_year_id' => (int) $this->input->get('fiscal_year_id'),
            'tahun' => (int) $this->input->get('tahun'),
            'status' => trim((string) $this->input->get('status', TRUE)),
        );
        $data = array(
            'title' => 'Periode Akuntansi',
            'filters' => $filters,
            'periods' => $this->period_model->get_periods($filters),
            'fiscal_years' => $this->period_model->get_fiscal_years(),
            'summary' => $this->period_model->pending_period_summary(),
            'can_manage' => accounting_can('accounting.period.manage'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/period/index', $data);
        $this->load->view('template/footer');
    }

    public function create()
    {
        accounting_require('accounting.period.manage');
        $fy = (object) array(
            'kode' => 'FY' . date('Y'),
            'nama' => 'Tahun Fiskal ' . date('Y'),
            'tanggal_mulai' => date('Y') . '-01-01',
            'tanggal_selesai' => date('Y') . '-12-31',
        );
        $this->_render_form($fy);
    }

    public function store()
    {
        accounting_require('accounting.period.manage');
        $data = array(
            'kode' => strtoupper(trim((string) $this->input->post('kode', TRUE))),
            'nama' => trim((string) $this->input->post('nama', TRUE)),
            'tanggal_mulai' => trim((string) $this->input->post('tanggal_mulai', TRUE)),
            'tanggal_selesai' => trim((string) $this->input->post('tanggal_selesai', TRUE)),
        );
        $error = $this->period_model->create_fiscal_year($data, accounting_user_id());
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
            $this->_render_form((object) $data);
            return;
        }
        $this->session->set_flashdata('message', '<div class="alert alert-success">Tahun fiskal dan periode bulanan berhasil dibuat.</div>');
        redirect(site_url('accounting/period'));
    }

    public function close($id)
    {
        accounting_require('accounting.period.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/period'));
            return;
        }
        $error = $this->period_model->close_period((int) $id, accounting_user_id());
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Periode berhasil ditutup.</div>');
        }
        redirect(site_url('accounting/period'));
    }

    public function open($id)
    {
        accounting_require('accounting.period.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/period'));
            return;
        }
        $error = $this->period_model->open_period((int) $id, accounting_user_id());
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Periode berhasil dibuka kembali.</div>');
        }
        redirect(site_url('accounting/period'));
    }

    protected function _render_form($fy)
    {
        $data = array(
            'title' => 'Buat Tahun Fiskal & Periode',
            'action' => site_url('accounting/period/store'),
            'fy' => $fy,
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/period/form', $data);
        $this->load->view('template/footer');
    }
}
