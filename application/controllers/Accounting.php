<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Controller utama modul Sistem Akuntansi.
 * URL: /accounting
 *
 * Catatan struktur:
 * File ini berada di controllers/Accounting.php dan sub-controller berada
 * di controllers/Accounting/ (Coa, Journal, Cash, Bank, Period, Report, Master).
 * Karena CI3 tidak memungkinkan file & folder bernama sama secara langsung,
 * _remap() meneruskan request /accounting/<sub>/... ke sub-controller terkait.
 */
class Accounting extends CI_Controller
{
    protected $subcontrollers = array(
        'coa' => 'Coa',
        'journal' => 'Journal',
        'cash' => 'Cash',
        'bank' => 'Bank',
        'period' => 'Period',
        'report' => 'Report',
        'master' => 'Master',
    );

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->helper('accounting');
        $this->load->model('Accounting/Report_model', 'report_model');
    }

    public function _remap($method, $params = array())
    {
        $method = strtolower((string) $method);
        if (isset($this->subcontrollers[$method])) {
            $class = $this->subcontrollers[$method];
            $sub_method = !empty($params) ? array_shift($params) : 'index';
            $sub_method = preg_replace('/[^a-zA-Z0-9_]/', '', (string) $sub_method);
            if ($sub_method === '' || strpos($sub_method, '_') === 0) {
                show_404();
                return;
            }
            $file = APPPATH . 'controllers/Accounting/' . $class . '.php';
            if (!is_file($file)) {
                show_404();
                return;
            }
            require_once APPPATH . 'core/Accounting_Subcontroller.php';
            require_once $file;
            if (!class_exists($class)) {
                show_404();
                return;
            }
            $controller = new $class($this);
            if (!method_exists($controller, $sub_method)) {
                show_404();
                return;
            }
            call_user_func_array(array($controller, $sub_method), $params);
            return;
        }

        $method = preg_replace('/[^a-zA-Z0-9_]/', '', $method);
        if ($method === '' || strpos($method, '_') === 0) {
            show_404();
            return;
        }
        if (method_exists($this, $method)) {
            call_user_func_array(array($this, $method), $params);
            return;
        }
        show_404();
    }

    public function index()
    {
        accounting_require('accounting.view');
        $this->load->model('Accounting/Period_model', 'period_model');
        $this->load->model('Accounting/Journal_model', 'journal_model');

        $bulan = (int) $this->input->get('bulan');
        $tahun = (int) $this->input->get('tahun');
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date('n');
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = (int) date('Y');
        }

        $summary = $this->report_model->dashboard_summary($tahun, $bulan);
        $data = array(
            'title' => 'Dashboard Akuntansi',
            'summary' => $summary,
            'periode_summary' => $this->period_model->pending_period_summary(),
            'journal_status' => $this->journal_model->count_by_status(),
            'bulan' => $bulan,
            'tahun' => $tahun,
            'can_coa' => accounting_can('accounting.coa.view'),
            'can_journal' => accounting_can('accounting.journal.view'),
            'can_period' => accounting_can('accounting.period.view'),
            'can_report' => accounting_can('accounting.report.view'),
            'can_cash' => accounting_can('accounting.cash.manage'),
            'can_bank' => accounting_can('accounting.bank.manage'),
            'can_master' => accounting_can('accounting.master.view'),
        );
        $this->load->view('template/header', $data);
        $this->load->view('accounting/dashboard', $data);
        $this->load->view('template/footer');
    }
}
