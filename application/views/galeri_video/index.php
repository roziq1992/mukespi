<?php
/**
 * Galeri Video - katalog publik ala YouTube (grid/card + chip kategori).
 * Render oleh Galeri_video::index().
 */
$gv_total = isset($total_rows) ? (int) $total_rows : 0;
$gv_per = isset($per_page) ? (int) $per_page : 12;
$gv_page = isset($page) ? (int) $page : 1;
$gv_pages = $gv_per > 0 ? (int) ceil($gv_total / $gv_per) : 1;
$gv_q = isset($filters['q']) ? $filters['q'] : '';
$gv_kat = isset($filters['kategori']) ? $filters['kategori'] : '';
$gv_jenis = isset($filters['jenis']) ? $filters['jenis'] : '';
$gv_has_filter = ($gv_q !== '' || $gv_kat !== '' || $gv_jenis !== '');
$gv_is_admin = !empty($is_admin);

$gv_filter_url = function ($jenis, $kategori) use ($gv_q) {
    $params = array();
    if ($gv_q !== '') {
        $params['q'] = $gv_q;
    }
    if ($jenis !== '') {
        $params['jenis'] = $jenis;
    }
    if ($kategori !== '') {
        $params['kategori'] = $kategori;
    }
    $url = site_url('galeri_video');
    if (!empty($params)) {
        $url .= '?' . http_build_query($params);
    }
    return $url;
};

$gv_chip_url = function ($kategori) use ($gv_filter_url, $gv_jenis) {
    return $gv_filter_url($gv_jenis, $kategori);
};

$gv_jenis_url = function ($jenis) use ($gv_filter_url, $gv_kat) {
    return $gv_filter_url($jenis, $gv_kat);
};
?>
<link rel="stylesheet" href="<?= base_url('assets/css/galeri_video.css'); ?>">

