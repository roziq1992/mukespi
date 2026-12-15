<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Pencatat akses halaman modul Elemen Penilaian (SIPARDI).
 *
 * Pemakaian dari controller:
 *   $this->load->library('ep_access_logger');
 *   $this->ep_access_logger->log_page(array(
 *       'id_ep' => 0,
 *       'kode_ep' => '',
 *       'nama_ep' => 'Daftar EP Pokja TKRS',
 *       'unit' => 'TKRS - Tata Kelola Rumah Sakit',
 *       'halaman' => 'Daftar EP Pokja',
 *   ));
 *
 * Kegagalan pencatatan tidak boleh menghentikan halaman EP.
 */
class Ep_access_logger
{
    protected $CI;
    protected $model;
    protected $role_cache = array();

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model('Log_akses_ep_model');
        $this->model = $this->CI->Log_akses_ep_model;
    }

    public function log_page($options = array())
    {
        try {
            if (strtolower((string) $this->CI->input->method()) !== 'get') {
                return FALSE;
            }
            if ($this->CI->input->is_ajax_request()) {
                return FALSE;
            }

            $has_user = $this->CI->session->userdata('id')
                || $this->CI->session->userdata('email')
                || $this->CI->session->userdata('is_pegawai');
            if (!$has_user) {
                return FALSE;
            }

            $options = is_array($options) ? $options : array();

            $id_user = (int) $this->CI->session->userdata('id');
            $role_id = (int) $this->CI->session->userdata('role_id');
            $username = (string) $this->CI->session->userdata('email');
            if ($username === '') {
                $username = (string) $this->CI->session->userdata('nik');
            }
            $nama_user = (string) $this->CI->session->userdata('name');

            $id_ep = isset($options['id_ep']) ? (int) $options['id_ep'] : 0;
            $kode_ep = isset($options['kode_ep']) ? (string) $options['kode_ep'] : '';
            $nama_ep = isset($options['nama_ep']) ? (string) $options['nama_ep'] : '';
            $unit = isset($options['unit']) ? (string) $options['unit'] : '';

            if ($id_ep > 0) {
                $meta = $this->model->get_ep_meta($id_ep);
                if ($meta) {
                    if ($kode_ep === '') {
                        $kode_ep = (string) $meta->no_ep;
                    }
                    if ($nama_ep === '') {
                        $nama_ep = (string) $meta->isi_ep;
                    }
                    if ($unit === '') {
                        $unit = trim((string) $meta->bab . ' - ' . (string) $meta->pokja_ket);
                    }
                }
            }

            $controller = (string) $this->CI->router->fetch_class();
            $method = (string) $this->CI->router->fetch_method();
            $route = (string) $this->CI->uri->uri_string();
            if ($route === '') {
                $route = $controller . '/' . $method;
            }

            $halaman = isset($options['halaman']) ? (string) $options['halaman'] : '';
            if ($nama_ep === '') {
                $nama_ep = $halaman;
            }

            $now = date('Y-m-d H:i:s');
            $data = array(
                'id_user' => $id_user,
                'username' => $this->clean($username, 150),
                'nama_user' => $this->clean($nama_user, 150),
                'role_id' => $role_id,
                'role' => $this->clean($this->role_name($role_id), 100),
                'unit' => $this->clean($unit, 150),
                'route' => $this->clean($route, 255),
                'controller' => $this->clean($controller, 100),
                'method' => $this->clean($method, 100),
                'id_ep' => $id_ep,
                'kode_ep' => $this->clean($kode_ep, 50),
                'nama_ep' => $this->clean($nama_ep, 500),
                'aksi' => $this->clean(isset($options['aksi']) ? $options['aksi'] : 'buka', 50),
                'halaman' => $this->clean($halaman, 150),
                'ip_address' => $this->clean($this->CI->input->ip_address(), 64),
                'user_agent' => $this->clean($this->CI->input->user_agent(), 500),
                'referrer' => $this->safe_referrer(),
                'accessed_at' => $now,
                'created_at' => $now,
            );

            return $this->model->insert_log($data);
        } catch (Throwable $e) {
            log_message('error', 'Log Akses EP gagal: ' . $e->getMessage());
            return FALSE;
        }
    }

    protected function role_name($role_id)
    {
        $role_id = (int) $role_id;
        if (array_key_exists($role_id, $this->role_cache)) {
            return $this->role_cache[$role_id];
        }

        $name = '';
        $roles = $this->model->get_roles();
        if (is_array($roles)) {
            foreach ($roles as $role) {
                if ((int) $role->id === $role_id) {
                    $name = (string) $role->name;
                    break;
                }
            }
        }

        $this->role_cache[$role_id] = $name;
        return $name;
    }

    protected function safe_referrer()
    {
        $referrer = (string) $this->CI->input->server('HTTP_REFERER');
        if ($referrer === '') {
            return '';
        }

        $parts = @parse_url($referrer);
        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            return '';
        }

        $scheme = strtolower((string) $parts['scheme']);
        if (!in_array($scheme, array('http', 'https'), TRUE)) {
            return '';
        }

        $safe = $scheme . '://' . $parts['host'];
        if (!empty($parts['port'])) {
            $safe .= ':' . (int) $parts['port'];
        }
        if (!empty($parts['path'])) {
            $safe .= $parts['path'];
        }

        return $this->clean($safe, 500);
    }

    protected function clean($value, $max)
    {
        $value = (string) $value;
        if (function_exists('mb_convert_encoding')) {
            $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }
        $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value);
        if ($value === NULL) {
            $value = '';
        }
        $value = trim(preg_replace('/\s+/u', ' ', $value));
        if ($value === NULL) {
            $value = '';
        }

        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, (int) $max, 'UTF-8');
        }
        return substr($value, 0, (int) $max);
    }
}

/* End of file Ep_access_logger.php */
