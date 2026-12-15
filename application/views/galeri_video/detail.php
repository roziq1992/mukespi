<?php
/**
 * Galeri Video - halaman tonton (watch page) ala YouTube.
 * Render oleh Galeri_video::detail().
 */
$gv_is_admin = !empty($is_admin);
$gv_history = isset($viewer_history) ? $viewer_history : NULL;
$gv_related = isset($related) ? $related : array();
$gv_viewers = isset($viewers) ? $viewers : array();
$gv_viewer_total = isset($viewer_total) ? (int) $viewer_total : 0;
$gv_history_ok = !empty($history_available);
$gv_desc = trim((string) $video->deskripsi);
?>
<link rel="stylesheet" href="<?= base_url('assets/css/galeri_video.css'); ?>">

<div class="gv-page gv-watch-page">

    <div class="gv-watch__topbar">
        <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Galeri
        </a>
        <div class="gv-watch__topbar-actions">
            <a href="<?= site_url('galeri_video/riwayat'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-history"></i> Riwayat Tontonan
            </a>
            <?php if ($gv_is_admin): ?>
                <a href="<?= site_url('galeri_video/ubah/' . (int) $video->id); ?>" class="gv-btn gv-btn--soft gv-btn--sm">
                    <i class="fas fa-pen"></i> Ubah
                </a>
                <a href="<?= site_url('galeri_video/admin'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                    <i class="fas fa-layer-group"></i> Kelola Video
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php
        $flash = $this->session->flashdata('message');
        if ($flash <> '') {
            echo $flash;
        }
    ?>

    <div class="gv-watch">
        <main class="gv-watch__main">
            <div class="gv-watch__player">
                <?= galeri_video_player($video, array('class' => 'gv-player gv-player--detail')); ?>
            </div>

            <h1 class="gv-watch__title"><?= html_escape($video->judul); ?></h1>

            <div class="gv-watch__meta">
                <span class="gv-badge gv-badge--source"><?= html_escape(galeri_video_sumber_label($video->sumber)); ?></span>
                <?php if ($gv_is_admin): ?>
                    <span class="gv-badge <?= ((int) $video->status === 1) ? 'gv-badge--ok' : 'gv-badge--off'; ?>">
                        <?= html_escape(galeri_video_status_label($video->status)); ?>
                    </span>
                <?php endif; ?>
                <?php if ($gv_history): ?>
                    <span><i class="fas fa-eye"></i> Anda sudah menonton <?= html_escape(galeri_video_watch_count_label($gv_history->watch_count)); ?></span>
                <?php endif; ?>
                <span><i class="fas fa-calendar-alt"></i> <?= html_escape(galeri_video_tanggal($video->created_at)); ?></span>
                <?php if (!empty($video->kategori)): ?>
                    <span><i class="fas fa-tag"></i> <?= html_escape($video->kategori); ?></span>
                <?php endif; ?>
            </div>

            <div class="gv-watch__actions">
                <button type="button" class="gv-btn gv-btn--ghost gv-btn--sm" id="gvShareBtn"
                        data-url="<?= html_escape(current_url()); ?>">
                    <i class="fas fa-share"></i> Bagikan
                </button>
                <a href="<?= site_url('galeri_video/riwayat'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                    <i class="fas fa-clock"></i> Riwayat
                </a>

                <?php if ($gv_is_admin): ?>
                    <form action="<?= site_url('galeri_video/toggle/' . (int) $video->id); ?>" method="post">
                        <?= galeri_video_csrf_field(); ?>
                        <button type="submit" class="gv-btn gv-btn--soft gv-btn--sm">
                            <i class="fas fa-power-off"></i>
                            <?= ((int) $video->status === 1) ? 'Nonaktifkan' : 'Aktifkan'; ?>
                        </button>
                    </form>
                    <form action="<?= site_url('galeri_video/hapus/' . (int) $video->id); ?>" method="post"
                          onsubmit="return confirm('Hapus video ini dari galeri?');">
                        <?= galeri_video_csrf_field(); ?>
                        <button type="submit" class="gv-btn gv-btn--danger gv-btn--sm">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <?php if ($gv_desc !== ''): ?>
                <details class="gv-watch__desc" open>
                    <summary>Deskripsi</summary>
                    <div class="gv-watch__desc-body"><?= nl2br(html_escape($gv_desc)); ?></div>
                </details>
            <?php endif; ?>

            <?php if (!empty($parsed['supported']) && !empty($parsed['embed_url'])): ?>
                <div class="gv-watch__note">
                    <i class="fas fa-info-circle"></i>
                    Video diputar melalui embed resmi sumbernya. Tidak ada berkas video yang disimpan di server ini.
                </div>
            <?php elseif (!empty($parsed['supported']) && !empty($parsed['video_url'])): ?>
                <div class="gv-watch__note">
                    <i class="fas fa-info-circle"></i>
                    Video diputar langsung dari tautan sumber. Tidak ada berkas video yang disimpan di server ini.
                </div>
            <?php else: ?>
                <div class="gv-watch__note gv-watch__note--warn">
                    <i class="fas fa-exclamation-triangle"></i>
                    Tautan ini belum dapat diputar langsung. Gunakan tombol tautan sumber di atas.
                </div>
            <?php endif; ?>

            <?php if ($gv_history_ok): ?>
                <section class="gv-viewers">
                    <div class="gv-viewers__head">
                        <h2>
                            <i class="fas fa-users"></i>
                            Dilihat oleh <span><?= number_format($gv_viewer_total, 0, ',', '.'); ?></span> orang
                        </h2>
                        <?php if ($gv_viewer_total > count($gv_viewers)): ?>
                            <a href="<?= site_url('galeri_video/penonton/' . (int) $video->id); ?>">Lihat semua</a>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($gv_viewers)): ?>
                        <p class="gv-viewers__empty">Belum ada yang menonton video ini.</p>
                    <?php else: ?>
                        <div class="gv-viewers__list">
                            <?php foreach ($gv_viewers as $gv_viewer): ?>
                                <?php
                                    $gv_viewer_name = trim((string) $gv_viewer->viewer_name);
                                    if ($gv_viewer_name === '') {
                                        $gv_viewer_name = 'Pengguna';
                                    }
                                ?>
                                <div class="gv-viewer">
                                    <span class="gv-avatar <?= html_escape(galeri_video_avatar_class($gv_viewer_name)); ?>">
                                        <?= html_escape(galeri_video_initials($gv_viewer_name)); ?>
                                    </span>
                                    <div class="gv-viewer__info">
                                        <div class="gv-viewer__name"><?= html_escape($gv_viewer_name); ?></div>
                                        <div class="gv-viewer__meta">
                                            Menonton <?= html_escape(galeri_video_relative_time($gv_viewer->watched_at)); ?>
                                            <?php if ((int) $gv_viewer->watch_count > 1): ?>
                                                &middot; <?= html_escape(galeri_video_watch_count_label($gv_viewer->watch_count)); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <a href="<?= site_url('galeri_video/penonton/' . (int) $video->id); ?>"
                           class="gv-btn gv-btn--ghost gv-btn--sm gv-viewers__all">
                            <i class="fas fa-users"></i> Lihat semua penonton (<?= number_format($gv_viewer_total, 0, ',', '.'); ?>)
                        </a>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>

        <aside class="gv-watch__aside">
            <div class="gv-upnext__head">
                <h2><i class="fas fa-list"></i> Video lainnya</h2>
                <a href="<?= site_url('galeri_video'); ?>">Lihat semua</a>
            </div>

            <?php if (empty($gv_related)): ?>
                <div class="gv-upnext__empty">Belum ada video lain.</div>
            <?php else: ?>
                <div class="gv-upnext__list">
                    <?php foreach ($gv_related as $gv_rel): ?>
                        <?php
                            $gv_rel_thumb_html = galeri_video_thumbnail_img($gv_rel, array('alt' => $gv_rel->judul));
                            $gv_rel_url = site_url('galeri_video/detail/' . (int) $gv_rel->id);
                            $gv_rel_parsed = galeri_video_parse($gv_rel->url_video);
                        ?>
                        <a href="<?= $gv_rel_url; ?>" class="gv-upnext__item">
                            <div class="gv-upnext__thumb">
                                <?php if ($gv_rel_thumb_html !== ''): ?>
                                    <?= $gv_rel_thumb_html; ?>
                                <?php else: ?>
                                    <span class="gv-upnext__placeholder"><i class="fas fa-film"></i></span>
                                <?php endif; ?>
                                <?php if (!empty($gv_rel_parsed['supported'])): ?>
                                    <span class="gv-upnext__play"><i class="fas fa-play"></i></span>
                                <?php endif; ?>
                            </div>
                            <div class="gv-upnext__info">
                                <h3 class="gv-upnext__title"><?= html_escape($gv_rel->judul); ?></h3>
                                <div class="gv-upnext__meta"><?= html_escape(galeri_video_sumber_label($gv_rel->sumber)); ?></div>
                                <div class="gv-upnext__meta">
                                    <?php if (!empty($gv_rel->kategori)): ?>
                                        <?= html_escape($gv_rel->kategori); ?> &middot;
                                    <?php endif; ?>
                                    <?= html_escape(galeri_video_tanggal($gv_rel->created_at)); ?>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </aside>
    </div>
</div>

<script>
(function () {
    var btn = document.getElementById('gvShareBtn');
    if (!btn) {
        return;
    }

    btn.addEventListener('click', function () {
        var url = btn.getAttribute('data-url') || window.location.href;
        var original = btn.innerHTML;

        function copied() {
            btn.innerHTML = '<i class="fas fa-check"></i> Tautan disalin';
            setTimeout(function () {
                btn.innerHTML = original;
            }, 1800);
        }

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(copied, function () {
                window.prompt('Salin tautan video:', url);
            });
        } else {
            window.prompt('Salin tautan video:', url);
        }
    });
})();
</script>
