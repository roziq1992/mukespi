<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Journal extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper(array('accounting', 'form', 'download'));
        $this->load->library(array('form_validation', 'pagination', 'Accounting_service'));
        $this->load->model('Accounting/Journal_model', 'journal_model');
        $this->load->model('Accounting/Coa_model', 'coa_model');
        $this->load->model('Accounting/Period_model', 'period_model');
        $this->load->model('Accounting/Master_model', 'master_model');
        $this->load->model('Accounting/Report_model', 'report_model');
    }

    public function index()
    {
        accounting_require('accounting.journal.view');
        $filters = array(
            'q' => trim((string) $this->input->get('q', TRUE)),
            'status' => trim((string) $this->input->get('status', TRUE)),
            'sumber' => trim((string) $this->input->get('sumber', TRUE)),
            'mulai' => trim((string) $this->input->get('mulai', TRUE)),
            'sampai' => trim((string) $this->input->get('sampai', TRUE)),
            'periode_id' => (int) $this->input->get('periode_id'),
            'akun_id' => (int) $this->input->get('akun_id'),
            'unit_id' => (int) $this->input->get('unit_id'),
        );
        $per_page = 25;
        $start = max(0, (int) $this->input->get('start'));
        $total = $this->journal_model->count_data($filters);

        $config = array(
            'base_url' => site_url('accounting/journal'),
            'first_url' => site_url('accounting/journal'),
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
        $rows = $this->journal_model->list_data($filters, $per_page, $start);

        $data = array(
            'title' => 'Jurnal Umum',
            'rows' => $rows,
            'filters' => $filters,
            'total' => $total,
            'pagination' => $this->pagination->create_links(),
            'periods' => $this->period_model->get_periods(),
            'accounts' => $this->report_model->get_accounts_for_filter(),
            'units' => $this->report_model->get_units(),
            'sumber_options' => $this->journal_model->sumber_options(),
            'status_count' => $this->journal_model->count_by_status(),
            'can_create' => accounting_can('accounting.journal.create'),
            'can_edit' => accounting_can('accounting.journal.edit'),
            'can_approve' => accounting_can('accounting.journal.approve'),
            'can_reverse' => accounting_can('accounting.journal.reverse'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/journal/index', $data);
        $this->load->view('template/footer');
    }

    public function create()
    {
        accounting_require('accounting.journal.create');
        $lines = array();
        for ($i = 0; $i < 3; $i++) {
            $lines[] = (object) array('akun_id' => '', 'debit' => '', 'kredit' => '', 'keterangan' => '', 'unit_id' => '', 'partner_id' => '', 'cost_center_id' => '', 'referensi' => '');
        }
        $this->_render_form(0, NULL, $lines);
    }

    public function store()
    {
        accounting_require('accounting.journal.create');
        $data = $this->_collect_header();
        $lines = $this->_lines_from_post();
        if (!accounting_valid_date($data['tanggal']) || $data['deskripsi'] === '') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Tanggal dan deskripsi jurnal wajib diisi dengan benar.</div>');
            $this->_render_form(0, (object) $data, $lines);
            return;
        }
        $data['status'] = $this->_wants_submit() ? 'submitted' : 'draft';
        $data['dibuat_oleh'] = accounting_user_id();
        try {
            $id = $this->accounting_service->create_journal($data, $lines);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Jurnal berhasil disimpan sebagai ' . ($data['status'] === 'submitted' ? 'diajukan (submitted)' : 'draft') . '.</div>');
            redirect(site_url('accounting/journal/detail/' . $id));
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
            $this->_render_form(0, (object) $data, $lines);
        }
    }

    public function edit($id)
    {
        accounting_require('accounting.journal.edit');
        $journal = $this->journal_model->get($id);
        if (!$journal) {
            $this->_not_found();
            return;
        }
        if (!in_array($journal->status, array('draft', 'rejected'), TRUE)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Hanya jurnal draft/rejected yang dapat diubah.</div>');
            redirect(site_url('accounting/journal/detail/' . (int) $id));
            return;
        }
        if ($journal->periode_status !== 'open') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Periode jurnal sudah ditutup.</div>');
            redirect(site_url('accounting/journal/detail/' . (int) $id));
            return;
        }
        $this->_render_form((int) $id, $journal, $this->journal_model->get_details($id));
    }

    public function update($id)
    {
        accounting_require('accounting.journal.edit');
        $id = (int) $id;
        $journal = $this->journal_model->get($id);
        if (!$journal) {
            $this->_not_found();
            return;
        }
        $data = $this->_collect_header();
        $lines = $this->_lines_from_post();
        if (!accounting_valid_date($data['tanggal']) || $data['deskripsi'] === '') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Tanggal dan deskripsi jurnal wajib diisi dengan benar.</div>');
            $this->_render_form($id, (object) array_merge((array) $journal, $data), $lines);
            return;
        }
        try {
            $this->accounting_service->update_draft($id, $data, $lines, accounting_user_id());
            $message = 'Jurnal berhasil diperbarui.';
            $status = 'draft';
            if ($this->_wants_submit()) {
                $this->accounting_service->submit_journal($id, accounting_user_id());
                $message = 'Jurnal berhasil diperbarui dan diajukan untuk persetujuan.';
                $status = 'submitted';
            }
            $this->session->set_flashdata('message', '<div class="alert alert-success">' . $message . '</div>');
            redirect(site_url('accounting/journal/detail/' . $id));
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
            $this->_render_form($id, (object) array_merge((array) $journal, $data), $lines);
        }
    }

    public function detail($id)
    {
        accounting_require('accounting.journal.view');
        $journal = $this->journal_model->get($id);
        if (!$journal) {
            $this->_not_found();
            return;
        }
        $details = $this->journal_model->get_details($id);
        $total_debit = 0;
        $total_kredit = 0;
        foreach ($details as $d) {
            $total_debit += (float) $d->debit;
            $total_kredit += (float) $d->kredit;
        }
        $data = array(
            'title' => 'Detail Jurnal ' . $journal->nomor_jurnal,
            'journal' => $journal,
            'details' => $details,
            'total_debit' => $total_debit,
            'total_kredit' => $total_kredit,
            'attachments' => $this->journal_model->get_attachments($id),
            'logs' => $this->journal_model->get_logs($id),
            'reversal' => $this->db->select('id, nomor_jurnal')->where('reversal_of_id', (int) $id)->where('deleted_at IS NULL', NULL, FALSE)->get('accounting_journal_headers')->row(),
            'can_edit' => accounting_can('accounting.journal.edit'),
            'can_approve' => accounting_can('accounting.journal.approve'),
            'can_reverse' => accounting_can('accounting.journal.reverse'),
            'can_create' => accounting_can('accounting.journal.create'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/journal/detail', $data);
        $this->load->view('template/footer');
    }

    public function submit($id)
    {
        accounting_require('accounting.journal.edit');
        $this->_post_only($id);
        try {
            $this->accounting_service->submit_journal((int) $id, accounting_user_id());
            $this->session->set_flashdata('message', '<div class="alert alert-success">Jurnal berhasil diajukan untuk persetujuan.</div>');
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
        }
        redirect(site_url('accounting/journal/detail/' . (int) $id));
    }

    public function approve($id)
    {
        accounting_require('accounting.journal.approve');
        $this->_post_only($id);
        try {
            $this->accounting_service->approve_journal((int) $id, accounting_user_id());
            $this->session->set_flashdata('message', '<div class="alert alert-success">Jurnal disetujui dan masuk ke laporan.</div>');
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
        }
        redirect(site_url('accounting/journal/detail/' . (int) $id));
    }

    public function reject($id)
    {
        accounting_require('accounting.journal.approve');
        $this->_post_only($id);
        try {
            $this->accounting_service->reject_journal((int) $id, accounting_user_id(), $this->input->post('alasan', TRUE));
            $this->session->set_flashdata('message', '<div class="alert alert-success">Jurnal ditolak dan dapat diperbaiki kembali.</div>');
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
        }
        redirect(site_url('accounting/journal/detail/' . (int) $id));
    }

    public function reverse($id)
    {
        accounting_require('accounting.journal.reverse');
        $this->_post_only($id);
        try {
            $tanggal = $this->input->post('tanggal', TRUE);
            if (!accounting_valid_date($tanggal)) {
                $tanggal = date('Y-m-d');
            }
            $new_id = $this->accounting_service->reverse_journal((int) $id, accounting_user_id(), $tanggal, $this->input->post('alasan', TRUE));
            $this->session->set_flashdata('message', '<div class="alert alert-success">Reversal berhasil dibuat dengan status approved.</div>');
            redirect(site_url('accounting/journal/detail/' . $new_id));
            return;
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
        }
        redirect(site_url('accounting/journal/detail/' . (int) $id));
    }

    public function delete($id)
    {
        accounting_require('accounting.journal.edit');
        $this->_post_only($id);
        try {
            $this->accounting_service->delete_draft((int) $id, accounting_user_id());
            $this->session->set_flashdata('message', '<div class="alert alert-success">Jurnal draft berhasil dihapus (soft delete).</div>');
            redirect(site_url('accounting/journal'));
            return;
        } catch (Exception $e) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape($e->getMessage()) . '</div>');
        }
        redirect(site_url('accounting/journal/detail/' . (int) $id));
    }

    public function upload($id)
    {
        accounting_require('accounting.journal.edit');
        $id = (int) $id;
        if ($this->input->method() !== 'post') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Upload harus melalui form POST.</div>');
            redirect(site_url('accounting/journal/detail/' . $id));
            return;
        }
        $journal = $this->journal_model->get($id);
        if (!$journal) {
            $this->_not_found();
            return;
        }
        if (!in_array($journal->status, array('draft', 'submitted', 'rejected'), TRUE)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Lampiran tidak dapat ditambahkan pada jurnal yang sudah approved.</div>');
            redirect(site_url('accounting/journal/detail/' . $id));
            return;
        }
        $folder = FCPATH . 'uploads/accounting/journal/' . $id . '/';
        if (!is_dir($folder) && !@mkdir($folder, 0775, TRUE)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Folder lampiran tidak dapat dibuat.</div>');
            redirect(site_url('accounting/journal/detail/' . $id));
            return;
        }
        $config = array(
            'upload_path' => $folder,
            'allowed_types' => 'pdf|jpg|jpeg|png',
            'max_size' => 5120,
            'encrypt_name' => TRUE,
            'remove_spaces' => TRUE,
        );
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('lampiran')) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">' . html_escape(strip_tags($this->upload->display_errors('', ''))) . '</div>');
        } else {
            $info = $this->upload->data();
            $this->journal_model->add_attachment(array(
                'journal_id' => $id,
                'nama_file' => $journal->nomor_jurnal . '-' . $info['file_name'],
                'path_file' => 'uploads/accounting/journal/' . $id . '/' . $info['file_name'],
                'ukuran' => (int) $info['file_size'],
                'mime_type' => $info['file_type'],
                'uploaded_by' => accounting_user_id(),
                'created_at' => date('Y-m-d H:i:s'),
            ));
            $this->accounting_service->_log($id, 'attachment', 'Lampiran ' . $info['file_name'] . ' diunggah', accounting_user_id());
            $this->session->set_flashdata('message', '<div class="alert alert-success">Lampiran berhasil diunggah.</div>');
        }
        redirect(site_url('accounting/journal/detail/' . $id));
    }

    public function download($attachment_id)
    {
        accounting_require('accounting.journal.view');
        $att = $this->journal_model->get_attachment($attachment_id);
        if (!$att) {
            $this->_not_found();
            return;
        }
        $base = realpath(FCPATH . 'uploads/accounting/journal');
        $file = realpath(FCPATH . $att->path_file);
        if ($file === FALSE || $base === FALSE || strpos($file, $base) !== 0 || !is_file($file)) {
            $this->_not_found();
            return;
        }
        $name = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($att->nama_file));
        force_download($name, file_get_contents($file));
    }

    public function delete_attachment($attachment_id)
    {
        accounting_require('accounting.journal.edit');
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }
        $att = $this->journal_model->get_attachment($attachment_id);
        if (!$att) {
            $this->_not_found();
            return;
        }
        $journal = $this->journal_model->get($att->journal_id);
        $jid = (int) $att->journal_id;
        if ($journal && $journal->status === 'approved') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Lampiran jurnal approved tidak dapat dihapus.</div>');
            redirect(site_url('accounting/journal/detail/' . $jid));
            return;
        }
        $base = realpath(FCPATH . 'uploads/accounting/journal');
        $file = realpath(FCPATH . $att->path_file);
        if ($file !== FALSE && $base !== FALSE && strpos($file, $base) === 0 && is_file($file)) {
            @unlink($file);
        }
        $this->db->where('id', (int) $att->id)->delete('accounting_journal_attachments');
        $this->session->set_flashdata('message', '<div class="alert alert-success">Lampiran dihapus.</div>');
        redirect(site_url('accounting/journal/detail/' . $jid));
    }

    public function pdf($id)
    {
        accounting_require('accounting.journal.view');
        $journal = $this->journal_model->get($id);
        if (!$journal) {
            $this->_not_found();
            return;
        }
        $details = $this->journal_model->get_details($id);
        $fpdf = FCPATH . 'vendor/setasign/fpdf/fpdf.php';
        if (!is_file($fpdf)) {
            show_error('Library PDF tidak tersedia.', 500);
            return;
        }
        require_once $fpdf;
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->SetTitle('Jurnal ' . $journal->nomor_jurnal);
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->Cell(0, 8, $this->_pdf_text('RUMAH SAKIT AIRLANGGA'), 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 7, $this->_pdf_text('JURNAL UMUM'), 0, 1, 'C');
        $pdf->Ln(3);
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(30, 5, 'No. Jurnal', 0, 0);
        $pdf->Cell(80, 5, ': ' . $this->_pdf_text($journal->nomor_jurnal), 0, 0);
        $pdf->Cell(30, 5, 'Tanggal', 0, 0);
        $pdf->Cell(0, 5, ': ' . accounting_date_id($journal->tanggal), 0, 1);
        $pdf->Cell(30, 5, 'Status', 0, 0);
        $pdf->Cell(80, 5, ': ' . strtoupper($journal->status), 0, 0);
        $pdf->Cell(30, 5, 'Sumber', 0, 0);
        $pdf->Cell(0, 5, ': ' . $this->_pdf_text((string) $journal->sumber), 0, 1);
        $pdf->Cell(30, 5, 'Referensi', 0, 0);
        $pdf->Cell(0, 5, ': ' . $this->_pdf_text((string) $journal->referensi), 0, 1);
        $pdf->Cell(30, 5, 'Deskripsi', 0, 0);
        $pdf->Cell(0, 5, ': ' . $this->_pdf_text((string) $journal->deskripsi), 0, 1);
        $pdf->Ln(2);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(10, 6, 'No', 1, 0, 'C', TRUE);
        $pdf->Cell(24, 6, 'Kode', 1, 0, 'C', TRUE);
        $pdf->Cell(55, 6, 'Nama Akun', 1, 0, 'C', TRUE);
        $pdf->Cell(50, 6, 'Keterangan', 1, 0, 'C', TRUE);
        $pdf->Cell(26, 6, 'Debit', 1, 0, 'R', TRUE);
        $pdf->Cell(26, 6, 'Kredit', 1, 1, 'R', TRUE);
        $pdf->SetFont('Arial', '', 8);
        $total_debit = 0;
        $total_kredit = 0;
        $no = 1;
        foreach ($details as $d) {
            $total_debit += (float) $d->debit;
            $total_kredit += (float) $d->kredit;
            $pdf->Cell(10, 5, $no++, 1, 0, 'C');
            $pdf->Cell(24, 5, $this->_pdf_text($d->akun_kode), 1, 0);
            $pdf->Cell(55, 5, $this->_pdf_text($d->akun_nama), 1, 0);
            $pdf->Cell(50, 5, $this->_pdf_text((string) $d->keterangan), 1, 0);
            $pdf->Cell(26, 5, number_format((float) $d->debit, 2, ',', '.'), 1, 0, 'R');
            $pdf->Cell(26, 5, number_format((float) $d->kredit, 2, ',', '.'), 1, 1, 'R');
        }
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(139, 6, 'TOTAL', 1, 0, 'R');
        $pdf->Cell(26, 6, number_format($total_debit, 2, ',', '.'), 1, 0, 'R');
        $pdf->Cell(26, 6, number_format($total_kredit, 2, ',', '.'), 1, 1, 'R');
        $pdf->Ln(8);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(90, 5, 'Dibuat oleh: ' . $this->_pdf_text((string) $journal->dibuat_nama), 0, 0);
        $pdf->Cell(0, 5, 'Disetujui oleh: ' . $this->_pdf_text((string) $journal->disetujui_nama), 0, 1);
        $pdf->Output('I', 'Jurnal-' . $journal->nomor_jurnal . '.pdf');
    }

    protected function _pdf_text($text)
    {
        $text = (string) $text;
        if (function_exists('iconv')) {
            $converted = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $text);
            if ($converted !== FALSE) {
                return $converted;
            }
        }
        return preg_replace('/[^\x20-\x7E]/', '?', $text);
    }

    protected function _rules_header()
    {
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required|trim|max_length[500]');
        $this->form_validation->set_rules('referensi', 'Referensi', 'trim|max_length[120]');
        $this->form_validation->set_rules('sumber', 'Sumber', 'trim|max_length[80]');
    }

    protected function _collect_header()
    {
        $sumber = trim((string) $this->input->post('sumber', TRUE));
        return array(
            'tanggal' => trim((string) $this->input->post('tanggal', TRUE)),
            'deskripsi' => trim((string) $this->input->post('deskripsi', TRUE)),
            'referensi' => trim((string) $this->input->post('referensi', TRUE)),
            'sumber' => $sumber !== '' ? $sumber : 'manual',
        );
    }

    protected function _wants_submit()
    {
        return $this->input->post('aksi') === 'submit';
    }

    protected function _lines_from_post()
    {
        $akun = (array) $this->input->post('akun_id');
        $debit = (array) $this->input->post('debit');
        $kredit = (array) $this->input->post('kredit');
        $ket = (array) $this->input->post('keterangan');
        $unit = (array) $this->input->post('unit_id');
        $partner = (array) $this->input->post('partner_id');
        $cc = (array) $this->input->post('cost_center_id');
        $ref = (array) $this->input->post('referensi');
        $lines = array();
        $n = max(count($akun), count($debit), count($kredit));
        for ($i = 0; $i < $n; $i++) {
            if (empty($akun[$i])) {
                continue;
            }
            $d = isset($debit[$i]) ? trim((string) $debit[$i]) : '';
            $k = isset($kredit[$i]) ? trim((string) $kredit[$i]) : '';
            if ($d === '' && $k === '') {
                continue;
            }
            $lines[] = array(
                'akun_id' => (int) $akun[$i],
                'debit' => $d !== '' ? $d : '0',
                'kredit' => $k !== '' ? $k : '0',
                'keterangan' => isset($ket[$i]) ? trim((string) $ket[$i]) : '',
                'unit_id' => !empty($unit[$i]) ? (int) $unit[$i] : NULL,
                'partner_id' => !empty($partner[$i]) ? (int) $partner[$i] : NULL,
                'cost_center_id' => !empty($cc[$i]) ? (int) $cc[$i] : NULL,
                'referensi' => isset($ref[$i]) ? trim((string) $ref[$i]) : '',
            );
        }
        return $lines;
    }

    protected function _render_form($id, $journal, $lines)
    {
        $templates = array();
        foreach ($this->journal_model->templates() as $t) {
            $t->lines = $this->journal_model->template_lines($t->id);
            $templates[] = $t;
        }
        if (empty($lines)) {
            for ($i = 0; $i < 3; $i++) {
                $lines[] = (object) array('akun_id' => '', 'debit' => '', 'kredit' => '', 'keterangan' => '', 'unit_id' => '', 'partner_id' => '', 'cost_center_id' => '', 'referensi' => '');
            }
        }
        $data = array(
            'title' => $id > 0 ? 'Ubah Jurnal ' . $journal->nomor_jurnal : 'Buat Jurnal Umum',
            'action' => $id > 0 ? site_url('accounting/journal/update/' . (int) $id) : site_url('accounting/journal/store'),
            'journal' => $journal,
            'lines' => $lines,
            'accounts' => $this->coa_model->get_posting_accounts(),
            'units' => $this->report_model->get_units(),
            'partners' => $this->master_model->get_partners(TRUE),
            'cost_centers' => $this->master_model->get_cost_centers(TRUE),
            'templates' => $templates,
            'is_edit' => $id > 0,
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/journal/form', $data);
        $this->load->view('template/footer');
    }

    protected function _post_only($id)
    {
        if ($this->input->method() !== 'post') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Aksi harus melalui form POST.</div>');
            redirect(site_url('accounting/journal/detail/' . (int) $id));
            exit;
        }
    }

    protected function _not_found()
    {
        $this->session->set_flashdata('message', '<div class="alert alert-danger">Data jurnal tidak ditemukan.</div>');
        redirect(site_url('accounting/journal'));
    }
}
