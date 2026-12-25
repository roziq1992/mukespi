<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Buku Besar</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/general_ledger');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Akun <span class="text-danger">*</span></label>
                    <select name="akun_id" class="form-control form-control-sm" required>
                        <option value="">-- Pilih akun --</option>
                        <?php foreach ($accounts as $a) { ?>
                            <option value="<?=(int) $a->id;?>" <?=(int) $akun_id === (int) $a->id ? 'selected' : '';?>><?=html_escape($a->kode . ' - ' . $a->nama . ' (' . accounting_tipe_label($a->tipe_akun) . ')');?></option>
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

    <?php if (!empty($data)) { ?>
        <?php $report_route = 'general_ledger'; $can_export = $can_export && !empty($data); $this->load->view('accounting/report/_action_buttons'); ?>
        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-book mr-1"></i> <?=html_escape($data['akun']->kode . ' - ' . $data['akun']->nama);?>
                <span class="badge badge-light border ml-1"><?=accounting_tipe_label($data['akun']->tipe_akun);?> / saldo normal <?=html_escape(ucfirst($data['akun']->saldo_normal));?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>No Jurnal</th>
                                <th>Sumber</th>
                                <th>Deskripsi</th>
                                <th>Keterangan</th>
                                <th>Referensi</th>
                                <th>Partner</th>
                                <th>Unit</th>
                                <th class="num">Debit</th>
                                <th class="num">Kredit</th>
                                <th class="num">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="report-section"><td colspan="8">SALDO AWAL</td><td class="num" colspan="3"><?=accounting_money($data['saldo_awal']);?></td></tr>
                            <?php if (empty($data['rows'])) { ?>
                                <tr><td colspan="11" class="empty-state">Tidak ada mutasi pada periode ini.</td></tr>
                            <?php } ?>
                            <?php foreach ($data['rows'] as $r) { ?>
                            <tr>
                                <td><?=accounting_date_id($r->tanggal);?></td>
                                <td class="small"><?=html_escape($r->nomor_jurnal);?></td>
                                <td class="small"><?=html_escape((string) $r->sumber);?></td>
                                <td class="small"><?=html_escape((string) $r->deskripsi);?></td>
                                <td class="small"><?=html_escape((string) $r->keterangan);?></td>
                                <td class="small"><?=html_escape((string) $r->referensi);?></td>
                                <td class="small"><?=html_escape((string) $r->partner_nama);?></td>
                                <td class="small"><?=html_escape((string) $r->unit_nama);?></td>
                                <td class="num"><?=accounting_money($r->debit);?></td>
                                <td class="num"><?=accounting_money($r->kredit);?></td>
                                <td class="num font-weight-bold"><?=accounting_money($r->saldo);?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr class="report-total-row">
                                <td colspan="8" class="text-right">TOTAL MUTASI &amp; SALDO AKHIR</td>
                                <td class="num"><?=accounting_money($data['total_debit']);?></td>
                                <td class="num"><?=accounting_money($data['total_kredit']);?></td>
                                <td class="num"><?=accounting_money($data['saldo_akhir']);?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="alert alert-info"><i class="fas fa-info-circle mr-1"></i> Pilih akun dan periode untuk menampilkan buku besar.</div>
    <?php } ?>
</div>
<?php $this->load->view('accounting/_script'); ?>
