<?php
/**
 * Galeri Video - riwayat tontonan pengguna.
 * Render oleh Galeri_video::riwayat().
 */
$gv_total = isset($total_rows) ? (int) $total_rows : 0;
$gv_per = isset($per_page) ? (int) $per_page : 20;
$gv_page = isset($page) ? (int) $page : 1;
$gv_pages = $gv_per > 0 ? (int) ceil($gv_total / $gv_per) : 1;
$gv_is_admin = !empty($is_admin);
$gv_available = !empty($history_available);

$gv_groups = array();

foreach ($items as $gv_item) {
    $gv_label = galeri_video_date_group($gv_item->watched_at);
    if (!isset($gv_groups[$gv_label])) {
        $gv_groups[$gv_label] = array();
    }
    $gv_groups[$gv_label][] = $gv_item;
}
?>
<link rel="stylesheet" href="<?= base_url('assets/css/galeri_video.css'); ?>">

<div class="gv-page gv-history">

    <section class="gv-history-head">
        <div>
            <span class="gv-eyebrow gv-eyebrow--red"><i class="fas fa-history"></i> Riwayat</span>
            <h1 class="gv-history-head__title">Riwayat Galeri</h1>
            <p class="gv-history-head__subtitle">
                Video dan foto yang pernah Anda buka di Galeri Video dan Foto RS Airlangga.
                Riwayat ini hanya terlihat oleh Anda.
            </p>
        </div>
        <div class="gv-history-head__actions">
            <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-arrow-left"></i> Kembali ke Galeri
            </a>
            <?php if ($gv_available && !empty($items)): ?>
                <form action="<?= site_url('galeri_video/riwayat/bersihkan'); ?>" method="post"
                      onsubmit="return confirm('Hapus seluruh riwayat galeri Anda? Tindakan ini tidak dapat dibatalkan.');">
                    <?= galeri_video_csrf_field(); ?>
                    <button type="submit" class="gv-btn gv-btn--danger gv-btn--sm">
                        <i class="fas fa-trash"></i> Hapus Semua
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </section>

    <?php
        $flash = $this->session->flashdata('message');
        if ($flash <> '') {
            echo $flash;
        }
    ?>

    <?php if (!$gv_available): ?>
        <div class="gv-panel">
            <div class="gv-empty">
                <i class="fas fa-database"></i>
                <div class="gv-empty__title">Riwayat belum aktif</div>
                <div>Fitur riwayat galeri belum dipasang di server ini. Hubungi administrator.</div>
            </div>
        </div>
    <?php elseif (empty($items)): ?>
        <div class="gv-panel">
            <div class="gv-empty">
                <i class="fas fa-clock"></i>
                <div class="gv-empty__title">Belum ada riwayat</div>
                <div>Video atau foto yang Anda buka akan muncul di sini, sehingga mudah dibuka lagi.</div>
                <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--primary mt-3">
                    <i class="fas fa-photo-video"></i> Jelajahi Galeri Video dan Foto
                </a>
            </div>
        </div>
    <?php else: ?>

        <div class="gv-resultbar">
            <div>
                <strong><?= number_format($gv_total, 0, ',', '.'); ?></strong>
                media dalam riwayat
                <?php if ($gv_pages > 1): ?>
                    &middot; halaman <?= (int) $gv_page; ?> dari <?= (int) $gv_pages; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php foreach ($gv_groups as $gv_group_label => $gv_rows): ?>
            <section class="gv-history__group">
                <h2 class="gv-history__date"><?= html_escape($gv_group_label); ?></h2>
                <div class="gv-history__list">
                    <?php foreach ($gv_rows as $gv_item): ?>
                        <?php
                            $gv_item_jenis = galeri_video_jenis($gv_item);
                            $gv_item_is_photo = ($gv_item_jenis === 'foto');
                            $gv_thumb_html = galeri_video_thumbnail_img($gv_item, array('alt' => $gv_item->judul));
                            $gv_parsed = galeri_video_parse($gv_item->url_video, $gv_item_jenis);
                            $gv_detail_url = site_url('galeri_video/detail/' . (int) $gv_item->video_id);
                            $gv_can_play = !$gv_item_is_photo && !empty($gv_parsed['supported']);
                        ?>
                        <article class="gv-history__item">
                            <a href="<?= $gv_detail_url; ?>" class="gv-history__thumb"
                               aria-label="<?= $gv_item_is_photo ? 'Lihat lagi' : 'Tonton lagi'; ?> <?= html_escape($gv_item->judul); ?>">
                                <?php if ($gv_thumb_html !== ''): ?>
                                    <?= $gv_thumb_html; ?>
                                <?php else: ?>
                                    <span class="gv-history__placeholder"><i class="fas <?= $gv_item_is_photo ? 'fa-image' : 'fa-film'; ?>"></i></span>
                                <?php endif; ?>
                                <span class="gv-history__play <?= $gv_item_is_photo ? 'gv-history__play--photo' : ''; ?>">
                                    <i class="fas <?= $gv_can_play ? 'fa-play' : ($gv_item_is_photo ? 'fa-image' : 'fa-link'); ?>"></i>
                                </span>
                            </a>

                            <div class="gv-history__body">
                                <h3 class="gv-history__title">
                                    <a href="<?= $gv_detail_url; ?>"><?= html_escape($gv_item->judul); ?></a>
                                </h3>
                                <div class="gv-history__meta">
                                    <span class="gv-badge gv-badge--soft"><?= html_escape(galeri_video_jenis_label($gv_item_jenis)); ?></span>
                                    <span class="gv-badge gv-badge--source"><?= html_escape(galeri_video_sumber_label($gv_item->sumber, $gv_item_jenis)); ?></span>
                                    <?php if (!empty($gv_item->kategori)): ?>
                                        <span><i class="fas fa-tag"></i> <?= html_escape($gv_item->kategori); ?></span>
                                    <?php endif; ?>
                                    <?php if ($gv_is_admin && (int) $gv_item->status !== 1): ?>
                                        <span class="gv-badge gv-badge--off">Nonaktif</span>
                                    <?php endif; ?>
                                </div>
                                <div class="gv-history__when">
                                    <i class="fas fa-clock"></i>
                                    <?= $gv_item_is_photo ? 'Dilihat' : 'Ditonton'; ?> <?= html_escape(galeri_video_relative_time($gv_item->watched_at)); ?>
                                    <?php if ((int) $gv_item->watch_count > 1): ?>
                                        &middot; <?= html_escape(galeri_video_watch_count_label($gv_item->watch_count)); ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="gv-history__actions">
                                <a href="<?= $gv_detail_url; ?>" class="gv-btn gv-btn--play gv-btn--sm">
                                    <i class="fas <?= $gv_item_is_photo ? 'fa-image' : 'fa-play'; ?>"></i> <?= $gv_item_is_photo ? 'Lihat lagi' : 'Tonton lagi'; ?>
                                </a>
                                <form action="<?= site_url('galeri_video/riwayat/hapus/' . (int) $gv_item->video_id); ?>"
                                      method="post"
                                      onsubmit="return confirm('Hapus media ini dari riwayat galeri Anda?');">
                                    <?= galeri_video_csrf_field(); ?>
                                    <button type="submit" class="gv-btn gv-btn--ghost gv-btn--sm"
                                            title="Hapus dari riwayat" aria-label="Hapus dari riwayat">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>

        <?php if (!empty($pagination)): ?>
            <nav class="gv-pagination">
                <?php echo $pagination; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>
