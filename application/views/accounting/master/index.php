<?php $this->load->view('accounting/_style'); ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Master Data Akuntansi</div>
            <div class="page-subtitle">Data referensi pendukung untuk transaksi dan laporan</div>
        </div>
        <a href="<?=site_url('accounting');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Dashboard</a>
    </div>

    <?php if (!$can_manage) { ?>
        <div class="alert alert-warning small"><i class="fas fa-lock mr-1"></i> Anda hanya dapat melihat master data. Perubahan membutuhkan izin kelola master.</div>
    <?php } ?>

    <div class="row">
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/currencies');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-coins"></i><div><div class="font-weight-bold">Mata Uang</div><div class="small text-muted">Kode, simbol, dan mata uang dasar</div></div></div></a></div>
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/rates');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-exchange-alt"></i><div><div class="font-weight-bold">Kurs Mata Uang</div><div class="small text-muted">Riwayat kurs per tanggal</div></div></div></a></div>
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/cost_centers');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-sitemap"></i><div><div class="font-weight-bold">Cost Center</div><div class="small text-muted">Pusat biaya dan relasi unit</div></div></div></a></div>
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/partners');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-users"></i><div><div class="font-weight-bold">Partner</div><div class="small text-muted">Pembayar, penerima, dan data kontak</div></div></div></a></div>
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/taxes');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-percentage"></i><div><div class="font-weight-bold">Pajak</div><div class="small text-muted">Tarif dan akun COA pajak</div></div></div></a></div>
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/cash_accounts');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-university"></i><div><div class="font-weight-bold">Rekening Kas &amp; Bank</div><div class="small text-muted">Relasi rekening ke akun COA</div></div></div></a></div>
        <div class="col-md-6 col-lg-4 mb-3"><a href="<?=site_url('accounting/master/templates');?>" class="report-menu-card"><div class="d-flex align-items-start"><i class="fas fa-clone"></i><div><div class="font-weight-bold">Template Transaksi</div><div class="small text-muted">Pola jurnal siap pakai untuk input cepat</div></div></div></a></div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
