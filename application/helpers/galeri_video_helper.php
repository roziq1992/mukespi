<?php
/**
 * Helper Galeri Video.
 *
 * Berisi token CSRF lokal modul, parser URL video (Google Drive, YouTube,
 * video langsung), serta utilitas tampilan. Aplikasi ini belum mengaktifkan
 * csrf_protection global, sehingga modul memakai token lokal seperti E-Library.
 *
 * Tidak ada API key / credential yang disimpan di sini. Semua URL hanya
 * diambil ID-nya, lalu dibentuk menjadi URL embed yang aman.
 */
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Token CSRF modul (disimpan di session, satu token per sesi login).
 */
function galeri_video_csrf_token()
{
    $ci = get_instance();
    $token = $ci->session->userdata('galeri_video_csrf_token');

    if (empty($token)) {
        $token = bin2hex(random_bytes(32));
        $ci->session->set_userdata('galeri_video_csrf_token', $token);
    }

    return $token;
}

/**
 * Input hidden token CSRF untuk disisipkan di dalam <form>.
 */
function galeri_video_csrf_field()
{
    return '<input type="hidden" name="galeri_video_token" value="' . html_escape(galeri_video_csrf_token()) . '">';
}

/**
 * Verifikasi token CSRF yang dikirim dari form.
 */
function galeri_video_csrf_check()
{
    $ci = get_instance();
    $session_token = (string) $ci->session->userdata('galeri_video_csrf_token');
    $posted_token = (string) $ci->input->post('galeri_video_token');

    if ($session_token === '' || $posted_token === '') {
        return FALSE;
    }

    return hash_equals($session_token, $posted_token);
}

/**
 * Hanya izinkan URL http/https yang valid dan bebas karakter kontrol.
 */
function galeri_video_safe_url($url)
{
    $url = trim((string) $url);

    if ($url === '' || preg_match('/[\x00-\x1F\x7F]/', $url)) {
        return '';
    }

    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return '';
    }

    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

    if ($scheme !== 'http' && $scheme !== 'https') {
        return '';
    }

    return $url;
}

/**
 * Cek apakah host sama dengan domain atau subdomain-nya (batas label aman).
 */
function galeri_video_host_matches($host, $domain)
{
    $host = strtolower(trim((string) $host));
    $domain = strtolower(trim((string) $domain));

    if ($host === '' || $domain === '') {
        return FALSE;
    }

    return $host === $domain || substr($host, -strlen('.' . $domain)) === '.' . $domain;
}

/**
 * Ambil YouTube video ID dari berbagai bentuk URL.
 */
function galeri_video_youtube_id($url)
{
    $parts = parse_url($url);

    if (!$parts || empty($parts['host'])) {
        return '';
    }

    $host = strtolower($parts['host']);
    if (strpos($host, 'www.') === 0) {
        $host = substr($host, 4);
    }

    $path = isset($parts['path']) ? $parts['path'] : '';
    $id = '';

    if (galeri_video_host_matches($host, 'youtu.be')) {
        $segment = trim($path, '/');
        if ($segment !== '') {
            $id = explode('/', $segment)[0];
        }
    } elseif (galeri_video_host_matches($host, 'youtube.com') || galeri_video_host_matches($host, 'youtube-nocookie.com')) {
        if (preg_match('#^/(?:embed|v|shorts|live)/([A-Za-z0-9_-]+)#', $path, $m)) {
            $id = $m[1];
        } else {
            $query = array();
            if (!empty($parts['query'])) {
                parse_str($parts['query'], $query);
            }
            if (!empty($query['v'])) {
                $id = $query['v'];
            }
        }
    }

    $id = trim((string) $id);

    if ($id !== '' && preg_match('/^[A-Za-z0-9_-]{6,20}$/', $id)) {
        return $id;
    }

    return '';
}

/**
 * Ambil Google Drive file ID dari berbagai bentuk URL.
 */
function galeri_video_drive_id($url)
{
    $parts = parse_url($url);

    if (!$parts || empty($parts['host'])) {
        return '';
    }

    $host = strtolower($parts['host']);
    if (strpos($host, 'www.') === 0) {
        $host = substr($host, 4);
    }

    $is_drive = galeri_video_host_matches($host, 'drive.google.com')
        || galeri_video_host_matches($host, 'docs.google.com')
        || galeri_video_host_matches($host, 'drive.usercontent.google.com');

    if (!$is_drive) {
        return '';
    }

    $path = isset($parts['path']) ? $parts['path'] : '';
    $query = array();
    if (!empty($parts['query'])) {
        parse_str($parts['query'], $query);
    }

    $id = '';

    if (preg_match('#/(?:file/)?d/([A-Za-z0-9_-]+)#', $path, $m)) {
        $id = $m[1];
    } elseif (!empty($query['id'])) {
        $id = $query['id'];
    }

    $id = trim((string) $id);

    if ($id !== '' && preg_match('/^[A-Za-z0-9_-]{10,100}$/', $id)) {
        return $id;
    }

    return '';
}

