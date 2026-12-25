<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Master Rekening Kas &amp; Bank</div>
            <div class="page-subtitle">Rekening operasional yang terhubung ke akun COA kas/bank</div>
        </div>
        <a href="<?=site_url('accounting/master');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Master Data</a>
    </div>

    <?php if ($can_manage) { ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-<?=$edit ? 'edit' : 'plus';?> mr-1"></i> <?=$edit ? 'Ubah Rekening' : 'Tambah Rekening';?></div>
        <div class="card-body">
            <form method="post" action="<?=$edit ? site_url('accounting/master/save_cash_account/' . (int) $edit->id) : site_url('accounting/master/save_cash_account');?>">
                <div class="form-row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="kode" value="<?=html_escape($edit ? $edit->kode : '');?>" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Rekening <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="<?=html_escape($edit ? $edit->nama : '');?>" class="form-control form-control-sm" maxlength="100" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Jenis <span class="text-danger">*</span></label>
                            <select name="jenis" class="form-control form-control-sm" required>
                                <option value="kas" <?=$edit && $edit->jenis === 'kas' ? 'selected' : '';?>>Kas</option>
                                <option value="bank" <?=$edit && $edit->jenis === 'bank' ? 'selected' : '';?>>Bank</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Akun COA <span class="text-danger">*</span></label>
                            <select name="coa_id" class="form-control form-control-sm" required>
                                <option value="">-- Pilih akun posting --</option>
                                <?php foreach ($accounts as $a) { ?>
                                    <option value="<?=(int) $a->id;?>" <?=($edit && (int) $edit->coa_id === (int) $a->id) ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama);?></option>
                                <?php } ?>
                            </select>
                            <small class="text-muted">Jenis kas harus memakai akun bertanda kas; bank harus akun bertanda bank.</small>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nomor Rekening</label>
                            <input type="text" name="nomor_rekening" value="<?=html_escape($edit ? (string) $edit->nomor_rekening : '');?>" class="form-control form-control-sm" maxlength="50">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Bank</label>
                            <input type="text" name="nama_bank" value="<?=html_escape($edit ? (string) $edit->nama_bank : '');?>" class="form-control form-control-sm" maxlength="100">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Cost Center</label>
                            <select name="cost_center_id" class="form-control form-control-sm">
                                <option value="">- Tidak ada -</option>
                                <?php foreach ($cost_centers as $cc) { ?>
                                    <option value="<?=(int) $cc->id;?>" <?=($edit && (int) $edit->cost_center_id === (int) $cc->id) ? 'selected' : '';?>><?=html_escape($cc->kode . ' - ' . $cc->nama);?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" <?=(!$edit || (int) $edit->is_active === 1) ? 'checked' : '';?>>
                                <label class="form-check-label small" for="isActive">Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
                <?php if ($edit) { ?><a href="<?=site_url('accounting/master/cash_accounts');?>" class="btn btn-light border btn-sm">Batal</a><?php } ?>
            </form>
        </div>
    </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Akun COA</th><th>No Rekening / Bank</th><th>Cost Center</th><th class="text-center">Status</th><?php if ($can_manage) { ?><th class="text-center">Aksi</th><?php } ?></tr></thead>
                    <tbody>
                        <?php if (empty($rows)) { ?><tr><td colspan="<?=$can_manage ? 8 : 7;?>" class="empty-state">Belum ada rekening kas/bank.</td></tr><?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td class="account-code"><?=html_escape($r->kode);?></td>
                            <td><?=html_escape($r->nama);?></td>
                            <td><span class="badge badge-light border"><?=html_escape(ucfirst($r->jenis));?></span></td>
                            <td class="small"><?=html_escape((string) $r->coa_kode);?> <?=html_escape((string) $r->coa_nama);?></td>
                            <td class="small"><?=html_escape(trim((string) $r->nomor_rekening . ' ' . (string) $r->nama_bank));?></td>
                            <td class="small"><?=html_escape((string) $r->cost_center_nama);?></td>
                            <td class="text-center"><?=accounting_status_badge((int) $r->is_active === 1 ? 'active' : 'inactive');?></td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center text-nowrap">
                                <a href="<?=site_url('accounting/master/cash_accounts?edit=' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="post" action="<?=site_url('accounting/master/toggle_cash_account/' . (int) $r->id);?>" class="d-inline" data-confirm="Ubah status rekening ini?">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="fas fa-power-off"></i></button>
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
</div>
<?php $this->load->view('accounting/_script'); ?>
