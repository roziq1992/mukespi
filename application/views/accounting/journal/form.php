<?php $this->load->view('accounting/_style'); ?>
<?php
$j = is_object($journal) ? (array) $journal : (array) $journal;
$def = array('tanggal' => date('Y-m-d'), 'referensi' => '', 'sumber' => 'manual', 'deskripsi' => '');
$j = array_merge($def, array_intersect_key($j, $def));
$tpl_js = array();
foreach ($templates as $t) {
    $tlines = array();
    foreach ($t->lines as $tl) {
        $tlines[] = array(
            'akun_id' => (int) $tl->akun_id,
            'posisi' => (string) $tl->posisi,
            'keterangan' => (string) $tl->keterangan,
        );
    }
    $tpl_js[(string) $t->id] = array('kode' => $t->kode, 'nama' => $t->nama, 'lines' => $tlines);
}
?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title"><?=html_escape($title);?></div>
            <div class="page-subtitle">Minimal 2 baris detail, total debit harus sama dengan total kredit, dan periode harus terbuka</div>
        </div>
        <a href="<?=site_url('accounting/journal');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <form method="post" action="<?=html_escape($action);?>">
        <div class="card mb-3">
            <div class="card-header"><i class="fas fa-file-invoice mr-1"></i> Informasi Jurnal</div>
            <div class="card-body">
                <?php if (!$is_edit && !empty($templates)) { ?>
                <div class="form-group row">
                    <label class="col-md-2 col-form-label small font-weight-bold">Template Transaksi</label>
                    <div class="col-md-6">
                        <select id="templateSelect" class="form-control form-control-sm">
                            <option value="">-- Pilih template (opsional) --</option>
                            <?php foreach ($templates as $t) { ?>
                                <option value="<?=(int) $t->id;?>"><?=html_escape($t->kode . ' - ' . $t->nama . ' (' . $t->sumber . ')');?></option>
                            <?php } ?>
                        </select>
                        <small class="text-muted">Template hanya mengisi baris akun & keterangan; nominal tetap diisi manual.</small>
                    </div>
                </div>
                <?php } ?>
                <div class="form-row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tanggal Jurnal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" value="<?=html_escape($j['tanggal']);?>" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Sumber</label>
                            <input type="text" name="sumber" value="<?=html_escape($j['sumber']);?>" class="form-control form-control-sm" maxlength="80" placeholder="manual / kas_bank / integrasi">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Referensi</label>
                            <input type="text" name="referensi" value="<?=html_escape((string) $j['referensi']);?>" class="form-control form-control-sm" maxlength="120" placeholder="No. bukti / dokumen sumber">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Status Aksi</label>
                            <div class="small text-muted pt-2">Pilih <strong>Simpan Draft</strong> atau <strong>Simpan &amp; Ajukan</strong> di bawah.</div>
                        </div>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label class="small font-weight-bold">Deskripsi Jurnal <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" class="form-control form-control-sm" rows="2" maxlength="500" required placeholder="Uraian transaksi"><?=html_escape($j['deskripsi']);?></textarea>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                <span><i class="fas fa-list-ol mr-1"></i> Baris Jurnal</span>
                <button type="button" id="addJournalLine" class="btn btn-sm btn-outline-primary"><i class="fas fa-plus mr-1"></i> Tambah Baris</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0 journal-lines-table" id="journalLinesTable">
                        <thead>
                            <tr>
                                <th style="width:34px;">#</th>
                                <th style="min-width:210px;">Akun (Posting)</th>
                                <th style="min-width:170px;">Keterangan</th>
                                <th style="min-width:130px;">Unit</th>
                                <th style="min-width:140px;">Partner</th>
                                <th style="min-width:130px;">Cost Center</th>
                                <th style="min-width:110px;">Referensi</th>
                                <th style="min-width:120px;">Debit</th>
                                <th style="min-width:120px;">Kredit</th>
                                <th class="no-print" style="width:42px;"></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($lines as $idx => $line) {
                            $l = (array) $line;
                            $v_akun = isset($l['akun_id']) ? (string) $l['akun_id'] : '';
                            $v_ket = isset($l['keterangan']) ? (string) $l['keterangan'] : '';
                            $v_unit = isset($l['unit_id']) ? (string) $l['unit_id'] : '';
                            $v_partner = isset($l['partner_id']) ? (string) $l['partner_id'] : '';
                            $v_cc = isset($l['cost_center_id']) ? (string) $l['cost_center_id'] : '';
                            $v_ref = isset($l['referensi']) ? (string) $l['referensi'] : '';
                            $v_debit = isset($l['debit']) ? (string) $l['debit'] : '';
                            $v_kredit = isset($l['kredit']) ? (string) $l['kredit'] : '';
                        ?>
                        <tr data-line-row="1">
                            <td class="line-no"><?=$idx + 1;?></td>
                            <td>
                                <select name="akun_id[]" class="form-control form-control-sm">
                                    <option value="">-- Pilih akun --</option>
                                    <?php foreach ($accounts as $a) { ?>
                                        <option value="<?=(int) $a->id;?>" <?=$v_akun === (string) $a->id ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama);?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td><input type="text" name="keterangan[]" value="<?=html_escape($v_ket);?>" class="form-control form-control-sm" maxlength="255"></td>
                            <td>
                                <select name="unit_id[]" class="form-control form-control-sm">
                                    <option value="">-</option>
                                    <?php foreach ($units as $u) { ?>
                                        <option value="<?=(int) $u->id_unit;?>" <?=$v_unit === (string) $u->id_unit ? 'selected' : '';?>><?=html_escape($u->nm_unit);?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td>
                                <select name="partner_id[]" class="form-control form-control-sm">
                                    <option value="">-</option>
                                    <?php foreach ($partners as $p) { ?>
                                        <option value="<?=(int) $p->id;?>" <?=$v_partner === (string) $p->id ? 'selected' : '';?>><?=html_escape($p->nama);?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td>
                                <select name="cost_center_id[]" class="form-control form-control-sm">
                                    <option value="">-</option>
                                    <?php foreach ($cost_centers as $cc) { ?>
                                        <option value="<?=(int) $cc->id;?>" <?=$v_cc === (string) $cc->id ? 'selected' : '';?>><?=html_escape($cc->nama);?></option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td><input type="text" name="referensi[]" value="<?=html_escape($v_ref);?>" class="form-control form-control-sm" maxlength="120"></td>
                            <td><input type="text" name="debit[]" value="<?=html_escape($v_debit);?>" class="form-control form-control-sm text-right" inputmode="decimal" placeholder="0"></td>
                            <td><input type="text" name="kredit[]" value="<?=html_escape($v_kredit);?>" class="form-control form-control-sm text-right" inputmode="decimal" placeholder="0"></td>
                            <td class="text-center no-print"><button type="button" class="btn btn-sm btn-outline-danger remove-line" title="Hapus baris"><i class="fas fa-times"></i></button></td>
                        </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center">
                <div id="journalBalanceInfo" class="small font-weight-bold">Total Debit: 0,00 | Total Kredit: 0,00</div>
                <div>
                    <button type="submit" name="aksi" value="draft" class="btn btn-sm btn-secondary"><i class="fas fa-save mr-1"></i> Simpan Draft</button>
                    <button type="submit" name="aksi" value="submit" class="btn btn-sm btn-primary"><i class="fas fa-paper-plane mr-1"></i> Simpan &amp; Ajukan</button>
                    <a href="<?=site_url('accounting/journal');?>" class="btn btn-sm btn-light border">Batal</a>
                </div>
            </div>
        </div>
        <div class="alert alert-info small">
            <i class="fas fa-info-circle mr-1"></i> Satu baris hanya boleh berisi debit <strong>atau</strong> kredit. Gunakan format nominal angka tanpa titik ribuan (koma atau titik desimal diterima). Jurnal akan masuk laporan setelah disetujui.
        </div>
    </form>
</div>
<script>window.accountingTemplates = <?=json_encode($tpl_js);?>;</script>
<?php $this->load->view('accounting/_script'); ?>
