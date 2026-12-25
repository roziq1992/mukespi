<?php $this->load->view('accounting/_style'); ?>
<?php $i = (array) ($template ?: array()); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title"><?=$template ? 'Ubah Template Transaksi' : 'Template Transaksi Baru';?></div>
            <div class="page-subtitle">Minimal satu baris debit dan satu baris kredit dengan akun posting aktif</div>
        </div>
        <a href="<?=site_url('accounting/master/templates');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Daftar Template</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" action="<?=html_escape($action);?>">
                <div class="form-row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="kode" value="<?=html_escape(isset($i['kode']) ? $i['kode'] : '');?>" class="form-control form-control-sm" maxlength="20" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Template <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="<?=html_escape(isset($i['nama']) ? $i['nama'] : '');?>" class="form-control form-control-sm" maxlength="100" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Sumber</label>
                            <input type="text" name="sumber" value="<?=html_escape(isset($i['sumber']) ? $i['sumber'] : 'manual');?>" class="form-control form-control-sm" maxlength="80">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Deskripsi Default</label>
                            <input type="text" name="deskripsi" value="<?=html_escape(isset($i['deskripsi']) ? (string) $i['deskripsi'] : '');?>" class="form-control form-control-sm" maxlength="255">
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group">
                            <div class="form-check mt-4">
                                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" <?=(!$template || (int) $template->is_active === 1) ? 'checked' : '';?>>
                                <label class="form-check-label small" for="isActive">Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="section-title mb-0 flex-grow-1">Baris Jurnal Template</div>
                    <button type="button" id="addJournalLine" class="btn btn-sm btn-outline-primary ml-2"><i class="fas fa-plus mr-1"></i> Tambah Baris</button>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm journal-lines-table" id="journalLinesTable">
                        <thead>
                            <tr>
                                <th class="text-center" style="width:40px;">#</th>
                                <th style="min-width:260px;">Akun COA</th>
                                <th style="min-width:130px;">Posisi</th>
                                <th style="min-width:220px;">Keterangan Baris</th>
                                <th style="width:50px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lines as $idx => $l) { $l = (array) $l; ?>
                            <tr data-line-row>
                                <td class="line-no"><?=$idx + 1;?></td>
                                <td>
                                    <select name="akun_id[]" class="form-control form-control-sm">
                                        <option value="">-- Pilih akun --</option>
                                        <?php foreach ($accounts as $a) { ?>
                                            <option value="<?=(int) $a->id;?>" <?=(isset($l['akun_id']) && (int) $l['akun_id'] === (int) $a->id) ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama);?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td>
                                    <select name="posisi[]" class="form-control form-control-sm">
                                        <option value="debit" <?=(isset($l['posisi']) && $l['posisi'] === 'debit') ? 'selected' : '';?>>Debit</option>
                                        <option value="kredit" <?=(isset($l['posisi']) && $l['posisi'] === 'kredit') ? 'selected' : '';?>>Kredit</option>
                                    </select>
                                </td>
                                <td><input type="text" name="keterangan[]" value="<?=html_escape(isset($l['keterangan']) ? (string) $l['keterangan'] : '');?>" class="form-control form-control-sm" maxlength="255"></td>
                                <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-line" title="Hapus baris"><i class="fas fa-times"></i></button></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <div class="alert alert-info small"><i class="fas fa-info-circle mr-1"></i> Template tidak menyimpan nominal. Saat memilih template di form jurnal, akun dan posisi debit/kredit akan terisi otomatis dan Anda tinggal melengkapi nominal.</div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan Template</button>
                <a href="<?=site_url('accounting/master/templates');?>" class="btn btn-light border btn-sm">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
