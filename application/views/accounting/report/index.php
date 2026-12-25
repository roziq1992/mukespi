<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Laporan Akuntansi</div>
            <div class="page-subtitle">Semua laporan hanya berasal dari jurnal berstatus approved dan belum dihapus</div>
        </div>
        <a href="<?=site_url('accounting');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Dashboard</a>
    </div>

    <div class="card mb-4">
        <div class="card-body py-3">
            <div class="row">
                <div class="col-md-4 mb-2">
                    <div class="stat-label">Periode Hari Ini</div>
                    <?php if (!empty($summary['current'])) { ?>
                        <div class="font-weight-bold"><?=html_escape($summary['current']->nama);?> <?=accounting_status_badge($summary['current']->status);?></div>
                        <div class="small text-muted"><?=accounting_date_id($summary['current']->tanggal_mulai);?> s/d <?=accounting_date_id($summary['current']->tanggal_selesai);?></div>
                    <?php } else { ?><div class="text-danger small">Belum ada periode aktif untuk tanggal hari ini.</div><?php } ?>
                </div>
                <div class="col-md-2 mb-2"><div class="stat-label">Periode Terbuka</div><div class="stat-value"><?=(int) $summary['open'];?></div></div>
                <div class="col-md-2 mb-2"><div class="stat-label">Periode Ditutup</div><div class="stat-value"><?=(int) $summary['closed'];?></div></div>
                <div class="col-md-4 mb-2 small text-muted d-flex align-items-center">
                    <?php if ($can_export) { ?>
                        <span><i class="fas fa-info-circle mr-1"></i> Tombol Excel dan PDF tersedia di masing-masing laporan.</span>
                    <?php } else { ?>
                        <span><i class="fas fa-lock mr-1"></i> Anda tidak memiliki izin export; laporan tetap dapat dilihat dan dicetak.</span>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/general_ledger');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-book"></i><div><div class="font-weight-bold">Buku Besar</div><div class="small text-muted">Rincian mutasi dan saldo per akun dengan saldo awal</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/trial_balance');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-balance-scale"></i><div><div class="font-weight-bold">Neraca Saldo</div><div class="small text-muted">Saldo awal, mutasi, dan saldo akhir seluruh akun</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/income_statement');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-chart-line"></i><div><div class="font-weight-bold">Laporan Laba Rugi</div><div class="small text-muted">Pendapatan, potongan, beban, dan laba/rugi periode</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/balance_sheet');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-building"></i><div><div class="font-weight-bold">Neraca</div><div class="small text-muted">Posisi aset, kewajiban, dan ekuitas pada tanggal tertentu</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/cash_flow');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-water"></i><div><div class="font-weight-bold">Laporan Arus Kas</div><div class="small text-muted">Arus kas operasi, investasi, dan pendanaan</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/equity_statement');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-landmark"></i><div><div class="font-weight-bold">Perubahan Ekuitas</div><div class="small text-muted">Saldo awal, penambahan, pengurangan, dan saldo akhir ekuitas</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/cash_bank');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-university"></i><div><div class="font-weight-bold">Laporan Kas & Bank</div><div class="small text-muted">Mutasi dan saldo seluruh rekening kas/bank</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/daily_cash');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-calendar-day"></i><div><div class="font-weight-bold">Buku Kas Harian</div><div class="small text-muted">Rekap masuk, keluar, neto, dan saldo harian</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/receivables_payables');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-file-invoice-dollar"></i><div><div class="font-weight-bold">Hutang & Piutang</div><div class="small text-muted">Saldo piutang dan hutang beserta breakdown partner</div></div></div>
            </a>
        </div>
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="<?=site_url('accounting/report/aging_receivables');?>" class="report-menu-card">
                <div class="d-flex align-items-start"><i class="fas fa-hourglass-half"></i><div><div class="font-weight-bold">Umur Piutang</div><div class="small text-muted">Analisis umur piutang per partner (1-30, 31-60, 61-90, &gt;90 hari)</div></div></div>
            </a>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
