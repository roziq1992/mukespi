<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Arus Kas</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?> (metode langsung sederhana)</div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/cash_flow');?>" class="filter-bar row align-items-end">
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

    <?php $report_route = 'cash_flow'; $this->load->view('accounting/report/_action_buttons'); ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <table class="table table-bordered table-sm mb-0">
                <thead><tr><th>Keterangan</th><th class="num" style="width:180px;">Jumlah</th></tr></thead>
                <tbody>
                    <tr class="report-total-row"><td>Saldo Kas &amp; Bank Awal Periode</td><td class="num"><?=accounting_money($data['saldo_awal']);?></td></tr>
                    <?php foreach ($data['categories'] as $cat) { ?>
                        <tr class="report-section"><td colspan="2"><?=html_escape($cat['label']);?></td></tr>
                        <?php if (empty($cat['rows'])) { ?>
                            <tr><td colspan="2" class="text-muted small">Tidak ada transaksi.</td></tr>
                        <?php } ?>
                        <?php foreach ($cat['rows'] as $r) { ?>
                            <tr>
                                <td><span class="small text-muted mr-1"><?=accounting_date_id($r['tanggal']);?></span> <span class="account-code mr-1"><?=html_escape($r['nomor_jurnal']);?></span> <?=html_escape($r['deskripsi']);?></td>
                                <td class="num"><?=accounting_money($r['jumlah']);?></td>
                            </tr>
                        <?php } ?>
                        <tr class="report-total-row"><td class="text-right">Total <?=html_escape($cat['label']);?></td><td class="num"><?=accounting_money($cat['total']);?></td></tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr class="report-total-row"><td class="text-right">Kenaikan / (Penurunan) Kas Neto</td><td class="num"><?=accounting_money($data['kenaikan']);?></td></tr>
                    <tr class="report-total-row" style="font-size:1rem;"><td class="text-right">SALDO KAS &amp; BANK AKHIR PERIODE</td><td class="num"><?=accounting_money($data['saldo_akhir']);?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
