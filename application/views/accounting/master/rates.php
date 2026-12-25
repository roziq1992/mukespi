<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Kurs Mata Uang</div>
            <div class="page-subtitle">Kurs per tanggal untuk mata uang asing; kombinasi mata uang dan tanggal unik</div>
        </div>
        <a href="<?=site_url('accounting/master');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Master Data</a>
    </div>

    <?php if ($can_manage) { ?>
    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-plus mr-1"></i> Tambah Kurs</div>
        <div class="card-body">
            <form method="post" action="<?=site_url('accounting/master/save_rate');?>" class="form-row align-items-end">
                <div class="col-md-4 mb-2">
                    <label class="small font-weight-bold">Mata Uang <span class="text-danger">*</span></label>
                    <select name="currency_id" class="form-control form-control-sm" required>
                        <option value="">-- Pilih mata uang --</option>
                        <?php foreach ($currencies as $c) { ?>
                            <option value="<?=(int) $c->id;?>"><?=html_escape($c->kode . ' - ' . $c->nama);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold">Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" value="<?=date('Y-m-d');?>" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3 mb-2">
                    <label class="small font-weight-bold">Kurs <span class="text-danger">*</span></label>
                    <input type="text" name="kurs" class="form-control form-control-sm text-right" inputmode="decimal" placeholder="0" required>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-save mr-1"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th>Mata Uang</th><th class="num">Kurs</th><?php if ($can_manage) { ?><th class="text-center">Aksi</th><?php } ?></tr></thead>
                    <tbody>
                        <?php if (empty($rows)) { ?><tr><td colspan="<?=$can_manage ? 4 : 3;?>" class="empty-state">Belum ada kurs.</td></tr><?php } ?>
                        <?php foreach ($rows as $r) { ?>
                        <tr>
                            <td><?=accounting_date_id($r->tanggal);?></td>
                            <td><span class="account-code mr-1"><?=html_escape((string) $r->currency_kode);?></span><?=html_escape((string) $r->currency_nama);?></td>
                            <td class="num"><?=accounting_number($r->kurs, 6);?></td>
                            <?php if ($can_manage) { ?>
                            <td class="text-center">
                                <form method="post" action="<?=site_url('accounting/master/delete_rate/' . (int) $r->id);?>" data-confirm="Hapus kurs ini?">
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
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
