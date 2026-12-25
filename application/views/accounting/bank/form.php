<?php $this->load->view('accounting/_style'); ?>
<?php $t = (array) $rec; ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Rekonsiliasi Bank Baru</div>
            <div class="page-subtitle">Saldo buku dihitung dari jurnal approved sampai tanggal selesai rekonsiliasi</div>
        </div>
        <a href="<?=site_url('accounting/bank');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" action="<?=html_escape($action);?>">
                <div class="form-row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Rekening Bank <span class="text-danger">*</span></label>
                            <select name="cash_account_id" class="form-control form-control-sm" required>
                                <option value="">-- Pilih rekening bank --</option>
                                <?php foreach ($accounts as $a) { ?>
                                    <option value="<?=(int) $a->id;?>" <?=(isset($t['cash_account_id']) && (int) $t['cash_account_id'] === (int) $a->id) ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama . ($a->nomor_rekening ? ' (' . $a->nomor_rekening . ')' : ''));?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" value="<?=html_escape(isset($t['tanggal_mulai']) ? $t['tanggal_mulai'] : date('Y-m-01'));?>" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" value="<?=html_escape(isset($t['tanggal_selesai']) ? $t['tanggal_selesai'] : date('Y-m-d'));?>" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Saldo Statement Bank <span class="text-danger">*</span></label>
                            <input type="text" name="saldo_statement" value="<?=html_escape(isset($t['saldo_statement']) ? $t['saldo_statement'] : '');?>" class="form-control form-control-sm text-right" inputmode="decimal" placeholder="0" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="small font-weight-bold">Catatan</label>
                    <textarea name="catatan" class="form-control form-control-sm" rows="2" placeholder="Catatan rekonsiliasi (opsional)"><?=html_escape(isset($t['catatan']) ? $t['catatan'] : '');?></textarea>
                </div>
                <div class="alert alert-info small"><i class="fas fa-info-circle mr-1"></i> Setelah dibuat, tambahkan item-item rekonsiliasi (mis. setoran dalam perjalanan atau cek beredar) pada halaman detail, lalu tandai selesai.</div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan Rekonsiliasi</button>
                <a href="<?=site_url('accounting/bank');?>" class="btn btn-light border btn-sm">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
