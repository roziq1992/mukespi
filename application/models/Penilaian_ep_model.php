<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Penilaian_ep_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    // ================= PERIODE =================

    public function get_active_periode()
    {
        return $this->db->where('status', 'aktif')->get('periode_akreditasi')->row();
    }

    // ================= POKJA =================

    public function get_pokja_by_bab($bab)
    {
        return $this->db->where('bab', $bab)->where('active', 'Y')->get('pokja')->row();
    }

    public function get_master_edit_window($id_pokja)
    {
        return $this->db->where('id_pokja', (int)$id_pokja)
                        ->get('penilaian_ep_master_edit_window')
                        ->row();
    }

    public function save_master_edit_window($id_pokja, $mulai, $selesai, $updated_by)
    {
        $id_pokja = (int)$id_pokja;
        $existing = $this->get_master_edit_window($id_pokja);
        $data = array(
            'starts_at' => $mulai,
            'ends_at' => $selesai,
            'updated_by' => (int)$updated_by,
            'updated_at' => date('Y-m-d H:i:s'),
        );

        if ($existing) {
            return $this->db->where('id_pokja', $id_pokja)
                            ->update('penilaian_ep_master_edit_window', $data);
        }

        $data['id_pokja'] = $id_pokja;
        return $this->db->insert('penilaian_ep_master_edit_window', $data);
    }

    // Daftar pokja + progres skor untuk periode berjalan, KHUSUS 1 jenis penilaian
    // ($jenis_penilaian = 'internal' atau 'surveior' -- ditentukan controller berdasar role user)
    public function get_pokja_progress($id_periode, $jenis_penilaian = 'internal')
    {
        $this->db->select("
                pokja.id AS id_pokja,
                pokja.bab,
                pokja.ket,
                COUNT(DISTINCT ep.id_ep) AS total_ep,
                COUNT(DISTINCT pn.id_ep) AS ep_dinilai,
                COALESCE(SUM(pn.skor), 0) AS total_skor,
                COALESCE(SUM(ep.skor_maks), 0) AS total_skor_maks,
                COUNT(DISTINCT CASE WHEN ub.id_upload IS NOT NULL THEN ep.id_ep END) AS ep_ada_bukti
            ", FALSE);
        $this->db->from('pokja');
        $this->db->join('standar', 'standar.bab = pokja.bab');
        $this->db->join('elemen_penilaian ep', "ep.id_standar = standar.id_standar AND ep.tdd = 'N' AND ep.active = 'Y' AND standar.active = 'Y'");
        $this->db->join('penilaian_ep pn', "pn.id_ep = ep.id_ep AND pn.id_periode = " . intval($id_periode) . " AND pn.jenis_penilaian = " . $this->db->escape($jenis_penilaian), 'left');
        $this->db->join('upload_bukti_ep ub', 'ub.id_penilaian = pn.id_penilaian', 'left');
        $this->db->where('pokja.active', 'Y');
        $this->db->group_by('pokja.id, pokja.bab, pokja.ket');
        $this->db->order_by('pokja.id', 'ASC');
        return $this->db->get()->result();
    }

    // Statistik per pokja untuk grafik batang di halaman daftar pokja.
    // ep_dinilai    = EP yang sudah punya skor pada track yang dipilih
    // ep_ada_bukti  = EP yang punya minimal 1 file bukti pada track yang dipilih
    // Keduanya memakai total_ep di pokja yang sama sebagai pembagi persentase.
    public function get_pokja_statistik_grafik($id_periode, $jenis_penilaian = 'internal')
    {
        $this->db->select("
                pokja.id AS id_pokja,
                pokja.bab,
                pokja.ket,
                COUNT(DISTINCT ep.id_ep) AS total_ep,
                COUNT(DISTINCT CASE WHEN pn.skor IS NOT NULL THEN ep.id_ep END) AS ep_dinilai,
                COUNT(DISTINCT CASE WHEN ub.id_upload IS NOT NULL THEN ep.id_ep END) AS ep_ada_bukti
            ", FALSE);
        $this->db->from('pokja');
        $this->db->join('standar', 'standar.bab = pokja.bab');
        $this->db->join('elemen_penilaian ep', "ep.id_standar = standar.id_standar AND ep.tdd = 'N' AND ep.active = 'Y' AND standar.active = 'Y'");
        $this->db->join(
            'penilaian_ep pn',
            "pn.id_ep = ep.id_ep AND pn.id_periode = " . intval($id_periode)
                . " AND pn.jenis_penilaian = " . $this->db->escape($jenis_penilaian),
            'left'
        );
        $this->db->join('upload_bukti_ep ub', 'ub.id_penilaian = pn.id_penilaian', 'left');
        $this->db->where('pokja.active', 'Y');
        $this->db->group_by('pokja.id, pokja.bab, pokja.ket');
        $this->db->order_by('pokja.id', 'ASC');
        return $this->db->get()->result();
    }

    // ================= EP =================

    public function get_standar_by_pokja($bab)
    {
        return $this->db->select('id_standar, no_standar, isi_standar')
                        ->where('bab', $bab)
                        ->where('active', 'Y')
                        ->order_by('no_standar + 0', 'ASC', FALSE)
                        ->order_by('id_standar', 'ASC')
                        ->get('standar')
                        ->result();
    }

    // Daftar EP 1 pokja, sudah sekalian bawa DUA track skor (internal & surveior)
    // supaya bisa ditampilkan berdampingan untuk dibandingkan.
    public function get_ep_by_pokja($bab, $id_periode)
    {
        $this->db->select("
                standar.id_standar, standar.no_standar, standar.isi_standar,
                ep.id_ep, ep.no_ep, ep.no_urut, ep.isi_ep, ep.kelengkapan_bukti, ep.skor_maks,

                pi.id_penilaian AS id_penilaian_internal,
                pi.skor AS skor_internal,
                pi.keterangan AS keterangan_internal,
                pi.dinilai_oleh AS dinilai_oleh_internal,
                (SELECT COUNT(*) FROM upload_bukti_ep ub WHERE ub.id_penilaian = pi.id_penilaian) AS jml_bukti_internal,

                ps.id_penilaian AS id_penilaian_surveior,
                ps.skor AS skor_surveior,
                ps.keterangan AS keterangan_surveior,
                ps.dinilai_oleh AS dinilai_oleh_surveior,
                (SELECT COUNT(*) FROM upload_bukti_ep ub2 WHERE ub2.id_penilaian = ps.id_penilaian) AS jml_bukti_surveior
            ", FALSE);
        $this->db->from('standar');
        $this->db->join('elemen_penilaian ep', "ep.id_standar = standar.id_standar AND ep.tdd = 'N' AND ep.active = 'Y' AND standar.active = 'Y'");
        $this->db->join('penilaian_ep pi', "pi.id_ep = ep.id_ep AND pi.id_periode = " . intval($id_periode) . " AND pi.jenis_penilaian = 'internal'", 'left');
        $this->db->join('penilaian_ep ps', "ps.id_ep = ep.id_ep AND ps.id_periode = " . intval($id_periode) . " AND ps.jenis_penilaian = 'surveior'", 'left');
        $this->db->where('standar.bab', $bab);
        // Urut dari no_urut (nomor tampilan), fallback ke no_ep.
        // COALESCE dipakai karena NULL akan terurut paling atas di MySQL.
        $this->db->order_by('COALESCE(ep.no_urut, ep.no_ep)', 'ASC', FALSE);
        $this->db->order_by('ep.no_ep', 'ASC');
        $this->db->order_by('ep.id_ep', 'ASC');
        return $this->db->get()->result();
    }

    // ================= PENILAIAN_EP =================

    public function get_ep_by_id($id_ep)
    {
        return $this->db->where('id_ep', $id_ep)->get('elemen_penilaian')->row();
    }

    public function get_penilaian($id_periode, $id_ep, $jenis_penilaian)
    {
        return $this->db->where('id_periode', $id_periode)
                         ->where('id_ep', $id_ep)
                         ->where('jenis_penilaian', $jenis_penilaian)
                         ->get('penilaian_ep')->row();
    }

    public function get_penilaian_by_id($id_penilaian)
    {
        return $this->db->where('id_penilaian', $id_penilaian)->get('penilaian_ep')->row();
    }

    // insert kalau belum ada baris untuk periode+ep+jenis ini, update kalau sudah ada
    public function upsert_skor($id_periode, $id_ep, $jenis_penilaian, $skor, $keterangan, $dinilai_oleh)
    {
        $existing = $this->get_penilaian($id_periode, $id_ep, $jenis_penilaian);

        if ($existing) {
            $this->db->where('id_penilaian', $existing->id_penilaian);
            $this->db->update('penilaian_ep', array(
                'skor'         => $skor,
                'keterangan'   => $keterangan,
                'dinilai_oleh' => $dinilai_oleh,
            ));
            return $existing->id_penilaian;
        }

        $this->db->insert('penilaian_ep', array(
            'id_periode'      => $id_periode,
            'id_ep'           => $id_ep,
            'jenis_penilaian' => $jenis_penilaian,
            'skor'            => $skor,
            'keterangan'      => $keterangan,
            'dinilai_oleh'    => $dinilai_oleh,
        ));
        return $this->db->insert_id();
    }

    // dipakai saat upload bukti duluan sebelum skor diisi
    public function get_or_create_penilaian($id_periode, $id_ep, $jenis_penilaian, $dinilai_oleh)
    {
        $existing = $this->get_penilaian($id_periode, $id_ep, $jenis_penilaian);
        if ($existing) return $existing->id_penilaian;

        $this->db->insert('penilaian_ep', array(
            'id_periode'      => $id_periode,
            'id_ep'           => $id_ep,
            'jenis_penilaian' => $jenis_penilaian,
            'skor'            => NULL,
            'dinilai_oleh'    => $dinilai_oleh,
        ));
        return $this->db->insert_id();
    }

    // ================= UPLOAD_BUKTI_EP =================

    public function get_bukti_by_penilaian($id_penilaian)
    {
        return $this->db
            ->select('ub.*, src.path_dokumen_asli, src.id_pokja AS source_id_pokja, src.id_standar AS source_id_standar, src.id_ep AS source_id_ep, src.uploaded_by_user_id, src.uploaded_by_email')
            ->from('upload_bukti_ep ub')
            ->join('upload_bukti_ep_source src', 'src.id_upload = ub.id_upload', 'left')
            ->where('ub.id_penilaian', (int) $id_penilaian)
            ->order_by('ub.uploaded_at', 'DESC')
            ->get()
            ->result();
    }

    public function get_ep_by_standar($id_standar)
    {
        return $this->db
            ->select('id_ep, id_standar, no_ep, no_urut, isi_ep, skor_maks')
            ->where('id_standar', (int) $id_standar)
            ->where('active', 'Y')
            ->where('tdd', 'N')
            ->order_by('COALESCE(no_urut, no_ep)', 'ASC', FALSE)
            ->order_by('no_ep', 'ASC')
            ->order_by('id_ep', 'ASC')
            ->get('elemen_penilaian')
            ->result();
    }

    public function get_bukti_by_source($id_penilaian, $source_module, $source_ref_type, $source_ref_id)
    {
        return $this->db
            ->where('id_penilaian', (int) $id_penilaian)
            ->where('source_module', $source_module)
            ->where('source_ref_type', $source_ref_type)
            ->where('source_ref_id', (int) $source_ref_id)
            ->get('upload_bukti_ep')
            ->row();
    }

    public function insert_bukti_source($data)
    {
        $this->db->insert('upload_bukti_ep_source', $data);
        return $this->db->insert_id();
    }

    public function get_source_by_upload($id_upload)
    {
        return $this->db
            ->where('id_upload', (int) $id_upload)
            ->get('upload_bukti_ep_source')
            ->row();
    }

    public function get_bukti_by_standar($id_standar, $id_periode)
    {
        return $this->db->select(
                'ub.id_upload, ub.nama_file, ub.path_file, ub.uploaded_at,
                 ub.uploaded_by, pn.jenis_penilaian,
                 ep.id_ep, ep.no_ep, ep.no_urut, s.no_standar, s.isi_standar',
                FALSE
            )
            ->from('upload_bukti_ep ub')
            ->join('penilaian_ep pn', 'pn.id_penilaian = ub.id_penilaian')
            ->join('elemen_penilaian ep', 'ep.id_ep = pn.id_ep')
            ->join('standar s', 's.id_standar = ep.id_standar')
            ->where('s.id_standar', (int) $id_standar)
            ->where('pn.id_periode', (int) $id_periode)
            ->where('ep.active', 'Y')
            ->where('ep.tdd', 'N')
            ->where('s.active', 'Y')
            ->order_by('COALESCE(ep.no_urut, ep.no_ep)', 'ASC', FALSE)
            ->order_by('ep.no_ep', 'ASC')
            ->order_by('pn.jenis_penilaian', 'ASC')
            ->order_by('ub.uploaded_at', 'ASC')
            ->get()
            ->result();
    }

    public function get_bukti_by_pokja($bab, $id_periode)
    {
        return $this->db->select(
                'ub.id_upload, ub.nama_file, ub.path_file, ub.uploaded_at,
                 ub.uploaded_by, pn.jenis_penilaian,
                 ep.id_ep, ep.no_ep, ep.no_urut, s.id_standar, s.no_standar, s.isi_standar, s.bab',
                FALSE
            )
            ->from('upload_bukti_ep ub')
            ->join('penilaian_ep pn', 'pn.id_penilaian = ub.id_penilaian')
            ->join('elemen_penilaian ep', 'ep.id_ep = pn.id_ep')
            ->join('standar s', 's.id_standar = ep.id_standar')
            ->where('s.bab', $bab)
            ->where('pn.id_periode', (int) $id_periode)
            ->where('ep.active', 'Y')
            ->where('ep.tdd', 'N')
            ->where('s.active', 'Y')
            ->order_by('COALESCE(s.no_standar + 0, 0)', 'ASC', FALSE)
            ->order_by('s.id_standar', 'ASC')
            ->order_by('COALESCE(ep.no_urut, ep.no_ep)', 'ASC', FALSE)
            ->order_by('ep.no_ep', 'ASC')
            ->order_by('ub.uploaded_at', 'ASC')
            ->get()
            ->result();
    }

    public function get_bukti_by_id($id_upload)
    {
        return $this->db->where('id_upload', $id_upload)->get('upload_bukti_ep')->row();
    }

    public function insert_bukti($data)
    {
        $this->db->insert('upload_bukti_ep', $data);
        return $this->db->insert_id();
    }

    public function delete_bukti($id_upload)
    {
        $this->db->where('id_upload', $id_upload);
        $this->db->delete('upload_bukti_ep');
    }

    // ================= SUMMARY PERBANDINGAN =================

    // Rekap per pokja: total EP, skor internal vs skor surveior, jumlah EP yang beda skor.
    // Dipakai di halaman /penilaian_ep/summary
    public function get_summary($id_periode)
    {
        $this->db->select("
                pokja.bab,
                pokja.ket,
                COUNT(DISTINCT ep.id_ep) AS total_ep,
                COALESCE(SUM(ep.skor_maks), 0) AS total_skor_maks,

                COUNT(DISTINCT pi.id_ep) AS ep_dinilai_internal,
                COALESCE(SUM(pi.skor), 0) AS total_skor_internal,

                COUNT(DISTINCT ps.id_ep) AS ep_dinilai_surveior,
                COALESCE(SUM(ps.skor), 0) AS total_skor_surveior,

                SUM(CASE WHEN pi.skor IS NOT NULL AND ps.skor IS NOT NULL AND pi.skor <> ps.skor THEN 1 ELSE 0 END) AS jml_selisih,
                SUM(CASE WHEN pi.skor IS NOT NULL AND ps.skor IS NOT NULL THEN 1 ELSE 0 END) AS jml_terverifikasi
            ", FALSE);
        $this->db->from('pokja');
        $this->db->join('standar', 'standar.bab = pokja.bab');
        $this->db->join('elemen_penilaian ep', "ep.id_standar = standar.id_standar AND ep.tdd = 'N' AND ep.active = 'Y' AND standar.active = 'Y'");
        $this->db->join('penilaian_ep pi', "pi.id_ep = ep.id_ep AND pi.id_periode = " . intval($id_periode) . " AND pi.jenis_penilaian = 'internal'", 'left');
        $this->db->join('penilaian_ep ps', "ps.id_ep = ep.id_ep AND ps.id_periode = " . intval($id_periode) . " AND ps.jenis_penilaian = 'surveior'", 'left');
        $this->db->where('pokja.active', 'Y');
        $this->db->group_by('pokja.bab, pokja.ket');
        $this->db->order_by('pokja.id', 'ASC');
        return $this->db->get()->result();
    }

    // ================= KONTEKS EP & CACHE DATA DUKUNG =================

    // Data EP + standar + pokja, dipakai untuk menyusun saran data dukung.
    public function get_ep_konteks($id_ep)
    {
        return $this->db
            ->select('ep.*, s.no_standar, s.isi_standar, s.maksud_tujuan, p.bab, p.ket AS pokja_ket')
            ->from('elemen_penilaian ep')
            ->join('standar s', 's.id_standar = ep.id_standar')
            ->join('pokja p', 'p.bab = s.bab')
            ->where('ep.id_ep', (int) $id_ep)
            ->limit(1)
            ->get()
            ->row();
    }

    public function get_data_dukung($id_ep)
    {
        return $this->db->where('id_ep', (int) $id_ep)->get('ep_data_dukung')->row();
    }

    public function save_data_dukung($id_ep, $data)
    {
        $existing = $this->get_data_dukung($id_ep);
        if ($existing) {
            $this->db->where('id_ep', (int) $id_ep)->update('ep_data_dukung', $data);
            return;
        }
        $data['id_ep']     = (int) $id_ep;
        $data['created_at'] = date('Y-m-d H:i:s');
        $this->db->insert('ep_data_dukung', $data);
    }
}

/* End of file Penilaian_ep_model.php */
/* Location: ./application/models/Penilaian_ep_model.php */