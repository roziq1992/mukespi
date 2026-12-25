<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Jurnal <?=html_escape($journal->nomor_jurnal);?> <?=accounting_status_badge($journal->status);?></div>
            <div class="page-subtitle">Dibuat <?=accounting_datetime_id($journal->created_at);?> oleh <?=html_escape((string) ($journal->dibuat_nama ?: '-'));?></div>
        </div>
        <div class="no-print">
            <a href="<?=site_url('accounting/journal/pdf/' . (int) $journal->id);?>" target="_blank" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf mr-1"></i> PDF</a>
            <a href="<?=site_url('accounting/journal');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Daftar Jurnal</a>
        </div>
    </div>

    <?php if ($journal->reversal_nomor) { ?>
        <div class="alert alert-warning small"><i class="fas fa-exchange-alt mr-1"></i> Jurnal ini telah dibalik (reversal) oleh jurnal <strong><?=html_escape($journal->reversal_nomor);?></strong>.</div>
    <?php } ?>
    <?php if ($journal->periode_status !== 'open') { ?>
        <div class="alert alert-secondary small"><i class="fas fa-lock mr-1"></i> Periode jurnal <?=html_escape((string) $journal->periode_nama);?> sudah ditutup. Jurnal tidak dapat diubah atau diproses.</div>
    <?php } ?>

    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-info-circle mr-1"></i> Informasi Jurnal</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr><th style="width:140px;">Nomor Jurnal</th><td class="account-code font-weight-bold"><?=html_escape($journal->nomor_jurnal);?></td></tr>
                        <tr><th>Tanggal</th><td><?=accounting_date_id($journal->tanggal);?></td></tr>
                        <tr><th>Periode</th><td><?=html_escape((string) $journal->periode_nama);?> <?=accounting_status_badge((string) $journal->periode_status);?></td></tr>
                        <tr><th>Sumber</th><td><span class="badge badge-light border"><?=html_escape($journal->sumber);?></span></td></tr>
                        <tr><th>Referensi</th><td><?=html_escape((string) $journal->referensi);?></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr><th style="width:140px;">Status</th><td><?=accounting_status_badge($journal->status);?></td></tr>
                        <tr><th>Dibuat Oleh</th><td><?=html_escape((string) ($journal->dibuat_nama ?: '-'));?></td></tr>
                        <tr><th>Disetujui Oleh</th><td><?=html_escape((string) ($journal->disetujui_nama ?: '-'));?></td></tr>
                        <tr><th>Tanggal Disetujui</th><td><?=accounting_datetime_id($journal->tanggal_disetujui);?></td></tr>
                        <tr><th>Deskripsi</th><td><?=html_escape($journal->deskripsi);?></td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-list mr-1"></i> Detail Debit / Kredit</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th class="text-center" style="width:40px;">#</th>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th>Keterangan</th>
                            <th>Unit</th>
                            <th>Partner</th>
                            <th>Cost Center</th>
                            <th>Referensi</th>
                            <th class="num">Debit</th>
                            <th class="num">Kredit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($details as $d) { ?>
                        <tr>
                            <td class="text-center"><?=$no++;?></td>
                            <td class="account-code"><?=html_escape($d->akun_kode);?></td>
                            <td><?=html_escape($d->akun_nama);?></td>
                            <td class="small"><?=html_escape((string) $d->keterangan);?></td>
                            <td class="small"><?=html_escape((string) $d->unit_nama);?></td>
                            <td class="small"><?=html_escape((string) $d->partner_nama);?></td>
                            <td class="small"><?=html_escape((string) $d->cost_center_nama);?></td>
                            <td class="small"><?=html_escape((string) $d->referensi);?></td>
                            <td class="num"><?=accounting_money($d->debit);?></td>
                            <td class="num"><?=accounting_money($d->kredit);?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="8" class="text-right">TOTAL</td>
                            <td class="num"><?=accounting_money($total_debit);?></td>
                            <td class="num"><?=accounting_money($total_kredit);?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <?php if ($can_edit || $can_approve || $can_reverse) { ?>
    <div class="card mb-3 no-print">
        <div class="card-header"><i class="fas fa-cogs mr-1"></i> Aksi Jurnal</div>
        <div class="card-body">
            <?php if (in_array($journal->status, array('draft', 'rejected'), TRUE) && $can_edit) { ?>
                <div class="mb-3">
                    <?php if ($journal->periode_status === 'open') { ?>
                        <a href="<?=site_url('accounting/journal/edit/' . (int) $journal->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit mr-1"></i> Ubah Jurnal</a>
                        <form method="post" action="<?=site_url('accounting/journal/submit/' . (int) $journal->id);?>" class="d-inline">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-paper-plane mr-1"></i> Ajukan untuk Persetujuan</button>
                        </form>
                    <?php } ?>
                    <form method="post" action="<?=site_url('accounting/journal/delete/' . (int) $journal->id);?>" class="d-inline" data-confirm="Hapus jurnal draft ini? Riwayat tetap tersimpan sebagai soft delete.">
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash mr-1"></i> Hapus Draft</button>
                    </form>
                </div>
            <?php } ?>

            <?php if ($journal->status === 'submitted' && $can_approve) { ?>
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <form method="post" action="<?=site_url('accounting/journal/approve/' . (int) $journal->id);?>" data-confirm="Setujui jurnal ini? Setelah approved jurnal masuk laporan dan tidak dapat diedit.">
                            <button type="submit" class="btn btn-sm btn-success btn-block"><i class="fas fa-check mr-1"></i> Setujui Jurnal</button>
                        </form>
                    </div>
                    <div class="col-md-8">
                        <form method="post" action="<?=site_url('accounting/journal/reject/' . (int) $journal->id);?>" class="form-inline">
                            <input type="text" name="alasan" class="form-control form-control-sm mr-2 mb-1" placeholder="Alasan penolakan" maxlength="500" style="min-width:220px;">
                            <button type="submit" class="btn btn-sm btn-outline-danger mb-1"><i class="fas fa-times mr-1"></i> Tolak Jurnal</button>
                        </form>
                    </div>
                </div>
            <?php } ?>

            <?php if ($journal->status === 'approved' && $can_reverse && !$reversal) { ?>
                <form method="post" action="<?=site_url('accounting/journal/reverse/' . (int) $journal->id);?>" data-confirm="Buat jurnal reversal? Jurnal asli tetap approved dan arus saldo menjadi nol.">
                    <div class="form-row align-items-end">
                        <div class="col-md-3 mb-2">
                            <label class="small font-weight-bold">Tanggal Reversal</label>
                            <input type="date" name="tanggal" value="<?=date('Y-m-d');?>" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="small font-weight-bold">Alasan Reversal</label>
                            <input type="text" name="alasan" class="form-control form-control-sm" maxlength="300" placeholder="Alasan pembalikan jurnal">
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="submit" class="btn btn-sm btn-outline-warning btn-block"><i class="fas fa-exchange-alt mr-1"></i> Buat Reversal</button>
                        </div>
                    </div>
                </form>
            <?php } ?>
            <?php if ($reversal) { ?>
                <a href="<?=site_url('accounting/journal/detail/' . (int) $reversal->id);?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-exchange-alt mr-1"></i> Lihat Jurnal Reversal <?=html_escape($reversal->nomor_jurnal);?></a>
            <?php } ?>
        </div>
    </div>
    <?php } ?>

    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-paperclip mr-1"></i> Lampiran Bukti</div>
        <div class="card-body">
            <?php if (empty($attachments)) { ?>
                <div class="text-muted small mb-2">Belum ada lampiran.</div>
            <?php } else { ?>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead><tr><th>Nama File</th><th class="text-right">Ukuran</th><th>Diunggah</th><th class="text-center no-print">Aksi</th></tr></thead>
                        <tbody>
                        <?php foreach ($attachments as $att) { ?>
                            <tr>
                                <td><a href="<?=site_url('accounting/journal/download/' . (int) $att->id);?>"><i class="fas fa-file mr-1"></i><?=html_escape($att->nama_file);?></a></td>
                                <td class="num"><?=accounting_number((float) $att->ukuran / 1024);?> KB</td>
                                <td class="small"><?=accounting_datetime_id($att->created_at);?> - <?=html_escape((string) $att->uploaded_nama);?></td>
                                <td class="text-center no-print">
                                    <?php if ($journal->status !== 'approved' && $can_edit) { ?>
                                    <form method="post" action="<?=site_url('accounting/journal/delete_attachment/' . (int) $att->id);?>" data-confirm="Hapus lampiran ini?">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
            <?php if ($journal->status !== 'approved' && $can_edit) { ?>
                <form method="post" action="<?=site_url('accounting/journal/upload/' . (int) $journal->id);?>" enctype="multipart/form-data" class="form-inline mt-2">
                    <input type="file" name="lampiran" class="form-control-file form-control-sm mr-2 mb-1" accept=".pdf,.jpg,.jpeg,.png" required>
                    <button type="submit" class="btn btn-sm btn-outline-primary mb-1"><i class="fas fa-upload mr-1"></i> Unggah Lampiran</button>
                    <span class="small text-muted ml-2">PDF/JPG/PNG maks 5 MB. Jurnal approved tidak dapat diubah lampirannya.</span>
                </form>
            <?php } ?>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-history mr-1"></i> Riwayat / Audit Log</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Waktu</th><th>Aksi</th><th>Keterangan</th><th>Pengguna</th></tr></thead>
                    <tbody>
                    <?php if (empty($logs)) { ?>
                        <tr><td colspan="4" class="empty-state">Belum ada riwayat.</td></tr>
                    <?php } ?>
                    <?php foreach ($logs as $log) { ?>
                        <tr>
                            <td class="small"><?=accounting_datetime_id($log->created_at);?></td>
                            <td><span class="badge badge-light border"><?=html_escape($log->aksi);?></span></td>
                            <td class="small"><?=html_escape((string) $log->keterangan);?></td>
                            <td class="small"><?=html_escape((string) $log->user_nama);?></td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
