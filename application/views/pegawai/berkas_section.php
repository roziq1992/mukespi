<?php
$panel = array(
    'active_cards' => array(),
    'archive_cards' => array(),
    'total_active' => 0,
    'total_filled' => 0,
    'percent' => 0,
    'is_complete' => FALSE,
);
if (isset($berkas_panel) && is_array($berkas_panel)) {
    $panel = array_merge($panel, $berkas_panel);
}
$can_manage = !empty($berkas_can_manage);
$flash = isset($berkas_flash) ? trim((string) $berkas_flash) : '';
$flash_type = (isset($berkas_flash_type) && $berkas_flash_type === 'error') ? 'error' : 'success';
$role_id = (int) $this->session->userdata('role_id');
$show_master_link = in_array($role_id, array(1, 6), TRUE);

$cards = $panel['active_cards'];
$archive_cards = $panel['archive_cards'];
$total_active = (int) $panel['total_active'];
$total_filled = (int) $panel['total_filled'];
$percent = max(0, min(100, (int) $panel['percent']));
$is_complete = !empty($panel['is_complete']);

$fmt_size = function ($bytes) {
    $bytes = (int) $bytes;
    if ($bytes >= 1048576) {
        return number_format($bytes / 1048576, 2, ',', '.') . ' MB';
    }
    if ($bytes >= 1024) {
        return number_format($bytes / 1024, 1, ',', '.') . ' KB';
    }
    return $bytes . ' B';
};
$short_url = function ($url) {
    $url = (string) $url;
    if (function_exists('mb_strlen') && mb_strlen($url) > 64) {
        return mb_substr($url, 0, 61) . '...';
    }
    if (strlen($url) > 64) {
        return substr($url, 0, 61) . '...';
    }
    return $url;
};

