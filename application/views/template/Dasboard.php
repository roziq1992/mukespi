<?php
$tahun = isset($tahun) ? (int) $tahun : (int) date('Y');
$bulan = isset($bulan) ? (int) $bulan : (int) date('m');
$cucitangan = isset($summary['N']) ? (int) $summary['N'] : 0;
$tidakcucitangan = isset($summary['D']) ? (int) $summary['D'] : 0;
$jml = isset($summary['jml']) ? (int) $summary['jml'] : 0;
$persenN = $jml > 0 ? (($cucitangan / $jml) * 100) : 0;
$persenD = $jml > 0 ? (($tidakcucitangan / $jml) * 100) : 0;
?>

<style>
    .ctd-filter-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(15,23,42,.05);
        padding: 16px;
        margin-bottom: 20px;
    }
    .ctd-filter-grid {
        display: grid;
        grid-template-columns: repeat(6, minmax(120px, 1fr));
        gap: 12px;
        align-items: end;
    }
    .ctd-filter-grid label {
        display: block;
        margin-bottom: 5px;
        font-size: 12.5px;
        color: #334155;
    }
    .ctd-filter-grid .form-control {
        width: 100%;
        height: 38px;
        font-size: 13px;
    }
    .ctd-filter-action {
        display: flex;
        align-items: flex-end;
    }
    .ctd-filter-action .btn {
        width: 100%;
        height: 38px;
        white-space: nowrap;
    }
    .ctd-card-text {
        min-height: 58px;
    }
    .ctd-empty-chart {
        min-height: 260px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }
    @media (max-width: 1199.98px) {
        .ctd-filter-grid { grid-template-columns: repeat(3, minmax(160px, 1fr)); }
    }
    @media (max-width: 767.98px) {
        .ctd-filter-grid { grid-template-columns: repeat(2, minmax(130px, 1fr)); }
    }
    @media (max-width: 575.98px) {
        .ctd-filter-grid { grid-template-columns: 1fr; }
    }
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Grafik Cuci Tangan</h1>
    </div>

    <?php if ($jml <= 0): ?>
        <div class="alert alert-warning shadow-sm mb-4" role="alert" style="border-radius:10px;">
            <strong><i class="fas fa-info-circle mr-1"></i>Data tidak ditemukan.</strong>
            Tidak ada audit cuci tangan untuk kombinasi filter tahun, bulan, unit, moment, atau profesi yang dipilih.
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body ctd-card-text">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Cuci Tangan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $cucitangan; ?> Orang</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body ctd-card-text">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tidak Cuci Tangan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $tidakcucitangan; ?> Orang</div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body ctd-card-text">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">% Cuci Tangan</div>
                    <div class="h5 mb-1 font-weight-bold text-gray-800"><?php echo number_format($persenN, 2); ?>%</div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-info" role="progressbar"
                             style="width: <?php echo number_format($persenN, 2, '.', ''); ?>%"
                             aria-valuenow="<?php echo number_format($persenN, 2, '.', ''); ?>"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body ctd-card-text">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">% Tidak Cuci Tangan</div>
                    <div class="h5 mb-1 font-weight-bold text-gray-800"><?php echo number_format($persenD, 2); ?>%</div>
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-danger" role="progressbar"
                             style="width: <?php echo number_format($persenD, 2, '.', ''); ?>%"
                             aria-valuenow="<?php echo number_format($persenD, 2, '.', ''); ?>"
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form action="<?php echo site_url('dashboard'); ?>" method="get" class="ctd-filter-card">
        <div class="ctd-filter-grid">
            <div>
                <label for="tahun" class="font-weight-bold">Tahun</label>
                <select class="form-control" id="tahun" name="tahun">
                    <?php if (!empty($year_list)): ?>
                        <?php foreach ($year_list as $year_option): ?>
                            <option value="<?php echo (int) $year_option ?>" <?php echo (int) $tahun === (int) $year_option ? 'selected' : ''; ?>>
                                <?php echo (int) $year_option ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php for ($year_option = (int) date('Y'); $year_option >= 2020; $year_option--): ?>
                            <option value="<?php echo $year_option ?>" <?php echo (int) $tahun === $year_option ? 'selected' : ''; ?>>
                                <?php echo $year_option ?>
                            </option>
                        <?php endfor; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div>
                <label for="bulan" class="font-weight-bold">Bulan</label>
                <select class="form-control" id="bulan" name="bulan">
                    <?php for ($month_option = 1; $month_option <= 12; $month_option++): ?>
                        <option value="<?php echo $month_option ?>" <?php echo (int) $bulan === $month_option ? 'selected' : ''; ?>>
                            <?php echo str_pad($month_option, 2, '0', STR_PAD_LEFT); ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>

            <div>
                <label for="filter_unit" class="font-weight-bold">Unit <small class="text-muted">(opsional)</small></label>
                <select class="form-control" id="filter_unit" name="unit">
                    <option value="">Semua Unit</option>
                    <?php foreach ($unit_list as $unit): ?>
                        <option value="<?php echo (int) $unit->id_unit ?>" <?php echo (int) $unit_filter === (int) $unit->id_unit ? 'selected' : ''; ?>>
                            <?php echo html_escape($unit->nm_unit); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="filter_moment" class="font-weight-bold">Moment <small class="text-muted">(opsional)</small></label>
                <select class="form-control" id="filter_moment" name="moment">
                    <option value="">Semua Moment</option>
                    <?php foreach ($moment_list as $moment): ?>
                        <option value="<?php echo (int) $moment->id_moment ?>" <?php echo (int) $moment_filter === (int) $moment->id_moment ? 'selected' : ''; ?>>
                            <?php echo html_escape($moment->nm_moment); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label for="filter_profesi" class="font-weight-bold">Profesi <small class="text-muted">(opsional)</small></label>
                <select class="form-control" id="filter_profesi" name="profesi">
                    <option value="">Semua Profesi</option>
                    <?php foreach ($profesi_list as $profesi_option): ?>
                        <option value="<?php echo html_escape($profesi_option) ?>" <?php echo $profesi_filter === $profesi_option ? 'selected' : ''; ?>>
                            <?php echo html_escape($profesi_option); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="ctd-filter-action">
                <button type="submit" class="btn btn-primary shadow-sm">
                    <i class="fas fa-filter mr-1"></i>Apply Filter
                </button>
            </div>
        </div>
    </form>

    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Grafik Kepatuhan Cuci Tangan</h6>
                </div>
                <div class="card-body">
                    <?php if ($jml <= 0): ?>
                        <div class="ctd-empty-chart">
                            <i class="fas fa-chart-line fa-3x mb-3 text-gray-300"></i>
                            <div class="font-weight-bold">Grafik belum dapat ditampilkan</div>
                            <small>Belum ada data pada filter yang dipilih.</small>
                        </div>
                    <?php else: ?>
                        <div class="chart-area" style="height:360px;">
                            <canvas id="myAreaChart"></canvas>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
