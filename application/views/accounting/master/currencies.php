<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Master Mata Uang</div>
            <div class="page-subtitle">Satu mata uang ditandai sebagai mata uang dasar</div>
        </div>
        <a href="<?=site_url('accounting/master');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Master Data</a>
    </div>

    <?php if ($can_manage) { ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-<?=$edit ? 'edit' : 'plus';?> mr-1"></i> <?=$edit ? 'Ubah Mata Uang' : 'Tambah Mata Uang';?></div>
        <div class="card-body">
            <form method="post" action="<?=$edit ? site_url('accounting/master/save_currency/' . (int) $edit->id) : site_url('accounting/master/save_currency');?>">
                <div class="form-row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="kode" value="<?=html_escape($edit ? $edit->kode : '');?>" class="form-control form-control-sm" maxlength="10" required placeholder="IDR">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="<?=html_escape($edit ? $edit->nama : '');?>" class="form-control form-control-sm" maxlength="100" required placeholder="Rupiah">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Simbol</label>
                            <input type="text" name="simbol" value="<?=html_escape($edit ? (string) $edit->simbol : '');?>" class="form-control form-control-sm" maxlength="10" placeholder="Rp">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_base" value="1" class="form-check-input" id="isBase" <?=$edit && (int) $edit->is_base === 1 ? 'checked' : '';?>>
                                <label class="form-check-label small" for="isBase">Mata uang dasar</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" <?=(!$edit || (int) $edit->is_active === 1) ? 'checked' : '';?>>
                                <label class="form-check-label small" for="isActive">Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
                <?php if ($edit) { ?><a href="<?=site_url('accounting/master/currencies');?>" class="btn btn-light border btn-sm">Batal</a><?php } ?>
            </form>
        </div>
    </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Simbol</th><th class="text-center">Dasar</th><th class="text-center">Status</th><?php if ($can_manage) { ?><th class="text-center">Aksi</th><?php } ?></tr></thead>
                    <tbody>
                        <?php if (empty($rows)) { ?><tr><td colspan="<?=$can_manage ? 6 : 5;?>" class="empty-state">Belum ada mata uang.</td></tr><?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td class="account-code"><?=html_escape($r->kode);?></td>
                            <td><?=html_escape($r->nama);?></td>
                            <td><?=html_escape((string) $r->simbol);?></td>
                            <td class="text-center"><?php if ((int) $r->is_base === 1) { ?><span class="badge badge-primary badge-soft">Dasar</span><?php } else { ?>-<?php } ?></td>
                            <td class="text-center"><?=accounting_status_badge((int) $r->is_active === 1 ? 'active' : 'inactive');?></td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center"><a href="<?=site_url('accounting/master/currencies?edit=' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a></td>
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