$render_card = function ($card, $is_archive = FALSE) use ($can_manage, $fmt_size, $short_url) {
    $jenis = $card['jenis'];
    $berkas_list = isset($card['berkas_list']) && is_array($card['berkas_list']) ? $card['berkas_list'] : array();
    $is_active_type = !empty($card['is_active_type']);
    $is_filled = !empty($berkas_list);
    $file_count = count($berkas_list);
    $card_class = $is_archive ? 'is-archive' : ($is_filled ? 'is-filled' : 'is-empty');
    $jenis_id = (int) $jenis->id_jenis_berkas;
    $jenis_nama = (string) $jenis->nama_berkas;
    ?>
    <div class="berkas-card <?= $card_class ?>">
        <div class="berkas-card-top">
            <div class="berkas-card-title">
                <span class="berkas-num"><?= str_pad((string) (int) $jenis->urutan, 2, '0', STR_PAD_LEFT) ?></span>
                <span><?= html_escape($jenis_nama) ?></span>
            </div>
            <?php if ($is_archive): ?>
                <span class="berkas-badge is-off"><i class="fas fa-ban"></i> Nonaktif</span>
            <?php elseif ($is_filled): ?>
                <span class="berkas-badge is-ok"><i class="fas fa-check"></i> <?= $file_count ?> File</span>
            <?php else: ?>
                <span class="berkas-badge is-no">Belum Ada</span>
            <?php endif; ?>
        </div>

        <?php if (!empty($jenis->keterangan)): ?>
            <p class="berkas-desc"><?= html_escape($jenis->keterangan) ?></p>
        <?php endif; ?>

        <?php if ($is_filled): ?>
            <div class="berkas-files">
                <?php foreach ($berkas_list as $berkas): ?>
                    <?php
                    $source = (string) $berkas->sumber;
                    $berkas_id = (int) $berkas->id_berkas;
                    $file_url = ($source === 'upload') ? site_url('pegawai_berkas/lihat/' . $berkas_id) : '';
                    $download_url = ($source === 'upload') ? site_url('pegawai_berkas/unduh/' . $berkas_id) : '';
                    $drive_url = ($source === 'google_drive') ? (string) $berkas->url_drive : '';
                    $uploaded_at = !empty($berkas->updated_at) ? strtotime($berkas->updated_at) : 0;
                    $uploaded_by = !empty($berkas->diupload_nama) ? (string) $berkas->diupload_nama : '';
                    ?>
                    <div class="berkas-file">
                        <?php if ($source === 'google_drive'): ?>
                            <div class="berkas-file-source is-drive"><i class="fab fa-google-drive"></i> Google Drive</div>
                            <a class="berkas-file-url" href="<?= html_escape($drive_url) ?>" target="_blank" rel="noopener noreferrer">
                                <?= html_escape($short_url($drive_url)) ?>
                            </a>
                        <?php else: ?>
                            <div class="berkas-file-source"><i class="fas fa-file-pdf"></i> PDF</div>
                            <div class="berkas-file-name"><?= html_escape($berkas->nama_file ?: 'Berkas PDF') ?></div>
                        <?php endif; ?>
                        <?php if (($source === 'upload' && !empty($berkas->ukuran_file)) || $uploaded_at || $uploaded_by !== ''): ?>
                            <div class="berkas-file-meta">
                                <?php if ($source === 'upload' && !empty($berkas->ukuran_file)): ?>
                                    <?= html_escape($fmt_size($berkas->ukuran_file)) ?>
                                <?php endif; ?>
                                <?php if ($uploaded_at): ?>
                                    <?= ($source === 'upload' && !empty($berkas->ukuran_file)) ? '&middot; ' : '' ?>
                                    Ditambahkan <?= date('d M Y H:i', $uploaded_at) ?>
                                <?php endif; ?>
                                <?php if ($uploaded_by !== ''): ?>
                                    &middot; oleh <?= html_escape($uploaded_by) ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="berkas-file-actions">
                            <?php if ($source === 'google_drive'): ?>
                                <a class="berkas-btn berkas-btn-soft" href="<?= html_escape($drive_url) ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fas fa-external-link-alt"></i> Buka Tautan
                                </a>
                            <?php else: ?>
                                <a class="berkas-btn berkas-btn-soft" href="<?= html_escape($file_url) ?>" target="_blank" rel="noopener">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                <a class="berkas-btn berkas-btn-outline" href="<?= html_escape($download_url) ?>">
                                    <i class="fas fa-download"></i> Unduh
                                </a>
                            <?php endif; ?>

                            <?php if ($can_manage && $is_active_type): ?>
                                <button type="button"
                                        class="berkas-btn berkas-btn-danger js-berkas-hapus"
                                        data-toggle="modal"
                                        data-target="#berkasHapusModal"
                                        data-berkas-id="<?= $berkas_id ?>"
                                        data-berkas-nama="<?= html_escape($jenis_nama) ?>">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="berkas-empty-text">Belum ada berkas untuk jenis ini. Silakan unggah PDF atau tautkan file Google Drive.</div>
        <?php endif; ?>

        <?php if ($can_manage && $is_active_type): ?>
            <div class="berkas-actions">
                <button type="button"
                        class="berkas-btn berkas-btn-primary js-berkas-upload"
                        data-toggle="modal"
                        data-target="#berkasUploadModal"
                        data-jenis-id="<?= $jenis_id ?>"
                        data-jenis-nama="<?= html_escape($jenis_nama) ?>">
                    <i class="fas fa-upload"></i> <?= $is_filled ? 'Tambah PDF' : 'Unggah PDF' ?>
                </button>
                <button type="button"
                        class="berkas-btn berkas-btn-outline js-berkas-link"
                        data-toggle="modal"
                        data-target="#berkasLinkModal"
                        data-jenis-id="<?= $jenis_id ?>"
                        data-jenis-nama="<?= html_escape($jenis_nama) ?>">
                    <i class="fab fa-google-drive"></i> <?= $is_filled ? 'Tambah Tautan Drive' : 'Tautan Drive' ?>
                </button>
            </div>
        <?php endif; ?>
    </div>
    <?php
};
?>
<div id="pegawaiBerkasSection"
     class="pgw-card berkas-panel"
     data-id-pegawai="<?= (int) $pegawai->id_pegawai ?>"
     data-upload-url="<?= html_escape(site_url('pegawai_berkas/upload')) ?>"
     data-link-url="<?= html_escape(site_url('pegawai_berkas/link')) ?>"
     data-hapus-url="<?= html_escape(site_url('pegawai_berkas/hapus')) ?>"
     data-csrf-name="<?= html_escape($this->security->get_csrf_token_name()) ?>"
     data-csrf-hash="<?= html_escape($this->security->get_csrf_hash()) ?>">

    <div class="berkas-head">
        <div class="berkas-head-main">
            <div class="berkas-head-icon"><i class="fas fa-folder-open"></i></div>
            <div>
                <h5>Berkas Pegawai</h5>
                <p>Kelengkapan dokumen pegawai berupa file PDF atau tautan Google Drive. Setiap jenis dapat memiliki lebih dari satu berkas.</p>
            </div>
        </div>
        <div class="berkas-head-actions">
            <?php if ($show_master_link): ?>
                <a class="berkas-link-manage" href="<?= site_url('jenis_berkas_pegawai') ?>">
                    <i class="fas fa-sliders-h"></i> Kelola Jenis Berkas
                </a>
            <?php endif; ?>
            <span class="berkas-summary <?= $total_active > 0 ? ($is_complete ? 'is-complete' : ($total_filled > 0 ? 'is-partial' : '')) : '' ?>">
                <?php if ($total_active > 0): ?>
                    <i class="fas <?= $is_complete ? 'fa-check-circle' : 'fa-file-alt' ?>"></i>
                    <?= $total_filled ?> / <?= $total_active ?> jenis
                    &middot;
                    <?= $is_complete ? 'Lengkap' : 'Belum lengkap' ?>
                <?php else: ?>
                    <i class="fas fa-info-circle"></i> Belum ada jenis aktif
                <?php endif; ?>
            </span>
        </div>
    </div>

    <div class="berkas-body">
        <?php if ($flash !== ''): ?>
            <div class="berkas-alert <?= $flash_type === 'error' ? 'is-error' : 'is-success' ?>">
                <i class="fas <?= $flash_type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i>
                <span><?= html_escape($flash) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($total_active === 0): ?>
            <div class="berkas-empty-panel">
                <i class="fas fa-list-alt"></i>
                Belum ada jenis berkas aktif. <?= $show_master_link ? 'Silakan tambahkan atau aktifkan jenis berkas melalui menu Kelola Jenis Berkas.' : 'Hubungi HRD/Admin untuk mengatur jenis berkas pegawai.' ?>
            </div>
        <?php else: ?>
            <div class="berkas-progress-wrap">
                <div class="berkas-progress-top">
                    <span>Kelengkapan Berkas</span>
                    <span><?= $total_filled ?> dari <?= $total_active ?> jenis terisi (<?= $percent ?>%)</span>
                </div>
                <div class="berkas-progress">
                    <div class="berkas-progress-bar <?= $is_complete ? 'is-complete' : '' ?>" style="width: <?= $percent ?>%;"></div>
                </div>
            </div>

            <div class="berkas-cards">
                <?php foreach ($cards as $card): ?>
                    <?php $render_card($card, FALSE); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($archive_cards)): ?>
            <div class="berkas-cards is-archive">
                <div class="berkas-section-title" style="grid-column: 1 / -1; margin-bottom: 0;">
                    <i class="fas fa-archive"></i> Arsip Jenis Berkas Nonaktif
                </div>
                <?php foreach ($archive_cards as $card): ?>
                    <?php $render_card($card, TRUE); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
