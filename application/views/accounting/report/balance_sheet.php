<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Neraca</div>
            <div class="page-subtitle">Per <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/balance_sheet');?>" class="filter-bar row align-items-end">
                <div class="col-md-2 mb-2">
                    <label>Per Tanggal</label>
                    <input type="date" name="sampai" value="<?=html_escape($sampai);?>" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-3 mb-2">
                    <label>Unit</label>
                    <select name="unit_id" class="form-control form-control-sm">
                        <option value="0">Semua Unit</option>
                        <?php foreach ($units as $u) { ?>
                            <option value="<?=(int) $u->id_unit;?>" <?=(int) $unit_id === (int) $u->id_unit ? 'selected' : '';?>><?=html_escape($u->nm_unit);?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2 mb-2">
                    <button type="submit" class="btn btn-sm btn-primary btn-block"><i class="fas fa-search mr-1"></i> Tampilkan</button>
                </div>
            </form>
        </div>
    </div>

    <?php $report_route = 'balance_sheet'; $this->load->view('accounting/report/_action_buttons'); ?>

    <?php if (empty($data['seimbang'])) { ?>
        <div class="alert alert-danger small"><i class="fas fa-exclamation-triangle mr-1"></i> Neraca tidak seimbang. Total Aset Neto <?=accounting_money($data['total_aset']);?> vs Total Kewajiban &amp; Ekuitas <?=accounting_money($data['total_kewajiban_ekuitas']);?>.</div>
    <?php } else { ?>
        <div class="alert alert-success small"><i class="fas fa-check-circle mr-1"></i> Neraca seimbang.</div>
    <?php } ?>

    <div class="row">
        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header"><i class="fas fa-building mr-1"></i> ASET</div>
                <div class="card-body p-0">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <tr class="report-section"><td colspan="2">Aset</td></tr>
                            <?php if (empty($data['aset'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada saldo aset.</td></tr><?php } ?>
                            <?php foreach ($data['aset'] as $r) { ?>
                                <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span><?=html_escape($r['nama']);?></td><td class="num" style="width:150px;"><?=accounting_money($r['jumlah']);?></td></tr>
                            <?php } ?>
                            <tr class="report-total-row"><td class="text-right">Total Aset Kotor</td><td class="num"><?=accounting_money($data['total_aset_kotor']);?></td></tr>
                            <tr class="report-section"><td colspan="2">Akumulasi Penyusutan / Kontra Aset</td></tr>
                            <?php if (empty($data['aset_kontra'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada kontra aset.</td></tr><?php } ?>
                            <?php foreach ($data['aset_kontra'] as $r) { ?>
                                <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span><?=html_escape($r['nama']);?></td><td class="num"><?=accounting_money($r['jumlah']);?></td></tr>
                            <?php } ?>
                            <tr class="report-total-row"><td class="text-right">Total Kontra Aset</td><td class="num"><?=accounting_money($data['total_aset_kontra']);?></td></tr>
                        </tbody>
                        <tfoot>
                            <tr class="report-total-row" style="font-size:1rem;"><td class="text-right">TOTAL ASET NETO</td><td class="num"><?=accounting_money($data['total_aset']);?></td></tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="card mb-3">
                <div class="card-header"><i class="fas fa-hand-holding-usd mr-1"></i> KEWAJIBAN</div>
                <div class="card-body p-0">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <?php if (empty($data['kewajiban'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada saldo kewajiban.</td></tr><?php } ?>
                            <?php foreach ($data['kewajiban'] as $r) { ?>
                                <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span><?=html_escape($r['nama']);?></td><td class="num" style="width:150px;"><?=accounting_money($r['jumlah']);?></td></tr>
                            <?php } ?>
                        </tbody>
                        <tfoot><tr class="report-total-row"><td class="text-right">Total Kewajiban</td><td class="num"><?=accounting_money($data['total_kewajiban']);?></td></tr></tfoot>
                    </table>
                </div>
            </div>
            <div class="card mb-3">
                <div class="card-header"><i class="fas fa-landmark mr-1"></i> EKUITAS</div>
                <div class="card-body p-0">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <?php if (empty($data['ekuitas'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada saldo ekuitas.</td></tr><?php } ?>
                            <?php foreach ($data['ekuitas'] as $r) { ?>
                                <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span><?=html_escape($r['nama']);?></td><td class="num" style="width:150px;"><?=accounting_money($r['jumlah']);?></td></tr>
                            <?php } ?>
                            <tr><td>Laba / (Rugi) Berjalan Periode</td><td class="num"><?=accounting_money($data['laba_berjalan']);?></td></tr>
                        </tbody>
                        <tfoot><tr class="report-total-row"><td class="text-right">Total Ekuitas</td><td class="num"><?=accounting_money($data['total_ekuitas']);?></td></tr></tfoot>
                    </table>
                </div>
            </div>
            <div class="card border-left-primary">
                <div class="card-body py-3 d-flex justify-content-between align-items-center">
                    <div class="font-weight-bold text-uppercase small">Total Kewajiban &amp; Ekuitas</div>
                    <div class="font-weight-bold" style="font-size:1.1rem;"><?=accounting_money($data['total_kewajiban_ekuitas']);?></div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
