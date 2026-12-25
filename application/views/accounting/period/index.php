<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Periode Akuntansi</div>
            <div class="page-subtitle">Kelola tahun fiskal dan periode bulanan; jurnal hanya dapat diposting pada periode berstatus terbuka</div>
        </div>
        <?php if ($can_manage) { ?>
            <a href="<?=site_url('accounting/period/create');?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Buat Tahun Fiskal</a>
        <?php } ?>
    </div>

    <div class="row mb-3">
        <div class="col-md-3 mb-2"><div class="card stat-card"><div class="card-body py-3"><div class="stat-label">Total Periode</div><div class="stat-value"><?=(int) $summary['total'];?></div></div></div></div>
        <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#1cc88a;"><div class="card-body py-3"><div class="stat-label">Periode Terbuka</div><div class="stat-value"><?=(int) $summary['open'];?></div></div></div></div>
        <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#858796;"><div class="card-body py-3"><div class="stat-label">Periode Ditutup</div><div class="stat-value"><?=(int) $summary['closed'];?></div></div></div></div>
        <div class="col-md-3 mb-2">
            <div class="card stat-card" style="border-left-color:<?=!empty($summary['current']) && $summary['current']->status === 'open' ? '#1cc88a' : '#e74a3b';?>;">
                <div class="card-body py-3">
                    <div class="stat-label">Periode Hari Ini</div>
                    <?php if (!empty($summary['current'])) { ?>
                        <div class="font-weight-bold text-gray-800"><?=html_escape($summary['current']->nama);?></div>
                        <div class="small"><?=accounting_date_id($summary['current']->tanggal_mulai);?> s/d <?=accounting_date_id($summary['current']->tanggal_selesai);?> <?=accounting_status_badge($summary['current']->status);?></div>
                    <?php } else { ?>
                        <div class="small text-danger">Belum ada periode untuk tanggal hari ini.</div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/period');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Tahun Fiskal</label>
                    <select name="fiscal_year_id" class="form-control form-control-sm">
                        <option value="0">Semua</option>
                        <?php foreach ($fiscal_years as $fy) { ?>
                            <option value="<?=(int) $fy->id;?>" <?=(int) $filters['fiscal_year_id'] === (int) $fy->id ? 'selected' : '';?>><?=html_escape($fy->kode . ' - ' . $fy->nama);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Tahun</label>
                    <input type="number" name="tahun" value="<?=$filters['tahun'] > 0 ? (int) $filters['tahun'] : '';?>" class="form-control form-control-sm" min="2000" max="2100" placeholder="cth: <?=date('Y');?>">
                </div>
                <div class="col-md-2 mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="open" <?=$filters['status'] === 'open' ? 'selected' : '';?>>Terbuka</option>
                        <option value="closed" <?=$filters['status'] === 'closed' ? 'selected' : '';?>>Ditutup</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Filter</button>
                    <a href="<?=site_url('accounting/period');?>" class="btn btn-sm btn-light border">Reset</a>
                </div>
            </form>

            <div class="alert alert-info small">
                <i class="fas fa-info-circle mr-1"></i> Penutupan periode harus berurutan dari periode paling awal. Periode tidak dapat ditutup bila masih ada jurnal draft/submitted/rejected atau periode sebelumnya belum ditutup.
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Periode</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Tahun Fiskal</th>
                            <th class="text-center">Status</th>
                            <th>Ditutup</th>
                            <?php if ($can_manage) { ?><th class="text-center no-print">Aksi</th><?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($periods)) { ?>
                            <tr><td colspan="<?=$can_manage ? 8 : 7;?>" class="empty-state">Belum ada periode akuntansi.</td></tr>
                        <?php } ?>
                        <?php foreach ($periods as $p) { ?>
                        <tr>
                            <td class="account-code"><?=html_escape($p->kode);?></td>
                            <td><?=html_escape($p->nama);?></td>
                            <td><?=accounting_date_id($p->tanggal_mulai);?></td>
                            <td><?=accounting_date_id($p->tanggal_selesai);?></td>
                            <td class="small"><?=html_escape((string) $p->fiscal_kode);?> <?=html_escape((string) $p->fiscal_nama);?></td>
                            <td class="text-center"><?=accounting_status_badge($p->status);?></td>
                            <td class="small"><?=$p->closed_at ? accounting_datetime_id($p->closed_at) : '-';?></td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center no-print">
                                <?php if ($p->status === 'open') { ?>
                                    <form method="post" action="<?=site_url('accounting/period/close/' . (int) $p->id);?>" data-confirm="Tutup periode <?=html_escape($p->nama);?>? Setelah ditutup jurnal tidak dapat ditambah/diubah pada periode ini.">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-lock mr-1"></i> Tutup</button>
                                    </form>
                                <?php } else { ?>
                                    <form method="post" action="<?=site_url('accounting/period/open/' . (int) $p->id);?>" data-confirm="Buka kembali periode <?=html_escape($p->nama);?>?">
                                        <button type="submit" class="btn btn-sm btn-outline-success"><i class="fas fa-lock-open mr-1"></i> Buka</button>
                                    </form>
                                <?php } ?>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