/**
 * Deteksi tipe MIME video langsung berdasarkan ekstensi path URL.
 */
function galeri_video_direct_type($url)
{
    $path = (string) parse_url($url, PHP_URL_PATH);
    $ext = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));

    $map = array(
        'mp4'  => 'video/mp4',
        'm4v'  => 'video/mp4',
        'webm' => 'video/webm',
        'ogg'  => 'video/ogg',
        'ogv'  => 'video/ogg',
        'mov'  => 'video/quicktime',
    );

    return isset($map[$ext]) ? $map[$ext] : '';
}

/**
 * Deteksi URL gambar langsung berdasarkan ekstensi path URL.
 */
function galeri_video_direct_image_type($url)
{
    $path = (string) parse_url($url, PHP_URL_PATH);
    $ext = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));

    $map = array(
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png'  => 'image/png',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
        'bmp'  => 'image/bmp',
        'avif' => 'image/avif',
    );

    return isset($map[$ext]) ? $map[$ext] : '';
}

/**
 * Parse URL video/foto menjadi informasi sumber dan URL media yang aman.
 *
 * @return array sumber, embed_url, video_url, video_mime, photo_url, thumbnail_url, supported
 */
function galeri_video_parse($url, $jenis = 'video')
{
    $result = array(
        'sumber'        => 'invalid',
        'embed_url'     => '',
        'video_url'     => '',
        'video_mime'    => '',
        'photo_url'     => '',
        'thumbnail_url' => '',
        'supported'     => FALSE,
    );

    $safe = galeri_video_safe_url($url);

    if ($safe === '') {
        return $result;
    }

    $jenis = strtolower(trim((string) $jenis));

    if ($jenis === 'foto') {
        $drive_id = galeri_video_drive_id($safe);

        if ($drive_id !== '') {
            $result['sumber'] = 'google_drive';
            $result['photo_url'] = 'https://drive.google.com/thumbnail?id=' . rawurlencode($drive_id) . '&sz=w1600';
            $result['thumbnail_url'] = 'https://drive.google.com/thumbnail?id=' . rawurlencode($drive_id) . '&sz=w640';
            $result['supported'] = TRUE;

            return $result;
        }

        $image_mime = galeri_video_direct_image_type($safe);

        if ($image_mime !== '') {
            $result['sumber'] = 'direct';
            $result['photo_url'] = $safe;
            $result['thumbnail_url'] = $safe;
            $result['supported'] = TRUE;

            return $result;
        }

        $result['sumber'] = 'link';

        return $result;
    }

    $youtube_id = galeri_video_youtube_id($safe);

    if ($youtube_id !== '') {
        $result['sumber'] = 'youtube';
        $result['embed_url'] = 'https://www.youtube-nocookie.com/embed/' . rawurlencode($youtube_id);
        $result['thumbnail_url'] = 'https://img.youtube.com/vi/' . rawurlencode($youtube_id) . '/hqdefault.jpg';
        $result['supported'] = TRUE;

        return $result;
    }

    $drive_id = galeri_video_drive_id($safe);

    if ($drive_id !== '') {
        $result['sumber'] = 'google_drive';
        $result['embed_url'] = 'https://drive.google.com/file/d/' . rawurlencode($drive_id) . '/preview';
        $result['thumbnail_url'] = 'https://drive.google.com/thumbnail?id=' . rawurlencode($drive_id) . '&sz=w640';
        $result['supported'] = TRUE;

        return $result;
    }

    $mime = galeri_video_direct_type($safe);

    if ($mime !== '') {
        $result['sumber'] = 'direct';
        $result['video_url'] = $safe;
        $result['video_mime'] = $mime;
        $result['supported'] = TRUE;

        return $result;
    }

    $result['sumber'] = 'link';

    return $result;
}

/**
 * Label sumber untuk tampilan.
 */
function galeri_video_sumber_label($sumber, $jenis = 'video')
{
    $sumber = strtolower(trim((string) $sumber));
    $jenis = strtolower(trim((string) $jenis));

    if ($sumber === 'direct') {
        return $jenis === 'foto' ? 'Gambar Langsung' : 'Video Langsung';
    }

    if ($sumber === 'link') {
        return $jenis === 'foto' ? 'Tautan Foto' : 'Tautan Luar';
    }

    $map = array(
        'youtube'      => 'YouTube',
        'google_drive' => 'Google Drive',
        'invalid'      => 'Tidak Valid',
    );

    return isset($map[$sumber]) ? $map[$sumber] : 'Lainnya';
}

