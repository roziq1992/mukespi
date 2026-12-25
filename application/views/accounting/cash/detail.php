<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Transaksi <?=html_escape($trx->nomor_bukti);?> <?=accounting_status_badge($trx->status);?></div>
            <div class="page-subtitle"><?=html_escape(ucfirst($trx->jenis));?> - <?=accounting_date_id($trx->tanggal);?></div>
        </div>
        <a href="<?=site_url('accounting/cash');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Daftar Transaksi</a>
    </div>

    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-info-circle mr-1"></i> Informasi Transaksi</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr><th style="width:160px;">Nomor Bukti</th><td class="account-code font-weight-bold"><?=html_escape($trx->nomor_bukti);?></td></tr>
                        <tr><th>Tanggal</th><td><?=accounting_date_id($trx->tanggal);?></td></tr>
                        <tr><th>Jenis</th><td><?=html_escape(ucfirst($trx->jenis));?></td></tr>
                        <tr><th>Rekening</th><td><?=html_escape($trx->cash_kode . ' - ' . $trx->cash_nama);?></td></tr>
                        <tr><th>Rekening Tujuan</th><td><?=html_escape((string) ($trx->target_nama ?: '-'));?></td></tr>
                        <tr><th>Akun Lawan</th><td><?=html_escape((string) ($trx->lawan_kode ? $trx->lawan_kode . ' - ' . $trx->lawan_nama : '-'));?></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm mb-0">
                        <tr><th style="width:160px;">Jumlah</th><td class="font-weight-bold"><?=accounting_money($trx->jumlah);?></td></tr>
                        <tr><th>Partner</th><td><?=html_escape((string) ($trx->partner_nama ?: '-'));?></td></tr>
                        <tr><th>Referensi</th><td><?=html_escape((string) $trx->referensi);?></td></tr>
                        <tr><th>Deskripsi</th><td><?=html_escape($trx->deskripsi);?></td></tr>
                        <tr><th>Dibuat Oleh</th><td><?=html_escape((string) $trx->dibuat_nama);?> (<?=accounting_datetime_id($trx->created_at);?>)</td></tr>
                        <tr><th>Jurnal Otomatis</th><td>
                            <?php if ($trx->journal_id) { ?>
                                <a href="<?=site_url('accounting/journal/detail/' . (int) $trx->journal_id);?>" class="font-weight-bold"><?=html_escape((string) $trx->nomor_jurnal);?></a>
                                <?=accounting_status_badge((string) $trx->journal_status);?>
                            <?php } else { ?><span class="text-muted">-</span><?php } ?>
                        </td></tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php if ($can_void) { ?>
    <div class="card mb-3 no-print">
        <div class="card-header"><i class="fas fa-ban mr-1"></i> Void Transaksi</div>
        <div class="card-body">
            <form method="post" action="<?=site_url('accounting/cash/void/' . (int) $trx->id);?>" class="form-inline" data-confirm="Void transaksi ini? Jika jurnal sudah approved, sistem membuat jurnal reversal otomatis.">
                <input type="text" name="alasan" class="form-control form-control-sm mr-2 mb-1" placeholder="Alasan void" maxlength="300" style="min-width:280px;">
                <button type="submit" class="btn btn-sm btn-outline-danger mb-1"><i class="fas fa-ban mr-1"></i> Void Transaksi</button>
            </form>
            <div class="small text-muted mt-2">Void tidak menghapus data. Jurnal yang sudah approved akan dibalik dengan reversal; jurnal yang belum approved akan ditolak dan soft delete.</div>
        </div>
    </div>
    <?php } ?>
</div>
<?php $this->load->view('accounting/_script'); ?>