<div class="gv-page">

    <section class="gv-hero">
        <div class="gv-hero__inner">
            <div>
                <span class="gv-eyebrow"><i class="fas fa-photo-video"></i> Galeri Video dan Foto</span>
                <h1 class="gv-hero__title">Galeri Video dan Foto RS Airlangga</h1>
                <p class="gv-hero__subtitle">
                    Kumpulan video edukasi, sosialisasi, dokumentasi kegiatan, dan foto.
                </p>
            </div>
            <div class="gv-stats">
                <div class="gv-stat">
                    <div class="gv-stat__value"><?= number_format($gv_total, 0, ',', '.'); ?></div>
                    <div class="gv-stat__label">Media Aktif</div>
                </div>
                <div class="gv-stat">
                    <div class="gv-stat__value"><?= number_format(count($categories), 0, ',', '.'); ?></div>
                    <div class="gv-stat__label">Kategori</div>
                </div>
            </div>
        </div>
    </section>

    <div class="gv-toolbar">
        <form action="<?= site_url('galeri_video'); ?>" method="get" class="gv-search" autocomplete="off">
            <div class="gv-search__field">
                <i class="fas fa-search"></i>
                <input type="text" name="q" class="gv-search__input"
                       placeholder="Cari judul atau deskripsi media..."
                       value="<?= html_escape($gv_q); ?>">
            </div>
            <?php if ($gv_kat !== ''): ?>
                <input type="hidden" name="kategori" value="<?= html_escape($gv_kat); ?>">
            <?php endif; ?>
            <?php if ($gv_jenis !== ''): ?>
                <input type="hidden" name="jenis" value="<?= html_escape($gv_jenis); ?>">
            <?php endif; ?>
            <button type="submit" class="gv-btn gv-btn--primary">Cari</button>
            <?php if ($gv_has_filter): ?>
                <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--ghost">Reset</a>
            <?php endif; ?>
        </form>

        <div class="gv-toolbar__actions">
            <a href="<?= site_url('galeri_video/riwayat'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-history"></i> Riwayat
            </a>
            <?php if ($gv_is_admin): ?>
                <a href="<?= site_url('galeri_video/admin'); ?>" class="gv-btn gv-btn--soft gv-btn--sm">
                    <i class="fas fa-layer-group"></i> Kelola Galeri
                </a>
                <a href="<?= site_url('galeri_video/tambah?jenis=video'); ?>" class="gv-btn gv-btn--primary gv-btn--sm">
                    <i class="fas fa-video"></i> Tambah Video
                </a>
                <a href="<?= site_url('galeri_video/tambah?jenis=foto'); ?>" class="gv-btn gv-btn--soft gv-btn--sm">
                    <i class="fas fa-image"></i> Tambah Foto
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="gv-typebar" aria-label="Filter jenis media">
        <a class="gv-catchip <?= $gv_jenis === '' ? 'is-active' : ''; ?>"
           href="<?= html_escape($gv_jenis_url('')); ?>">
            <i class="fas fa-th-large"></i> Semua
        </a>
        <a class="gv-catchip <?= $gv_jenis === 'video' ? 'is-active' : ''; ?>"
           href="<?= html_escape($gv_jenis_url('video')); ?>">
            <i class="fas fa-video"></i> Video
        </a>
        <a class="gv-catchip <?= $gv_jenis === 'foto' ? 'is-active' : ''; ?>"
           href="<?= html_escape($gv_jenis_url('foto')); ?>">
            <i class="fas fa-image"></i> Foto
        </a>
    </div>

    <?php if (!empty($categories)): ?>
        <div class="gv-catbar" aria-label="Filter kategori">
            <a class="gv-catchip <?= $gv_kat === '' ? 'is-active' : ''; ?>"
               href="<?= html_escape($gv_chip_url('')); ?>">
                <i class="fas fa-th-large"></i> Semua
            </a>
            <?php foreach ($categories as $gv_cat): ?>
                <a class="gv-catchip <?= $gv_kat === $gv_cat ? 'is-active' : ''; ?>"
                   href="<?= html_escape($gv_chip_url($gv_cat)); ?>">
                    <?= html_escape($gv_cat); ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php
        $flash = $this->session->flashdata('message');
        if ($flash <> '') {
            echo $flash;
        }
    ?>

    <div class="gv-resultbar">
        <div>
            <strong><?= number_format($gv_total, 0, ',', '.'); ?></strong>
            media ditemukan
            <?php if ($gv_has_filter): ?>
                &middot; halaman <?= (int) $gv_page; ?> dari <?= (int) $gv_pages; ?>
            <?php endif; ?>
        </div>
        <?php if ($gv_has_filter): ?>
            <div class="gv-chips">
                <?php if ($gv_q !== ''): ?>
                    <span class="gv-chip"><i class="fas fa-quote-left"></i> <?= html_escape($gv_q); ?></span>
                <?php endif; ?>
                <?php if ($gv_jenis !== ''): ?>
                    <span class="gv-chip"><i class="fas <?= $gv_jenis === 'foto' ? 'fa-image' : 'fa-video'; ?>"></i> <?= html_escape(galeri_video_jenis_label($gv_jenis)); ?></span>
                <?php endif; ?>
                <?php if ($gv_kat !== ''): ?>
                    <span class="gv-chip"><i class="fas fa-tag"></i> <?= html_escape($gv_kat); ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($videos)): ?>
        <div class="gv-panel">
            <div class="gv-empty">
                <i class="fas fa-photo-video"></i>
                <?php if ($gv_has_filter): ?>
                    <div class="gv-empty__title">Tidak ada media yang cocok</div>
                    <div>Ubah kata kunci, kategori, atau jenis media, lalu coba lagi.</div>
                    <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--ghost mt-3">
                        <i class="fas fa-undo"></i> Tampilkan Semua
                    </a>
                <?php else: ?>
                    <div class="gv-empty__title">Belum ada media</div>
                    <div>Galeri video dan foto sedang diisi oleh pengelola. Silakan kembali beberapa saat lagi.</div>
                    <?php if ($gv_is_admin): ?>
                        <a href="<?= site_url('galeri_video/tambah'); ?>" class="gv-btn gv-btn--primary mt-3">
                            <i class="fas fa-plus"></i> Tambah Media Pertama
                        </a>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="gv-grid">
            <?php foreach ($videos as $row): ?>
                <?php
                    $gv_row_jenis = galeri_video_jenis($row);
                    $gv_row_is_photo = ($gv_row_jenis === 'foto');
                    $gv_parsed = galeri_video_parse($row->url_video, $gv_row_jenis);
                    $gv_thumb_html = galeri_video_thumbnail_img($row, array('alt' => $row->judul));
                    $gv_can_play = !$gv_row_is_photo && !empty($gv_parsed['supported']);
                    $gv_detail_url = site_url('galeri_video/detail/' . (int) $row->id);
                    $gv_title = (string) $row->judul;
                    $gv_embed = $gv_parsed['embed_url'];
                    $gv_video = $gv_parsed['video_url'];
                    $gv_mime = $gv_parsed['video_mime'];
                ?>
                <article class="gv-card">
                    <div class="gv-card__media">
                        <?php if ($gv_can_play): ?>
                            <a href="<?= $gv_detail_url; ?>" class="gv-card__thumb"
                               data-gv-play
                               data-gv-embed="<?= html_escape($gv_embed); ?>"
                               data-gv-video="<?= html_escape($gv_video); ?>"
                               data-gv-mime="<?= html_escape($gv_mime); ?>"
                               data-gv-title="<?= html_escape($gv_title); ?>"
                               aria-label="Putar <?= html_escape($gv_title); ?>">
                        <?php else: ?>
                            <a href="<?= $gv_detail_url; ?>" class="gv-card__thumb" aria-label="Lihat detail <?= html_escape($gv_title); ?>">
                        <?php endif; ?>
                            <?php if ($gv_thumb_html !== ''): ?>
                                <?= $gv_thumb_html; ?>
                            <?php else: ?>
                                <span class="gv-card__placeholder"><i class="fas <?= $gv_row_is_photo ? 'fa-image' : 'fa-film'; ?>"></i></span>
                            <?php endif; ?>
                            <span class="gv-card__source"><?= html_escape(galeri_video_sumber_label($row->sumber, $gv_jenis)); ?></span>
                            <span class="gv-card__play <?= $gv_can_play ? '' : ($gv_row_is_photo ? 'gv-card__play--photo' : 'gv-card__play--link'); ?>">
                                <i class="fas <?= $gv_can_play ? 'fa-play' : ($gv_row_is_photo ? 'fa-image' : 'fa-link'); ?>"></i>
                            </span>
                        </a>
                    </div>
                    <div class="gv-card__body">
                        <span class="gv-card__avatar <?= $gv_row_is_photo ? 'gv-card__avatar--photo' : ''; ?>"><i class="fas <?= $gv_row_is_photo ? 'fa-image' : 'fa-play'; ?>"></i></span>
                        <div class="gv-card__info">
                            <h3 class="gv-card__title">
                                <a href="<?= $gv_detail_url; ?>"><?= html_escape($row->judul); ?></a>
                            </h3>
                            <div class="gv-card__byline">Galeri Video dan Foto</div>
                            <div class="gv-card__meta">
                                <?php if (!empty($row->kategori)): ?>
                                    <span><i class="fas fa-tag"></i> <?= html_escape($row->kategori); ?></span>
                                <?php endif; ?>
                                <?php if (!empty($row->created_at)): ?>
                                    <span><i class="fas fa-calendar-alt"></i> <?= html_escape(galeri_video_tanggal($row->created_at)); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($pagination)): ?>
        <nav class="gv-pagination">
            <?php echo $pagination; ?>
        </nav>
    <?php endif; ?>