/**
 * Label status.
 */
function galeri_video_status_label($status)
{
    return ((int) $status === 1) ? 'Aktif' : 'Nonaktif';
}

/**
 * Ambil field dari object/array video.
 */
function galeri_video_field($video, $key, $default = '')
{
    if (is_object($video) && isset($video->$key)) {
        return $video->$key;
    }

    if (is_array($video) && isset($video[$key])) {
        return $video[$key];
    }

    return $default;
}

/**
 * Jenis media: video atau foto.
 */
function galeri_video_jenis($video)
{
    $jenis = strtolower(trim((string) galeri_video_field($video, 'jenis', 'video')));

    return $jenis === 'foto' ? 'foto' : 'video';
}

/**
 * Apakah media ini foto.
 */
function galeri_video_is_photo($video)
{
    return galeri_video_jenis($video) === 'foto';
}

/**
 * Label jenis media.
 */
function galeri_video_jenis_label($jenis)
{
    return strtolower(trim((string) $jenis)) === 'foto' ? 'Foto' : 'Video';
}

/**
 * Daftar URL thumbnail yang bisa dicoba, berurutan.
 *
 * Thumbnail Google Drive bisa 404 bila file belum dibagikan publik atau
 * thumbnail belum dibuat. Karena itu sediakan beberapa kandidat URL agar
 * gambar tetap tampil bila salah satu endpoint gagal.
 */
function galeri_video_thumbnail_sources($video)
{
    $sources = array();
    $jenis = galeri_video_jenis($video);
    $custom = galeri_video_safe_url(galeri_video_field($video, 'thumbnail_url'));

    if ($custom !== '') {
        $sources[] = $custom;
    }

    $parsed = galeri_video_parse(galeri_video_field($video, 'url_video'), $jenis);

    if ($parsed['sumber'] === 'google_drive') {
        $drive_id = galeri_video_drive_id(galeri_video_field($video, 'url_video'));

        if ($drive_id !== '') {
            $sources[] = 'https://drive.google.com/thumbnail?id=' . rawurlencode($drive_id) . '&sz=w640';
            $sources[] = 'https://lh3.googleusercontent.com/d/' . rawurlencode($drive_id) . '=w640';
            $sources[] = 'https://drive.google.com/thumbnail?authuser=0&sz=w640&id=' . rawurlencode($drive_id);
        }
    } elseif (!empty($parsed['thumbnail_url'])) {
        $sources[] = $parsed['thumbnail_url'];
    }

    $unique = array();
    foreach ($sources as $source) {
        if ($source !== '' && !in_array($source, $unique, TRUE)) {
            $unique[] = $source;
        }
    }

    return $unique;
}

/**
 * Daftar URL foto yang bisa dicoba, berurutan.
 */
function galeri_video_photo_sources($video)
{
    $sources = array();
    $url = galeri_video_field($video, 'url_video');
    $parsed = galeri_video_parse($url, 'foto');

    if ($parsed['sumber'] === 'google_drive') {
        $drive_id = galeri_video_drive_id($url);

        if ($drive_id !== '') {
            $sources[] = 'https://drive.google.com/thumbnail?id=' . rawurlencode($drive_id) . '&sz=w1600';
            $sources[] = 'https://lh3.googleusercontent.com/d/' . rawurlencode($drive_id) . '=w1600';
            $sources[] = 'https://drive.google.com/thumbnail?authuser=0&sz=w1600&id=' . rawurlencode($drive_id);
        }
    } elseif ($parsed['sumber'] === 'direct' && $parsed['photo_url'] !== '') {
        $sources[] = $parsed['photo_url'];
    }

    $custom = galeri_video_safe_url(galeri_video_field($video, 'thumbnail_url'));

    if ($custom !== '') {
        $sources[] = $custom;
    }

    $unique = array();
    foreach ($sources as $source) {
        if ($source !== '' && !in_array($source, $unique, TRUE)) {
            $unique[] = $source;
        }
    }

    return $unique;
}

/**
 * URL thumbnail utama: kandidat pertama yang tersedia.
 */
function galeri_video_thumbnail_url($video)
{
    $sources = galeri_video_thumbnail_sources($video);

    return !empty($sources) ? $sources[0] : '';
}

