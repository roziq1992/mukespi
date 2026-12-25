<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Cash extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper(array('accounting', 'form'));
        $this->load->library(array('pagination', 'Accounting_service'));
        $this->load->model('Accounting/Cash_model', 'cash_model');
        $this->load->model('Accounting/Master_model', 'master_model');
        $this->load->model('Accounting/Coa_model', 'coa_model');
    }

    public function index()
    {
        accounting_require('accounting.cash.manage');
        $filters = array(
            'q' => trim((string) $this->input->get('q', TRUE)),
            'jenis' => trim((string) $this->input->get('jenis', TRUE)),
            'status' => trim((string) $this->input->get('status', TRUE)),
            'cash_account_id' => (int) $this->input->get('cash_account_id'),
            'mulai' => trim((string) $this->input->get('mulai', TRUE)),
            'sampai' => trim((string) $this->input->get('sampai', TRUE)),
        );
        $per_page = 25;
        $start = max(0, (int) $this->input->get('start'));
        $total = $this->cash_model->count_transactions($filters);

        $config = array(
            'base_url' => site_url('accounting/cash'),
            'first_url' => site_url('accounting/cash'),
            'per_page' => $per_page,
            'page_query_string' => TRUE,
            'total_rows' => $total,
        );
        $query = array_filter($filters, function ($v) { return $v !== '' && $v !== 0; });
        if ($query) {
            $config['base_url'] .= '?' . http_build_query($query);
            $config['first_url'] = $config['base_url'];
        }
        $this->pagination->initialize($config);
        $accounts = $this->cash_model->get_accounts('', FALSE);
        $balances = array();
        foreach ($accounts as $a) {
            $balances[(int) $a->id] = $this->cash_model->get_balance((int) $a->coa_id);
        }
        $data = array(
            'title' => 'Transaksi Kas & Bank',
            'rows' => $this->cash_model->get_transactions($filters, $per_page, $start),
            'filters' => $filters,
            'total' => $total,
            'pagination' => $this->pagination->create_links(),
            'accounts' => $accounts,
            'balances' => $balances,
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/cash/index', $data);
        $this->load->view('template/footer');
    }

    public function create()
    {
        accounting_require('accounting.cash.manage');
        $trx = (object) array(
            'id' => 0, 'jenis' => 'penerimaan', 'tanggal' => date('Y-m-d'), 'cash_account_id' => '',
            'target_cash_account_id' => '', 'coa_lawan_id' => '', 'partner_id' => '',
            'jumlah' => '', 'deskripsi' => '', 'referensi' => '',
        );
        $this->_render_form($trx);
    }

    public function store()
    {
        accounting_require('accounting.cash.manage');
        $post = $this->_collect();
        try {
            $result = $this->cash_model->post_transaction($post, accounting_user_id());
            $this->session->set_flashdata('message', '<div class="alert alert-success">Transaksi <strong>' . html_escape($result['nomor_bukti']) . '</strong> berhasil disimpan. Jurnal otomatis dibuat dengan status submitted (menunggu approval).</div>');
            redirect(site_url('accounting/cash/detail/' . $result['id']));
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
            $this->_render_form((object) array_merge(array('id' => 0), $post));
        }
    }

    public function detail($id)
    {
        accounting_require('accounting.cash.manage');
        $trx = $this->cash_model->get_transaction($id);
        if (!$trx) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Transaksi tidak ditemukan.</div>');
            redirect(site_url('accounting/cash'));
            return;
        }
        $data = array(
            'title' => 'Detail Transaksi ' . $trx->nomor_bukti,
            'trx' => $trx,
            'can_void' => $trx->status === 'posted',
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/cash/detail', $data);
        $this->load->view('template/footer');
    }

    public function void($id)
    {
        accounting_require('accounting.cash.manage');
        if ($this->input->method() !== 'post') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Aksi void harus melalui form POST.</div>');
            redirect(site_url('accounting/cash/detail/' . (int) $id));
            return;
        }
        try {
            $this->cash_model->void_transaction((int) $id, accounting_user_id(), trim((string) $this->input->post('alasan', TRUE)));
            $this->session->set_flashdata('message', '<div class="alert alert-success">Transaksi berhasil di-void. Bila jurnal sudah approved, reversal otomatis telah dibuat.</div>');
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
        }
        redirect(site_url('accounting/cash/detail/' . (int) $id));
    }

    protected function _collect()
    {
        return array(
            'jenis' => (string) $this->input->post('jenis', TRUE),
            'tanggal' => trim((string) $this->input->post('tanggal', TRUE)),
            'cash_account_id' => (int) $this->input->post('cash_account_id'),
            'target_cash_account_id' => (int) $this->input->post('target_cash_account_id'),
            'coa_lawan_id' => (int) $this->input->post('coa_lawan_id'),
            'partner_id' => (int) $this->input->post('partner_id'),
            'jumlah' => trim((string) $this->input->post('jumlah', TRUE)),
            'deskripsi' => trim((string) $this->input->post('deskripsi', TRUE)),
            'referensi' => trim((string) $this->input->post('referensi', TRUE)),
        );
    }

    protected function _render_form($trx)
    {
        $data = array(
            'title' => 'Transaksi Kas & Bank Baru',
            'action' => site_url('accounting/cash/store'),
            'trx' => $trx,
            'accounts' => $this->cash_model->get_accounts('', TRUE),
            'lawan_accounts' => $this->coa_model->get_posting_accounts(),
            'partners' => $this->master_model->get_partners(TRUE),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/cash/form', $data);
        $this->load->view('template/footer');
    }
}
