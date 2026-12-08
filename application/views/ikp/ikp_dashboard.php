<?php
$chart_colors = array(
    '#4e73df', '#1cc88a', '#f6c23e', '#e74a3b',
    '#36b9cc', '#858796', '#5a5c69', '#fd7e14',
);
$chart_datasets = array();
foreach ($jenis_insiden as $index => $jenis) {
    $chart_datasets[] = array(
        'label' => $jenis,
        'data' => array_values($jumlah_per_jenis[$jenis]),
        'backgroundColor' => $chart_colors[$index % count($chart_colors)],
    );
}
?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Dashboard IKP</h1>
            <p class="mb-0 text-muted">Jumlah laporan berdasarkan jenis insiden per bulan.</p>
        </div>
        <div class="mt-3 mt-sm-0">
            <a href="<?php echo site_url('ikp'); ?>" class="btn btn-outline-primary">
                <i class="fas fa-list mr-1"></i> Data IKP
            </a>
            <a href="<?php echo site_url('ikp/create'); ?>" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Laporan
            </a>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get" action="<?php echo site_url('ikp/dashboard'); ?>" class="form-inline">
                <label for="ikpTahun" class="mr-2 font-weight-bold">Tahun kejadian</label>
                <select id="ikpTahun" name="tahun" class="form-control mr-2">
                    <?php foreach ($tahun_list as $tahun_option): ?>
                        <option value="<?php echo (int) $tahun_option; ?>" <?php echo (int) $tahun_option === (int) $tahun ? 'selected' : ''; ?>>
                            <?php echo (int) $tahun_option; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-filter mr-1"></i> Tampilkan
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Insiden Tahun <?php echo (int) $tahun; ?></div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo number_format((int) $total_tahun); ?></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Jenis Insiden Tercatat</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo count($jenis_insiden); ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Jumlah Insiden per Bulan dan Jenis — <?php echo (int) $tahun; ?></h6>
        </div>
        <div class="card-body">
            <?php if (empty($jenis_insiden)): ?>
                <div class="text-center text-muted py-5">Belum ada data jenis insiden untuk ditampilkan.</div>
            <?php else: ?>
                <div style="height: 360px;">
                    <canvas id="ikpInsidenChart" aria-label="Grafik jumlah insiden per bulan berdasarkan jenis insiden" role="img"></canvas>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Rincian Jumlah per Bulan — <?php echo (int) $tahun; ?></h6>
        </div>
        <div class="card-body">
            <?php if (empty($jenis_insiden)): ?>
                <div class="text-center text-muted py-3">Belum ada data IKP.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>Bulan</th>
                                <?php foreach ($jenis_insiden as $jenis): ?>
                                    <th><?php echo html_escape($jenis); ?></th>
                                <?php endforeach; ?>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bulan_list as $index => $bulan): ?>
                                <tr>
                                    <th><?php echo html_escape($bulan); ?></th>
                                    <?php foreach ($jenis_insiden as $jenis): ?>
                                        <td class="text-center"><?php echo (int) $jumlah_per_jenis[$jenis][$index]; ?></td>
                                    <?php endforeach; ?>
                                    <td class="text-center font-weight-bold"><?php echo (int) $jumlah_per_bulan[$index]; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <th>Total</th>
                                <?php foreach ($jenis_insiden as $jenis): ?>
                                    <td class="text-center"><?php echo array_sum($jumlah_per_jenis[$jenis]); ?></td>
                                <?php endforeach; ?>
                                <td class="text-center"><?php echo (int) $total_tahun; ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (!empty($jenis_insiden)): ?>
<script src="<?php echo base_url('assets/vendor/chart.js/Chart.min.js'); ?>"></script>
<script>
(function () {
    var canvas = document.getElementById('ikpInsidenChart');
    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    var labels = <?php echo json_encode($bulan_list, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
    var datasets = <?php echo json_encode($chart_datasets, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                position: 'bottom'
            },
            tooltips: {
                mode: 'index',
                intersect: false
            },
            scales: {
                xAxes: [{
                    stacked: true
                }],
                yAxes: [{
                    stacked: true,
                    ticks: {
                        beginAtZero: true,
                        min: 0,
                        stepSize: 1,
                        precision: 0
                    }
                }]
            }
        }
    });
})();
</script>
<?php endif; ?>