</div>

<div class="modal fade" id="gvPlayerModal" tabindex="-1" role="dialog" aria-labelledby="gvPlayerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content gv-modal">
            <div class="modal-header">
                <h5 class="modal-title" id="gvPlayerModalLabel"><i class="fas fa-play-circle mr-2"></i> Pemutar Video</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="gvPlayerBody" class="gv-modal__body"></div>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function () {
    var $ = window.jQuery;
    if (!$ || !$.fn.modal) return;

    var $modal = $('#gvPlayerModal');
    var body = document.getElementById('gvPlayerBody');
    if (!body) return;

    function clearBody() {
        while (body.firstChild) {
            body.removeChild(body.firstChild);
        }
    }

    function buildPlayer(embed, video, mime, title) {
        clearBody();

        if (embed) {
            var iframe = document.createElement('iframe');
            iframe.className = 'gv-modal__frame';
            iframe.setAttribute('src', embed);
            iframe.setAttribute('title', title || 'Video');
            iframe.setAttribute('loading', 'lazy');
            iframe.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
            iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
            iframe.setAttribute('allowfullscreen', '');
            body.appendChild(iframe);
            return;
        }

        if (video) {
            var player = document.createElement('video');
            player.className = 'gv-modal__video';
            player.setAttribute('controls', '');
            player.setAttribute('preload', 'metadata');
            player.setAttribute('playsinline', '');

            var source = document.createElement('source');
            source.setAttribute('src', video);
            if (mime) {
                source.setAttribute('type', mime);
            }
            player.appendChild(source);
            body.appendChild(player);
            return;
        }

        var empty = document.createElement('p');
        empty.className = 'gv-modal__empty';
        empty.textContent = 'Video tidak dapat diputar di halaman ini.';
        body.appendChild(empty);
    }

    $(document).on('click', '[data-gv-play]', function (event) {
        event.preventDefault();
        var el = this;
        buildPlayer(
            el.getAttribute('data-gv-embed') || '',
            el.getAttribute('data-gv-video') || '',
            el.getAttribute('data-gv-mime') || '',
            el.getAttribute('data-gv-title') || ''
        );
        $modal.modal('show');
    });

    $modal.on('hidden.bs.modal', function () {
        clearBody();
    });
});
</script>
