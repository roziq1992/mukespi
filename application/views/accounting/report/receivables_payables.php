<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Hutang &amp; Piutang</div>
            <div class="page-subtitle">Per <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/receivables_payables');?>" class="filter-bar row align-items-end">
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

    <?php $report_route = 'receivables_payables'; $this->load->view('accounting/report/_action_buttons'); ?>

    <div class="row mb-3">
        <div class="col-md-6 mb-2"><div class="card stat-card" style="border-left-color:#1cc88a;"><div class="card-body py-3"><div class="stat-label">Total Piutang</div><div class="stat-value"><?=accounting_money($data['total_piutang']);?></div></div></div></div>
        <div class="col-md-6 mb-2"><div class="card stat-card" style="border-left-color:#e74a3b;"><div class="card-body py-3"><div class="stat-label">Total Hutang</div><div class="stat-value"><?=accounting_money($data['total_hutang']);?></div></div></div></div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-file-invoice-dollar mr-1"></i> Piutang (Aset)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Nama Akun</th><th>Partner</th><th class="num">Saldo</th></tr></thead>
                    <tbody>
                        <?php if (empty($data['piutang'])) { ?><tr><td colspan="4" class="empty-state">Tidak ada saldo piutang.</td></tr><?php } ?>
                        <?php foreach ($data['piutang'] as $acc) { ?>
                            <tr class="report-section"><td><?=html_escape($acc->kode);?></td><td colspan="2"><?=html_escape($acc->nama);?></td><td class="num"><?=accounting_money($acc->saldo);?></td></tr>
                            <?php if (empty($acc->partners)) { ?>
                                <tr><td></td><td></td><td class="small text-muted">-</td><td class="num"><?=accounting_money($acc->saldo);?></td></tr>
                            <?php } else { ?>
                                <?php foreach ($acc->partners as $p) { ?>
                                    <tr><td></td><td></td><td class="small"><?=html_escape($p['partner_nama']);?></td><td class="num"><?=accounting_money($p['saldo']);?></td></tr>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                    <tfoot><tr class="report-total-row"><td colspan="3" class="text-right">TOTAL PIUTANG</td><td class="num"><?=accounting_money($data['total_piutang']);?></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-hand-holding-usd mr-1"></i> Hutang (Kewajiban)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Kode</th><th>Nama Akun</th><th>Partner</th><th class="num">Saldo</th></tr></thead>
                    <tbody>
                        <?php if (empty($data['hutang'])) { ?><tr><td colspan="4" class="empty-state">Tidak ada saldo hutang.</td></tr><?php } ?>
                        <?php foreach ($data['hutang'] as $acc) { ?>
                            <tr class="report-section"><td><?=html_escape($acc->kode);?></td><td colspan="2"><?=html_escape($acc->nama);?></td><td class="num"><?=accounting_money($acc->saldo);?></td></tr>
                            <?php if (empty($acc->partners)) { ?>
                                <tr><td></td><td></td><td class="small text-muted">-</td><td class="num"><?=accounting_money($acc->saldo);?></td></tr>
                            <?php } else { ?>
                                <?php foreach ($acc->partners as $p) { ?>
                                    <tr><td></td><td></td><td class="small"><?=html_escape($p['partner_nama']);?></td><td class="num"><?=accounting_money($p['saldo']);?></td></tr>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                    <tfoot><tr class="report-total-row"><td colspan="3" class="text-right">TOTAL HUTANG</td><td class="num"><?=accounting_money($data['total_hutang']);?></td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
