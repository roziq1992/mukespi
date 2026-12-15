<?php
/**
 * Galeri Video — daftar admin (kelola).
 * Render oleh Galeri_video::admin().
 */
$gv_start = isset($start) ? (int) $start : 0;
$gv_viewer_counts = isset($viewer_counts) ? $viewer_counts : array();
$gv_jenis = isset($filters['jenis']) ? $filters['jenis'] : '';
$gv_has_filter = ($filters['q'] !== '' || $gv_jenis !== '');
?>
<link rel="stylesheet" href="<?= base_url('assets/css/galeri_video.css'); ?>">

<div class="gv-page">

    <div class="gv-adminbar">
        <h1 class="gv-adminbar__title"><i class="fas fa-layer-group"></i> Kelola Galeri Video dan Foto</h1>
        <div class="gv-adminbar__actions">
            <a href="<?= site_url('galeri_video'); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                <i class="fas fa-eye"></i> Lihat Katalog
            </a>
            <a href="<?= site_url('galeri_video/tambah?jenis=video'); ?>" class="gv-btn gv-btn--primary gv-btn--sm">
                <i class="fas fa-video"></i> Tambah Video
            </a>
            <a href="<?= site_url('galeri_video/tambah?jenis=foto'); ?>" class="gv-btn gv-btn--soft gv-btn--sm">
                <i class="fas fa-image"></i> Tambah Foto
            </a>
        </div>
    </div>

    <?php
        $flash = $this->session->flashdata('message');
        if ($flash <> '') {
            echo $flash;
        }
    ?>

    <div class="gv-panel">
        <div class="gv-panel__head">
            <h2 class="gv-panel__title"><i class="fas fa-search"></i> Pencarian</h2>
        </div>
        <div class="gv-panel__body">
            <form action="<?= site_url('galeri_video/admin'); ?>" method="get" class="gv-search" autocomplete="off">
                <div class="gv-search__field">
                    <i class="fas fa-search"></i>
                    <input type="text" name="q" class="gv-search__input"
                           placeholder="Cari judul atau deskripsi media..."
                           value="<?= html_escape($filters['q']); ?>">
                </div>
                <select name="jenis" class="gv-input gv-search__select" aria-label="Filter jenis media">
                    <option value="">Semua jenis</option>
                    <option value="video" <?= $gv_jenis === 'video' ? 'selected' : ''; ?>>Video</option>
                    <option value="foto" <?= $gv_jenis === 'foto' ? 'selected' : ''; ?>>Foto</option>
                </select>
                <button type="submit" class="gv-btn gv-btn--primary">Cari</button>
                <?php if ($gv_has_filter): ?>
                    <a href="<?= site_url('galeri_video/admin'); ?>" class="gv-btn gv-btn--ghost">Reset</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <div class="gv-resultbar">
        <div>
            <strong><?= number_format((int) $total_rows, 0, ',', '.'); ?></strong>
            media terdaftar
            <?php if ($gv_has_filter): ?>
                &middot; halaman <?= (int) $page; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="gv-panel">
        <?php if (empty($videos)): ?>
            <div class="gv-empty">
                <i class="fas fa-photo-video"></i>
                <?php if ($gv_has_filter): ?>
                    <div class="gv-empty__title">Tidak ada media yang cocok</div>
                    <div>Ubah kata kunci atau jenis media, lalu coba lagi.</div>
                <?php else: ?>
                    <div class="gv-empty__title">Belum ada media</div>
                    <div>Tambahkan video atau foto pertama untuk mulai mengisi galeri.</div>
                    <a href="<?= site_url('galeri_video/tambah'); ?>" class="gv-btn gv-btn--primary mt-3">
                        <i class="fas fa-plus"></i> Tambah Media
                    </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="gv-table-wrap">
                <table class="gv-table">
                    <thead>
                        <tr>
                            <th style="width:48px;">No</th>
                            <th style="width:96px;">Thumbnail</th>
                            <th>Judul</th>
                            <th style="width:80px;">Jenis</th>
                            <th>Sumber</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th style="width:80px;">Dilihat</th>
                            <th style="width:70px;">Urutan</th>
                            <th>Tanggal</th>
                            <th style="width:230px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $gv_no = $gv_start + 1; ?>
                        <?php foreach ($videos as $row): ?>
                            <?php
                                $gv_row_jenis = galeri_video_jenis($row);
                                $gv_row_is_photo = ($gv_row_jenis === 'foto');
                                $gv_thumb_html = galeri_video_thumbnail_img($row, array('class' => 'gv-table__thumb', 'alt' => $row->judul));
                                $gv_parsed = galeri_video_parse($row->url_video, $gv_row_jenis);
                            ?>
                            <tr>
                                <td><?= (int) $gv_no++; ?></td>
                                <td>
                                    <?php if ($gv_thumb_html !== ''): ?>
                                        <?= $gv_thumb_html; ?>
                                    <?php else: ?>
                                        <span class="gv-table__thumb gv-table__thumb--empty"><i class="fas <?= $gv_row_is_photo ? 'fa-image' : 'fa-film'; ?>"></i></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="gv-table__title">
                                        <a href="<?= site_url('galeri_video/detail/' . (int) $row->id); ?>">
                                            <?= html_escape($row->judul); ?>
                                        </a>
                                    </span>
                                    <?php if (!empty($row->deskripsi)): ?>
                                        <span class="gv-table__meta"><?= html_escape(galeri_video_excerpt($row->deskripsi, 70)); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="gv-badge <?= $gv_row_is_photo ? 'gv-badge--source' : 'gv-badge--soft'; ?>"><?= html_escape(galeri_video_jenis_label($gv_row_jenis)); ?></span>
                                </td>
                                <td>
                                    <span class="gv-badge gv-badge--soft"><?= html_escape(galeri_video_sumber_label($row->sumber, $gv_row_jenis)); ?></span>
                                    <?php if (empty($gv_parsed['supported'])): ?>
                                        <span class="gv-table__meta" title="<?= $gv_row_is_photo ? 'Tidak dapat ditampilkan langsung' : 'Tidak dapat diputar langsung'; ?>">Tautan luar</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= !empty($row->kategori) ? html_escape($row->kategori) : '-'; ?></td>
                                <td>
                                    <span class="gv-status <?= ((int) $row->status === 1) ? 'gv-status--on' : 'gv-status--off'; ?>">
                                        <?= html_escape(galeri_video_status_label($row->status)); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php $gv_vcount = isset($gv_viewer_counts[(int) $row->id]) ? (int) $gv_viewer_counts[(int) $row->id] : 0; ?>
                                    <a href="<?= site_url('galeri_video/penonton/' . (int) $row->id); ?>"
                                       class="gv-table__viewers" title="Lihat daftar penonton">
                                        <i class="fas fa-users"></i> <?= number_format($gv_vcount, 0, ',', '.'); ?>
                                    </a>
                                </td>
                                <td><?= (int) $row->urutan; ?></td>
                                <td><?= html_escape(galeri_video_tanggal($row->created_at)); ?></td>
                                <td>
                                    <div class="gv-table__actions">
                                        <a href="<?= site_url('galeri_video/ubah/' . (int) $row->id); ?>" class="gv-btn gv-btn--ghost gv-btn--sm">
                                            <i class="fas fa-pen"></i> Ubah
                                        </a>
                                        <form action="<?= site_url('galeri_video/toggle/' . (int) $row->id); ?>" method="post" style="display:inline;">
                                            <?= galeri_video_csrf_field(); ?>
                                            <button type="submit" class="gv-btn gv-btn--soft gv-btn--sm"
                                                    title="<?= ((int) $row->status === 1) ? 'Nonaktifkan' : 'Aktifkan'; ?>">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                        </form>
                                        <form action="<?= site_url('galeri_video/hapus/' . (int) $row->id); ?>" method="post"
                                              style="display:inline;" onsubmit="return confirm('Hapus <?= $gv_row_is_photo ? 'foto' : 'video'; ?> ini dari galeri?');">
                                            <?= galeri_video_csrf_field(); ?>
                                            <button type="submit" class="gv-btn gv-btn--danger gv-btn--sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($pagination)): ?>
        <nav class="gv-pagination">
            <?php echo $pagination; ?>
        </nav>
    <?php endif; ?>
</div>
