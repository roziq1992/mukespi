<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Report extends Accounting_Subcontroller
{
    public function __construct($parent = NULL)
    {
        parent::__construct($parent);
        is_logged_in();
        $this->load->helper('accounting');
        $this->load->model('Accounting/Report_model', 'report_model');
        $this->load->model('Accounting/Period_model', 'period_model');
    }

    public function index()
    {
        accounting_require('accounting.report.view');
        $data = array(
            'title' => 'Laporan Akuntansi',
            'can_export' => accounting_can('accounting.export'),
            'summary' => $this->period_model->pending_period_summary(),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/report/index', $data);
        $this->load->view('template/footer');
    }

    protected function _range($default_start = 'month')
    {
        $mulai = trim((string) $this->input->get('mulai', TRUE));
        $sampai = trim((string) $this->input->get('sampai', TRUE));
        if (!accounting_valid_date($mulai)) {
            $mulai = $default_start === 'year' ? date('Y-01-01') : date('Y-m-01');
        }
        if (!accounting_valid_date($sampai)) {
            $sampai = date('Y-m-d');
        }
        if ($mulai > $sampai) {
            $tmp = $mulai;
            $mulai = $sampai;
            $sampai = $tmp;
        }
        return array($mulai, $sampai);
    }

    protected function _unit_id()
    {
        return max(0, (int) $this->input->get('unit_id'));
    }

    protected function _filters($unit_id)
    {
        return $unit_id > 0 ? array('unit_id' => $unit_id) : array();
    }

    protected function _format()
    {
        $f = strtolower(trim((string) $this->input->get('format', TRUE)));
        return in_array($f, array('excel', 'pdf'), TRUE) ? $f : '';
    }

    protected function _export_excel($filename, $headers, $rows, $sheet = 'Laporan')
    {
        accounting_require('accounting.export');
        $this->load->library('Excel_io', NULL, 'excel_io');
        $this->excel_io->export($filename, $headers, $rows, $sheet);
    }

    protected function _pdf_start($title, $subtitle, $orientation = 'P')
    {
        $fpdf = FCPATH . 'vendor/setasign/fpdf/fpdf.php';
        if (!is_file($fpdf)) {
            show_error('Library PDF tidak tersedia.', 500);
            exit;
        }
        require_once $fpdf;
        $pdf = new FPDF($orientation, 'mm', 'A4');
        $pdf->SetTitle($title);
        $pdf->SetAutoPageBreak(TRUE, 12);
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 13);
        $pdf->Cell(0, 7, $this->_pdf_text('RUMAH SAKIT AIRLANGGA'), 0, 1, 'C');
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 6, $this->_pdf_text(strtoupper($title)), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 5, $this->_pdf_text($subtitle), 0, 1, 'C');
        $pdf->Ln(2);
        return $pdf;
    }

    protected function _pdf_table($pdf, $headers, $rows, $widths = NULL, $aligns = NULL)
    {
        $page_w = $pdf->GetPageWidth() - 20;
        $n = count($headers);
        if (!is_array($widths) || count($widths) !== $n) {
            $widths = array_fill(0, $n, $page_w / max(1, $n));
        } else {
            $sum = array_sum($widths);
            if ($sum > 0) {
                $scale = $page_w / $sum;
                foreach ($widths as $k => $w) {
                    $widths[$k] = $w * $scale;
                }
            }
        }
        if (!is_array($aligns) || count($aligns) !== $n) {
            $aligns = array_fill(0, $n, 'L');
        }
        $pdf->SetFont('Arial', 'B', 7);
        $pdf->SetFillColor(232, 236, 244);
        for ($i = 0; $i < $n; $i++) {
            $pdf->Cell($widths[$i], 5.5, $this->_pdf_text((string) $headers[$i]), 1, 0, 'C', TRUE);
        }
        $pdf->Ln();
        $pdf->SetFont('Arial', '', 7);
        foreach ($rows as $row) {
            $row = array_values($row);
            for ($i = 0; $i < $n; $i++) {
                $val = isset($row[$i]) ? $row[$i] : '';
                if (is_float($val) || is_int($val)) {
                    $val = number_format((float) $val, 2, ',', '.');
                }
                $pdf->Cell($widths[$i], 5, $this->_pdf_text((string) $val), 1, 0, $aligns[$i]);
            }
            $pdf->Ln();
        }
    }

    protected function _pdf_end($pdf, $filename)
    {
        $pdf->Output('I', $filename);
        exit;
    }

    protected function _pdf_text($text)
    {
        $text = (string) $text;
        if (function_exists('iconv')) {
            $c = @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $text);
            if ($c !== FALSE) {
                return $c;
            }
        }
        return preg_replace('/[^\x20-\x7E]/', '?', $text);
    }

    protected function _subtitle($period_text, $unit_id)
    {
        $sub = 'Periode ' . $period_text;
        if ($unit_id > 0) {
            $u = $this->db->select('nm_unit')->where('id_unit', $unit_id)->get('unit')->row();
            if ($u) {
                $sub .= ' - Unit ' . $u->nm_unit;
            }
        }
        return $sub;
    }

    // ------------------------------------------------------------------
    // Buku besar / rincian rekening
    // ------------------------------------------------------------------

    public function general_ledger()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $akun_id = max(0, (int) $this->input->get('akun_id'));
        $unit_id = $this->_unit_id();
        $data = NULL;
        if ($akun_id > 0 && $this->db->where('id', $akun_id)->count_all_results('accounting_coa') > 0) {
            $data = $this->report_model->general_ledger($akun_id, $mulai, $sampai, $unit_id);
        }
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'akun_id' => $akun_id, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($data && $format === 'excel') {
            $rows = array();
            $rows[] = array('Saldo Awal', '', '', '', '', '', '', '', '', '', (float) $data['saldo_awal']);
            foreach ($data['rows'] as $r) {
                $rows[] = array($r->tanggal, $r->nomor_jurnal, $r->sumber, $r->deskripsi, $r->keterangan, $r->referensi, $r->partner_nama, $r->unit_nama, (float) $r->debit, (float) $r->kredit, (float) $r->saldo);
            }
            $rows[] = array('TOTAL', '', '', '', '', '', '', '', (float) $data['total_debit'], (float) $data['total_kredit'], (float) $data['saldo_akhir']);
            $this->_export_excel('buku_besar_' . $data['akun']->kode . '.xlsx', array('Tanggal', 'No Jurnal', 'Sumber', 'Deskripsi', 'Keterangan', 'Referensi', 'Partner', 'Unit', 'Debit', 'Kredit', 'Saldo'), $rows, 'Buku Besar');
        }
        if ($data && $format === 'pdf') {
            $pdf = $this->_pdf_start('Buku Besar', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id), 'L');
            $pdf->SetFont('Arial', 'B', 9);
            $pdf->Cell(0, 5, $this->_pdf_text('Akun: ' . $data['akun']->kode . ' - ' . $data['akun']->nama), 0, 1);
            $pdf->SetFont('Arial', '', 8);
            $pdf->Cell(0, 5, 'Saldo Awal: ' . accounting_money($data['saldo_awal']), 0, 1);
            $rows = array();
            foreach ($data['rows'] as $r) {
                $rows[] = array(accounting_date_id($r->tanggal), $r->nomor_jurnal, $r->deskripsi, $r->partner_nama, (float) $r->debit, (float) $r->kredit, (float) $r->saldo);
            }
            $rows[] = array('', '', 'TOTAL', '', (float) $data['total_debit'], (float) $data['total_kredit'], (float) $data['saldo_akhir']);
            $this->_pdf_table($pdf, array('Tanggal', 'No Jurnal', 'Deskripsi', 'Partner', 'Debit', 'Kredit', 'Saldo'), $rows, array(22, 34, 80, 40, 27, 27, 27), array('L', 'L', 'L', 'L', 'R', 'R', 'R'));
            $this->_pdf_end($pdf, 'buku_besar_' . $data['akun']->kode . '.pdf');
        }
        $view = array(
            'title' => 'Buku Besar',
            'mulai' => $mulai, 'sampai' => $sampai, 'akun_id' => $akun_id, 'unit_id' => $unit_id,
            'data' => $data,
            'accounts' => $this->report_model->get_accounts_for_filter(),
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/general_ledger', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Neraca saldo
    // ------------------------------------------------------------------

    public function trial_balance()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $unit_id = $this->_unit_id();
        $data = $this->report_model->trial_balance($mulai, $sampai, $this->_filters($unit_id));
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format === 'excel') {
            $rows = array();
            foreach ($data['rows'] as $r) {
                $rows[] = array($r->kode, $r->nama, accounting_tipe_label($r->tipe_akun), (float) $r->awal_debit, (float) $r->awal_kredit, (float) $r->mut_debit, (float) $r->mut_kredit, (float) $r->akhir_debit, (float) $r->akhir_kredit);
            }
            $t = $data['total'];
            $rows[] = array('TOTAL', '', '', (float) $t['awal_debit'], (float) $t['awal_kredit'], (float) $t['mut_debit'], (float) $t['mut_kredit'], (float) $t['akhir_debit'], (float) $t['akhir_kredit']);
            $this->_export_excel('neraca_saldo.xlsx', array('Kode', 'Nama Akun', 'Tipe', 'Awal Debit', 'Awal Kredit', 'Mutasi Debit', 'Mutasi Kredit', 'Akhir Debit', 'Akhir Kredit'), $rows, 'Neraca Saldo');
        }
        if ($format === 'pdf') {
            $pdf = $this->_pdf_start('Neraca Saldo', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id), 'L');
            $rows = array();
            foreach ($data['rows'] as $r) {
                $rows[] = array($r->kode, $r->nama, (float) $r->awal_debit, (float) $r->awal_kredit, (float) $r->mut_debit, (float) $r->mut_kredit, (float) $r->akhir_debit, (float) $r->akhir_kredit);
            }
            $t = $data['total'];
            $rows[] = array('TOTAL', '', (float) $t['awal_debit'], (float) $t['awal_kredit'], (float) $t['mut_debit'], (float) $t['mut_kredit'], (float) $t['akhir_debit'], (float) $t['akhir_kredit']);
            $this->_pdf_table($pdf, array('Kode', 'Nama Akun', 'Awal Debit', 'Awal Kredit', 'Mutasi Debit', 'Mutasi Kredit', 'Akhir Debit', 'Akhir Kredit'), $rows, array(20, 75, 30, 30, 30, 30, 30, 30), array('L', 'L', 'R', 'R', 'R', 'R', 'R', 'R'));
            $this->_pdf_end($pdf, 'neraca_saldo.pdf');
        }
        $view = array(
            'title' => 'Neraca Saldo',
            'mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/trial_balance', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Laba rugi
    // ------------------------------------------------------------------

    public function income_statement()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $unit_id = $this->_unit_id();
        $data = $this->report_model->income_statement($mulai, $sampai, $this->_filters($unit_id));
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array();
            $rows[] = array('PENDAPATAN', '');
            foreach ($data['pendapatan'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Total Pendapatan', (float) $data['total_pendapatan']);
            $rows[] = array('POTONGAN / RETUR PENDAPATAN', '');
            foreach ($data['potongan'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Total Potongan', (float) $data['total_potongan']);
            $rows[] = array('Pendapatan Neto', (float) $data['pendapatan_neto']);
            $rows[] = array('BEBAN', '');
            foreach ($data['beban'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Total Beban', (float) $data['total_beban']);
            $rows[] = array('LABA / (RUGI) PERIODE', (float) $data['laba']);
            if ($format === 'excel') {
                $this->_export_excel('laba_rugi.xlsx', array('Keterangan', 'Jumlah'), $rows, 'Laba Rugi');
            }
            $pdf = $this->_pdf_start('Laporan Laba Rugi', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id));
            $this->_pdf_table($pdf, array('Keterangan', 'Jumlah'), $rows, array(140, 50), array('L', 'R'));
            $this->_pdf_end($pdf, 'laba_rugi.pdf');
        }
        $view = array(
            'title' => 'Laporan Laba Rugi',
            'mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/income_statement', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Neraca
    // ------------------------------------------------------------------

    public function balance_sheet()
    {
        accounting_require('accounting.report.view');
        $sampai = trim((string) $this->input->get('sampai', TRUE));
        if (!accounting_valid_date($sampai)) {
            $sampai = date('Y-m-d');
        }
        $unit_id = $this->_unit_id();
        $data = $this->report_model->balance_sheet($sampai, $this->_filters($unit_id));
        $filters = array('sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array();
            $rows[] = array('ASET', '');
            foreach ($data['aset'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Total Aset Kotor', (float) $data['total_aset_kotor']);
            $rows[] = array('Akumulasi Penyusutan / Kontra Aset', '');
            foreach ($data['aset_kontra'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Total Kontra Aset', (float) $data['total_aset_kontra']);
            $rows[] = array('TOTAL ASET', (float) $data['total_aset']);
            $rows[] = array('KEWAJIBAN', '');
            foreach ($data['kewajiban'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Total Kewajiban', (float) $data['total_kewajiban']);
            $rows[] = array('EKUITAS', '');
            foreach ($data['ekuitas'] as $r) {
                $rows[] = array($r['kode'] . ' - ' . $r['nama'], (float) $r['jumlah']);
            }
            $rows[] = array('Laba Berjalan Periode', (float) $data['laba_berjalan']);
            $rows[] = array('Total Ekuitas', (float) $data['total_ekuitas']);
            $rows[] = array('TOTAL KEWAJIBAN DAN EKUITAS', (float) $data['total_kewajiban_ekuitas']);
            if ($format === 'excel') {
                $this->_export_excel('neraca.xlsx', array('Keterangan', 'Jumlah'), $rows, 'Neraca');
            }
            $pdf = $this->_pdf_start('Laporan Neraca', $this->_subtitle('Per ' . accounting_date_id($sampai), $unit_id));
            $this->_pdf_table($pdf, array('Keterangan', 'Jumlah'), $rows, array(140, 50), array('L', 'R'));
            $this->_pdf_end($pdf, 'neraca.pdf');
        }
        $view = array(
            'title' => 'Laporan Neraca',
            'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/balance_sheet', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Arus kas
    // ------------------------------------------------------------------

    public function cash_flow()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $unit_id = $this->_unit_id();
        $data = $this->report_model->cash_flow($mulai, $sampai, $this->_filters($unit_id));
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array(array('Saldo Kas & Bank Awal Periode', (float) $data['saldo_awal']));
            foreach ($data['categories'] as $cat) {
                $rows[] = array(strtoupper($cat['label']), '');
                foreach ($cat['rows'] as $r) {
                    $rows[] = array(accounting_date_id($r['tanggal']) . ' | ' . $r['nomor_jurnal'] . ' | ' . $r['deskripsi'], (float) $r['jumlah']);
                }
                $rows[] = array('Total ' . $cat['label'], (float) $cat['total']);
            }
            $rows[] = array('Kenaikan / (Penurunan) Kas Neto', (float) $data['kenaikan']);
            $rows[] = array('SALDO KAS & BANK AKHIR PERIODE', (float) $data['saldo_akhir']);
            if ($format === 'excel') {
                $this->_export_excel('arus_kas.xlsx', array('Keterangan', 'Jumlah'), $rows, 'Arus Kas');
            }
            $pdf = $this->_pdf_start('Laporan Arus Kas', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id));
            $this->_pdf_table($pdf, array('Keterangan', 'Jumlah'), $rows, array(140, 50), array('L', 'R'));
            $this->_pdf_end($pdf, 'arus_kas.pdf');
        }
        $view = array(
            'title' => 'Laporan Arus Kas',
            'mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/cash_flow', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Perubahan ekuitas
    // ------------------------------------------------------------------

    public function equity_statement()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $unit_id = $this->_unit_id();
        $data = $this->report_model->equity_statement($mulai, $sampai, $this->_filters($unit_id));
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array();
            foreach ($data['rows'] as $r) {
                $rows[] = array($r->kode, $r->nama, (float) $r->saldo_awal, (float) $r->penambahan, (float) $r->pengurangan, (float) $r->saldo_akhir);
            }
            $rows[] = array('', 'Laba / (Rugi) Periode Berjalan', 0, (float) $data['laba_periode'], 0, (float) $data['laba_periode']);
            $rows[] = array('', 'TOTAL EKUITAS AKHIR', (float) $data['total_awal'], (float) $data['total_penambahan'], (float) $data['total_pengurangan'], (float) $data['total_akhir']);
            if ($format === 'excel') {
                $this->_export_excel('perubahan_ekuitas.xlsx', array('Kode', 'Nama Akun', 'Saldo Awal', 'Penambahan', 'Pengurangan', 'Saldo Akhir'), $rows, 'Perubahan Ekuitas');
            }
            $pdf = $this->_pdf_start('Laporan Perubahan Ekuitas', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id), 'L');
            $this->_pdf_table($pdf, array('Kode', 'Nama Akun', 'Saldo Awal', 'Penambahan', 'Pengurangan', 'Saldo Akhir'), $rows, array(22, 80, 40, 38, 38, 40), array('L', 'L', 'R', 'R', 'R', 'R'));
            $this->_pdf_end($pdf, 'perubahan_ekuitas.pdf');
        }
        $view = array(
            'title' => 'Laporan Perubahan Ekuitas',
            'mulai' => $mulai, 'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/equity_statement', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Laporan kas & bank
    // ------------------------------------------------------------------

    public function cash_bank()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $cash_account_id = max(0, (int) $this->input->get('cash_account_id'));
        $unit_id = $this->_unit_id();
        $data = $this->report_model->cash_bank_report($mulai, $sampai, $cash_account_id, $unit_id);
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'cash_account_id' => $cash_account_id, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            if ($cash_account_id > 0 && !empty($data['detail'])) {
                $rows = array();
                foreach ($data['detail'] as $r) {
                    $rows[] = array(accounting_date_id($r->tanggal), $r->nomor_jurnal, $r->deskripsi, $r->partner_nama, $r->unit_nama, (float) $r->debit, (float) $r->kredit, (float) $r->saldo);
                }
                $headers = array('Tanggal', 'No Jurnal', 'Deskripsi', 'Partner', 'Unit', 'Masuk', 'Keluar', 'Saldo');
                $file = 'laporan_kas_bank_detail';
            } else {
                $rows = array();
                foreach ($data['summary'] as $r) {
                    $rows[] = array($r->kode, $r->nama, $r->jenis, $r->nomor_rekening, (float) $r->saldo_awal, (float) $r->total_masuk, (float) $r->total_keluar, (float) $r->saldo_akhir);
                }
                $headers = array('Kode', 'Nama Rekening', 'Jenis', 'No Rekening', 'Saldo Awal', 'Total Masuk', 'Total Keluar', 'Saldo Akhir');
                $file = 'laporan_kas_bank';
            }
            if ($format === 'excel') {
                $this->_export_excel($file . '.xlsx', $headers, $rows, 'Kas Bank');
            }
            $pdf = $this->_pdf_start('Laporan Kas & Bank', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id), 'L');
            $this->_pdf_table($pdf, $headers, $rows);
            $this->_pdf_end($pdf, $file . '.pdf');
        }
        $view = array(
            'title' => 'Laporan Kas & Bank',
            'mulai' => $mulai, 'sampai' => $sampai, 'cash_account_id' => $cash_account_id, 'unit_id' => $unit_id,
            'data' => $data,
            'cash_accounts' => $this->report_model->cash_bank_accounts(),
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/cash_bank', $view);
        $this->load->view('template/footer');
    }

    public function daily_cash()
    {
        accounting_require('accounting.report.view');
        list($mulai, $sampai) = $this->_range('month');
        $cash_account_id = max(0, (int) $this->input->get('cash_account_id'));
        $unit_id = $this->_unit_id();
        $data = $this->report_model->daily_cash_report($mulai, $sampai, $cash_account_id, $unit_id);
        $filters = array('mulai' => $mulai, 'sampai' => $sampai, 'cash_account_id' => $cash_account_id, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array(array('SALDO AWAL', '', '', '', (float) $data['saldo_awal']));
            foreach ($data['rows'] as $r) {
                $rows[] = array(accounting_date_id($r->tanggal), (float) $r->masuk, (float) $r->keluar, (float) $r->neto, (float) $r->saldo);
            }
            if ($format === 'excel') {
                $this->_export_excel('buku_kas_harian.xlsx', array('Tanggal', 'Masuk', 'Keluar', 'Neto', 'Saldo'), $rows, 'Buku Kas Harian');
            }
            $pdf = $this->_pdf_start('Buku Kas Harian', $this->_subtitle(accounting_date_id($mulai) . ' s/d ' . accounting_date_id($sampai), $unit_id));
            $this->_pdf_table($pdf, array('Tanggal', 'Masuk', 'Keluar', 'Neto', 'Saldo'), $rows, array(40, 37, 37, 37, 39), array('L', 'R', 'R', 'R', 'R'));
            $this->_pdf_end($pdf, 'buku_kas_harian.pdf');
        }
        $view = array(
            'title' => 'Buku Kas Harian',
            'mulai' => $mulai, 'sampai' => $sampai, 'cash_account_id' => $cash_account_id, 'unit_id' => $unit_id,
            'data' => $data,
            'cash_accounts' => $this->report_model->cash_bank_accounts(),
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/daily_cash', $view);
        $this->load->view('template/footer');
    }

    // ------------------------------------------------------------------
    // Hutang piutang
    // ------------------------------------------------------------------

    public function receivables_payables()
    {
        accounting_require('accounting.report.view');
        $sampai = trim((string) $this->input->get('sampai', TRUE));
        if (!accounting_valid_date($sampai)) {
            $sampai = date('Y-m-d');
        }
        $unit_id = $this->_unit_id();
        $data = $this->report_model->receivables_payables($sampai, $this->_filters($unit_id));
        $filters = array('sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array();
            foreach ($data['piutang'] as $acc) {
                if (empty($acc->partners)) {
                    $rows[] = array('Piutang', $acc->kode, $acc->nama, '-', (float) $acc->saldo);
                }
                foreach ($acc->partners as $p) {
                    $rows[] = array('Piutang', $acc->kode, $acc->nama, $p['partner_nama'], (float) $p['saldo']);
                }
            }
            $rows[] = array('TOTAL PIUTANG', '', '', '', (float) $data['total_piutang']);
            foreach ($data['hutang'] as $acc) {
                if (empty($acc->partners)) {
                    $rows[] = array('Hutang', $acc->kode, $acc->nama, '-', (float) $acc->saldo);
                }
                foreach ($acc->partners as $p) {
                    $rows[] = array('Hutang', $acc->kode, $acc->nama, $p['partner_nama'], (float) $p['saldo']);
                }
            }
            $rows[] = array('TOTAL HUTANG', '', '', '', (float) $data['total_hutang']);
            if ($format === 'excel') {
                $this->_export_excel('hutang_piutang.xlsx', array('Tipe', 'Kode Akun', 'Nama Akun', 'Partner', 'Saldo'), $rows, 'Hutang Piutang');
            }
            $pdf = $this->_pdf_start('Laporan Hutang & Piutang', $this->_subtitle('Per ' . accounting_date_id($sampai), $unit_id), 'L');
            $this->_pdf_table($pdf, array('Tipe', 'Kode', 'Nama Akun', 'Partner', 'Saldo'), $rows, array(25, 20, 80, 70, 45), array('L', 'L', 'L', 'L', 'R'));
            $this->_pdf_end($pdf, 'hutang_piutang.pdf');
        }
        $view = array(
            'title' => 'Laporan Hutang & Piutang',
            'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/receivables_payables', $view);
        $this->load->view('template/footer');
    }

    public function aging_receivables()
    {
        accounting_require('accounting.report.view');
        $sampai = trim((string) $this->input->get('sampai', TRUE));
        if (!accounting_valid_date($sampai)) {
            $sampai = date('Y-m-d');
        }
        $unit_id = $this->_unit_id();
        $data = $this->report_model->aging_receivables($sampai, $this->_filters($unit_id));
        $filters = array('sampai' => $sampai, 'unit_id' => $unit_id);
        $format = $this->_format();
        if ($format !== '') {
            $rows = array();
            foreach ($data['rows'] as $r) {
                $rows[] = array($r->partner_nama, $r->kode, $r->nama, (float) $r->total, (float) $r->b1, (float) $r->b2, (float) $r->b3, (float) $r->b4);
            }
            $t = $data['total'];
            $rows[] = array('TOTAL', '', '', (float) $t['total'], (float) $t['b1'], (float) $t['b2'], (float) $t['b3'], (float) $t['b4']);
            if ($format === 'excel') {
                $this->_export_excel('umur_piutang.xlsx', array('Partner', 'Kode Akun', 'Nama Akun', 'Total', '1-30 Hari', '31-60 Hari', '61-90 Hari', '> 90 Hari'), $rows, 'Umur Piutang');
            }
            $pdf = $this->_pdf_start('Laporan Umur Piutang', $this->_subtitle('Per ' . accounting_date_id($sampai), $unit_id), 'L');
            $this->_pdf_table($pdf, array('Partner', 'Kode', 'Nama Akun', 'Total', '1-30', '31-60', '61-90', '>90'), $rows, array(52, 18, 67, 32, 24, 24, 24, 24), array('L', 'L', 'L', 'R', 'R', 'R', 'R', 'R'));
            $this->_pdf_end($pdf, 'umur_piutang.pdf');
        }
        $view = array(
            'title' => 'Laporan Umur Piutang',
            'sampai' => $sampai, 'unit_id' => $unit_id,
            'data' => $data,
            'units' => $this->report_model->get_units(),
            'query_string' => http_build_query($filters),
            'can_export' => accounting_can('accounting.export'),
        );
        $this->load->view('template/header', $view);
        $this->load->view('accounting/report/aging_receivables', $view);
        $this->load->view('template/footer');
    }
}