/**
 * Render tag <img> thumbnail dengan fallback berantai dan placeholder lokal.
 * Bila semua URL gagal, gambar diganti placeholder agar tidak ada ikon rusak.
 */
function galeri_video_image_tag($sources, $attrs = array())
{
    $sources = array_values((array) $sources);

    if (empty($sources)) {
        return '';
    }

    $src = array_shift($sources);
    $alt = isset($attrs['alt']) ? $attrs['alt'] : 'Media';
    $class = isset($attrs['class']) ? $attrs['class'] : 'gv-thumb';
    $loading = isset($attrs['loading']) ? $attrs['loading'] : 'lazy';
    $placeholder = base_url('assets/img/galeri-video-placeholder.svg');
    $fallbacks = json_encode(array_values($sources));

    if ($fallbacks === FALSE) {
        $fallbacks = '[]';
    }

    $onerror = "var l=[];try{l=JSON.parse(this.getAttribute('data-gv-fallbacks')||'[]');}catch(e){}"
        . "if(l.length){this.src=l.shift();this.setAttribute('data-gv-fallbacks',JSON.stringify(l));}"
        . "else{this.onerror=null;this.src=this.getAttribute('data-gv-placeholder');}";

    return '<img class="' . html_escape($class) . '" src="' . html_escape($src) . '"'
        . ' data-gv-fallbacks="' . html_escape($fallbacks) . '"'
        . ' data-gv-placeholder="' . html_escape($placeholder) . '"'
        . ' alt="' . html_escape($alt) . '" loading="' . html_escape($loading) . '"'
        . ' onerror="' . html_escape($onerror) . '">';
}

function galeri_video_thumbnail_img($video, $attrs = array())
{
    $attrs = array_merge(array(
        'alt'   => galeri_video_field($video, 'judul', 'Media'),
        'class' => 'gv-thumb',
    ), $attrs);

    return galeri_video_image_tag(galeri_video_thumbnail_sources($video), $attrs);
}

/**
 * Render gambar foto aman dengan fallback berantai dan placeholder lokal.
 */
function galeri_video_photo($video, $attrs = array())
{
    $sources = galeri_video_photo_sources($video);
    $judul = galeri_video_field($video, 'judul', 'Foto');

    if (!empty($sources)) {
        $attrs = array_merge(array(
            'alt'   => $judul,
            'class' => 'gv-photo__img',
        ), $attrs);

        return '<div class="gv-photo">' . galeri_video_image_tag($sources, $attrs) . '</div>';
    }

    $safe = galeri_video_safe_url(galeri_video_field($video, 'url_video'));

    if ($safe !== '') {
        return '<div class="gv-player-fallback">'
            . '<div class="gv-player-fallback__icon"><i class="fas fa-image"></i></div>'
            . '<p>Foto ini belum dapat ditampilkan langsung di halaman. Buka tautan sumbernya.</p>'
            . '<a class="gv-btn gv-btn--primary" href="' . html_escape($safe) . '" target="_blank" rel="noopener noreferrer">Buka Tautan Foto</a>'
            . '</div>';
    }

    return '<div class="gv-player-fallback"><p>Tautan foto tidak tersedia atau tidak valid.</p></div>';
}

/**
 * Render player aman (iframe embed atau tag <video>).
 * URL mentah tidak pernah dimasukkan tanpa html_escape().
 */
function galeri_video_player($video, $attrs = array())
{
    if (galeri_video_is_photo($video)) {
        return galeri_video_photo($video);
    }

    $url = galeri_video_field($video, 'url_video');
    $judul = galeri_video_field($video, 'judul', 'Video');
    $parsed = galeri_video_parse($url);
    $class = isset($attrs['class']) ? $attrs['class'] : 'gv-player';

    if ($parsed['sumber'] === 'youtube' || $parsed['sumber'] === 'google_drive') {
        return '<div class="' . html_escape($class) . '">'
            . '<iframe src="' . html_escape($parsed['embed_url']) . '"'
            . ' title="' . html_escape($judul) . '"'
            . ' loading="lazy" referrerpolicy="strict-origin-when-cross-origin"'
            . ' allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"'
            . ' allowfullscreen></iframe>'
            . '</div>';
    }

    if ($parsed['sumber'] === 'direct') {
        $thumb = galeri_video_thumbnail_url($video);
        $poster = $thumb !== '' ? ' poster="' . html_escape($thumb) . '"' : '';

        return '<div class="' . html_escape($class) . '">'
            . '<video controls preload="metadata" playsinline' . $poster . '>'
            . '<source src="' . html_escape($parsed['video_url']) . '" type="' . html_escape($parsed['video_mime']) . '">'
            . 'Maaf, peramban Anda tidak mendukung pemutaran video.'
            . '</video></div>';
    }

    $safe = galeri_video_safe_url($url);

    if ($safe !== '') {
        return '<div class="gv-player-fallback">'
            . '<div class="gv-player-fallback__icon"><i class="fas fa-link"></i></div>'
            . '<p>Video ini belum dapat diputar langsung di halaman. Buka tautan sumbernya.</p>'
            . '<a class="gv-btn gv-btn--primary" href="' . html_escape($safe) . '" target="_blank" rel="noopener noreferrer">Buka Tautan Video</a>'
            . '</div>';
    }

    return '<div class="gv-player-fallback"><p>Tautan video tidak tersedia atau tidak valid.</p></div>';
}

