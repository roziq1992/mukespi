<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Laba Rugi</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/income_statement');?>" class="filter-bar row align-items-end">
                <div class="col-md-2 mb-2">
                    <label>Mulai</label>
                    <input type="date" name="mulai" value="<?=html_escape($mulai);?>" class="form-control form-control-sm" required>
                </div>
                <div class="col-md-2 mb-2">
                    <label>Sampai</label>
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

    <?php $report_route = 'income_statement'; $this->load->view('accounting/report/_action_buttons'); ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Keterangan</th><th class="num" style="width:200px;">Jumlah</th></tr></thead>
                    <tbody>
                        <tr class="report-section"><td colspan="2">Pendapatan</td></tr>
                        <?php if (empty($data['pendapatan'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada pendapatan.</td></tr><?php } ?>
                        <?php foreach ($data['pendapatan'] as $r) { ?>
                            <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span> <?=html_escape($r['nama']);?></td><td class="num"><?=accounting_money($r['jumlah']);?></td></tr>
                        <?php } ?>
                        <tr class="report-total-row"><td class="text-right">Total Pendapatan</td><td class="num"><?=accounting_money($data['total_pendapatan']);?></td></tr>

                        <tr class="report-section"><td colspan="2">Potongan / Retur Pendapatan</td></tr>
                        <?php if (empty($data['potongan'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada potongan pendapatan.</td></tr><?php } ?>
                        <?php foreach ($data['potongan'] as $r) { ?>
                            <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span> <?=html_escape($r['nama']);?></td><td class="num"><?=accounting_money($r['jumlah']);?></td></tr>
                        <?php } ?>
                        <tr class="report-total-row"><td class="text-right">Total Potongan</td><td class="num"><?=accounting_money($data['total_potongan']);?></td></tr>
                        <tr class="report-total-row"><td class="text-right">Pendapatan Neto</td><td class="num"><?=accounting_money($data['pendapatan_neto']);?></td></tr>

                        <tr class="report-section"><td colspan="2">Beban</td></tr>
                        <?php if (empty($data['beban'])) { ?><tr><td colspan="2" class="text-muted small">Tidak ada beban.</td></tr><?php } ?>
                        <?php foreach ($data['beban'] as $r) { ?>
                            <tr><td><span class="account-code mr-1"><?=html_escape($r['kode']);?></span> <?=html_escape($r['nama']);?></td><td class="num"><?=accounting_money($r['jumlah']);?></td></tr>
                        <?php } ?>
                        <tr class="report-total-row"><td class="text-right">Total Beban</td><td class="num"><?=accounting_money($data['total_beban']);?></td></tr>
                    </tbody>
                    <tfoot>
                        <tr class="report-total-row" style="font-size:1.05rem;">
                            <td class="text-right"><?=$data['laba'] >= 0 ? 'LABA PERIODE' : 'RUGI PERIODE';?></td>
                            <td class="num <?=$data['laba'] >= 0 ? 'text-success' : 'text-danger';?>"><?=accounting_money($data['laba']);?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
