<?php $this->load->view('accounting/_style'); ?>
<div class="container-fluid accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Dashboard Akuntansi</div>
            <div class="page-subtitle">Ringkasan posisi keuangan, kas/bank, dan aktivitas jurnal RS Airlangga</div>
        </div>
        <form method="get" action="<?=site_url('accounting');?>" class="form-inline">
            <select name="bulan" class="form-control form-control-sm mr-2">
                <?php for ($b = 1; $b <= 12; $b++) { ?>
                    <option value="<?=$b;?>" <?=$b === (int) $bulan ? 'selected' : '';?>><?=html_escape(accounting_bulan_nama($b));?></option>
                <?php } ?>
            </select>
            <input type="number" name="tahun" value="<?=(int) $tahun;?>" min="2000" max="2100" class="form-control form-control-sm mr-2" style="width:90px;">
            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter mr-1"></i> Tampilkan</button>
        </form>
    </div>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card"><div class="card-body">
                <div class="stat-label">Saldo Kas & Bank</div>
                <div class="stat-value"><?=accounting_money($summary['saldo_kas_bank']);?></div>
                <div class="small text-muted mt-1">Per <?=accounting_date_id($summary['tanggal']);?></div>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card" style="border-left-color:#1cc88a;"><div class="card-body">
                <div class="stat-label">Pendapatan Neto Bulan Ini</div>
                <div class="stat-value text-success"><?=accounting_money($summary['pendapatan_bulan']);?></div>
                <div class="small text-muted mt-1"><?=accounting_date_id($summary['mulai']);?> s/d <?=accounting_date_id($summary['sampai']);?></div>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card" style="border-left-color:#e74a3b;"><div class="card-body">
                <div class="stat-label">Beban Bulan Ini</div>
                <div class="stat-value text-danger"><?=accounting_money($summary['beban_bulan']);?></div>
                <div class="small text-muted mt-1">Total beban periode</div>
            </div></div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stat-card" style="border-left-color:#f6c23e;"><div class="card-body">
                <div class="stat-label">Laba / (Rugi) Bulan Ini</div>
                <div class="stat-value <?=$summary['laba_bulan'] < 0 ? 'text-danger' : 'text-primary';?>"><?=accounting_money($summary['laba_bulan']);?></div>
                <div class="small text-muted mt-1">Pendapatan neto - beban</div>
            </div></div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8 mb-3">
            <div class="card">
                <div class="card-header"><i class="fas fa-chart-line mr-1"></i> Tren Pendapatan & Beban 12 Bulan</div>
                <div class="card-body">
                    <canvas id="accountingChart" height="110"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4 mb-3">
            <div class="card">
                <div class="card-header"><i class="fas fa-info-circle mr-1"></i> Posisi Piutang & Hutang</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                            <tr><td>Piutang Pasien Umum</td><td class="num"><?=accounting_money($summary['piutang_pasien']);?></td></tr>
                            <tr><td>Piutang Pasien BPJS</td><td class="num"><?=accounting_money($summary['piutang_bpjs']);?></td></tr>
                            <tr><td>Hutang Usaha</td><td class="num"><?=accounting_money($summary['hutang_usaha']);?></td></tr>
                            <tr><td>Hutang Pajak</td><td class="num"><?=accounting_money($summary['hutang_pajak']);?></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card mt-3">
                <div class="card-header"><i class="fas fa-calendar-check mr-1"></i> Status Periode & Jurnal</div>
                <div class="card-body">
                    <?php if (!empty($summary['periode'])) { ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small">Periode berjalan</span>
                            <span class="badge badge-<?=$summary['periode']->status === 'open' ? 'success' : 'secondary';?>"><?=html_escape($summary['periode']->nama);?> (<?=html_escape($summary['periode']->status);?>)</span>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-warning py-2 mb-2 small">Belum ada periode untuk tanggal hari ini.</div>
                    <?php } ?>
                    <div class="d-flex justify-content-between small mb-1"><span>Periode open / total</span><span><?=(int) $periode_summary['open'];?> / <?=(int) $periode_summary['total'];?></span></div>
                    <div class="d-flex justify-content-between small mb-2"><span>Jurnal belum approved</span><span class="text-danger font-weight-bold"><?=(int) $summary['unapproved'];?></span></div>
                    <div class="d-flex flex-wrap">
                        <span class="badge badge-secondary mr-1 mb-1">Draft: <?=(int) $journal_status['draft'];?></span>
                        <span class="badge badge-warning mr-1 mb-1">Submitted: <?=(int) $journal_status['submitted'];?></span>
                        <span class="badge badge-success mr-1 mb-1">Approved: <?=(int) $journal_status['approved'];?></span>
                        <span class="badge badge-danger mr-1 mb-1">Rejected: <?=(int) $journal_status['rejected'];?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><i class="fas fa-compass mr-1"></i> Navigasi Cepat</div>
        <div class="card-body">
            <div class="row">
                <?php if ($can_coa) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/coa');?>"><i class="fas fa-sitemap mr-1"></i> Chart of Accounts</a></div>
                <?php } ?>
                <?php if ($can_journal) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/journal');?>"><i class="fas fa-book mr-1"></i> Jurnal Umum</a></div>
                <?php } ?>
                <?php if ($can_cash) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/cash');?>"><i class="fas fa-money-bill-wave mr-1"></i> Kas & Bank</a></div>
                <?php } ?>
                <?php if ($can_bank) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/bank');?>"><i class="fas fa-university mr-1"></i> Rekonsiliasi Bank</a></div>
                <?php } ?>
                <?php if ($can_period) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/period');?>"><i class="fas fa-calendar-alt mr-1"></i> Periode Akuntansi</a></div>
                <?php } ?>
                <?php if ($can_report) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/report');?>"><i class="fas fa-chart-line mr-1"></i> Laporan Keuangan</a></div>
                <?php } ?>
                <?php if ($can_master) { ?>
                <div class="col-md-3 mb-2"><a class="btn btn-outline-primary btn-block" href="<?=site_url('accounting/master');?>"><i class="fas fa-database mr-1"></i> Master Data</a></div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<script src="<?=base_url('assets/vendor/chart.js/Chart.min.js');?>"></script>
<script>
(function () {
    var canvas = document.getElementById('accountingChart');
    if (!canvas || typeof Chart === 'undefined') { return; }
    var labels = <?=json_encode($summary['chart']['labels']);?>;
    var rev = <?=json_encode($summary['chart']['pendapatan']);?>;
    var exp = <?=json_encode($summary['chart']['beban']);?>;
    new Chart(canvas.getContext('2d'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                { label: 'Pendapatan Neto', data: rev, borderColor: '#1cc88a', backgroundColor: 'rgba(28,200,138,.08)', fill: true, lineTension: .3 },
                { label: 'Beban', data: exp, borderColor: '#e74a3b', backgroundColor: 'rgba(231,74,59,.06)', fill: true, lineTension: .3 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            tooltips: {
                callbacks: {
                    label: function (tooltipItem, data) {
                        var v = Number(tooltipItem.yLabel || 0);
                        return data.datasets[tooltipItem.datasetIndex].label + ': Rp ' + v.toLocaleString('id-ID');
                    }
                }
            },
            scales: {
                yAxes: [{ ticks: { beginAtZero: true, callback: function (v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); } } }]
            }
        }
    });
})();
</script>
<?php $this->load->view('accounting/_script'); ?>
