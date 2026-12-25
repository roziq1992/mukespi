<?php
$qs = !empty($query_string) ? '&' . $query_string : '';
$route = isset($report_route) ? $report_route : '';
?>
<div class="mb-3 no-print text-right">
    <button type="button" class="btn btn-sm btn-light border" onclick="window.print();return false;"><i class="fas fa-print mr-1"></i> Cetak</button>
    <?php if (!empty($can_export) && $route !== '') { ?>
        <a href="<?=site_url('accounting/report/' . $route . '?format=excel' . $qs);?>" class="btn btn-sm btn-outline-success"><i class="fas fa-file-excel mr-1"></i> Excel</a>
        <a href="<?=site_url('accounting/report/' . $route . '?format=pdf' . $qs);?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger"><i class="fas fa-file-pdf mr-1"></i> PDF</a>
    <?php } ?>
</div>