/**
 * Potong teks panjang menjadi ringkasan (tanpa memotong di tengah kata).
 */
function galeri_video_excerpt($text, $limit = 180)
{
    $text = trim(preg_replace('/\s+/u', ' ', (string) $text));

    if ($text === '') {
        return '';
    }

    if (mb_strlen($text, 'UTF-8') <= $limit) {
        return $text;
    }

    $potongan = mb_substr($text, 0, $limit, 'UTF-8');
    $spasi = mb_strrpos($potongan, ' ', 0, 'UTF-8');

    if ($spasi !== false && $spasi > 40) {
        $potongan = mb_substr($potongan, 0, $spasi, 'UTF-8');
    }

    return rtrim($potongan, " ,.;:-") . '…';
}

/**
 * Format tanggal Indonesia (01 Januari 2024).
 */
function galeri_video_tanggal($tanggal)
{
    $tanggal = trim((string) $tanggal);

    if ($tanggal === '' || $tanggal === '0000-00-00' || $tanggal === '0000-00-00 00:00:00') {
        return '';
    }

    $bulan = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    );

    $timestamp = strtotime($tanggal);

    if (!$timestamp) {
        return $tanggal;
    }

    return date('d', $timestamp) . ' ' . $bulan[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
}

/**
 * Waktu relatif ala YouTube ("3 jam lalu", "kemarin", dst.).
 */
function galeri_video_relative_time($datetime)
{
    $timestamp = strtotime((string) $datetime);

    if (!$timestamp) {
        return '';
    }

    $diff = time() - $timestamp;

    if ($diff < 0) {
        $diff = 0;
    }

    if ($diff < 60) {
        return 'baru saja';
    }

    if ($diff < 3600) {
        return floor($diff / 60) . ' menit lalu';
    }

    if ($diff < 86400) {
        return floor($diff / 3600) . ' jam lalu';
    }

    if ($diff < 172800) {
        return 'kemarin';
    }

    if ($diff < 2592000) {
        return floor($diff / 86400) . ' hari lalu';
    }

    return strtolower(galeri_video_tanggal($datetime));
}

/**
 * Label grup tanggal untuk halaman riwayat (ala YouTube).
 */
function galeri_video_date_group($datetime)
{
    $timestamp = strtotime((string) $datetime);

    if (!$timestamp) {
        return 'Lebih lama';
    }

    $today = strtotime('today');

    if ($timestamp >= $today) {
        return 'Hari ini';
    }

    if ($timestamp >= strtotime('yesterday', $today)) {
        return 'Kemarin';
    }

    if ($timestamp >= strtotime('-7 days', $today)) {
        return 'Minggu ini';
    }

    if ($timestamp >= strtotime('-30 days', $today)) {
        return 'Bulan ini';
    }

    return 'Lebih lama';
}

/**
 * Label jumlah tontonan per pengguna.
 */
function galeri_video_watch_count_label($count)
{
    $count = (int) $count;

    return $count . ' kali';
}

/**
 * Inisial nama untuk avatar (maksimal 2 huruf).
 */
function galeri_video_initials($name)
{
    $name = trim(preg_replace('/\s+/u', ' ', (string) $name));

    if ($name === '') {
        return '?';
    }

    $parts = preg_split('/\s+/u', $name);
    $initials = mb_substr($parts[0], 0, 1, 'UTF-8');

    if (count($parts) > 1) {
        $initials .= mb_substr($parts[count($parts) - 1], 0, 1, 'UTF-8');
    }

    return mb_strtoupper($initials, 'UTF-8');
}

/**
 * Kelas warna avatar deterministik berdasarkan nama.
 */
function galeri_video_avatar_class($name)
{
    $hash = crc32(mb_strtolower(trim((string) $name), 'UTF-8'));
    $index = (abs($hash) % 6) + 1;

    return 'gv-avatar--a' . $index;
}
