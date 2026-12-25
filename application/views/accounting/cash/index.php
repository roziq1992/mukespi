<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Transaksi Kas & Bank</div>
            <div class="page-subtitle">Penerimaan, pengeluaran, dan transfer antar rekening dengan jurnal otomatis</div>
        </div>
        <a href="<?=site_url('accounting/cash/create');?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Transaksi Baru</a>
    </div>

    <div class="row mb-3">
        <?php foreach ($accounts as $a) { $bal = isset($balances[(int) $a->id]) ? $balances[(int) $a->id] : 0; ?>
            <div class="col-xl-3 col-md-6 mb-2">
                <div class="card stat-card" style="border-left-color:<?=$a->jenis === 'bank' ? '#4e73df' : '#1cc88a';?>;">
                    <div class="card-body py-3">
                        <div class="stat-label"><?=html_escape($a->jenis);?> - <?=html_escape($a->kode);?></div>
                        <div class="font-weight-bold text-gray-800 small"><?=html_escape($a->nama);?></div>
                        <div class="stat-value" style="font-size:1rem;"><?=accounting_money($bal);?></div>
                        <?php if ((int) $a->is_active !== 1) { ?><span class="badge badge-danger badge-soft">Nonaktif</span><?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/cash');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Cari</label>
                    <input type="text" name="q" value="<?=html_escape($filters['q']);?>" class="form-control form-control-sm" placeholder="No bukti / deskripsi / referensi">
                </div>
                <div class="col-md-2 mb-2">
                    <label>Jenis</label>
                    <select name="jenis" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="penerimaan" <?=$filters['jenis'] === 'penerimaan' ? 'selected' : '';?>>Penerimaan</option>
                        <option value="pengeluaran" <?=$filters['jenis'] === 'pengeluaran' ? 'selected' : '';?>>Pengeluaran</option>
                        <option value="transfer" <?=$filters['jenis'] === 'transfer' ? 'selected' : '';?>>Transfer</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="posted" <?=$filters['status'] === 'posted' ? 'selected' : '';?>>Posted</option>
                        <option value="void" <?=$filters['status'] === 'void' ? 'selected' : '';?>>Void</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Rekening</label>
                    <select name="cash_account_id" class="form-control form-control-sm">
                        <option value="0">Semua</option>
                        <?php foreach ($accounts as $a) { ?>
                            <option value="<?=(int) $a->id;?>" <?=(int) $filters['cash_account_id'] === (int) $a->id ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-1 mb-2">
                    <label>Mulai</label>
                    <input type="date" name="mulai" value="<?=html_escape($filters['mulai']);?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-1 mb-2">
                    <label>Sampai</label>
                    <input type="date" name="sampai" value="<?=html_escape($filters['sampai']);?>" class="form-control form-control-sm">
                </div>
                <div class="col-md-1 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>No Bukti</th>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Rekening</th>
                            <th>Akun Lawan / Tujuan</th>
                            <th>Partner</th>
                            <th class="num">Jumlah</th>
                            <th class="text-center">Status</th>
                            <th>Jurnal</th>
                            <th class="text-center no-print">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)) { ?>
                            <tr><td colspan="10" class="empty-state">Belum ada transaksi kas/bank.</td></tr>
                        <?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td><a href="<?=site_url('accounting/cash/detail/' . (int) $r->id);?>" class="account-code font-weight-bold"><?=html_escape($r->nomor_bukti);?></a></td>
                            <td><?=accounting_date_id($r->tanggal);?></td>
                            <td><span class="badge badge-light border"><?=html_escape(ucfirst($r->jenis));?></span></td>
                            <td class="small"><?=html_escape($r->cash_kode . ' - ' . $r->cash_nama);?></td>
                            <td class="small">
                                <?php if ($r->jenis === 'transfer') { ?>
                                    <i class="fas fa-arrow-right text-muted mr-1"></i><?=html_escape((string) $r->target_nama);?>
                                <?php } else { ?>
                                    <?=html_escape((string) $r->lawan_kode);?> <?=html_escape((string) $r->lawan_nama);?>
                                <?php } ?>
                            </td>
                            <td class="small"><?=html_escape((string) $r->partner_nama);?></td>
                            <td class="num"><?=accounting_money($r->jumlah);?></td>
                            <td class="text-center"><?=accounting_status_badge($r->status);?></td>
                            <td class="small">
                                <?php if ($r->journal_id) { ?>
                                    <a href="<?=site_url('accounting/journal/detail/' . (int) $r->journal_id);?>"><?=html_escape((string) $r->nomor_jurnal);?></a>
                                    <div><?=accounting_status_badge((string) $r->journal_status);?></div>
                                <?php } else { ?><span class="text-muted">-</span><?php } ?>
                            </td>
                            <td class="text-center no-print">
                                <a href="<?=site_url('accounting/cash/detail/' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">Total <?=(int) $total;?> transaksi</div>
                <div><?=$pagination;?></div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
