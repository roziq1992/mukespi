<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Rekonsiliasi Bank</div>
            <div class="page-subtitle">Membandingkan saldo buku akun bank dengan saldo rekening koran</div>
        </div>
        <a href="<?=site_url('accounting/bank/create');?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Rekonsiliasi Baru</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/bank');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Rekening Bank</label>
                    <select name="cash_account_id" class="form-control form-control-sm">
                        <option value="0">Semua</option>
                        <?php foreach ($accounts as $a) { ?>
                            <option value="<?=(int) $a->id;?>" <?=(int) $filters['cash_account_id'] === (int) $a->id ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="draft" <?=$filters['status'] === 'draft' ? 'selected' : '';?>>Draft</option>
                        <option value="selesai" <?=$filters['status'] === 'selesai' ? 'selected' : '';?>>Selesai</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Mulai</label>
                    <input type="date" name="mulai" value="<?=html_escape($filters['mulai']);?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 mb-2">
                    <label>Sampai</label>
                    <input type="date" name="sampai" value="<?=html_escape($filters['sampai']);?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Filter</button>
                    <a href="<?=site_url('accounting/bank');?>" class="btn btn-sm btn-light border">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Rekening</th>
                            <th>Periode Rekonsiliasi</th>
                            <th class="num">Saldo Buku</th>
                            <th class="num">Saldo Statement</th>
                            <th class="num">Selisih</th>
                            <th class="text-center">Status</th>
                            <th>Periode Akuntansi</th>
                            <th>Dibuat</th>
                            <th class="text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)) { ?>
                            <tr><td colspan="9" class="empty-state">Belum ada rekonsiliasi bank.</td></tr>
                        <?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td><span class="account-code"><?=html_escape($r->cash_kode);?></span><div class="small font-weight-bold"><?=html_escape($r->cash_nama);?></div></td>
                            <td><?=accounting_date_id($r->tanggal_mulai);?> s/d <?=accounting_date_id($r->tanggal_selesai);?></td>
                            <td class="num"><?=accounting_money($r->saldo_buku);?></td>
                            <td class="num"><?=accounting_money($r->saldo_statement);?></td>
                            <td class="num <?=abs((float) $r->selisih) < 0.005 ? 'text-success' : 'text-danger';?>"><?=accounting_money($r->selisih);?></td>
                            <td class="text-center"><?=accounting_status_badge($r->status);?></td>
                            <td class="small"><?=html_escape((string) $r->periode_nama);?></td>
                            <td class="small"><?=html_escape((string) $r->dibuat_nama);?></td>
                            <td class="text-center no-print">
                                <a href="<?=site_url('accounting/bank/detail/' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">Total <?=(int) $total;?> rekonsiliasi</div>
                <div><?=$pagination;?></div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
