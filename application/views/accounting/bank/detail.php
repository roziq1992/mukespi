<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Rekonsiliasi <?=html_escape($rec->cash_nama);?> <?=accounting_status_badge($rec->status);?></div>
            <div class="page-subtitle"><?=accounting_date_id($rec->tanggal_mulai);?> s/d <?=accounting_date_id($rec->tanggal_selesai);?></div>
        </div>
        <div class="no-print">
            <?php if ($is_draft) { ?>
                <form method="post" action="<?=site_url('accounting/bank/complete/' . (int) $rec->id);?>" class="d-inline" data-confirm="Tandai rekonsiliasi ini selesai? Setelah selesai item tidak dapat diubah.">
                    <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-check mr-1"></i> Tandai Selesai</button>
                </form>
            <?php } ?>
            <a href="<?=site_url('accounting/bank');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-3 mb-2"><div class="card stat-card"><div class="card-body py-3"><div class="stat-label">Saldo Buku</div><div class="stat-value" style="font-size:1rem;"><?=accounting_money($rec->saldo_buku);?></div></div></div></div>
        <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#1cc88a;"><div class="card-body py-3"><div class="stat-label">Saldo Statement</div><div class="stat-value" style="font-size:1rem;"><?=accounting_money($rec->saldo_statement);?></div></div></div></div>
        <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:<?=abs((float) $rec->selisih) < 0.005 ? '#1cc88a' : '#e74a3b';?>;"><div class="card-body py-3"><div class="stat-label">Selisih</div><div class="stat-value <?=abs((float) $rec->selisih) < 0.005 ? 'text-success' : 'text-danger';?>" style="font-size:1rem;"><?=accounting_money($rec->selisih);?></div></div></div></div>
        <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#f6c23e;"><div class="card-body py-3"><div class="stat-label">Periode Akuntansi</div><div class="stat-value" style="font-size:.95rem;"><?=html_escape((string) $rec->periode_nama);?></div></div></div></div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-info-circle mr-1"></i> Informasi Rekonsiliasi</div>
        <div class="card-body">
            <table class="table table-sm mb-0">
                <tr><th style="width:200px;">Rekening</th><td><?=html_escape($rec->cash_kode . ' - ' . $rec->cash_nama);?> <?=html_escape((string) $rec->nomor_rekening);?></td></tr>
                <tr><th>Bank</th><td><?=html_escape((string) $rec->nama_bank);?></td></tr>
                <tr><th>Dibuat Oleh</th><td><?=html_escape((string) $rec->dibuat_nama);?> - <?=accounting_datetime_id($rec->created_at);?></td></tr>
                <tr><th>Catatan</th><td><?=nl2br(html_escape((string) $rec->catatan));?></td></tr>
                <tr><th>Rekap Item</th><td class="small">Cocok buku: <?=accounting_money($sum_buku);?> | Cocok bank: <?=accounting_money($sum_bank);?> | Belum cocok: <?=accounting_money($sum_belum);?></td></tr>
            </table>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><i class="fas fa-list mr-1"></i> Item Rekonsiliasi</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead><tr><th>Tanggal</th><th>Keterangan</th><th>Tipe</th><th>Referensi</th><th class="num">Jumlah</th><th class="text-center">Status Cocok</th><?php if ($is_draft) { ?><th class="text-center no-print">Aksi</th><?php } ?></tr></thead>
                    <tbody>
                        <?php if (empty($items)) { ?>
                            <tr><td colspan="<?=$is_draft ? 7 : 6;?>" class="empty-state">Belum ada item rekonsiliasi.</td></tr>
                        <?php } ?>
                        <?php foreach ($items as $it) { ?>
                        <tr>
                            <td><?=accounting_date_id($it->tanggal);?></td>
                            <td><?=html_escape($it->keterangan);?></td>
                            <td><span class="badge badge-light border"><?=html_escape($it->tipe === 'bank' ? 'Bank' : 'Buku');?></span></td>
                            <td class="small"><?=html_escape((string) $it->referensi);?></td>
                            <td class="num"><?=accounting_money($it->jumlah);?></td>
                            <td class="text-center"><?php if ((int) $it->is_matched === 1) { ?><span class="badge badge-success badge-soft">Cocok</span><?php } else { ?><span class="badge badge-warning badge-soft">Belum</span><?php } ?></td>
                            <?php if ($is_draft) { ?>
                            <td class="text-center no-print">
                                <form method="post" action="<?=site_url('accounting/bank/delete_item/' . (int) $it->id);?>" data-confirm="Hapus item rekonsiliasi ini?">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php if ($is_draft) { ?>
    <div class="card mb-4 no-print">
        <div class="card-header"><i class="fas fa-plus mr-1"></i> Tambah Item Rekonsiliasi</div>
        <div class="card-body">
            <form method="post" action="<?=site_url('accounting/bank/add_item/' . (int) $rec->id);?>" class="form-row align-items-end">
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Tanggal</label>
                    <input type="date" name="tanggal" value="<?=date('Y-m-d');?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold">Keterangan <span class="text-danger">*</span></label>
                    <input type="text" name="keterangan" class="form-control form-control-sm" maxlength="255" required>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Tipe</label>
                    <select name="tipe" class="form-control form-control-sm">
                        <option value="buku">Buku</option>
                        <option value="bank">Bank</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Referensi</label>
                    <input type="text" name="referensi" class="form-control form-control-sm" maxlength="120">
                </div>
                <div class="col-md-2 mb-2">
                    <label class="small font-weight-bold">Jumlah <span class="text-danger">*</span></label>
                    <input type="text" name="jumlah" class="form-control form-control-sm text-right" inputmode="decimal" required>
                </div>
                <div class="col-md-1 mb-2">
                    <div class="form-check">
                        <input type="checkbox" name="is_matched" value="1" class="form-check-input" id="isMatched">
                        <label class="form-check-label small" for="isMatched">Cocok</label>
                    </div>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-plus mr-1"></i> Tambah Item</button>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>
</div>
<?php $this->load->view('accounting/_script'); ?>
