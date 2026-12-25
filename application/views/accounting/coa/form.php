<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title"><?=html_escape($title);?></div>
            <div class="page-subtitle">Akun induk (non-posting) tidak dapat dipakai transaksi jurnal</div>
        </div>
        <a href="<?=site_url('accounting/coa');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <?php if (validation_errors()) { ?>
                <div class="alert alert-danger"><?=validation_errors();?></div>
            <?php } ?>
            <?php if ($has_children) { ?>
                <div class="alert alert-warning small"><i class="fas fa-exclamation-triangle mr-1"></i> Akun ini memiliki sub-akun. Status posting tidak dapat diubah menjadi posting selama masih memiliki sub-akun aktif.</div>
            <?php } ?>
            <?php $is_edit = !empty($account) && !empty($account->id); ?>
            <form method="post" action="<?=html_escape($action);?>">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kode Akun <span class="text-danger">*</span></label>
                            <input type="text" name="kode" class="form-control <?=form_error('kode') ? 'is-invalid' : '';?>" value="<?=html_escape(set_value('kode', $account ? $account->kode : ''));?>" maxlength="30" required>
                            <div class="invalid-feedback"><?=form_error('kode');?></div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Akun <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control <?=form_error('nama') ? 'is-invalid' : '';?>" value="<?=html_escape(set_value('nama', $account ? $account->nama : ''));?>" maxlength="255" required>
                            <div class="invalid-feedback"><?=form_error('nama');?></div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tipe Akun <span class="text-danger">*</span></label>
                            <select name="tipe_akun" class="form-control <?=form_error('tipe_akun') ? 'is-invalid' : '';?>" required>
                                <option value="">-- Pilih --</option>
                                <?php foreach (array('aset', 'kewajiban', 'ekuitas', 'pendapatan', 'beban') as $t) { ?>
                                    <option value="<?=$t;?>" <?=set_select('tipe_akun', $t, $account && $account->tipe_akun === $t);?>><?=html_escape(accounting_tipe_label($t));?></option>
                                <?php } ?>
                            </select>
                            <div class="invalid-feedback"><?=form_error('tipe_akun');?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Akun Induk (opsional)</label>
                            <select name="induk_id" class="form-control">
                                <option value="">-- Tidak ada (akun induk utama) --</option>
                                <?php foreach ($parents as $p) { ?>
                                    <option value="<?=(int) $p->id;?>" <?=set_select('induk_id', (string) $p->id, $account && (int) $account->induk_id === (int) $p->id);?>><?=html_escape($p->kode . ' - ' . $p->nama);?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kelompok Akun</label>
                            <input type="text" name="kelompok_akun" class="form-control" value="<?=html_escape(set_value('kelompok_akun', $account ? $account->kelompok_akun : ''));?>" maxlength="100" placeholder="mis. Aset Lancar">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Saldo Normal <span class="text-danger">*</span></label>
                            <select name="saldo_normal" class="form-control <?=form_error('saldo_normal') ? 'is-invalid' : '';?>" required>
                                <option value="debit" <?=set_select('saldo_normal', 'debit', $account && $account->saldo_normal === 'debit');?>>Debit</option>
                                <option value="kredit" <?=set_select('saldo_normal', 'kredit', $account && $account->saldo_normal === 'kredit');?>>Kredit</option>
                            </select>
                            <div class="invalid-feedback"><?=form_error('saldo_normal');?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Mata Uang <span class="text-danger">*</span></label>
                            <select name="mata_uang" class="form-control <?=form_error('mata_uang') ? 'is-invalid' : '';?>" required>
                                <?php foreach ($currencies as $c) { ?>
                                    <option value="<?=html_escape($c->kode);?>" <?=set_select('mata_uang', $c->kode, $account && $account->mata_uang === $c->kode);?>><?=html_escape($c->kode . ' - ' . $c->nama);?></option>
                                <?php } ?>
                            </select>
                            <div class="invalid-feedback"><?=form_error('mata_uang');?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold d-block">Opsi Akun</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_posting" value="1" id="is_posting" <?=set_checkbox('is_posting', '1', $account ? ((int) $account->is_posting === 1) : FALSE);?> <?=$has_children ? 'disabled' : '';?>>
                                <label class="form-check-label small" for="is_posting">Akun Posting</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" <?=set_checkbox('is_active', '1', $account ? ((int) $account->is_active === 1) : TRUE);?>>
                                <label class="form-check-label small" for="is_active">Aktif</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_kas" value="1" id="is_kas" <?=set_checkbox('is_kas', '1', $account ? ((int) $account->is_kas === 1) : FALSE);?>>
                                <label class="form-check-label small" for="is_kas">Kas</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_bank" value="1" id="is_bank" <?=set_checkbox('is_bank', '1', $account ? ((int) $account->is_bank === 1) : FALSE);?>>
                                <label class="form-check-label small" for="is_bank">Bank</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="is_kontra" value="1" id="is_kontra" <?=set_checkbox('is_kontra', '1', $account ? ((int) $account->is_kontra === 1) : FALSE);?>>
                                <label class="form-check-label small" for="is_kontra">Akun Kontra</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info small mb-3">
                    <i class="fas fa-info-circle mr-1"></i> Saldo normal harus sesuai tipe akun. Pengecualian hanya untuk akun kontra (mis. Akumulasi Penyusutan atau Potongan Pendapatan). Akun yang sudah dipakai jurnal tidak dapat dihapus permanen; sistem melakukan soft delete.
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="<?=site_url('accounting/coa');?>" class="btn btn-light border btn-sm">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
