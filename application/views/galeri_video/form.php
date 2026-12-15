<?php
/**
 * Galeri Video — form tambah/ubah.
 * Render oleh Galeri_video::tambah() & Galeri_video::ubah().
 *
 * Variabel:
 *  - $video      : object video (NULL saat tambah)
 *  - $action     : URL form
 *  - $cancel_url : URL kembali
 */
$video = isset($video) ? $video : NULL;

$val = function ($field, $default = '') use ($video) {
    if ($video && isset($video->$field)) {
        return $video->$field;
    }
    return $default;
};

$gv_status = (int) set_value('status', (int) $val('status', 1));
$gv_jenis_default = $video ? galeri_video_jenis($video) : (isset($default_jenis) ? $default_jenis : 'video');
$gv_jenis = strtolower((string) set_value('jenis', $gv_jenis_default));

if (!in_array($gv_jenis, array('video', 'foto'), TRUE)) {
    $gv_jenis = 'video';
}
?>
<link rel="stylesheet" href="<?= base_url('assets/css/galeri_video.css'); ?>">

<div class="gv-page">

    <div class="gv-adminbar">
        <h1 class="gv-adminbar__title">
            <i class="fas fa-<?= $video ? 'pen' : 'plus'; ?>"></i>
            <?= $video ? 'Ubah Video / Foto' : 'Tambah Video / Foto'; ?>
        </h1>
        <div class="gv-adminbar__actions">
            <a href="<?= $cancel_url; ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <?php
        $flash = $this->session->flashdata('message');
        if ($flash <> '') {
            echo $flash;
        }
    ?>

    <form action="<?= $action; ?>" method="post" autocomplete="off">
        <?= galeri_video_csrf_field(); ?>

        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="gv-panel mb-3">
                    <div class="gv-panel__head">
                        <h2 class="gv-panel__title"><i class="fas fa-info-circle"></i> Informasi Media</h2>
                    </div>
                    <div class="gv-panel__body">
                        <div class="gv-field">
                            <label class="gv-label" for="gv_judul">Judul <span class="gv-required">*</span></label>
                            <input type="text" id="gv_judul" name="judul" class="gv-input" maxlength="255"
                                   value="<?= set_value('judul', $val('judul')); ?>"
                                   placeholder="Judul video atau foto">
                            <?= form_error('judul', '<div class="gv-error">', '</div>'); ?>
                        </div>

                        <div class="gv-field">
                            <label class="gv-label" for="gv_jenis">Jenis Media <span class="gv-required">*</span></label>
                            <select id="gv_jenis" name="jenis" class="gv-input">
                                <option value="video" <?= $gv_jenis === 'video' ? 'selected' : ''; ?>>Video</option>
                                <option value="foto" <?= $gv_jenis === 'foto' ? 'selected' : ''; ?>>Foto</option>
                            </select>
                            <?= form_error('jenis', '<div class="gv-error">', '</div>'); ?>
                            <div class="gv-help">
                                Pilih <strong>Video</strong> untuk Google Drive, YouTube, atau tautan video langsung.
                                Pilih <strong>Foto</strong> untuk Google Drive atau URL gambar langsung.
                            </div>
                        </div>

                        <div class="gv-field">
                            <label class="gv-label" for="gv_deskripsi">Deskripsi</label>
                            <textarea id="gv_deskripsi" name="deskripsi" class="gv-input" rows="5"
                                      placeholder="Ringkasan singkat isi video atau foto"><?= set_value('deskripsi', $val('deskripsi')); ?></textarea>
                            <?= form_error('deskripsi', '<div class="gv-error">', '</div>'); ?>
                        </div>

                        <div class="gv-field">
                            <label class="gv-label" for="gv_url">URL Video / Foto <span class="gv-required">*</span></label>
                            <input type="url" id="gv_url" name="url_video" class="gv-input" maxlength="1000"
                                   value="<?= set_value('url_video', $val('url_video')); ?>"
                                   placeholder="https://drive.google.com/file/d/FILE_ID/view atau https://contoh.com/gambar.jpg">
                            <?= form_error('url_video', '<div class="gv-error">', '</div>'); ?>
                            <div class="gv-help">
                                <i class="fas fa-link"></i>
                                Tempelkan <strong>tautan video</strong> (Google Drive, YouTube, atau tautan langsung
                                mp4/webm/ogg) atau <strong>tautan foto</strong> (Google Drive atau URL gambar langsung
                                jpg/jpeg/png/gif/webp/bmp/avif). <strong>Bukan upload berkas</strong> &mdash; tidak ada file media
                                yang disimpan di server.
                                <br>
                                <i class="fas fa-info-circle"></i>
                                Google Drive: bagikan file dengan opsi <em>&ldquo;Anyone with the link&rdquo;</em>.
                                YouTube: video harus mengizinkan embed dan tidak dibatasi usia.
                            </div>
                        </div>

                        <div class="gv-grid2">
                            <div class="gv-field">
                                <label class="gv-label" for="gv_kategori">Kategori</label>
                                <input type="text" id="gv_kategori" name="kategori" class="gv-input" maxlength="100"
                                       value="<?= set_value('kategori', $val('kategori')); ?>"
                                       placeholder="Contoh: Edukasi, Sosialisasi">
                                <?= form_error('kategori', '<div class="gv-error">', '</div>'); ?>
                            </div>
                            <div class="gv-field">
                                <label class="gv-label" for="gv_urutan">Urutan</label>
                                <input type="number" id="gv_urutan" name="urutan" class="gv-input" min="0"
                                       value="<?= (int) set_value('urutan', (int) $val('urutan', 0)); ?>">
                                <?= form_error('urutan', '<div class="gv-error">', '</div>'); ?>
                                <div class="gv-help">Angka kecil tampil lebih dahulu.</div>
                            </div>
                        </div>

                        <div class="gv-field">
                            <label class="gv-label" for="gv_thumbnail">URL Thumbnail (opsional)</label>
                            <input type="url" id="gv_thumbnail" name="thumbnail_url" class="gv-input" maxlength="1000"
                                   value="<?= set_value('thumbnail_url', $val('thumbnail_url')); ?>"
                                   placeholder="https://contoh.com/gambar.jpg">
                            <?= form_error('thumbnail_url', '<div class="gv-error">', '</div>'); ?>
                            <div class="gv-help">
                                Kosongkan untuk memakai thumbnail bawaan YouTube/Google Drive atau gambar dari URL foto.
                                Hanya URL gambar, bukan upload.
                                <br>
                                Jika thumbnail Google Drive tidak tampil, pastikan file dibagikan
                                <em>&ldquo;Anyone with the link&rdquo;</em> atau isi URL gambar manual.
                            </div>
                        </div>

                        <div class="gv-field">
                            <label class="gv-label" for="gv_status">Status</label>
                            <select id="gv_status" name="status" class="gv-input">
                                <option value="1" <?= ($gv_status === 1) ? 'selected' : ''; ?>>Aktif (tampil di galeri publik)</option>
                                <option value="0" <?= ($gv_status === 0) ? 'selected' : ''; ?>>Nonaktif (disembunyikan)</option>
                            </select>
                            <?= form_error('status', '<div class="gv-error">', '</div>'); ?>
                        </div>
                    </div>
                </div>

                <div class="gv-panel mb-3">
                    <div class="gv-panel__body">
                        <button type="submit" class="gv-btn gv-btn--primary gv-btn--block">
                            <i class="fas fa-save"></i> <?= $video ? 'Simpan Perubahan' : 'Simpan Media'; ?>
                        </button>
                        <a href="<?= $cancel_url; ?>" class="gv-btn gv-btn--ghost gv-btn--block mt-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-xl-5 col-lg-5">
                <div class="gv-panel mb-3 gv-panel--sticky">
                    <div class="gv-panel__head">
                        <h2 class="gv-panel__title"><i class="fas fa-eye"></i> Preview</h2>
                        <span class="gv-badge gv-badge--soft" id="gvSourceLabel"></span>
                    </div>
                    <div class="gv-panel__body">
                        <div id="gvPreview" class="gv-preview">
                            <div class="gv-preview__empty">Masukkan URL video atau foto untuk melihat preview.</div>
                        </div>
                        <div class="gv-help mt-2">
                            Preview dimuat otomatis saat jenis atau URL berubah. Jika tautan tidak dikenali,
                            media tetap disimpan sebagai tautan luar yang aman (tanpa iframe).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
