<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Neraca Saldo</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/trial_balance');?>" class="filter-bar row align-items-end">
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

    <?php $report_route = 'trial_balance'; $this->load->view('accounting/report/_action_buttons'); ?>

    <?php if (empty($data['seimbang'])) { ?>
        <div class="alert alert-danger small"><i class="fas fa-exclamation-triangle mr-1"></i> Neraca saldo tidak seimbang. Selisih akhir Debit vs Kredit: <?=accounting_money($data['total']['akhir_debit'] - $data['total']['akhir_kredit']);?>. Periksa jurnal atau integritas data.</div>
    <?php } else { ?>
        <div class="alert alert-success small"><i class="fas fa-check-circle mr-1"></i> Neraca saldo seimbang.</div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th>Tipe</th>
                            <th class="num">Awal Debit</th>
                            <th class="num">Awal Kredit</th>
                            <th class="num">Mutasi Debit</th>
                            <th class="num">Mutasi Kredit</th>
                            <th class="num">Akhir Debit</th>
                            <th class="num">Akhir Kredit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rows'])) { ?>
                            <tr><td colspan="9" class="empty-state">Belum ada data akun/transaksi pada periode ini.</td></tr>
                        <?php } ?>
                        <?php foreach ($data['rows'] as $r) { ?>
                        <tr>
                            <td class="account-code"><?=html_escape($r->kode);?></td>
                            <td><?=html_escape($r->nama);?></td>
                            <td class="small"><?=html_escape(accounting_tipe_label($r->tipe_akun));?></td>
                            <td class="num"><?=$r->awal_debit != 0 ? accounting_money($r->awal_debit) : '-';?></td>
                            <td class="num"><?=$r->awal_kredit != 0 ? accounting_money($r->awal_kredit) : '-';?></td>
                            <td class="num"><?=$r->mut_debit != 0 ? accounting_money($r->mut_debit) : '-';?></td>
                            <td class="num"><?=$r->mut_kredit != 0 ? accounting_money($r->mut_kredit) : '-';?></td>
                            <td class="num"><?=$r->akhir_debit != 0 ? accounting_money($r->akhir_debit) : '-';?></td>
                            <td class="num"><?=$r->akhir_kredit != 0 ? accounting_money($r->akhir_kredit) : '-';?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="3" class="text-right">TOTAL</td>
                            <td class="num"><?=accounting_money($data['total']['awal_debit']);?></td>
                            <td class="num"><?=accounting_money($data['total']['awal_kredit']);?></td>
                            <td class="num"><?=accounting_money($data['total']['mut_debit']);?></td>
                            <td class="num"><?=accounting_money($data['total']['mut_kredit']);?></td>
                            <td class="num"><?=accounting_money($data['total']['akhir_debit']);?></td>
                            <td class="num"><?=accounting_money($data['total']['akhir_kredit']);?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
