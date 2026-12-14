<style>
    .ctu-card { background:#fff; border:1px solid #dbe3ea; border-radius:14px; overflow:hidden; box-shadow:0 8px 22px rgba(15,23,42,.06); margin-bottom:24px; }
    .ctu-header { background:linear-gradient(135deg,#1e293b,#0f172a); color:#fff; padding:18px 22px; }
    .ctu-header h2 { font-size:18px; margin:0; }
    .ctu-header p { color:#94a3b8; font-size:12.5px; margin:4px 0 0; }
    .ctu-body { padding:20px; }
    .ctu-filter { display:flex; flex-wrap:wrap; align-items:flex-end; gap:12px; padding:14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; margin-bottom:18px; }
    .ctu-filter .form-group { margin:0; min-width:170px; }
    .ctu-filter label { font-size:12px; color:#475569; font-weight:700; margin-bottom:5px; }
    .ctu-filter .form-control { font-size:13px; height:38px; }
    .ctu-btn { border:none; border-radius:8px; padding:9px 14px; font-size:13px; font-weight:700; }
    .ctu-btn-search { background:#0d9488; color:#fff; }
    .ctu-btn-reset { background:#e2e8f0; color:#334155; display:inline-flex; align-items:center; height:38px; }
    .ctu-summary { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:10px; margin-bottom:18px; }
    .ctu-summary-card { border:1px solid #e2e8f0; border-left:4px solid #0d9488; border-radius:10px; padding:12px 14px; background:#fff; }
    .ctu-summary-card .name { font-size:12px; color:#64748b; font-weight:700; white-space:normal; }
    .ctu-summary-card .value { font-size:20px; color:#0f766e; font-weight:800; margin-top:4px; }
    .ctu-table-wrap { width:100%; overflow-x:auto; border:1px solid #e2e8f0; border-radius:10px; }
    .ctu-table { width:100%; border-collapse:collapse; font-size:13px; }
    .ctu-table th { background:#f1f5f9; color:#334155; border-bottom:2px solid #cbd5e1; padding:10px 12px; text-transform:uppercase; font-size:11px; white-space:nowrap; }
    .ctu-table td { border-bottom:1px solid #e2e8f0; padding:9px 12px; color:#334155; }
    .ctu-table tbody tr:hover { background:#f8fafc; }
    .ctu-unit-row td { background:#ecfeff; color:#0f766e; font-weight:800; border-bottom:1px solid #a5f3fc; }
    .ctu-unit-subrow td { padding-left:24px; }
    .ctu-total td { background:#f8fafc; font-weight:800; }
    .ctu-percent { display:inline-flex; min-width:64px; justify-content:center; border-radius:999px; padding:4px 8px; background:#dcfce7; color:#166534; font-weight:800; }
    .ctu-percent.low { background:#fee2e2; color:#991b1b; }
    .ctu-percent.mid { background:#fef3c7; color:#92400e; }
    .ctu-empty { padding:28px 14px; text-align:center; color:#64748b; }
    @media (max-width:576px) {
        .ctu-body { padding:12px; }
        .ctu-filter .form-group { width:100%; }
        .ctu-filter .ctu-btn { width:100%; justify-content:center; }
    }
</style>

<div class="container-fluid">
    <div class="ctu-card">
        <div class="ctu-header">
            <h2>Laporan Cuci Tangan Per Unit</h2>
            <p>Rekap kepatuhan cuci tangan berdasarkan unit kerja</p>
        </div>
        <div class="ctu-body">
            <form method="get" action="<?php echo site_url('cuci_tangan/lprperunit'); ?>" class="ctu-filter">
                <div class="form-group">
                    <label for="ctu_awal">Tanggal Mulai</label>
                    <input type="date" id="ctu_awal" name="tgl1" class="form-control" value="<?php echo html_escape($tanggal_awal); ?>">
                </div>
                <div class="form-group">
                    <label for="ctu_akhir">Tanggal Akhir</label>
                    <input type="date" id="ctu_akhir" name="tgl2" class="form-control" value="<?php echo html_escape($tanggal_akhir); ?>">
                </div>
                <div class="form-group">
                    <label for="ctu_unit">Unit Kerja</label>
                    <select id="ctu_unit" name="unit" class="form-control">
                        <option value="">Semua Unit</option>
                        <?php foreach ($unit_list as $unit): ?>
                            <option value="<?php echo (int) $unit->id_unit ?>" <?php echo (int) $id_unit === (int) $unit->id_unit ? 'selected' : ''; ?>>
                                <?php echo html_escape($unit->nm_unit); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="ctu-btn ctu-btn-search"><i class="fas fa-search mr-1"></i>Cari</button>
                <a href="<?php echo site_url('cuci_tangan/lprperunit'); ?>" class="ctu-btn ctu-btn-reset">Reset</a>
            </form>

            <?php
            $grand_n = 0;
            $grand_d = 0;
            $grand_total = 0;
            foreach ($report_summary as $row) {
                $grand_n += (int) $row->N;
                $grand_d += (int) $row->D;
                $grand_total += (int) $row->total;
            }
            $grand_percent = $grand_total > 0 ? round(($grand_n / $grand_total) * 100, 2) : 0;
            ?>

            <div class="ctu-summary">
                <div class="ctu-summary-card">
                    <div class="name">Total Observasi</div>
                    <div class="value"><?php echo $grand_total; ?></div>
                </div>
                <div class="ctu-summary-card">
                    <div class="name">Cuci Tangan Ya (N)</div>
                    <div class="value"><?php echo $grand_n; ?></div>
                </div>
                <div class="ctu-summary-card">
                    <div class="name">Cuci Tangan Tidak (D)</div>
                    <div class="value"><?php echo $grand_d; ?></div>
                </div>
                <div class="ctu-summary-card">
                    <div class="name">Persentase Kepatuhan</div>
                    <div class="value"><?php echo number_format($grand_percent, 2); ?>%</div>
                </div>
            </div>

            <div class="ctu-table-wrap">
                <table class="ctu-table">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>Tanggal</th>
                            <th class="text-center">N (Ya)</th>
                            <th class="text-center">D (Tidak)</th>
                            <th class="text-center">Total</th>
                            <th class="text-center">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($report_rows)): ?>
                            <tr>
                                <td colspan="6" class="ctu-empty">Tidak ada data pada filter yang dipilih.</td>
                            </tr>
                        <?php else:
                            $current_unit = NULL;
                            $unit_n = 0;
                            $unit_d = 0;
                            $unit_total = 0;
                            $printed = array();
                            foreach ($report_rows as $row):
                                if ($current_unit !== (int) $row->id_unit):
                                    if ($current_unit !== NULL):
                                        $unit_percent = $unit_total > 0 ? round(($unit_n / $unit_total) * 100, 2) : 0;
                                        $unit_class = $unit_percent >= 80 ? '' : ($unit_percent >= 60 ? 'mid' : 'low');
                                    ?>
                                    <tr class="ctu-total">
                                        <td colspan="2">Total <?php echo html_escape($unit_name); ?></td>
                                        <td class="text-center"><?php echo $unit_n; ?></td>
                                        <td class="text-center"><?php echo $unit_d; ?></td>
                                        <td class="text-center"><?php echo $unit_total; ?></td>
                                        <td class="text-center"><span class="ctu-percent <?php echo $unit_class; ?>"><?php echo number_format($unit_percent, 2); ?>%</span></td>
                                    </tr>
                                    <?php
                                    endif;
                                    $current_unit = (int) $row->id_unit;
                                    $unit_name = $row->nm_unit;
                                    $unit_n = 0;
                                    $unit_d = 0;
                                    $unit_total = 0;
                                ?>
                                <tr class="ctu-unit-row">
                                    <td colspan="6"><?php echo html_escape($row->nm_unit); ?></td>
                                </tr>
                                <?php endif;

                                $n = (int) $row->N;
                                $d = (int) $row->D;
                                $total = (int) $row->total;
                                $percent = $total > 0 ? round(($n / $total) * 100, 2) : 0;
                                $percent_class = $percent >= 80 ? '' : ($percent >= 60 ? 'mid' : 'low');
                                $unit_n += $n;
                                $unit_d += $d;
                                $unit_total += $total;
                            ?>
                            <tr class="ctu-unit-subrow">
                                <td></td>
                                <td><?php echo html_escape($row->tanggal); ?></td>
                                <td class="text-center"><?php echo $n; ?></td>
                                <td class="text-center"><?php echo $d; ?></td>
                                <td class="text-center"><?php echo $total; ?></td>
                                <td class="text-center"><span class="ctu-percent <?php echo $percent_class; ?>"><?php echo number_format($percent, 2); ?>%</span></td>
                            </tr>
                            <?php endforeach;

                            if ($current_unit !== NULL):
                                $unit_percent = $unit_total > 0 ? round(($unit_n / $unit_total) * 100, 2) : 0;
                                $unit_class = $unit_percent >= 80 ? '' : ($unit_percent >= 60 ? 'mid' : 'low');
                            ?>
                            <tr class="ctu-total">
                                <td colspan="2">Total <?php echo html_escape($unit_name); ?></td>
                                <td class="text-center"><?php echo $unit_n; ?></td>
                                <td class="text-center"><?php echo $unit_d; ?></td>
                                <td class="text-center"><?php echo $unit_total; ?></td>
                                <td class="text-center"><span class="ctu-percent <?php echo $unit_class; ?>"><?php echo number_format($unit_percent, 2); ?>%</span></td>
                            </tr>
                            <?php endif;
                        endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