window.addEventListener('load', function () {
    var urlInput = document.getElementById('gv_url');
    var jenisInput = document.getElementById('gv_jenis');
    var thumbInput = document.getElementById('gv_thumbnail');
    var preview = document.getElementById('gvPreview');
    var sourceLabel = document.getElementById('gvSourceLabel');

    if (!urlInput || !preview) return;

    var previewUrl = <?= json_encode(site_url('galeri_video/preview')); ?>;
    var placeholderUrl = <?= json_encode(base_url('assets/img/galeri-video-placeholder.svg')); ?>;
    var timer = null;

    function currentJenis() {
        return jenisInput && jenisInput.value === 'foto' ? 'foto' : 'video';
    }

    function updateJenisUi() {
        var isPhoto = currentJenis() === 'foto';

        if (isPhoto) {
            urlInput.setAttribute('placeholder', 'https://drive.google.com/file/d/FILE_ID/view atau https://contoh.com/gambar.jpg');
        } else {
            urlInput.setAttribute('placeholder', 'https://drive.google.com/file/d/FILE_ID/view atau https://youtu.be/VIDEO_ID');
        }
    }

    function clearPreview() {
        while (preview.firstChild) {
            preview.removeChild(preview.firstChild);
        }
    }

    function showMessage(message) {
        clearPreview();
        var box = document.createElement('div');
        box.className = 'gv-preview__empty';
        box.textContent = message;
        preview.appendChild(box);
    }

    function buildIframe(src, title) {
        var iframe = document.createElement('iframe');
        iframe.className = 'gv-preview__frame';
        iframe.setAttribute('src', src);
        iframe.setAttribute('title', title || 'Preview video');
        iframe.setAttribute('loading', 'lazy');
        iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
        iframe.setAttribute('allowfullscreen', '');
        return iframe;
    }

    function buildVideo(src, mime, poster) {
        var player = document.createElement('video');
        player.className = 'gv-preview__video';
        player.setAttribute('controls', '');
        player.setAttribute('preload', 'metadata');
        player.setAttribute('playsinline', '');
        if (poster) {
            player.setAttribute('poster', poster);
        }

        var source = document.createElement('source');
        source.setAttribute('src', src);
        if (mime) {
            source.setAttribute('type', mime);
        }
        player.appendChild(source);

        return player;
    }

    function renderImage(src, alt) {
        clearPreview();
        var img = document.createElement('img');
        img.className = 'gv-preview__image';
        img.setAttribute('src', src);
        img.setAttribute('alt', alt || 'Preview gambar');
        img.setAttribute('loading', 'lazy');
        img.onerror = function () {
            img.onerror = null;
            img.src = placeholderUrl;
        };
        preview.appendChild(img);
    }

    function render(data) {
        if (sourceLabel) {
            sourceLabel.textContent = data.label || '';
        }

        if (data.is_photo) {
            var photoSrc = data.photo_url || data.thumbnail_url || '';

            if (photoSrc) {
                renderImage(photoSrc, 'Preview foto');
                return;
            }

            showMessage('Preview foto belum tersedia untuk tautan ini. Foto tetap dapat disimpan sebagai tautan luar.');
            return;
        }

        if (data.embed_url) {
            clearPreview();
            preview.appendChild(buildIframe(data.embed_url, 'Preview video'));
            return;
        }

        if (data.video_url) {
            clearPreview();
            preview.appendChild(buildVideo(data.video_url, data.video_mime || '', data.thumbnail_url || ''));
            return;
        }

        if (data.thumbnail_url) {
            renderImage(data.thumbnail_url, 'Preview thumbnail');
            return;
        }

        showMessage('Preview belum tersedia untuk tautan ini. Media tetap dapat disimpan sebagai tautan luar.');
    }

    function requestPreview() {
        var url = urlInput.value.trim();
        var thumb = thumbInput ? thumbInput.value.trim() : '';
        var jenis = currentJenis();

        if (!url) {
            if (sourceLabel) sourceLabel.textContent = '';
            showMessage(jenis === 'foto'
                ? 'Masukkan URL foto untuk melihat preview.'
                : 'Masukkan URL video untuk melihat preview.');
            return;
        }

        if (typeof window.fetch !== 'function') {
            showMessage('Peramban tidak mendukung preview otomatis.');
            return;
        }

        var endpoint = previewUrl + '?jenis=' + encodeURIComponent(jenis) + '&url=' + encodeURIComponent(url);
        if (thumb) {
            endpoint += '&thumbnail=' + encodeURIComponent(thumb);
        }

        fetch(endpoint, {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(render)
            .catch(function () {
                if (sourceLabel) sourceLabel.textContent = '';
                showMessage('Preview tidak dapat dimuat. URL tetap akan divalidasi saat disimpan.');
            });
    }

    function schedulePreview() {
        if (timer) {
            clearTimeout(timer);
        }
        timer = setTimeout(requestPreview, 450);
    }

    urlInput.addEventListener('input', schedulePreview);
    urlInput.addEventListener('change', requestPreview);
    if (jenisInput) {
        jenisInput.addEventListener('change', function () {
            updateJenisUi();
            requestPreview();
        });
    }
    if (thumbInput) {
        thumbInput.addEventListener('change', requestPreview);
    }

    updateJenisUi();

    if (urlInput.value.trim() !== '') {
        requestPreview();
    }
});
</script>
