 <?php
                                    $start = 0;
                                    $tahun = isset($tahun) ? (int) $tahun : (int) date('Y');
                                    $bulan = isset($bulan) ? (int) $bulan : (int) date('m');
                                    $cucitangan = isset($summary['N']) ? (int) $summary['N'] : 0;
                                    $tidakcucitangan = isset($summary['D']) ? (int) $summary['D'] : 0;
                                    $jml = isset($summary['jml']) ? (int) $summary['jml'] : 0;
                                    $persenN = $jml > 0 ? (($cucitangan/$jml)*100) : 0;
                                    $persenD = $jml > 0 ? (($tidakcucitangan/$jml)*100) : 0;
                                    
                                   
                                    
?>
 
 <div class="container-fluid">

          <!-- Page Heading -->
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Grafik Cuci Tangan</h1>
          </div>

          <?php if ($jml <= 0): ?>
          <div class="alert alert-warning shadow-sm mb-4" role="alert" style="border-radius:10px;">
            <strong><i class="fas fa-info-circle mr-1"></i>Data tidak ditemukan.</strong>
            Tidak ada audit cuci tangan untuk kombinasi filter tahun, bulan, unit, moment, atau profesi yang dipilih.
          </div>
          <?php endif; ?>

          <!-- Content Row -->
          <div class="row">

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Cuci Tangan</div>
                      <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $cucitangan; ?> Orang</div>
                    </div>
                    <div class="col-auto">
                      <i class="far fa-calendar-check fa-2x text-gray-300"></i>
                    </div>
                  </div>
              </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Tidak Cuci Tangan</div>
                      <div class="h5 mb-0 font-weight-bold text-red-800"><?php echo $tidakcucitangan; ?> Orang</div>
                    </div>
                    <div class="col-auto">
                        
                      <i class="fas fa-calendar-times fa-2x text-red-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Earnings (Monthly) Card Example -->
            <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-primary mb-1">% CUCI TANGAN</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format($persenN,2) ?>%</div>
                        </div>
                        <div class="col">
                          <div class="progress progress-sm mr-2">
                            <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo number_format($persenN, 2, '.', '') ?>%" aria-valuenow="<?php echo number_format($persenN, 2, '.', '') ?>" aria-valuemin="0" aria-valuemax="100"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Pending Requests Card Example -->
             <div class="col-xl-3 col-md-6 mb-4">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                      <div class="text-xs font-weight-bold text-info text-danger mb-1">% TIDAK CUCI TANGAN</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h5 mb-0 mr-3 font-weight-bold text-red-800"><?php echo number_format($persenD,2) ?>%</div>
                        </div>
                        <div class="col">
                          <div class="progress progress-sm mr-2">
                            <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo number_format($persenD, 2, '.', '') ?>%" aria-valuenow="<?php echo number_format($persenD, 2, '.', '') ?>" aria-valuemin="0" aria-valuemax="100"></div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Content Row -->
          
           <form action="<?php echo site_url('dashboard'); ?>" method="get" class="mb-4">
           <div class="d-sm-flex align-items-end flex-wrap" style="gap:12px">
            <div>
             <label for="tahun" class="font-weight-bold">Tahun</label>
             <select class="form-control form-control-solid" id="tahun" name="tahun">
              <?php if (!empty($year_list)): ?>
                <?php foreach ($year_list as $year_option): ?>
                  <option value="<?php echo (int) $year_option ?>" <?php echo (int) $tahun === (int) $year_option ? 'selected' : ''; ?>><?php echo (int) $year_option ?></option>
                <?php endforeach; ?>
              <?php else: ?>
                <?php for ($year_option = (int) date('Y'); $year_option >= 2020; $year_option--): ?>
                  <option value="<?php echo $year_option ?>" <?php echo (int) $tahun === $year_option ? 'selected' : ''; ?>><?php echo $year_option ?></option>
                <?php endfor; ?>
              <?php endif; ?>
             </select>
            </div>
            <div>
             <label for="bulan" class="font-weight-bold">Bulan</label>
             <select class="form-control form-control-solid" id="bulan" name="bulan">
              <?php for ($month_option = 1; $month_option <= 12; $month_option++): ?>
                <option value="<?php echo $month_option ?>" <?php echo (int) $bulan === $month_option ? 'selected' : ''; ?>><?php echo str_pad($month_option, 2, '0', STR_PAD_LEFT) ?></option>
              <?php endfor; ?>
             </select>
            </div>
            <div>
             <label for="filter_unit" class="font-weight-bold">Unit <small class="text-muted">(opsional)</small></label>
             <select class="form-control form-control-solid" id="filter_unit" name="unit">
              <option value="">Semua Unit</option>
              <?php foreach ($unit_list as $unit): ?>
                <option value="<?php echo (int) $unit->id_unit ?>" <?php echo (int) $unit_filter === (int) $unit->id_unit ? 'selected' : ''; ?>><?php echo html_escape($unit->nm_unit) ?></option>
              <?php endforeach; ?>
             </select>
            </div>
            <div>
             <label for="filter_moment" class="font-weight-bold">Moment <small class="text-muted">(opsional)</small></label>
             <select class="form-control form-control-solid" id="filter_moment" name="moment">
              <option value="">Semua Moment</option>
              <?php foreach ($moment_list as $moment): ?>
                <option value="<?php echo (int) $moment->id_moment ?>" <?php echo (int) $moment_filter === (int) $moment->id_moment ? 'selected' : ''; ?>><?php echo html_escape($moment->nm_moment) ?></option>
              <?php endforeach; ?>
             </select>
            </div>
            <div>
             <label for="filter_profesi" class="font-weight-bold">Profesi <small class="text-muted">(opsional)</small></label>
             <select class="form-control form-control-solid" id="filter_profesi" name="profesi">
              <option value="">Semua Profesi</option>
              <?php foreach ($profesi_list as $profesi_option): ?>
                <option value="<?php echo html_escape($profesi_option) ?>" <?php echo $profesi_filter === $profesi_option ? 'selected' : ''; ?>><?php echo html_escape($profesi_option) ?></option>
              <?php endforeach; ?>
             </select>
            </div>
            <div>
              <button type="submit" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-filter fa-sm text-white-50"></i> Apply Filter
              </button>
            </div>
          </div>
         </form>

          <div class="row">

            <!-- Area Chart -->
            <div class="col-xl-12 col-lg-7">
              <div class="card shadow mb-4">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-primary">Grafik Kepatuhan Cuci Tangan</h6>
                  <div class="dropdown no-arrow">
                    <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                      <div class="dropdown-header">Dropdown Header:</div>
                      <a class="dropdown-item" href="#">Action</a>
                      <a class="dropdown-item" href="#">Another action</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="#">Something else here</a>
                    </div>
                  </div>
                </div>
                <!-- Card Body -->
                <div class="card-body">
                  <?php if ($jml <= 0): ?>
                  <div class="text-center text-muted py-5">
                    <i class="fas fa-chart-line fa-3x mb-3 text-gray-300"></i>
                    <div class="font-weight-bold">Grafik belum dapat ditampilkan</div>
                    <small>Belum ada data pada filter yang dipilih.</small>
                  </div>
                  <?php else: ?>
                  <div class="chart-area">
                    <canvas id="myAreaChart"></canvas>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>

            <!-- Pie Chart -->
         
          </div>
        
        </div>
        
 