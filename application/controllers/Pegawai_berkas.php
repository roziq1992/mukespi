<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai_berkas extends CI_Controller
{
    private $max_file_size = 5242880;

    public function __construct()
    {
        parent::__construct();
        is_logged_in();

        $this->load->model('Pegawai_berkas_model');
        $this->load->model('Pegawai_jenis_berkas_model');
        $this->load->model('Pegawai_model');
    }

    private function _is_admin()
    {
        return in_array((int) $this->session->userdata('role_id'), array(1, 6), TRUE);
    }

    private function _can_access($id_pegawai)
    {
        $id_pegawai = (int) $id_pegawai;
        if ($id_pegawai <= 0) {
            return FALSE;
        }
        if ($this->_is_admin()) {
            return TRUE;
        }
        $pid = (int) current_pegawai_id();
        return ($pid > 0 && $pid === $id_pegawai);
    }

    private function _respond($data, $status = 200)
    {
        $this->output
            ->set_status_header((int) $status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function _respond_error($message, $status = 400)
    {
        $this->_respond(array(
            'status' => 'error',
            'message' => $message,
        ), $status);
    }

    private function _respond_panel($id_pegawai, $message, $status = 200)
    {
        $html = $this->_panel_html((int) $id_pegawai, $message, 'success');
        if ($html === FALSE) {
            $this->_respond_error('Data pegawai tidak ditemukan.', 404);
            return;
        }

        $this->_respond(array(
            'status' => 'success',
            'message' => $message,
            'html' => $html,
        ), $status);
    }

    private function _panel_html($id_pegawai, $message = '', $message_type = 'success')
    {
        $pegawai = $this->Pegawai_model->get_by_id((int) $id_pegawai);
        if (!$pegawai) {
            return FALSE;
        }

        $data = array(
            'pegawai' => $pegawai,
            'berkas_panel' => $this->Pegawai_berkas_model->get_panel_data((int) $id_pegawai),
            'berkas_can_manage' => TRUE,
            'berkas_flash' => (string) $message,
            'berkas_flash_type' => $message_type === 'error' ? 'error' : 'success',
        );

        return $this->load->view('pegawai/berkas_section', $data, TRUE);
    }

    private function _current_user_name()
    {
        $name = $this->session->userdata('name');
        if (!$name) {
            $name = $this->session->userdata('nama');
        }
        if (!$name) {
            $name = $this->session->userdata('email');
        }
        $name = trim((string) $name);
        return $name !== '' ? $name : NULL;
    }

    private function _upload_dir()
    {
        return FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'pegawai_berkas' . DIRECTORY_SEPARATOR;
    }

    private function _ensure_upload_dir()
    {
        $dir = $this->_upload_dir();
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, TRUE);
        }
        if (!is_dir($dir)) {
            return FALSE;
        }

        $htaccess = $dir . '.htaccess';
        if (!file_exists($htaccess)) {
            @file_put_contents(
                $htaccess,
                "<IfModule mod_authz_core.c>\n    Require all denied\n</IfModule>\n"
                    . "<IfModule !mod_authz_core.c>\n    Order allow,deny\n    Deny from all\n</IfModule>\n"
            );
        }

        return TRUE;
    }

    private function _resolve_upload_path($relative_path)
    {
        if (!$relative_path || !is_string($relative_path)) {
            return FALSE;
        }

        $base = realpath(FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'pegawai_berkas');
        if (!$base) {
            return FALSE;
        }

        $full = realpath(FCPATH . ltrim(str_replace('\\', '/', $relative_path), '/'));
        if (!$full) {
            return FALSE;
        }

        $base_prefix = rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (strpos($full, $base_prefix) !== 0) {
            return FALSE;
        }

        return $full;
    }

    private function _delete_old_file($relative_path)
    {
        $full = $this->_resolve_upload_path($relative_path);
        if ($full && is_file($full)) {
            if (!@unlink($full)) {
                log_message('error', 'Gagal menghapus berkas pegawai lama: ' . $relative_path);
            }
        }
    }

    private function _sanitize_original_name($name)
    {
        $name = basename(str_replace('\\', '/', (string) $name));
        $name = preg_replace('/[\x00-\x1F\x7F"]/u', '', $name);
        $name = trim($name);
        if ($name === '') {
            $name = 'berkas.pdf';
        }
        if (function_exists('mb_substr')) {
            $name = mb_substr($name, 0, 200);
        } else {
            $name = substr($name, 0, 200);
        }
        return $name;
    }

    private function _detect_mime($tmp_path)
    {
        if (!function_exists('finfo_open') || !is_file($tmp_path)) {
            return FALSE;
        }
        $finfo = @finfo_open(FILEINFO_MIME_TYPE);
        if (!$finfo) {
            return FALSE;
        }
        $mime = @finfo_file($finfo, $tmp_path);
        @finfo_close($finfo);
        return $mime ? strtolower(trim((string) $mime)) : FALSE;
    }

    private function _validate_drive_url($url)
    {
        $url = trim((string) $url);
        if ($url === '' || strlen($url) > 2048) {
            return FALSE;
        }
        if (preg_match('/[\x00-\x20\x7F]/', $url)) {
            return FALSE;
        }

        $parts = @parse_url($url);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return FALSE;
        }
        if (strtolower($parts['scheme']) !== 'https') {
            return FALSE;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return FALSE;
        }
        if (isset($parts['port']) && (int) $parts['port'] !== 443) {
            return FALSE;
        }

        $host = strtolower($parts['host']);
        $path = isset($parts['path']) ? $parts['path'] : '';
        $query = isset($parts['query']) ? $parts['query'] : '';
        $file_id = '';

        if ($host === 'drive.google.com') {
            if (preg_match('#^/file/d/([A-Za-z0-9_-]+)(?:/.*)?$#', $path, $m)) {
                $file_id = $m[1];
            } elseif (preg_match('#^/open/?$#', $path)) {
                parse_str($query, $q);
                if (!empty($q['id']) && is_string($q['id']) && preg_match('/^[A-Za-z0-9_-]+$/', $q['id'])) {
                    $file_id = $q['id'];
                }
            } elseif (preg_match('#^/uc/?$#', $path)) {
                parse_str($query, $q);
                if (!empty($q['id']) && is_string($q['id']) && preg_match('/^[A-Za-z0-9_-]+$/', $q['id'])) {
                    $file_id = $q['id'];
                }
            }
        } elseif ($host === 'docs.google.com') {
            if (preg_match('#^/document/d/([A-Za-z0-9_-]+)(?:/.*)?$#', $path, $m)) {
                $file_id = $m[1];
            } elseif (preg_match('#^/document/u/\d+/d/([A-Za-z0-9_-]+)(?:/.*)?$#', $path, $m)) {
                $file_id = $m[1];
            }
        }

        return $file_id !== '' ? $url : FALSE;
    }

    private function _stream_file($full_path, $filename, $disposition = 'inline')
    {
        $filename = str_replace(array("\r", "\n", '"', '\\'), '', basename((string) $filename));
        if ($filename === '') {
            $filename = 'berkas.pdf';
        }
        $fallback = preg_replace('/[^\x20-\x7E]/', '_', $filename);
        if ($fallback === '') {
            $fallback = 'berkas.pdf';
        }

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        header('Content-Type: application/pdf');
        header('X-Content-Type-Options: nosniff');
        header('Content-Length: ' . filesize($full_path));
        header(
            'Content-Disposition: ' . ($disposition === 'attachment' ? 'attachment' : 'inline')
                . '; filename="' . $fallback . '"; filename*=UTF-8\'\'' . rawurlencode($filename)
        );
        header('Cache-Control: private, max-age=0, no-store');
        @readfile($full_path);
        exit;
    }

    public function upload()
    {
        if (strtolower($this->input->method(TRUE)) !== 'post') {
            $this->_respond_error('Metode tidak diizinkan.', 405);
            return;
        }

        $id_pegawai = (int) $this->input->post('id_pegawai');
        $id_jenis = (int) $this->input->post('id_jenis_berkas');

        if (!$this->_can_access($id_pegawai)) {
            $this->_respond_error('Anda tidak berhak mengelola berkas pegawai ini.', 403);
            return;
        }
        if (!$this->Pegawai_model->get_by_id($id_pegawai)) {
            $this->_respond_error('Data pegawai tidak ditemukan.', 404);
            return;
        }

        $jenis = $this->Pegawai_jenis_berkas_model->get_by_id($id_jenis);
        if (!$jenis) {
            $this->_respond_error('Jenis berkas tidak ditemukan.', 404);
            return;
        }
        if ((int) $jenis->is_active !== 1) {
            $this->_respond_error('Jenis berkas sedang nonaktif sehingga tidak dapat diunggah.', 422);
            return;
        }

        if (empty($_FILES) || !isset($_FILES['file_berkas']) || !is_array($_FILES['file_berkas'])) {
            $this->_respond_error('Pilih file PDF yang akan diunggah.', 422);
            return;
        }

        $file = $_FILES['file_berkas'];
        if (!isset($file['error']) || is_array($file['error']) || !isset($file['name']) || is_array($file['name'])) {
            $this->_respond_error('Format unggahan tidak valid.', 422);
            return;
        }

        switch ((int) $file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                $this->_respond_error('Ukuran file melebihi batas maksimal 5 MB.', 422);
                return;
            case UPLOAD_ERR_NO_FILE:
                $this->_respond_error('Pilih file PDF yang akan diunggah.', 422);
                return;
            default:
                $this->_respond_error('Gagal mengunggah file. Silakan coba lagi.', 422);
                return;
        }

        $tmp_path = isset($file['tmp_name']) ? $file['tmp_name'] : '';
        if (!$tmp_path || !is_uploaded_file($tmp_path)) {
            $this->_respond_error('File unggahan tidak valid.', 422);
            return;
        }

        $size = isset($file['size']) ? (int) $file['size'] : 0;
        if ($size <= 0) {
            $this->_respond_error('File kosong atau tidak valid.', 422);
            return;
        }
        if ($size > $this->max_file_size) {
            $this->_respond_error('Ukuran file melebihi batas maksimal 5 MB.', 422);
            return;
        }

        $original_name = $this->_sanitize_original_name($file['name']);
        $extension = strtolower((string) pathinfo($original_name, PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            $this->_respond_error('Ekstensi file harus .pdf.', 422);
            return;
        }

        $mime = $this->_detect_mime($tmp_path);
        if ($mime !== 'application/pdf') {
            $this->_respond_error('MIME file tidak valid. Hanya file PDF asli yang diperbolehkan.', 422);
            return;
        }

        $fh = @fopen($tmp_path, 'rb');
        $signature = $fh ? @fread($fh, 8) : FALSE;
        if ($fh) {
            @fclose($fh);
        }
        if ($signature === FALSE || strncmp($signature, '%PDF-', 5) !== 0) {
            $this->_respond_error('Isi file bukan PDF yang valid.', 422);
            return;
        }

        if (!$this->_ensure_upload_dir()) {
            log_message('error', 'Direktori upload berkas pegawai tidak dapat dibuat.');
            $this->_respond_error('Folder penyimpanan berkas tidak tersedia.', 500);
            return;
        }

        try {
            $new_name = bin2hex(random_bytes(16)) . '.pdf';
        } catch (Exception $e) {
            log_message('error', 'Gagal membuat nama file acak berkas pegawai: ' . $e->getMessage());
            $this->_respond_error('Gagal memproses file unggahan.', 500);
            return;
        }

        $destination = $this->_upload_dir() . $new_name;
        if (!@move_uploaded_file($tmp_path, $destination)) {
            $this->_respond_error('Gagal menyimpan file unggahan.', 500);
            return;
        }
        @chmod($destination, 0644);

        $relative_path = 'uploads/pegawai_berkas/' . $new_name;
        $now = date('Y-m-d H:i:s');
        $data = array(
            'sumber' => 'upload',
            'nama_file' => $original_name,
            'path_file' => $relative_path,
            'url_drive' => NULL,
            'mime_type' => 'application/pdf',
            'ukuran_file' => $size,
            'diupload_oleh' => (int) $this->session->userdata('id') ?: NULL,
            'diupload_nama' => $this->_current_user_name(),
            'updated_at' => $now,
        );

        try {
            $result = $this->Pegawai_berkas_model->save_for_pair($id_pegawai, $id_jenis, $data);
        } catch (Exception $e) {
            $result = FALSE;
            log_message('error', 'Error simpan berkas pegawai: ' . $e->getMessage());
        }

        if (!$result) {
            @unlink($destination);
            log_message('error', 'Gagal menyimpan metadata berkas pegawai ke database.');
            $this->_respond_error('Gagal menyimpan data berkas. Silakan coba lagi.', 500);
            return;
        }

        if (!empty($result['existing']) && $result['existing']->sumber === 'upload') {
            if ($result['existing']->path_file !== $relative_path) {
                $this->_delete_old_file($result['existing']->path_file);
            }
        }

        $message = !empty($result['existing'])
            ? 'Berkas PDF berhasil diperbarui.'
            : 'Berkas PDF berhasil diunggah.';
        $this->_respond_panel($id_pegawai, $message);
    }

    public function link()
    {
        if (strtolower($this->input->method(TRUE)) !== 'post') {
            $this->_respond_error('Metode tidak diizinkan.', 405);
            return;
        }

        $id_pegawai = (int) $this->input->post('id_pegawai');
        $id_jenis = (int) $this->input->post('id_jenis_berkas');

        if (!$this->_can_access($id_pegawai)) {
            $this->_respond_error('Anda tidak berhak mengelola berkas pegawai ini.', 403);
            return;
        }
        if (!$this->Pegawai_model->get_by_id($id_pegawai)) {
            $this->_respond_error('Data pegawai tidak ditemukan.', 404);
            return;
        }

        $jenis = $this->Pegawai_jenis_berkas_model->get_by_id($id_jenis);
        if (!$jenis) {
            $this->_respond_error('Jenis berkas tidak ditemukan.', 404);
            return;
        }
        if ((int) $jenis->is_active !== 1) {
            $this->_respond_error('Jenis berkas sedang nonaktif sehingga tidak dapat diubah.', 422);
            return;
        }

        $raw_url = $this->input->post('url_drive', FALSE);
        $url = $this->_validate_drive_url($raw_url);
        if ($url === FALSE) {
            $this->_respond_error(
                'Tautan Google Drive tidak valid. Gunakan format https://drive.google.com/file/d/.../view, '
                    . 'https://drive.google.com/open?id=..., atau https://docs.google.com/document/d/.../edit.',
                422
            );
            return;
        }

        $now = date('Y-m-d H:i:s');
        $data = array(
            'sumber' => 'google_drive',
            'nama_file' => NULL,
            'path_file' => NULL,
            'url_drive' => $url,
            'mime_type' => NULL,
            'ukuran_file' => NULL,
            'diupload_oleh' => (int) $this->session->userdata('id') ?: NULL,
            'diupload_nama' => $this->_current_user_name(),
            'updated_at' => $now,
        );

        try {
            $result = $this->Pegawai_berkas_model->save_for_pair($id_pegawai, $id_jenis, $data);
        } catch (Exception $e) {
            $result = FALSE;
            log_message('error', 'Error simpan tautan berkas pegawai: ' . $e->getMessage());
        }

        if (!$result) {
            log_message('error', 'Gagal menyimpan metadata tautan berkas pegawai ke database.');
            $this->_respond_error('Gagal menyimpan tautan berkas. Silakan coba lagi.', 500);
            return;
        }

        if (!empty($result['existing']) && $result['existing']->sumber === 'upload') {
            $this->_delete_old_file($result['existing']->path_file);
        }

        $message = !empty($result['existing'])
            ? 'Tautan Google Drive berhasil diperbarui.'
            : 'Tautan Google Drive berhasil disimpan.';
        $this->_respond_panel($id_pegawai, $message);
    }

    public function hapus()
    {
        if (strtolower($this->input->method(TRUE)) !== 'post') {
            $this->_respond_error('Metode tidak diizinkan.', 405);
            return;
        }

        $id_berkas = (int) $this->input->post('id_berkas');
        $row = $this->Pegawai_berkas_model->get_by_id($id_berkas);
        if (!$row) {
            $this->_respond_error('Berkas tidak ditemukan.', 404);
            return;
        }

        $id_pegawai = (int) $row->id_pegawai;
        if (!$this->_can_access($id_pegawai)) {
            $this->_respond_error('Anda tidak berhak menghapus berkas pegawai ini.', 403);
            return;
        }

        try {
            $deleted = $this->Pegawai_berkas_model->delete_by_id($id_berkas);
        } catch (Exception $e) {
            $deleted = FALSE;
            log_message('error', 'Error hapus berkas pegawai: ' . $e->getMessage());
        }

        if (!$deleted) {
            $this->_respond_error('Gagal menghapus berkas. Silakan coba lagi.', 500);
            return;
        }

        if ($row->sumber === 'upload') {
            $this->_delete_old_file($row->path_file);
        }

        $this->_respond_panel($id_pegawai, 'Berkas berhasil dihapus.');
    }

    public function lihat($id_berkas)
    {
        $this->_serve($id_berkas, 'inline');
    }

    public function unduh($id_berkas)
    {
        $this->_serve($id_berkas, 'attachment');
    }

    private function _serve($id_berkas, $disposition)
    {
        $row = $this->Pegawai_berkas_model->get_by_id((int) $id_berkas);
        if (!$row) {
            show_error('Berkas tidak ditemukan.', 404);
            return;
        }

        if (!$this->_can_access((int) $row->id_pegawai)) {
            show_error('Anda tidak berhak mengakses berkas pegawai ini.', 403);
            return;
        }

        if ($row->sumber !== 'upload') {
            show_error('Berkas ini berupa tautan Google Drive. Buka melalui tautan yang tersedia.', 400);
            return;
        }

        $full_path = $this->_resolve_upload_path($row->path_file);
        if (!$full_path || !is_file($full_path)) {
            show_error('File berkas tidak ditemukan di server.', 404);
            return;
        }

        $this->_stream_file($full_path, $row->nama_file ?: 'berkas.pdf', $disposition);
    }
}
