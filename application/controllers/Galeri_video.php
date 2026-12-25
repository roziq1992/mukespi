<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/**
 * Galeri Video dan Foto.
 *
 * Modul galeri berbasis tautan: hanya URL/link media yang disimpan, bukan
 * berkas media. Video didukung dari Google Drive, YouTube, dan tautan video
 * langsung (mp4/webm/ogg). Foto didukung dari Google Drive dan URL gambar
 * langsung (jpg/jpeg/png/gif/webp/bmp/avif). Halaman katalog dapat dibuka
 * semua pengguna yang sudah login; pengelolaan (tambah/ubah/hapus/nonaktif)
 * untuk admin (role_id 1) dan sekretaris (role_id 5).
 */
class Galeri_video extends CI_Controller
{
    /** Jumlah video per halaman pada katalog publik */
    protected $per_page = 100;

    /** Jumlah video per halaman pada daftar admin */
    protected $admin_per_page = 100;

    /** Jumlah riwayat per halaman */
    protected $history_per_page = 100;

    public function __construct()
    {
        parent::__construct();
        is_logged_in();

        // YouTube mewajibkan adanya Referer untuk pemutar embed. Kebijakan
        // no-referrer/same-origin memicu "Error 153: Video player configuration
        // error", jadi gunakan strict-origin-when-cross-origin (hanya origin
        // yang dikirim ke domain lain).
        $this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');

        $this->load->model('Galeri_video_model');
        $this->load->helper('galeri_video');
        $this->load->library('form_validation');
    }

    /* =====================================================================
     * KATALOG PUBLIK (semua pengguna yang sudah login)
     * ================================================================== */

