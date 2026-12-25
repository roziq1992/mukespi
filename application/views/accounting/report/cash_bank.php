<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Kas &amp; Bank</div>
            <div class="page-subtitle">Periode <?=accounting_date_id($mulai);?> s/d <?=accounting_date_id($sampai);?></div>
        </div>
        <a href="<?=site_url('accounting/report');?>" class="btn btn-sm btn-light border no-print"><i class="fas fa-arrow-left mr-1"></i> Daftar Laporan</a>
    </div>

    <div class="card mb-3 no-print">
        <div class="card-body">
            <form method="get" action="<?=site_url('accounting/report/cash_bank');?>" class="filter-bar row align-items-end">
                <div class="col-md-3 mb-2">
                    <label>Rekening Kas/Bank</label>
                    <select name="cash_account_id" class="form-control form-control-sm">
                        <option value="0">Semua Rekening (ringkasan)</option>
                        <?php foreach ($cash_accounts as $a) { ?>
                            <option value="<?=(int) $a->id;?>" <?=(int) $cash_account_id === (int) $a->id ? 'selected' : '';?>><?=html_escape(ucfirst($a->jenis) . ' | ' . $a->kode . ' - ' . $a->nama);?></option>
                        <?php } ?>
                    </select>
                    <small class="text-muted">Pilih satu rekening untuk melihat rincian mutasi.</small>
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

    <?php $report_route = 'cash_bank'; $this->load->view('accounting/report/_action_buttons'); ?>

    <?php if ((int) $cash_account_id > 0) { ?>
        <?php if (empty($data['detail'])) { ?>
            <div class="alert alert-info"><i class="fas fa-info-circle mr-1"></i> Tidak ada mutasi pada rekening terpilih untuk periode ini.</div>
        <?php } ?>
        <?php if (!empty($data['summary'])) { ?>
            <div class="row mb-3">
                <?php foreach ($data['summary'] as $s) { ?>
                <div class="col-md-3 mb-2"><div class="card stat-card"><div class="card-body py-3"><div class="stat-label">Saldo Awal</div><div class="stat-value" style="font-size:1rem;"><?=accounting_money($s->saldo_awal);?></div></div></div></div>
                <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#1cc88a;"><div class="card-body py-3"><div class="stat-label">Total Masuk</div><div class="stat-value" style="font-size:1rem;"><?=accounting_money($s->total_masuk);?></div></div></div></div>
                <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#e74a3b;"><div class="card-body py-3"><div class="stat-label">Total Keluar</div><div class="stat-value" style="font-size:1rem;"><?=accounting_money($s->total_keluar);?></div></div></div></div>
                <div class="col-md-3 mb-2"><div class="card stat-card" style="border-left-color:#f6c23e;"><div class="card-body py-3"><div class="stat-label">Saldo Akhir</div><div class="stat-value" style="font-size:1rem;"><?=accounting_money($s->saldo_akhir);?></div></div></div></div>
                <?php } ?>
            </div>
        <?php } ?>
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-list mr-1"></i> Rincian Mutasi Rekening</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead><tr><th>Tanggal</th><th>No Jurnal</th><th>Deskripsi</th><th>Partner</th><th>Unit</th><th class="num">Masuk</th><th class="num">Keluar</th><th class="num">Saldo</th></tr></thead>
                        <tbody>
                        <?php if (empty($data['detail'])) { ?><tr><td colspan="8" class="empty-state">Belum ada data.</td></tr><?php } ?>
                        <?php foreach ($data['detail'] as $r) { ?>
                            <tr>
                                <td><?=accounting_date_id($r->tanggal);?></td>
                                <td class="small"><?=html_escape($r->nomor_jurnal);?></td>
                                <td class="small"><?=html_escape((string) $r->deskripsi);?></td>
                                <td class="small"><?=html_escape((string) $r->partner_nama);?></td>
                                <td class="small"><?=html_escape((string) $r->unit_nama);?></td>
                                <td class="num"><?=$r->debit > 0 ? accounting_money($r->debit) : '-';?></td>
                                <td class="num"><?=$r->kredit > 0 ? accounting_money($r->kredit) : '-';?></td>
                                <td class="num font-weight-bold"><?=accounting_money($r->saldo);?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="card mb-4">
            <div class="card-header"><i class="fas fa-university mr-1"></i> Ringkasan Seluruh Rekening Kas &amp; Bank</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm mb-0">
                        <thead><tr><th>Kode</th><th>Nama Rekening</th><th>Jenis</th><th>No Rekening</th><th class="num">Saldo Awal</th><th class="num">Total Masuk</th><th class="num">Total Keluar</th><th class="num">Saldo Akhir</th></tr></thead>
                        <tbody>
                        <?php if (empty($data['summary'])) { ?><tr><td colspan="8" class="empty-state">Belum ada rekening kas/bank.</td></tr><?php } ?>
                        <?php foreach ($data['summary'] as $r) { ?>
                            <tr>
                                <td class="account-code"><?=html_escape($r->kode);?></td>
                                <td><?=html_escape($r->nama);?></td>
                                <td><span class="badge badge-light border"><?=html_escape(ucfirst($r->jenis));?></span></td>
                                <td class="small"><?=html_escape((string) $r->nomor_rekening);?></td>
                                <td class="num"><?=accounting_money($r->saldo_awal);?></td>
                                <td class="num"><?=accounting_money($r->total_masuk);?></td>
                                <td class="num"><?=accounting_money($r->total_keluar);?></td>
                                <td class="num font-weight-bold"><?=accounting_money($r->saldo_akhir);?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
<?php $this->load->view('accounting/_script'); ?>
