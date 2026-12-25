<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Journal_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('accounting');
    }

    protected function _apply_filters($filters)
    {
        $this->db->where('h.deleted_at IS NULL', NULL, FALSE);
        if (!empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $this->db->group_start();
            $this->db->like('h.nomor_jurnal', $q);
            $this->db->or_like('h.referensi', $q);
            $this->db->or_like('h.deskripsi', $q);
            $this->db->group_end();
        }
        if (!empty($filters['status']) && in_array($filters['status'], array('draft', 'submitted', 'approved', 'rejected'), TRUE)) {
            $this->db->where('h.status', $filters['status']);
        }
        if (!empty($filters['sumber'])) {
            $this->db->where('h.sumber', $filters['sumber']);
        }
        if (!empty($filters['mulai']) && accounting_valid_date($filters['mulai'])) {
            $this->db->where('h.tanggal >=', $filters['mulai']);
        }
        if (!empty($filters['sampai']) && accounting_valid_date($filters['sampai'])) {
            $this->db->where('h.tanggal <=', $filters['sampai']);
        }
        if (!empty($filters['periode_id'])) {
            $this->db->where('h.periode_id', (int) $filters['periode_id']);
        }
        if (!empty($filters['akun_id']) || !empty($filters['unit_id'])) {
            $sub = array('SELECT 1 FROM accounting_journal_details d WHERE d.journal_id = h.id');
            if (!empty($filters['akun_id'])) {
                $sub[] = 'd.akun_id = ' . (int) $filters['akun_id'];
            }
            if (!empty($filters['unit_id'])) {
                $sub[] = 'd.unit_id = ' . (int) $filters['unit_id'];
            }
            $this->db->where('EXISTS (' . implode(' AND ', $sub) . ')', NULL, FALSE);
        }
    }

    public function count_data($filters = array())
    {
        $this->db->from('accounting_journal_headers h');
        $this->_apply_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function list_data($filters = array(), $limit = 20, $offset = 0)
    {
        $this->db->select(
            'h.*, p.nama AS periode_nama, u.name AS dibuat_nama, a.name AS disetujui_nama, '
            . '(SELECT COALESCE(SUM(d.debit),0) FROM accounting_journal_details d WHERE d.journal_id = h.id) AS total_debit, '
            . '(SELECT COUNT(*) FROM accounting_journal_details d WHERE d.journal_id = h.id) AS jumlah_baris'
        );
        $this->db->from('accounting_journal_headers h');
        $this->db->join('accounting_periods p', 'p.id = h.periode_id', 'left');
        $this->db->join('users u', 'u.id = h.dibuat_oleh', 'left');
        $this->db->join('users a', 'a.id = h.disetujui_oleh', 'left');
        $this->_apply_filters($filters);
        $this->db->order_by('h.tanggal', 'DESC')->order_by('h.id', 'DESC');
        if ((int) $limit > 0) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    public function get($id)
    {
        return $this->db
            ->select('h.*, p.kode AS periode_kode, p.nama AS periode_nama, p.status AS periode_status, '
                . 'u.name AS dibuat_nama, a.name AS disetujui_nama, r.nomor_jurnal AS reversal_nomor')
            ->from('accounting_journal_headers h')
            ->join('accounting_periods p', 'p.id = h.periode_id', 'left')
            ->join('users u', 'u.id = h.dibuat_oleh', 'left')
            ->join('users a', 'a.id = h.disetujui_oleh', 'left')
            ->join('accounting_journal_headers r', 'r.reversal_of_id = h.id AND r.deleted_at IS NULL', 'left')
            ->where('h.id', (int) $id)
            ->where('h.deleted_at IS NULL', NULL, FALSE)
            ->get()->row();
    }

    public function get_details($id)
    {
        return $this->db
            ->select('d.*, c.kode AS akun_kode, c.nama AS akun_nama, c.tipe_akun, c.saldo_normal, '
                . 'u.nm_unit AS unit_nama, p.nama AS partner_nama, cc.nama AS cost_center_nama')
            ->from('accounting_journal_details d')
            ->join('accounting_coa c', 'c.id = d.akun_id', 'left')
            ->join('unit u', 'u.id_unit = d.unit_id', 'left')
            ->join('accounting_partners p', 'p.id = d.partner_id', 'left')
            ->join('accounting_cost_centers cc', 'cc.id = d.cost_center_id', 'left')
            ->where('d.journal_id', (int) $id)
            ->order_by('d.id', 'ASC')
            ->get()->result();
    }

    public function get_attachments($id)
    {
        return $this->db
            ->select('a.*, u.name AS uploaded_nama')
            ->from('accounting_journal_attachments a')
            ->join('users u', 'u.id = a.uploaded_by', 'left')
            ->where('a.journal_id', (int) $id)
            ->order_by('a.id', 'ASC')
            ->get()->result();
    }

    public function get_attachment($attachment_id)
    {
        return $this->db->where('id', (int) $attachment_id)->get('accounting_journal_attachments')->row();
    }

    public function add_attachment($data)
    {
        $this->db->insert('accounting_journal_attachments', $data);
        return (int) $this->db->insert_id();
    }

    public function get_logs($id)
    {
        return $this->db
            ->select('l.*, u.name AS user_nama')
            ->from('accounting_journal_logs l')
            ->join('users u', 'u.id = l.user_id', 'left')
            ->where('l.journal_id', (int) $id)
            ->order_by('l.id', 'ASC')
            ->get()->result();
    }

    public function sumber_options()
    {
        $rows = $this->db->select('sumber', FALSE)->distinct()->order_by('sumber', 'ASC')->get('accounting_journal_headers')->result();
        $out = array();
        foreach ($rows as $r) {
            if ($r->sumber !== NULL && $r->sumber !== '') {
                $out[] = $r->sumber;
            }
        }
        return $out;
    }

    public function count_by_status()
    {
        $rows = $this->db
            ->select('status, COUNT(*) AS jumlah')
            ->where('deleted_at IS NULL', NULL, FALSE)
            ->group_by('status')
            ->get('accounting_journal_headers')->result();
        $out = array('draft' => 0, 'submitted' => 0, 'approved' => 0, 'rejected' => 0);
        foreach ($rows as $r) {
            $out[$r->status] = (int) $r->jumlah;
        }
        return $out;
    }

    public function templates()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('nama', 'ASC')
            ->get('accounting_transaction_templates')->result();
    }

    public function template_lines($template_id)
    {
        return $this->db
            ->select('tl.*, c.kode, c.nama, c.tipe_akun')
            ->from('accounting_transaction_template_lines tl')
            ->join('accounting_coa c', 'c.id = tl.akun_id', 'left')
            ->where('tl.template_id', (int) $template_id)
            ->order_by('tl.id', 'ASC')
            ->get()->result();
    }
}
