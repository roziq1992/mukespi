<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Master Partner</div>
            <div class="page-subtitle">Pihak pembayar/penerima untuk detail jurnal dan laporan piutang/hutang</div>
        </div>
        <a href="<?=site_url('accounting/master');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Master Data</a>
    </div>

    <?php if ($can_manage) { ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-<?=$edit ? 'edit' : 'plus';?> mr-1"></i> <?=$edit ? 'Ubah Partner' : 'Tambah Partner';?></div>
        <div class="card-body">
            <form method="post" action="<?=$edit ? site_url('accounting/master/save_partner/' . (int) $edit->id) : site_url('accounting/master/save_partner');?>">
                <div class="form-row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="kode" value="<?=html_escape($edit ? $edit->kode : '');?>" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="<?=html_escape($edit ? $edit->nama : '');?>" class="form-control form-control-sm" maxlength="150" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tipe <span class="text-danger">*</span></label>
                            <select name="tipe" class="form-control form-control-sm" required>
                                <option value="keduanya" <?=$edit && $edit->tipe === 'keduanya' ? 'selected' : '';?>>Keduanya</option>
                                <option value="pembayar" <?=$edit && $edit->tipe === 'pembayar' ? 'selected' : '';?>>Pembayar</option>
                                <option value="penerima" <?=$edit && $edit->tipe === 'penerima' ? 'selected' : '';?>>Penerima</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">NPWP</label>
                            <input type="text" name="npwp" value="<?=html_escape($edit ? (string) $edit->npwp : '');?>" class="form-control form-control-sm" maxlength="30">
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
                <div class="form-row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Telepon</label>
                            <input type="text" name="telepon" value="<?=html_escape($edit ? (string) $edit->telepon : '');?>" class="form-control form-control-sm" maxlength="30">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Email</label>
                            <input type="email" name="email" value="<?=html_escape($edit ? (string) $edit->email : '');?>" class="form-control form-control-sm" maxlength="100">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="small font-weight-bold">Alamat</label>
                            <input type="text" name="alamat" value="<?=html_escape($edit ? (string) $edit->alamat : '');?>" class="form-control form-control-sm" maxlength="255">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
                <?php if ($edit) { ?><a href="<?=site_url('accounting/master/partners');?>" class="btn btn-light border btn-sm">Batal</a><?php } ?>
            </form>
        </div>
    </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>Kontak</th><th class="text-center">Status</th><?php if ($can_manage) { ?><th class="text-center">Aksi</th><?php } ?></tr></thead>
                    <tbody>
                        <?php if (empty($rows)) { ?><tr><td colspan="<?=$can_manage ? 6 : 5;?>" class="empty-state">Belum ada partner.</td></tr><?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td class="account-code"><?=html_escape($r->kode);?></td>
                            <td><?=html_escape($r->nama);?></td>
                            <td><span class="badge badge-light border"><?=html_escape(ucfirst($r->tipe));?></span></td>
                            <td class="small"><?=html_escape(trim((string) $r->telepon . ' ' . (string) $r->email));?></td>
                            <td class="text-center"><?=accounting_status_badge((int) $r->is_active === 1 ? 'active' : 'inactive');?></td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center text-nowrap">
                                <a href="<?=site_url('accounting/master/partners?edit=' . (int) $r->id);?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                                <form method="post" action="<?=site_url('accounting/master/toggle_partner/' . (int) $r->id);?>" class="d-inline" data-confirm="Ubah status partner ini?">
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
