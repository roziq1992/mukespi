<?php
/**
 * Galeri Video - daftar penonton sebuah video.
 * Render oleh Galeri_video::penonton().
 */
$gv_total = isset($total_rows) ? (int) $total_rows : 0;
$gv_per = isset($per_page) ? (int) $per_page : 30;
$gv_page = isset($page) ? (int) $page : 1;
$gv_pages = $gv_per > 0 ? (int) ceil($gv_total / $gv_per) : 1;
$gv_is_admin = !empty($is_admin);
$gv_jenis = galeri_video_jenis($video);
$gv_is_photo = ($gv_jenis === 'foto');
$gv_detail_url = site_url('galeri_video/detail/' . (int) $video->id);
?>
<link rel="stylesheet" href="<?= base_url('assets/css/galeri_video.css'); ?>">

<div class="gv-page gv-viewers-page">

    <div class="gv-watch__topbar">
        <a href="<?= $gv_detail_url; ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Detail
        </a>
        <div class="gv-watch__topbar-actions">
            <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-th-large"></i> Galeri
            </a>
            <a href="<?= site_url('galeri_video/riwayat'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-history"></i> Riwayat Saya
            </a>
            <?php if ($gv_is_admin): ?>
                <a href="<?= site_url('galeri_video/admin'); ?>" class="gv-btn gv-btn--soft gv-btn--sm">
                    <i class="fas fa-layer-group"></i> Kelola Galeri
                </a>
            <?php endif; ?>
        </div>
    </div>

    <section class="gv-history-head">
        <div>
            <span class="gv-eyebrow gv-eyebrow--red"><i class="fas fa-users"></i> Penonton</span>
            <h1 class="gv-history-head__title">
                Dilihat oleh <?= number_format($gv_total, 0, ',', '.'); ?> orang
            </h1>
            <p class="gv-history-head__subtitle">
                <?= $gv_is_photo ? 'Foto' : 'Video'; ?>:
                <a href="<?= $gv_detail_url; ?>"><?= html_escape($video->judul); ?></a>
                <?php if ($gv_is_admin): ?>
                    <span class="gv-badge <?= ((int) $video->status === 1) ? 'gv-badge--ok' : 'gv-badge--off'; ?>">
                        <?= html_escape(galeri_video_status_label($video->status)); ?>
                    </span>
                <?php endif; ?>
            </p>
        </div>
    </section>

    <?php
        $flash = $this->session->flashdata('message');
        if ($flash <> '') {
            echo $flash;
        }
    ?>

    <?php if (empty($viewers)): ?>
        <div class="gv-panel">
            <div class="gv-empty">
                <i class="fas fa-user-clock"></i>
                <div class="gv-empty__title">Belum ada penonton</div>
                <div>Belum ada pengguna yang membuka media ini.</div>
                <a href="<?= $gv_detail_url; ?>" class="gv-btn gv-btn--play mt-3">
                    <i class="fas <?= $gv_is_photo ? 'fa-image' : 'fa-play'; ?>"></i> <?= $gv_is_photo ? 'Lihat Foto' : 'Tonton Video'; ?>
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="gv-panel">
            <div class="gv-panel__head">
                <h2 class="gv-panel__title"><i class="fas fa-list"></i> Daftar Penonton</h2>
                <span class="gv-table__meta">Terbaru lebih dahulu</span>
            </div>
            <div class="gv-viewers-list">
                <?php foreach ($viewers as $gv_viewer): ?>
                    <?php
                        $gv_viewer_name = trim((string) $gv_viewer->viewer_name);
                        if ($gv_viewer_name === '') {
                            $gv_viewer_name = 'Pengguna';
                        }
                    ?>
                    <div class="gv-viewers-row">
                        <span class="gv-avatar <?= html_escape(galeri_video_avatar_class($gv_viewer_name)); ?>">
                            <?= html_escape(galeri_video_initials($gv_viewer_name)); ?>
                        </span>
                        <div class="gv-viewers-row__main">
                            <div class="gv-viewers-row__name"><?= html_escape($gv_viewer_name); ?></div>
                            <div class="gv-viewers-row__meta">
                                <span><i class="fas fa-clock"></i> Terakhir <?= $gv_is_photo ? 'melihat' : 'menonton'; ?> <?= html_escape(galeri_video_relative_time($gv_viewer->watched_at)); ?></span>
                                <span><i class="fas fa-calendar-alt"></i> Pertama <?= html_escape(galeri_video_tanggal($gv_viewer->first_watched_at)); ?></span>
                            </div>
                        </div>
                        <div class="gv-viewers-row__count">
                            <?= html_escape(galeri_video_watch_count_label($gv_viewer->watch_count)); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($gv_pages > 1): ?>
            <div class="gv-resultbar">
                <div>
                    Halaman <?= (int) $gv_page; ?> dari <?= (int) $gv_pages; ?>
                    &middot; <strong><?= number_format($gv_total, 0, ',', '.'); ?></strong> penonton
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($pagination)): ?>
            <nav class="gv-pagination">
                <?php echo $pagination; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
