<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Umur Piutang</div>
            <div class="page-subtitle">Per <?=accounting_date_id($sampai);?> (metode FIFO per akun dan partner)</div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/aging_receivables');?>" class="filter-bar row align-items-end">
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

    <?php $report_route = 'aging_receivables'; $this->load->view('accounting/report/_action_buttons'); ?>

    <div class="alert alert-info small">
        <i class="fas fa-info-circle mr-1"></i> Umur dihitung dari tanggal jurnal debit piutang sampai tanggal laporan. Kredit piutang mengurangi debit tertua terlebih dahulu (FIFO); kelebihan kredit ditampilkan negatif pada kolom 1-30 Hari.
    </div>

    <div class="card mb-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Partner</th>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th class="num">Total</th>
                            <th class="num">1-30 Hari</th>
                            <th class="num">31-60 Hari</th>
                            <th class="num">61-90 Hari</th>
                            <th class="num">&gt; 90 Hari</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rows'])) { ?><tr><td colspan="8" class="empty-state">Tidak ada saldo piutang.</td></tr><?php } ?>
                        <?php foreach ($data['rows'] as $r) { ?>
                            <tr>
                                <td class="font-weight-bold"><?=html_escape($r->partner_nama);?></td>
                                <td class="account-code"><?=html_escape($r->kode);?></td>
                                <td><?=html_escape($r->nama);?></td>
                                <td class="num font-weight-bold"><?=accounting_money($r->total);?></td>
                                <td class="num"><?=accounting_money($r->b1);?></td>
                                <td class="num"><?=accounting_money($r->b2);?></td>
                                <td class="num"><?=accounting_money($r->b3);?></td>
                                <td class="num"><?=accounting_money($r->b4);?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                    <tfoot>
                        <tr class="report-total-row">
                            <td colspan="3" class="text-right">TOTAL</td>
                            <td class="num"><?=accounting_money($data['total']['total']);?></td>
                            <td class="num"><?=accounting_money($data['total']['b1']);?></td>
                            <td class="num"><?=accounting_money($data['total']['b2']);?></td>
                            <td class="num"><?=accounting_money($data['total']['b3']);?></td>
                            <td class="num"><?=accounting_money($data['total']['b4']);?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
