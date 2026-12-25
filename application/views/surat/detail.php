<?php
$steps = array(
    array('label' => 'Diajukan', 'icon' => 'fa-paper-plane'),
    array('label' => 'Diproses Sekretaris', 'icon' => 'fa-inbox'),
    array('label' => 'Sudah Diberi Nomor', 'icon' => 'fa-hashtag'),
    array('label' => 'Diteruskan ke Direktur', 'icon' => 'fa-share-square'),
    array('label' => 'Finalisasi', 'icon' => 'fa-signature')
);
$status_step = array('Diajukan' => 0, 'Diproses Sekretaris' => 1, 'Sudah Diberi Nomor' => 2, 'Diteruskan ke Direktur' => 3, 'Ditandatangani' => 4, 'Didisposisikan' => 4, 'Ditolak' => 3, 'Selesai' => 4);
$active_step = isset($status_step[$surat->status]) ? $status_step[$surat->status] : 0;
$role_id_saat_ini = (int) $this->session->userdata('role_id');
$status_bisa_proses = array('Sudah Diberi Nomor', 'Diteruskan ke Direktur');
$status_bisa_ulang = array('Ditandatangani', 'Didisposisikan', 'Selesai', 'Ditolak');
$tampil_tombol_proses = in_array($role_id_saat_ini, array(1, 4), TRUE) && (in_array($surat->status, $status_bisa_proses, TRUE) || in_array($surat->status, $status_bisa_ulang, TRUE));
$proses_ulang = in_array($surat->status, $status_bisa_ulang, TRUE);
?>
<style>
    .eo-detail { --eo-ink:#172b4d; --eo-muted:#718096; --eo-line:#e4eaf2; --eo-blue:#2563eb; --eo-green:#0f9f72; --eo-orange:#e38b27; color:var(--eo-ink); }
    .eo-hero { background:linear-gradient(135deg,#102a43 0%,#1f4e79 62%,#2c7a9d 100%); border-radius:16px; padding:28px 30px; color:#fff; position:relative; overflow:hidden; margin-bottom:22px; }
    .eo-hero:after { content:''; position:absolute; right:-55px; top:-75px; width:230px; height:230px; border:28px solid rgba(255,255,255,.08); border-radius:50%; }
    .eo-kicker { text-transform:uppercase; letter-spacing:.12em; font-size:.68rem; font-weight:800; opacity:.72; margin-bottom:8px; }
    .eo-hero h1 { font-size:1.55rem; line-height:1.3; margin:0 0 14px; font-weight:800; max-width:760px; }
    .eo-hero-meta { display:flex; flex-wrap:wrap; gap:8px 22px; font-size:.82rem; opacity:.9; }
    .eo-status { display:inline-flex; align-items:center; gap:8px; background:#fff; color:var(--eo-ink); border-radius:999px; padding:7px 13px; font-size:.76rem; font-weight:800; margin-top:20px; }
    .eo-status i { color:var(--eo-green); }
    .eo-actions { position:absolute; z-index:1; right:25px; bottom:25px; }
    .eo-actions .btn { border-radius:8px; font-size:.8rem; font-weight:700; margin-left:6px; }
    .eo-panel { background:#fff; border:1px solid var(--eo-line); border-radius:12px; box-shadow:0 5px 20px rgba(23,43,77,.06); margin-bottom:20px; overflow:hidden; }
    .eo-panel-head { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:17px 20px; border-bottom:1px solid var(--eo-line); }
    .eo-panel-head h2 { margin:0; font-size:1rem; font-weight:800; }
    .eo-panel-head p { margin:3px 0 0; color:var(--eo-muted); font-size:.75rem; }
    .eo-panel-body { padding:20px; }
    .eo-tracker { display:flex; align-items:flex-start; overflow-x:auto; padding:6px 6px 12px; }
    .eo-track-step { min-width:148px; position:relative; text-align:center; flex:1; }
    .eo-track-step:not(:last-child):after { content:''; position:absolute; top:21px; left:calc(50% + 22px); right:calc(-50% + 22px); height:3px; background:var(--eo-line); }
    .eo-track-step.done:not(:last-child):after { background:var(--eo-green); }
    .eo-track-icon { position:relative; z-index:1; width:43px; height:43px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; background:#f1f4f8; color:#9aa8b8; border:3px solid #fff; box-shadow:0 0 0 1px var(--eo-line); }
    .eo-track-step.done .eo-track-icon { background:var(--eo-green); color:#fff; box-shadow:0 0 0 1px var(--eo-green); }
    .eo-track-step.current .eo-track-icon { background:var(--eo-blue); color:#fff; box-shadow:0 0 0 5px rgba(37,99,235,.13); }
    .eo-track-label { display:block; font-size:.72rem; line-height:1.3; color:#8a98aa; font-weight:700; padding:0 8px; }
    .eo-track-step.done .eo-track-label,.eo-track-step.current .eo-track-label { color:var(--eo-ink); }
    .eo-info-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; }
    .eo-info { background:#f7f9fc; border-radius:9px; padding:13px 15px; min-height:70px; }
    .eo-info-label { display:block; font-size:.66rem; text-transform:uppercase; letter-spacing:.06em; color:var(--eo-muted); font-weight:800; margin-bottom:5px; }
    .eo-info-value { display:block; font-size:.88rem; font-weight:700; word-break:break-word; }
    .eo-file-list { display:flex; flex-wrap:wrap; gap:8px; margin:0; padding:0; list-style:none; }
    .eo-file { display:inline-flex; align-items:center; gap:8px; border:1px solid var(--eo-line); border-radius:8px; padding:9px 11px; color:#28527a; font-size:.78rem; font-weight:700; text-decoration:none; background:#fbfcfe; }
    .eo-file:hover { border-color:var(--eo-blue); color:var(--eo-blue); text-decoration:none; }
    .eo-file i { color:#e05252; font-size:1rem; }
    .eo-timeline { position:relative; padding-left:30px; }
    .eo-timeline:before { content:''; position:absolute; left:8px; top:5px; bottom:5px; width:2px; background:#dce6f0; }
    .eo-event { position:relative; padding:0 0 22px; }
    .eo-event:last-child { padding-bottom:0; }
    .eo-event:before { content:''; position:absolute; left:-27px; top:2px; width:14px; height:14px; border-radius:50%; background:var(--eo-blue); border:3px solid #dceafe; }
    .eo-event-title { font-size:.86rem; font-weight:800; }
    .eo-event-meta { color:var(--eo-muted); font-size:.72rem; margin:3px 0 5px; }
    .eo-event-note { color:#52657d; font-size:.8rem; line-height:1.5; }
    .eo-disposition { border-left:3px solid var(--eo-orange); background:#fffaf3; border-radius:0 8px 8px 0; padding:12px 14px; margin-bottom:10px; font-size:.8rem; line-height:1.5; }
    .eo-disposition strong { font-size:.82rem; }
    .eo-empty { color:var(--eo-muted); font-size:.82rem; }
    @media (max-width:768px) { .eo-hero { padding:22px 19px; } .eo-hero h1 { font-size:1.2rem; } .eo-actions { position:static; margin-top:16px; } .eo-actions .btn { margin:0 5px 0 0; } .eo-info-grid { grid-template-columns:1fr 1fr; } .eo-panel-body { padding:15px; } }
    @media (max-width:480px) { .eo-info-grid { grid-template-columns:1fr; } .eo-track-step { min-width:125px; } }
</style>

<div class="container-fluid eo-detail">
    <div class="eo-hero">
        <div class="eo-kicker">E-OFFICE RSA / Tracking Surat #<?php echo (int) $surat->id; ?></div>
        <h1><?php echo html_escape($surat->perihal); ?></h1>
        <div class="eo-hero-meta"><span><i class="fas fa-map-marker-alt mr-1"></i><?php echo html_escape($surat->tujuan); ?></span><span><i class="far fa-calendar-alt mr-1"></i><?php echo html_escape($surat->tanggal_pengajuan); ?></span><span><i class="fas fa-tag mr-1"></i><?php echo ucfirst(html_escape($surat->jenis)); ?></span></div>
        <div class="eo-status"><i class="fas fa-circle"></i><?php echo html_escape($surat->status); ?></div>
        <div class="eo-actions"><a href="<?php echo site_url('surat'); ?>" class="btn btn-light"><i class="fas fa-arrow-left"></i> Kembali</a><?php if ($tampil_tombol_proses): ?><a href="<?php echo site_url('surat_direktur/proses/' . $surat->id); ?>" class="btn btn-<?php echo $proses_ulang ? 'warning' : 'primary'; ?>"><i class="fas fa-<?php echo $proses_ulang ? 'redo' : 'arrow-right'; ?>"></i> <?php echo $proses_ulang ? 'Proses Ulang' : 'Proses'; ?></a><?php endif; ?><?php if ((int) $surat->id_pemohon === (int) $this->session->userdata('id') && in_array($surat->status, array('Diajukan', 'Ditolak'), TRUE)): ?><a href="<?php echo site_url('surat/edit/' . $surat->id); ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a><?php endif; ?><?php if (in_array((int) $this->session->userdata('role_id'), array(1, 5), TRUE)): ?><form method="post" action="<?php echo site_url('surat/hapus/' . $surat->id); ?>" onsubmit="return confirm('Hapus surat ini beserta seluruh riwayat dan file? Penghapusan akan tercatat atas nama Anda.');" style="display:inline"><button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Hapus</button></form><?php endif; ?></div>
    </div>

    <?php if ($surat->status === 'Ditolak'): ?>
    <div class="alert alert-danger d-flex align-items-start" role="alert">
        <i class="fas fa-times-circle mr-2" style="font-size:1.2rem;"></i>
        <div>
            <strong>Surat ditolak oleh Direktur.</strong>
            <?php if (isset($surat->alasan_tolak) && $surat->alasan_tolak !== ''): ?><div class="mt-1">Alasan: <?php echo html_escape($surat->alasan_tolak); ?></div><?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="eo-panel"><div class="eo-panel-head"><div><h2>Progress Pengajuan</h2><p>Perjalanan surat dari pengajuan hingga finalisasi</p></div><span class="badge badge-<?php echo surat_status_class($surat->status); ?>">Status aktif</span></div><div class="eo-panel-body"><div class="eo-tracker"><?php foreach ($steps as $index => $step): ?><div class="eo-track-step <?php echo $index < $active_step ? 'done' : ''; ?> <?php echo $index === $active_step ? 'current done' : ''; ?>"><div class="eo-track-icon"><i class="fas <?php echo $step['icon']; ?>"></i></div><span class="eo-track-label"><?php echo $step['label']; ?></span></div><?php endforeach; ?></div></div></div>

    <div class="eo-panel"><div class="eo-panel-head"><div><h2>Informasi Surat</h2><p>Ringkasan metadata dan dokumen terkait</p></div></div><div class="eo-panel-body"><div class="eo-info-grid"><div class="eo-info"><span class="eo-info-label">Nomor Surat</span><span class="eo-info-value"><?php echo html_escape($surat->no_surat ?: 'Belum bernomor'); ?></span></div><div class="eo-info"><span class="eo-info-label">Pemohon</span><span class="eo-info-value"><?php echo html_escape(isset($surat->pemohon) ? $surat->pemohon : '-'); ?></span></div><div class="eo-info"><span class="eo-info-label">Update Terakhir</span><span class="eo-info-value"><?php echo html_escape($surat->updated_at); ?></span></div></div><?php $final_ready = in_array($surat->status, array('Ditandatangani', 'Didisposisikan', 'Selesai'), TRUE); ?>
<div class="mt-3"><span class="eo-info-label">Dokumen Surat</span>
<?php if ($role === 'user'): ?>
    <ul class="eo-file-list">
        <?php if ($final_ready && ($surat->file_final || $surat->file_ber_nomor)): ?>
            <li><a class="eo-file" href="<?php echo site_url('surat/download/' . $surat->id . '/final'); ?>"><i class="fas fa-file-signature"></i> Dokumen Final</a></li>
            <li><button type="button" class="btn btn-sm btn-outline-primary" onclick="bukaModalPasrdi('surat_final', <?php echo (int) $surat->id; ?>)"><i class="fas fa-upload mr-1"></i> Unggah Dokumen Final ke SI PASRDI</button></li>
        <?php endif; ?>
    </ul>
    <?php if ($surat->status === 'Ditolak'): ?>
        <small class="text-muted d-block mt-2"><i class="fas fa-lock mr-1"></i> Surat ditolak oleh Direktur. Dokumen final tidak tersedia untuk diunduh.</small>
    <?php elseif (!$final_ready): ?>
        <small class="text-muted d-block mt-2"><i class="fas fa-clock mr-1"></i> Dokumen final akan tersedia untuk diunduh setelah surat ditandatangani atau didisposisikan oleh Direktur.</small>
    <?php elseif (!($surat->file_final || $surat->file_ber_nomor)): ?>
        <small class="text-muted d-block mt-2"><i class="fas fa-clock mr-1"></i> Dokumen final sedang disiapkan.</small>
    <?php else: ?>
        <small class="text-muted d-block mt-2"><i class="fas fa-check-circle mr-1"></i> Dokumen final telah tersedia dan dapat diunduh.</small>
    <?php endif; ?>
<?php else: ?>
    <ul class="eo-file-list">
        <?php if ($surat->file_draft): ?><li><a class="eo-file" href="<?php echo site_url('surat/download/' . $surat->id . '/draft'); ?>"><i class="fas fa-file-word"></i> Draft</a></li><?php endif; ?>
        <?php if ($surat->file_ber_nomor): ?><li><a class="eo-file" href="<?php echo site_url('surat/download/' . $surat->id . '/numbered'); ?>"><i class="fas fa-file-alt"></i> Bernomor</a></li><?php endif; ?>
        <?php if ($surat->file_final): ?><li><a class="eo-file" href="<?php echo site_url('surat/download/' . $surat->id . '/final'); ?>"><i class="fas fa-file-signature"></i> Final</a></li><?php endif; ?>
    </ul>
    <?php if ($surat->file_final || $surat->file_ber_nomor): ?>
        <div class="mt-2"><button type="button" class="btn btn-sm btn-outline-primary" onclick="bukaModalPasrdi('surat_final', <?php echo (int) $surat->id; ?>)"><i class="fas fa-upload mr-1"></i> Unggah Dokumen Final ke SI PASRDI</button></div>
    <?php endif; ?>
<?php endif; ?>
</div><?php if ($lampiran): ?><div class="mt-3"><span class="eo-info-label">Lampiran</span><ul class="eo-file-list"><?php foreach ($lampiran as $file): ?><li><a class="eo-file" href="<?php echo site_url('surat/lampiran/' . $file->id); ?>"><i class="fas fa-paperclip"></i> <?php echo html_escape($file->nama_file); ?></a></li><?php endforeach; ?></ul></div><?php endif; ?></div></div>

    <div class="row"><div class="col-lg-7"><div class="eo-panel"><div class="eo-panel-head"><div><h2>Riwayat Aktivitas</h2><p>Catatan perubahan status surat</p></div><i class="fas fa-route text-primary"></i></div><div class="eo-panel-body"><div class="eo-timeline"><?php if (!$logs): ?><div class="eo-empty">Belum ada riwayat aktivitas.</div><?php endif; ?><?php foreach ($logs as $log): ?><div class="eo-event"><div class="eo-event-title"><?php echo html_escape($log->aksi); ?></div><div class="eo-event-meta"><i class="fas fa-user-circle mr-1"></i><?php echo html_escape($log->user_name ?: 'System'); ?> <span class="mx-1">·</span> <?php echo html_escape($log->created_at); ?></div><?php if ($log->keterangan): ?><div class="eo-event-note"><?php echo html_escape($log->keterangan); ?></div><?php endif; ?></div><?php endforeach; ?></div></div></div></div><div class="col-lg-5"><div class="eo-panel"><div class="eo-panel-head"><div><h2>Disposisi</h2><p>Instruksi dan tindak lanjut</p></div><i class="fas fa-share text-warning"></i></div><div class="eo-panel-body"><?php if (!$disposisi): ?><div class="eo-empty">Belum ada disposisi.</div><?php endif; ?><?php foreach ($disposisi as $item): ?><div class="eo-disposition"><strong><?php echo html_escape($item->dari_nama); ?> &rarr; <?php echo html_escape($item->ke_nama ?: $item->ke_bagian); ?></strong><?php if ($item->ke_jabatan): ?><br><small class="text-muted"><?php echo html_escape($item->ke_jabatan); ?></small><?php endif; ?><br><?php echo html_escape($item->catatan); ?><br><span class="badge badge-secondary mt-1"><?php echo html_escape($item->status); ?></span><?php if ($item->status !== 'Selesai' && ((int) $item->ke_user === (int) $this->session->userdata('id') || (int) $this->session->userdata('role_id') === 1)): ?><form method="post" action="<?php echo site_url('surat/disposisi/selesai/' . $item->id); ?>" class="mt-2"><button class="btn btn-sm btn-success"><i class="fas fa-check"></i> Tandai Selesai</button></form><?php endif; ?></div><?php endforeach; ?></div></div></div></div>
</div>

<!-- ================= MODAL UNGGAH DOKUMEN KE SI PASRDI ================= -->
<div class="modal fade" id="modalPasrdi" tabindex="-1" role="dialog" aria-labelledby="modalPasrdiLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header" style="background:#102a43; color:#fff;">
                <h5 class="modal-title" id="modalPasrdiLabel"><i class="fas fa-upload mr-2"></i>Unggah Dokumen ke SI PASRDI</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" style="color:#fff;">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="small font-weight-bold">Dokumen dari SI Office</label>
                    <select id="pasrdiDokumen" class="form-control"><option value="">Memuat dokumen...</option></select>
                    <small class="text-muted">Hanya PDF/JPG maksimal 5 MB. Dokumen asli pada modul surat tidak diubah atau dihapus.</small>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Pokja</label>
                    <select id="pasrdiPokja" class="form-control"><option value="">-- Pilih Pokja --</option></select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Standar</label>
                    <select id="pasrdiStandar" class="form-control" disabled><option value="">-- Pilih Standar --</option></select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">EP (Elemen Penilaian)</label>
                    <select id="pasrdiEp" class="form-control" disabled><option value="">-- Pilih EP --</option></select>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Keterangan (opsional)</label>
                    <input type="text" id="pasrdiKeterangan" class="form-control" maxlength="255" placeholder="Keterangan tambahan">
                </div>
                <div id="pasrdiStatus" class="alert" style="display:none;" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="pasrdiBtnUpload" style="background:#102a43; border:none;">
                    <i class="fas fa-upload mr-1"></i> Unggah ke SI PASRDI
                </button>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function () {
    var $ = window.jQuery;
    if (!$) return;

    var SURAT_ID = <?php echo (int) $surat->id; ?>;
    var URL_DOKUMEN = <?php echo json_encode(site_url('surat/pasrdi_dokumen/' . (int) $surat->id)); ?>;
    var URL_POKJA = <?php echo json_encode(site_url('penilaian_ep/pasrdi_pokja')); ?>;
    var URL_STANDAR = <?php echo json_encode(site_url('penilaian_ep/pasrdi_standar')); ?>;
    var URL_EP = <?php echo json_encode(site_url('penilaian_ep/pasrdi_ep')); ?>;
    var URL_UPLOAD = <?php echo json_encode(site_url('penilaian_ep/upload_dari_surat')); ?>;
    var CSRF_ON = <?php echo config_item('csrf_protection') ? 'true' : 'false'; ?>;
    var CSRF_NAME = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
    var CSRF_HASH = <?php echo json_encode($this->security->get_csrf_hash()); ?>;
    var pendingRef = null;

    function isiSelect($select, rows, placeholder) {
        $select.empty().append($('<option>').val('').text(placeholder));
        (rows || []).forEach(function (row) {
            $select.append($('<option>').val(row.id).text(row.label));
        });
    }

    function tampilStatus(type, message) {
        var $box = $('#pasrdiStatus');
        $box.removeClass('alert-success alert-danger alert-warning alert-info')
            .addClass('alert-' + type)
            .text(message || '')
            .show();
    }

    function resetDiBawahPokja() {
        isiSelect($('#pasrdiStandar'), [], '-- Pilih Standar --');
        isiSelect($('#pasrdiEp'), [], '-- Pilih EP --');
        $('#pasrdiStandar').prop('disabled', true);
        $('#pasrdiEp').prop('disabled', true);
    }

    function muatDokumen(callback) {
        var $select = $('#pasrdiDokumen');
        $select.empty().append($('<option>').val('').text('Memuat dokumen...'));
        $.ajax({
            url: URL_DOKUMEN,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                $select.empty().append($('<option>').val('').text('-- Pilih Dokumen --'));
                if (!res || !res.status) {
                    tampilStatus('danger', (res && res.message) ? res.message : 'Gagal memuat dokumen surat.');
                    return;
                }
                (res.data.dokumen || []).forEach(function (doc) {
                    var ext = (doc.ext || '').toLowerCase();
                    var didukung = ['pdf', 'jpg', 'jpeg'].indexOf(ext) > -1;
                    var label = doc.label;
                    if (!doc.exists) label += ' (file tidak ditemukan)';
                    else if (!didukung) label += ' (format .' + ext + ' tidak didukung SI PASRDI)';
                    $select.append($('<option>')
                        .val(doc.source_ref_type + '|' + doc.source_ref_id)
                        .text(label)
                        .prop('disabled', !doc.exists || !didukung));
                });
                var $enabled = $select.find('option').filter(function () {
                    return this.value !== '' && !this.disabled;
                });
                var punyaPending = pendingRef && $select.find('option').filter(function () {
                    return this.value === pendingRef && !this.disabled;
                }).length;
                if (punyaPending) {
                    $select.val(pendingRef);
                } else if ($enabled.length) {
                    $select.val($enabled.first().val());
                }
                if (typeof callback === 'function') callback();
            },
            error: function () {
                $select.empty().append($('<option>').val('').text('-- Gagal memuat dokumen --'));
                tampilStatus('danger', 'Terjadi kesalahan saat memuat dokumen surat.');
            }
        });
    }

    window.bukaModalPasrdi = function (refType, refId) {
        pendingRef = refType + '|' + refId;
        $('#pasrdiStatus').hide().text('');
        $('#pasrdiKeterangan').val('');
        isiSelect($('#pasrdiPokja'), [], '-- Pilih Pokja --');
        resetDiBawahPokja();
        $('#modalPasrdi').modal('show');

        muatDokumen();

        $.ajax({
            url: URL_POKJA,
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (!res || !res.status) {
                    tampilStatus('danger', (res && res.message) ? res.message : 'Gagal memuat daftar Pokja.');
                    return;
                }
                isiSelect($('#pasrdiPokja'), res.data || [], '-- Pilih Pokja --');
            },
            error: function () {
                tampilStatus('danger', 'Terjadi kesalahan saat memuat daftar Pokja.');
            }
        });
    };

    $('#pasrdiPokja').on('change', function () {
        var idPokja = $(this).val();
        resetDiBawahPokja();
        if (!idPokja) return;
        var $standar = $('#pasrdiStandar');
        isiSelect($standar, [], 'Memuat Standar...');
        $standar.prop('disabled', true);
        $.ajax({
            url: URL_STANDAR + '/' + encodeURIComponent(idPokja),
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (!res || !res.status) {
                    isiSelect($standar, [], '-- Pilih Standar --');
                    tampilStatus('danger', (res && res.message) ? res.message : 'Gagal memuat Standar.');
                    return;
                }
                isiSelect($standar, res.data || [], '-- Pilih Standar --');
                $standar.prop('disabled', false);
            },
            error: function () {
                isiSelect($standar, [], '-- Pilih Standar --');
                tampilStatus('danger', 'Terjadi kesalahan saat memuat Standar.');
            }
        });
    });

    $('#pasrdiStandar').on('change', function () {
        var idStandar = $(this).val();
        var $ep = $('#pasrdiEp');
        isiSelect($ep, [], '-- Pilih EP --');
        $ep.prop('disabled', true);
        if (!idStandar) return;
        isiSelect($ep, [], 'Memuat EP...');
        $.ajax({
            url: URL_EP + '/' + encodeURIComponent(idStandar),
            method: 'GET',
            dataType: 'json',
            success: function (res) {
                if (!res || !res.status) {
                    isiSelect($ep, [], '-- Pilih EP --');
                    tampilStatus('danger', (res && res.message) ? res.message : 'Gagal memuat EP.');
                    return;
                }
                isiSelect($ep, res.data || [], '-- Pilih EP --');
                $ep.prop('disabled', false);
            },
            error: function () {
                isiSelect($ep, [], '-- Pilih EP --');
                tampilStatus('danger', 'Terjadi kesalahan saat memuat EP.');
            }
        });
    });

    $('#pasrdiBtnUpload').on('click', function () {
        var $btn = $(this);
        var ref = ($('#pasrdiDokumen').val() || '').split('|');
        var idPokja = $('#pasrdiPokja').val();
        var idStandar = $('#pasrdiStandar').val();
        var idEp = $('#pasrdiEp').val();

        if (ref.length !== 2 || !ref[0] || !ref[1]) {
            var $enabledDocs = $('#pasrdiDokumen option:enabled').filter(function () {
                return this.value !== '';
            });
            tampilStatus('warning', $enabledDocs.length
                ? 'Pilih dokumen terlebih dahulu.'
                : 'Dokumen final belum tersedia atau formatnya tidak didukung SI PASRDI (hanya PDF/JPG).');
            return;
        }
        if (!idPokja) { tampilStatus('warning', 'Pilih Pokja terlebih dahulu.'); return; }
        if (!idStandar) { tampilStatus('warning', 'Pilih Standar terlebih dahulu.'); return; }
        if (!idEp) { tampilStatus('warning', 'Pilih EP terlebih dahulu.'); return; }

        var fd = new FormData();
        fd.append('id_surat', SURAT_ID);
        fd.append('source_ref_type', ref[0]);
        fd.append('source_ref_id', ref[1]);
        fd.append('id_pokja', idPokja);
        fd.append('id_standar', idStandar);
        fd.append('id_ep', idEp);
        fd.append('keterangan', $('#pasrdiKeterangan').val() || '');
        if (CSRF_ON && CSRF_NAME && CSRF_HASH) fd.append(CSRF_NAME, CSRF_HASH);

        $btn.prop('disabled', true);
        tampilStatus('info', 'Memproses unggahan ke SI PASRDI...');

        $.ajax({
            url: URL_UPLOAD,
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res && res.status) {
                    tampilStatus('success', res.message || 'Dokumen berhasil diunggah ke SI PASRDI.');
                } else if (res && res.duplicate) {
                    tampilStatus('warning', res.message || 'Dokumen sudah pernah diunggah (duplikat).');
                } else {
                    tampilStatus('danger', (res && res.message) ? res.message : 'Gagal mengunggah dokumen.');
                }
            },
            error: function () {
                tampilStatus('danger', 'Terjadi kesalahan saat menghubungi server.');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });
});
</script>
