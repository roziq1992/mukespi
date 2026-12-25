<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Bank extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper(array('accounting', 'form'));
        $this->load->library('pagination');
        $this->load->model('Accounting/Bank_model', 'bank_model');
    }

    public function index()
    {
        accounting_require('accounting.bank.manage');
        $filters = array(
            'cash_account_id' => (int) $this->input->get('cash_account_id'),
            'status' => trim((string) $this->input->get('status', TRUE)),
            'mulai' => trim((string) $this->input->get('mulai', TRUE)),
            'sampai' => trim((string) $this->input->get('sampai', TRUE)),
        );
        $per_page = 25;
        $start = max(0, (int) $this->input->get('start'));
        $total = $this->bank_model->count_reconciliations($filters);
        $config = array(
            'base_url' => site_url('accounting/bank'),
            'first_url' => site_url('accounting/bank'),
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
        $data = array(
            'title' => 'Rekonsiliasi Bank',
            'rows' => $this->bank_model->get_reconciliations($filters, $per_page, $start),
            'filters' => $filters,
            'total' => $total,
            'pagination' => $this->pagination->create_links(),
            'accounts' => $this->bank_model->get_bank_accounts(FALSE),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/bank/index', $data);
        $this->load->view('template/footer');
    }

    public function create()
    {
        accounting_require('accounting.bank.manage');
        $rec = (object) array(
            'id' => 0, 'cash_account_id' => '', 'tanggal_mulai' => date('Y-m-01'),
            'tanggal_selesai' => date('Y-m-d'), 'saldo_statement' => '', 'catatan' => '',
        );
        $this->_render_form($rec);
    }

    public function store()
    {
        accounting_require('accounting.bank.manage');
        $data = array(
            'cash_account_id' => (int) $this->input->post('cash_account_id'),
            'tanggal_mulai' => trim((string) $this->input->post('tanggal_mulai', TRUE)),
            'tanggal_selesai' => trim((string) $this->input->post('tanggal_selesai', TRUE)),
            'saldo_statement' => trim((string) $this->input->post('saldo_statement', TRUE)),
            'catatan' => trim((string) $this->input->post('catatan', TRUE)),
        );
        $result = $this->bank_model->create_reconciliation($data, accounting_user_id());
        if (is_string($result)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($result) . '</div>');
            $this->_render_form((object) array_merge(array('id' => 0), $data));
            return;
        }
        $id = (int) $result;
        $this->session->set_flashdata('message', '<div class="alert alert-success">Rekonsiliasi bank berhasil dibuat (draft). Tambahkan item rekonsiliasi lalu selesaikan.</div>');
        redirect(site_url('accounting/bank/detail/' . $id));
    }

    public function detail($id)
    {
        accounting_require('accounting.bank.manage');
        $rec = $this->bank_model->get_reconciliation($id);
        if (!$rec) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Rekonsiliasi tidak ditemukan.</div>');
            redirect(site_url('accounting/bank'));
            return;
        }
        $items = $this->bank_model->get_items($id);
        $sum_buku = 0;
        $sum_bank = 0;
        $sum_belum = 0;
        foreach ($items as $it) {
            if ((int) $it->is_matched === 1) {
                if ($it->tipe === 'bank') {
                    $sum_bank += (float) $it->jumlah;
                } else {
                    $sum_buku += (float) $it->jumlah;
                }
            } else {
                $sum_belum += (float) $it->jumlah;
            }
        }
        $data = array(
            'title' => 'Detail Rekonsiliasi Bank',
            'rec' => $rec,
            'items' => $items,
            'sum_buku' => $sum_buku,
            'sum_bank' => $sum_bank,
            'sum_belum' => $sum_belum,
            'is_draft' => $rec->status === 'draft',
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/bank/detail', $data);
        $this->load->view('template/footer');
    }

    public function add_item($id)
    {
        accounting_require('accounting.bank.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/bank/detail/' . (int) $id));
            return;
        }
        $error = $this->bank_model->add_item((int) $id, array(
            'tanggal' => trim((string) $this->input->post('tanggal', TRUE)),
            'keterangan' => trim((string) $this->input->post('keterangan', TRUE)),
            'tipe' => (string) $this->input->post('tipe', TRUE),
            'referensi' => trim((string) $this->input->post('referensi', TRUE)),
            'jumlah' => trim((string) $this->input->post('jumlah', TRUE)),
            'is_matched' => (int) $this->input->post('is_matched'),
        ));
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Item rekonsiliasi ditambahkan.</div>');
        }
        redirect(site_url('accounting/bank/detail/' . (int) $id));
    }

    public function delete_item($item_id)
    {
        accounting_require('accounting.bank.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/bank'));
            return;
        }
        $item = $this->db->where('id', (int) $item_id)->get('accounting_bank_reconciliation_items')->row();
        if (!$item) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Item tidak ditemukan.</div>');
            redirect(site_url('accounting/bank'));
            return;
        }
        $rec_id = (int) $item->reconciliation_id;
        $error = $this->bank_model->delete_item((int) $item_id);
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Item rekonsiliasi dihapus.</div>');
        }
        redirect(site_url('accounting/bank/detail/' . $rec_id));
    }

    public function complete($id)
    {
        accounting_require('accounting.bank.manage');
        if ($this->input->method() !== 'post') {
            redirect(site_url('accounting/bank/detail/' . (int) $id));
            return;
        }
        $error = $this->bank_model->complete_reconciliation((int) $id, accounting_user_id());
        if ($error !== NULL) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($error) . '</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-success">Rekonsiliasi bank ditandai selesai.</div>');
        }
        redirect(site_url('accounting/bank/detail/' . (int) $id));
    }

    protected function _render_form($rec)
    {
        $data = array(
            'title' => 'Rekonsiliasi Bank Baru',
            'action' => site_url('accounting/bank/store'),
            'rec' => $rec,
            'accounts' => $this->bank_model->get_bank_accounts(TRUE),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/bank/form', $data);
        $this->load->view('template/footer');
    }
}