    /**
     * Daftar video aktif (grid/card).
     */
    public function index()
    {
        $filters = $this->_filters();

        $config = array();
        $config['base_url'] = base_url('index.php/galeri_video');
        $config['first_url'] = $config['base_url'];

        $qs = $this->_query_string($filters);
        if ($qs !== '') {
            $config['base_url'] .= '?' . $qs;
            $config['first_url'] = $config['base_url'];
        }

        $config['per_page'] = $this->per_page;
        $config['page_query_string'] = TRUE;
        $config['use_page_numbers'] = TRUE;
        $config['total_rows'] = $this->Galeri_video_model->count_videos($filters, TRUE);

        $page = (int) $this->input->get('start');
        if ($page < 1) {
            $page = 1;
        }
        $start = ($page - 1) * $this->per_page;

        $videos = $this->Galeri_video_model->get_videos($filters, $this->per_page, $start, TRUE);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'videos'      => $videos,
            'filters'     => $filters,
            'pagination'  => $this->pagination->create_links(),
            'total_rows'  => $config['total_rows'],
            'page'        => $page,
            'per_page'    => $this->per_page,
            'start'       => $start,
            'is_admin'    => $this->_can_manage(),
            'categories'  => $this->Galeri_video_model->get_categories(TRUE),
            'history_available' => $this->Galeri_video_model->history_available(),
        );

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/index', $data);
        $this->load->view('template/footer');
    }

    /**
     * Detail video (hanya video aktif untuk pengguna non-admin).
     */
    public function detail($id)
    {
        $row = $this->Galeri_video_model->get_by_id((int) $id);

        if (!$row || (!$this->_can_manage() && (int) $row->status !== 1)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Media tidak ditemukan atau sudah tidak aktif.</div>');
            redirect(site_url('galeri_video'));
        }

        $viewer_key = $this->_viewer_key();

        if ($viewer_key !== '') {
            $this->Galeri_video_model->record_history($viewer_key, (int) $row->id, $this->_viewer_name());
        }

        $data = array(
            'video'    => $row,
            'parsed'   => galeri_video_parse($row->url_video, galeri_video_jenis($row)),
            'is_admin' => $this->_can_manage(),
            'viewer_history' => ($viewer_key !== '')
                ? $this->Galeri_video_model->get_history_item($viewer_key, (int) $row->id)
                : NULL,
            'related'  => $this->Galeri_video_model->get_related_videos((int) $row->id, $row->kategori, 8, TRUE),
            'viewers'  => $this->Galeri_video_model->get_viewers((int) $row->id, 6),
            'viewer_total' => $this->Galeri_video_model->count_viewers((int) $row->id),
            'history_available' => $this->Galeri_video_model->history_available(),
        );

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/detail', $data);
        $this->load->view('template/footer');
    }

    /* =====================================================================
     * RIWAYAT TONTONAN (semua pengguna yang sudah login)
     * ================================================================== */

    /**
     * Daftar video yang pernah ditonton pengguna saat ini.
     */
    public function riwayat()
    {
        $viewer_key = $this->_viewer_key();
        $available = $this->Galeri_video_model->history_available();

        $config = array();
        $config['base_url'] = base_url('index.php/galeri_video/riwayat');
        $config['first_url'] = $config['base_url'];
        $config['per_page'] = $this->history_per_page;
        $config['page_query_string'] = TRUE;
        $config['use_page_numbers'] = TRUE;
        $config['total_rows'] = $available
            ? $this->Galeri_video_model->count_history($viewer_key, !$this->_can_manage())
            : 0;

        $page = (int) $this->input->get('start');
        if ($page < 1) {
            $page = 1;
        }
        $start = ($page - 1) * $this->history_per_page;

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'items'             => $available
                ? $this->Galeri_video_model->get_history($viewer_key, $this->history_per_page, $start, !$this->_can_manage())
                : array(),
            'pagination'        => $this->pagination->create_links(),
            'total_rows'        => $config['total_rows'],
            'page'              => $page,
            'per_page'          => $this->history_per_page,
            'start'             => $start,
            'is_admin'          => $this->_can_manage(),
            'history_available' => $available,
        );

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/riwayat', $data);
        $this->load->view('template/footer');
    }

    /**
     * Hapus satu video dari riwayat tontonan (wajib POST + token CSRF).
     */
    public function riwayat_hapus($video_id)
    {
        if (strtoupper((string) $this->input->method()) !== 'POST') {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Permintaan hapus riwayat harus melalui tombol hapus.</div>');
            redirect(site_url('galeri_video/riwayat'));
        }

        $this->_csrf_guard('galeri_video/riwayat');

        $this->Galeri_video_model->delete_history_item($this->_viewer_key(), (int) $video_id);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Media dihapus dari riwayat galeri Anda.</div>');

        redirect(site_url('galeri_video/riwayat'));
    }

    /**
     * Hapus seluruh riwayat tontonan pengguna (wajib POST + token CSRF).
     */
    public function riwayat_bersihkan()
    {
        if (strtoupper((string) $this->input->method()) !== 'POST') {
            redirect(site_url('galeri_video/riwayat'));
        }

        $this->_csrf_guard('galeri_video/riwayat');

        $this->Galeri_video_model->clear_history($this->_viewer_key());
        $this->session->set_flashdata('message', '<div class="alert alert-success">Seluruh riwayat galeri Anda telah dihapus.</div>');

        redirect(site_url('galeri_video/riwayat'));
    }

    /**
     * Daftar lengkap penonton sebuah video (semua pengguna yang login).
     */
    public function penonton($id)
    {
        $row = $this->Galeri_video_model->get_by_id((int) $id);

        if (!$row || (!$this->_can_manage() && (int) $row->status !== 1)) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Media tidak ditemukan atau sudah tidak aktif.</div>');
            redirect(site_url('galeri_video'));
        }

        $per_page = 30;

        $config = array();
        $config['base_url'] = base_url('index.php/galeri_video/penonton/' . (int) $row->id);
        $config['first_url'] = $config['base_url'];
        $config['per_page'] = $per_page;
        $config['page_query_string'] = TRUE;
        $config['use_page_numbers'] = TRUE;
        $config['total_rows'] = $this->Galeri_video_model->count_viewers((int) $row->id);

        $page = (int) $this->input->get('start');
        if ($page < 1) {
            $page = 1;
        }
        $start = ($page - 1) * $per_page;

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'video'      => $row,
            'viewers'    => $this->Galeri_video_model->get_viewers((int) $row->id, $per_page, $start),
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'page'       => $page,
            'per_page'   => $per_page,
            'start'      => $start,
            'is_admin'   => $this->_can_manage(),
        );

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/penonton', $data);
        $this->load->view('template/footer');
    }

    /* =====================================================================
     * ADMIN - DAFTAR & CRUD
     * ================================================================== */

    /**
     * Daftar seluruh video untuk dikelola admin.
     */
    public function admin()
    {
        $this->_must_be_manager();

        $filters = $this->_filters();

        $config = array();
        $config['base_url'] = base_url('index.php/galeri_video/admin');
        $config['first_url'] = $config['base_url'];

        $qs = $this->_query_string($filters);
        if ($qs !== '') {
            $config['base_url'] .= '?' . $qs;
            $config['first_url'] = $config['base_url'];
        }

        $config['per_page'] = $this->admin_per_page;
        $config['page_query_string'] = TRUE;
        $config['use_page_numbers'] = TRUE;
        $config['total_rows'] = $this->Galeri_video_model->count_videos($filters, FALSE);

        $page = (int) $this->input->get('start');
        if ($page < 1) {
            $page = 1;
        }
        $start = ($page - 1) * $this->admin_per_page;

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $videos = $this->Galeri_video_model->get_videos($filters, $this->admin_per_page, $start, FALSE);

        $video_ids = array();
        foreach ($videos as $video_row) {
            $video_ids[] = (int) $video_row->id;
        }

        $data = array(
            'videos'         => $videos,
            'viewer_counts'  => $this->Galeri_video_model->get_viewer_counts($video_ids),
            'filters'        => $filters,
            'pagination'     => $this->pagination->create_links(),
            'total_rows'     => $config['total_rows'],
            'page'           => $page,
            'per_page'       => $this->admin_per_page,
            'start'          => $start,
            'is_admin'       => TRUE,
        );

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/admin', $data);
        $this->load->view('template/footer');
    }

    /**
     * Form tambah video.
     */
    public function tambah()
    {
        $this->_must_be_manager();

        $data = $this->_form_data(NULL);

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/form', $data);
        $this->load->view('template/footer');
    }

    /**
     * Simpan video baru.
     */
    public function simpan()
    {
        $this->_must_be_manager();
        $this->_csrf_guard();

        $this->_form_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = $this->_form_data(NULL);
            $this->load->view('template/header', $data);
            $this->load->view('galeri_video/form', $data);
            $this->load->view('template/footer');
            return;
        }

        $payload = $this->_payload();
        $payload['created_by'] = (int) $this->session->userdata('id');
        $payload['created_at'] = date('Y-m-d H:i:s');

        $this->Galeri_video_model->insert_video($payload);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Media berhasil ditambahkan.</div>');
        redirect(site_url('galeri_video/admin'));
    }

    /**
     * Form ubah video.
     */
    public function ubah($id)
    {
        $this->_must_be_manager();

        $row = $this->Galeri_video_model->get_by_id((int) $id);

        if (!$row) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Media tidak ditemukan.</div>');
            redirect(site_url('galeri_video/admin'));
        }

        $data = $this->_form_data($row);

        $this->load->view('template/header', $data);
        $this->load->view('galeri_video/form', $data);
        $this->load->view('template/footer');
    }

    /**
     * Simpan perubahan video.
     */
    public function update($id)
    {
        $this->_must_be_manager();
        $this->_csrf_guard();

        $row = $this->Galeri_video_model->get_by_id((int) $id);

        if (!$row) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Media tidak ditemukan.</div>');
            redirect(site_url('galeri_video/admin'));
        }

        $this->_form_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = $this->_form_data($row);
            $this->load->view('template/header', $data);
            $this->load->view('galeri_video/form', $data);
            $this->load->view('template/footer');
            return;
        }

        $payload = $this->_payload();
        $payload['updated_by'] = (int) $this->session->userdata('id');
        $payload['updated_at'] = date('Y-m-d H:i:s');

        $this->Galeri_video_model->update_video((int) $row->id, $payload);

        $this->session->set_flashdata('message', '<div class="alert alert-success">Media berhasil diperbarui.</div>');
        redirect(site_url('galeri_video/admin'));
    }

    /**
     * Hapus video (wajib POST + token CSRF).
     */
    public function hapus($id)
    {
        $this->_must_be_manager();

        if (strtoupper((string) $this->input->method()) !== 'POST') {
            $this->session->set_flashdata('message', '<div class="alert alert-warning">Permintaan hapus harus dikirim melalui tombol hapus.</div>');
            redirect(site_url('galeri_video/admin'));
        }

        $this->_csrf_guard();

        $row = $this->Galeri_video_model->get_by_id((int) $id);

        if ($row) {
            $this->Galeri_video_model->delete_video((int) $row->id);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Media berhasil dihapus.</div>');
        } else {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Media tidak ditemukan.</div>');
        }

        redirect(site_url('galeri_video/admin'));
    }

    /**
     * Aktif/nonaktifkan video (wajib POST + token CSRF).
     */
    public function toggle($id)
    {
        $this->_must_be_manager();

        if (strtoupper((string) $this->input->method()) !== 'POST') {
            redirect(site_url('galeri_video/admin'));
        }

        $this->_csrf_guard();

        $status = $this->Galeri_video_model->toggle_status((int) $id);

        if ($status === FALSE) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Media tidak ditemukan.</div>');
        } else {
            $label = $status === 1 ? 'diaktifkan' : 'dinonaktifkan';
            $this->session->set_flashdata('message', '<div class="alert alert-success">Media berhasil ' . $label . '.</div>');
        }

        redirect(site_url('galeri_video/admin'));
    }

    /**
     * Endpoint preview URL untuk form (JSON, hanya data URL yang sudah aman).
     */
    public function preview()
    {
        $url = trim((string) $this->input->get('url'));
        $thumbnail = trim((string) $this->input->get('thumbnail'));
        $jenis = strtolower(trim((string) $this->input->get('jenis')));

        if (!in_array($jenis, array('video', 'foto'), TRUE)) {
            $jenis = 'video';
        }

        $parsed = galeri_video_parse($url, $jenis);
        $thumb = galeri_video_safe_url($thumbnail);

        if ($thumb === '') {
            $thumb = $parsed['thumbnail_url'];
        }

        $payload = array(
            'jenis'         => $jenis,
            'is_photo'      => ($jenis === 'foto'),
            'sumber'        => $parsed['sumber'],
            'label'         => galeri_video_sumber_label($parsed['sumber'], $jenis),
            'embed_url'     => $parsed['embed_url'],
            'video_url'     => $parsed['video_url'],
            'video_mime'    => $parsed['video_mime'],
            'photo_url'     => $parsed['photo_url'],
            'thumbnail_url' => $thumb,
            'supported'     => $parsed['supported'],
        );

        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_header('X-Content-Type-Options: nosniff')
            ->set_output(json_encode($payload));
    }

    /* =====================================================================
     * BANTUAN
     * ================================================================== */

    /**
     * Pengelola galeri = admin (role_id 1) dan sekretaris (role_id 5).
     */
    protected function _can_manage()
    {
        return in_array((int) $this->session->userdata('role_id'), array(1, 5), TRUE);
    }

    /**
     * Halaman khusus pengelola galeri.
     */
    protected function _must_be_manager()
    {
        if (!$this->_can_manage()) {
            redirect('auth/blocked');
            exit;
        }
    }

    /**
     * Verifikasi token CSRF modul.
     */
    protected function _csrf_guard($redirect = 'galeri_video/admin')
    {
        if (!galeri_video_csrf_check()) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Token keamanan tidak valid atau kedaluwarsa. Silakan ulangi.</div>');
            redirect(site_url($redirect));
            exit;
        }
    }

    /**
     * Identitas penonton untuk riwayat.
     *
     * Login via akun users memakai id user; login via NIK tanpa akun users
     * memakai id_pegawai. Email/NIK menjadi cadangan.
     */
    protected function _viewer_key()
    {
        $user_id = (int) $this->session->userdata('id');

        if ($user_id > 0) {
            return 'u:' . $user_id;
        }

        $pegawai_id = (int) $this->session->userdata('id_pegawai');

        if ($pegawai_id > 0) {
            return 'p:' . $pegawai_id;
        }

        $email = strtolower(trim((string) $this->session->userdata('email')));

        if ($email !== '') {
            return 'e:' . $email;
        }

        $nik = trim((string) $this->session->userdata('nik'));

        if ($nik !== '') {
            return 'n:' . $nik;
        }

        return '';
    }

    /**
     * Nama penonton dari session (fallback email, lalu "Pengguna").
     */
    protected function _viewer_name()
    {
        $name = trim((string) $this->session->userdata('name'));

        if ($name !== '') {
            return $name;
        }

        $email = trim((string) $this->session->userdata('email'));

        if ($email !== '') {
            return $email;
        }

        return 'Pengguna';
    }

    /**
     * Ambil filter dari query string.
     */
    protected function _filters()
    {
        $jenis = strtolower(trim((string) $this->input->get('jenis', TRUE)));

        if (!in_array($jenis, array('video', 'foto'), TRUE)) {
            $jenis = '';
        }

        return array(
            'q'        => trim((string) $this->input->get('q', TRUE)),
            'kategori' => trim((string) $this->input->get('kategori', TRUE)),
            'jenis'    => $jenis,
        );
    }

    /**
     * Susun query string filter untuk link pagination.
     */
    protected function _query_string($filters)
    {
        $params = array();

        if ($filters['q'] !== '') {
            $params['q'] = $filters['q'];
        }

        if (!empty($filters['kategori'])) {
            $params['kategori'] = $filters['kategori'];
        }

        if (!empty($filters['jenis'])) {
            $params['jenis'] = $filters['jenis'];
        }

        return http_build_query($params);
    }

    /**
     * Data umum untuk view form.
     */
    protected function _form_data($row)
    {
        $requested = strtolower(trim((string) $this->input->get('jenis')));
        $default_jenis = $row ? galeri_video_jenis($row) : $requested;

        if (!in_array($default_jenis, array('video', 'foto'), TRUE)) {
            $default_jenis = 'video';
        }

        return array(
            'video'         => $row,
            'action'        => $row ? site_url('galeri_video/update/' . (int) $row->id) : site_url('galeri_video/simpan'),
            'cancel_url'    => site_url('galeri_video/admin'),
            'is_admin'      => TRUE,
            'default_jenis' => $default_jenis,
        );
    }

    /**
     * Aturan validasi form.
     */
    protected function _form_rules()
    {
        $this->form_validation->set_rules('judul', 'Judul', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('jenis', 'Jenis Media', 'required|trim|in_list[video,foto]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim');
        $this->form_validation->set_rules('url_video', 'URL Media', 'required|trim|max_length[1000]|callback_valid_media_url');
        $this->form_validation->set_rules('kategori', 'Kategori', 'trim|max_length[100]');
        $this->form_validation->set_rules('thumbnail_url', 'URL Thumbnail', 'trim|max_length[1000]|callback_valid_optional_url');
        $this->form_validation->set_rules('urutan', 'Urutan', 'trim|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('status', 'Status', 'trim|in_list[0,1]');

        $this->form_validation->set_message('required', '%s wajib diisi.');
        $this->form_validation->set_message('max_length', '%s maksimal %s karakter.');
        $this->form_validation->set_message('integer', '%s harus berupa angka.');
        $this->form_validation->set_message('greater_than_equal_to', '%s tidak boleh kurang dari %s.');
        $this->form_validation->set_message('in_list', '%s tidak valid.');
    }

    /**
     * Callback: URL media wajib http/https yang valid dan sesuai jenisnya.
     */
    public function valid_media_url($str)
    {
        if (galeri_video_safe_url($str) === '') {
            $this->form_validation->set_message('valid_media_url', '%s harus berupa URL http/https yang valid (bukan javascript:, data:, dsb.).');

            return FALSE;
        }

        $jenis = strtolower(trim((string) $this->input->post('jenis')));

        if ($jenis === 'foto' && galeri_video_youtube_id($str) !== '') {
            $this->form_validation->set_message('valid_media_url', '%s foto tidak boleh berupa tautan YouTube. Gunakan Google Drive atau URL gambar langsung.');

            return FALSE;
        }

        if ($jenis !== 'foto' && galeri_video_direct_image_type($str) !== '') {
            $this->form_validation->set_message('valid_media_url', '%s video tidak boleh berupa URL gambar. Pilih jenis Foto untuk tautan gambar.');

            return FALSE;
        }

        return TRUE;
    }

    /**
     * Callback: URL opsional; bila diisi harus http/https yang valid.
     */
    public function valid_optional_url($str)
    {
        $str = trim((string) $str);

        if ($str === '') {
            return TRUE;
        }

        if (galeri_video_safe_url($str) === '') {
            $this->form_validation->set_message('valid_optional_url', '%s harus berupa URL http/https yang valid atau dikosongkan.');

            return FALSE;
        }

        return TRUE;
    }

    /**
     * Susun data siap simpan. Sumber dideteksi otomatis dari URL.
     */
    protected function _payload()
    {
        $jenis = strtolower(trim((string) $this->input->post('jenis')));

        if (!in_array($jenis, array('video', 'foto'), TRUE)) {
            $jenis = 'video';
        }

        $url = trim((string) $this->input->post('url_video'));
        $parsed = galeri_video_parse($url, $jenis);
        $sumber = $parsed['sumber'];
        $allowed = $jenis === 'foto'
            ? array('google_drive', 'direct', 'link')
            : array('youtube', 'google_drive', 'direct', 'link');

        if (!in_array($sumber, $allowed, TRUE)) {
            $sumber = 'link';
        }

        $thumbnail = trim((string) $this->input->post('thumbnail_url'));
        $kategori = trim((string) $this->input->post('kategori'));

        return array(
            'judul'         => trim((string) $this->input->post('judul')),
            'jenis'         => $jenis,
            'deskripsi'     => trim((string) $this->input->post('deskripsi')),
            'url_video'     => $url,
            'sumber'        => $sumber,
            'kategori'      => $kategori !== '' ? $kategori : NULL,
            'thumbnail_url' => $thumbnail !== '' ? $thumbnail : NULL,
            'urutan'        => (int) $this->input->post('urutan'),
            'status'        => ((int) $this->input->post('status') === 1) ? 1 : 0,
        );
    }
}
