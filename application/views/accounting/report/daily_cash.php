<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Buku Kas Harian</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/daily_cash');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Rekening Kas/Bank</label>
                    <select name="cash_account_id" class="form-control form-control-sm">
                        <option value="0">Semua Rekening</option>
                        <?php foreach ($cash_accounts as $a) { ?>
                            <option value="<?=(int) $a->id;?>" <?=(int) $cash_account_id === (int) $a->id ? 'selected' : '';?>><?=html_escape(ucfirst($a->jenis) . ' | ' . $a->kode . ' - ' . $a->nama);?></option>
                        <?php } ?>
                    </select>
                </div>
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

    <?php $report_route = 'daily_cash'; $this->load->view('accounting/report/_action_buttons'); ?>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-calendar-day mr-1"></i> Rekap Kas Harian
            <?php if (!empty($data['selected'])) { ?><span class="badge badge-light border ml-1"><?=html_escape($data['selected']->kode . ' - ' . $data['selected']->nama);?></span><?php } ?>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th class="num">Masuk</th><th class="num">Keluar</th><th class="num">Neto</th><th class="num">Saldo</th></tr></thead>
                    <tbody>
                        <tr class="report-total-row"><td>SALDO AWAL</td><td class="num">-</td><td class="num">-</td><td class="num">-</td><td class="num"><?=accounting_money($data['saldo_awal']);?></td></tr>
                        <?php if (empty($data['rows'])) { ?><tr><td colspan="5" class="empty-state">Tidak ada mutasi kas/bank pada periode ini.</td></tr><?php } ?>
                        <?php foreach ($data['rows'] as $r) { ?>
                            <tr>
                                <td><?=accounting_date_id($r->tanggal);?></td>
                                <td class="num"><?=accounting_money($r->masuk);?></td>
                                <td class="num"><?=accounting_money($r->keluar);?></td>
                                <td class="num <?=$r->neto < 0 ? 'text-danger' : '';?>"><?=accounting_money($r->neto);?></td>
                                <td class="num font-weight-bold"><?=accounting_money($r->saldo);?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
