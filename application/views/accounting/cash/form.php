<?php $this->load->view('accounting/_style'); ?>
<?php $t = (array) $trx; ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Transaksi Kas & Bank Baru</div>
            <div class="page-subtitle">Transaksi akan membuat jurnal otomatis berstatus submitted untuk diproses approval</div>
        </div>
        <a href="<?=site_url('accounting/cash');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" action="<?=html_escape($action);?>" id="cashForm">
                <div class="form-row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Jenis Transaksi <span class="text-danger">*</span></label>
                            <select name="jenis" class="form-control form-control-sm" required>
                                <option value="penerimaan" <?=(isset($t['jenis']) && $t['jenis'] === 'penerimaan') ? 'selected' : '';?>>Penerimaan Kas/Bank</option>
                                <option value="pengeluaran" <?=(isset($t['jenis']) && $t['jenis'] === 'pengeluaran') ? 'selected' : '';?>>Pengeluaran Kas/Bank</option>
                                <option value="transfer" <?=(isset($t['jenis']) && $t['jenis'] === 'transfer') ? 'selected' : '';?>>Transfer Antar Kas/Bank</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" value="<?=html_escape(isset($t['tanggal']) ? $t['tanggal'] : date('Y-m-d'));?>" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Rekening Kas/Bank <span class="text-danger">*</span></label>
                            <select name="cash_account_id" class="form-control form-control-sm" required>
                                <option value="">-- Pilih rekening --</option>
                                <?php foreach ($accounts as $a) { ?>
                                    <option value="<?=(int) $a->id;?>" <?=(isset($t['cash_account_id']) && (int) $t['cash_account_id'] === (int) $a->id) ? 'selected' : '';?>><?=html_escape($a->jenis . ' | ' . $a->kode . ' - ' . $a->nama);?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Jumlah <span class="text-danger">*</span></label>
                            <input type="text" name="jumlah" value="<?=html_escape(isset($t['jumlah']) ? $t['jumlah'] : '');?>" class="form-control form-control-sm text-right" inputmode="decimal" placeholder="0" required>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="col-md-3" data-target-wrap>
                        <div class="form-group">
                            <label class="small font-weight-bold">Rekening Tujuan (khusus transfer)</label>
                            <select name="target_cash_account_id" class="form-control form-control-sm">
                                <option value="">-- Pilih rekening tujuan --</option>
                                <?php foreach ($accounts as $a) { ?>
                                    <option value="<?=(int) $a->id;?>" <?=(isset($t['target_cash_account_id']) && (int) $t['target_cash_account_id'] === (int) $a->id) ? 'selected' : '';?>><?=html_escape($a->jenis . ' | ' . $a->kode . ' - ' . $a->nama);?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3" data-lawan-wrap>
                        <div class="form-group">
                            <label class="small font-weight-bold">Akun Lawan (Penerimaan/Pengeluaran)</label>
                            <select name="coa_lawan_id" class="form-control form-control-sm">
                                <option value="">-- Pilih akun lawan --</option>
                                <?php foreach ($lawan_accounts as $a) { ?>
                                    <option value="<?=(int) $a->id;?>" <?=(isset($t['coa_lawan_id']) && (int) $t['coa_lawan_id'] === (int) $a->id) ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama . ' (' . $a->tipe_akun . ')');?></option>
                                <?php } ?>
                            </select>
                            <small class="text-muted">Akun kas/bank tidak dapat dipilih di sini; gunakan jenis Transfer.</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Partner (opsional)</label>
                            <select name="partner_id" class="form-control form-control-sm">
                                <option value="">-</option>
                                <?php foreach ($partners as $p) { ?>
                                    <option value="<?=(int) $p->id;?>" <?=(isset($t['partner_id']) && (int) $t['partner_id'] === (int) $p->id) ? 'selected' : '';?>><?=html_escape($p->nama);?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Referensi</label>
                            <input type="text" name="referensi" value="<?=html_escape(isset($t['referensi']) ? $t['referensi'] : '');?>" class="form-control form-control-sm" maxlength="120" placeholder="No. dokumen / bukti">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="small font-weight-bold">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control form-control-sm" rows="2" maxlength="500" required placeholder="Uraian transaksi kas/bank"><?=html_escape(isset($t['deskripsi']) ? $t['deskripsi'] : '');?></textarea>
                </div>
                <div class="alert alert-info small">
                    <i class="fas fa-info-circle mr-1"></i> Nomor bukti dibuat otomatis (BKM untuk penerimaan, BKK untuk pengeluaran, BKT untuk transfer). Jurnal otomatis memakai tanggal transaksi dan periode yang harus terbuka.
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan Transaksi</button>
                <a href="<?=site_url('accounting/cash');?>" class="btn btn-light border btn-sm">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
