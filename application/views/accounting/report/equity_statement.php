<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Perubahan Ekuitas</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/equity_statement');?>" class="filter-bar row align-items-end">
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

    <?php $report_route = 'equity_statement'; $this->load->view('accounting/report/_action_buttons'); ?>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th class="num">Saldo Awal</th>
                            <th class="num">Penambahan</th>
                            <th class="num">Pengurangan</th>
                            <th class="num">Saldo Akhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rows'])) { ?><tr><td colspan="6" class="empty-state">Tidak ada mutasi akun ekuitas pada periode ini.</td></tr><?php } ?>
                        <?php foreach ($data['rows'] as $r) { ?>
                            <tr>
                                <td class="account-code"><?=html_escape($r->kode);?></td>
                                <td><?=html_escape($r->nama);?></td>
                                <td class="num"><?=accounting_money($r->saldo_awal);?></td>
                                <td class="num"><?=accounting_money($r->penambahan);?></td>
                                <td class="num"><?=accounting_money($r->pengurangan);?></td>
                                <td class="num"><?=accounting_money($r->saldo_akhir);?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td></td>
                            <td>Laba / (Rugi) Periode Berjalan</td>
                            <td class="num">-</td>
                            <td class="num"><?=accounting_money($data['laba_periode']);?></td>
                            <td class="num">-</td>
                            <td class="num"><?=accounting_money($data['laba_periode']);?></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="2" class="text-right">TOTAL EKUITAS AKHIR</td>
                            <td class="num"><?=accounting_money($data['total_awal']);?></td>
                            <td class="num"><?=accounting_money($data['total_penambahan']);?></td>
                            <td class="num"><?=accounting_money($data['total_pengurangan']);?></td>
                            <td class="num"><?=accounting_money($data['total_akhir']);?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
