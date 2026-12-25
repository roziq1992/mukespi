<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Chart of Accounts (COA)</div>
            <div class="page-subtitle">Daftar akun dan struktur kode akun Rumah Sakit Airlangga</div>
        </div>
        <?php if ($can_manage) { ?>
            <a href="<?=site_url('accounting/coa/create');?>" class="btn btn-sm btn-primary"><i class="fas fa-plus mr-1"></i> Tambah Akun</a>
        <?php } ?>
    </div>

    <div class="row mb-3">
        <?php
        $stats_label = array('aset' => 'Aset', 'kewajiban' => 'Kewajiban', 'ekuitas' => 'Ekuitas', 'pendapatan' => 'Pendapatan', 'beban' => 'Beban');
        foreach ($stats_label as $key => $label) {
            $jumlah = isset($stats[$key]) ? (int) $stats[$key] : 0;
        ?>
        <div class="col-md-2 col-6 mb-2">
            <div class="card stat-card"><div class="card-body py-3">
                <div class="stat-label"><?=html_escape($label);?></div>
                <div class="stat-value"><?=$jumlah;?></div>
            </div></div>
        </div>
        <?php } ?>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/coa');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Cari Kode / Nama</label>
                    <input type="text" name="q" value="<?=html_escape($filters['q']);?>" class="form-control form-control-sm" placeholder="Kode atau nama akun">
                </div>
                <div class="col-md-2 mb-2">
                    <label>Tipe Akun</label>
                    <select name="tipe" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <?php foreach ($stats_label as $key => $label) { ?>
                            <option value="<?=$key;?>" <?=$filters['tipe'] === $key ? 'selected' : '';?>><?=html_escape($label);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Status</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="1" <?=$filters['status'] === '1' ? 'selected' : '';?>>Aktif</option>
                        <option value="0" <?=$filters['status'] === '0' ? 'selected' : '';?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Posting</label>
                    <select name="posting" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        <option value="1" <?=$filters['posting'] === '1' ? 'selected' : '';?>>Posting</option>
                        <option value="0" <?=$filters['posting'] === '0' ? 'selected' : '';?>>Induk / Non-posting</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search mr-1"></i> Filter</button>
                    <a href="<?=site_url('accounting/coa');?>" class="btn btn-sm btn-light border">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Kode / Nama Akun</th>
                            <th>Tipe</th>
                            <th>Saldo Normal</th>
                            <th class="text-center">Posting</th>
                            <th class="text-center">Kas/Bank</th>
                            <th class="text-center">Status</th>
                            <?php if ($can_manage) { ?><th class="text-center no-print" style="width:120px;">Aksi</th><?php } ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)) { ?>
                            <tr><td colspan="<?=$can_manage ? 7 : 6;?>" class="empty-state">Tidak ada akun yang sesuai filter.</td></tr>
                        <?php } ?>
                        <?php foreach ($rows as $r) {
                            $indent = max(0, (int) $r->level - 1);
                        ?>
                        <tr>
                            <td>
                                <?php for ($i = 0; $i < $indent; $i++) { ?><span style="display:inline-block;width:18px;"></span><?php } ?>
                                <?php if ($indent > 0) { ?><i class="fas fa-level-up-alt text-muted mr-1" style="transform:rotate(90deg);"></i><?php } ?>
                                <span class="account-code"><?=html_escape($r->kode);?></span>
                                <div class="small font-weight-bold text-gray-800"><?=html_escape($r->nama);?></div>
                                <?php if (!empty($r->kelompok_akun)) { ?><div class="small text-muted"><?=html_escape($r->kelompok_akun);?></div><?php } ?>
                            </td>
                            <td><?=html_escape(accounting_tipe_label($r->tipe_akun));?></td>
                            <td><?=html_escape(ucfirst($r->saldo_normal));?><?php if ((int) $r->is_kontra === 1) { ?> <span class="badge badge-warning badge-soft">Kontra</span><?php } ?></td>
                            <td class="text-center">
                                <?php if ((int) $r->is_posting === 1) { ?><span class="badge badge-success badge-soft">Posting</span><?php } else { ?><span class="badge badge-secondary badge-soft">Induk</span><?php } ?>
                            </td>
                            <td class="text-center small">
                                <?php if ((int) $r->is_kas === 1) { ?><span class="badge badge-info badge-soft">Kas</span><?php } ?>
                                <?php if ((int) $r->is_bank === 1) { ?><span class="badge badge-primary badge-soft">Bank</span><?php } ?>
                                <?php if ((int) $r->is_kas !== 1 && (int) $r->is_bank !== 1) { ?><span class="text-muted">-</span><?php } ?>
                            </td>
                            <td class="text-center">
                                <?php if ((int) $r->is_active === 1) { ?><span class="badge badge-success badge-soft">Aktif</span><?php } else { ?><span class="badge badge-danger badge-soft">Nonaktif</span><?php } ?>
                            </td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center no-print">
                                <a href="<?=site_url('accounting/coa/edit/' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="fas fa-edit"></i></a>
                                <form method="post" action="<?=site_url('accounting/coa/toggle/' . (int) $r->id);?>" class="d-inline" data-confirm="Ubah status aktif akun ini?">
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Aktif/Nonaktif"><i class="fas fa-power-off"></i></button>
                                </form>
                                <form method="post" action="<?=site_url('accounting/coa/delete/' . (int) $r->id);?>" class="d-inline" data-confirm="Hapus akun (soft delete)? Akun yang sudah dipakai jurnal atau punya sub-akun tidak dapat dihapus.">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                            <?php } ?>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="small text-muted">Total <?=(int) $total;?> akun</div>
                <div><?=$pagination;?></div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
