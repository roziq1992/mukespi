<style>
    /* ================= SIDEBAR POLISH ================= */
    #accordionSidebar {
        height: 100vh;
        height: 100dvh;
        min-height: 0;
        overflow-x: hidden;
        overflow-y: auto;
        overscroll-behavior-y: contain;
        -webkit-overflow-scrolling: touch;
    }

    #accordionSidebar::-webkit-scrollbar {
        width: 5px;
    }

    #accordionSidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, .4);
        border-radius: 5px;
    }

    #accordionSidebar.sidebar.toggled .nav-item .collapse,
    #accordionSidebar.sidebar.toggled .nav-item .collapsing {
        position: static;
        left: auto;
        top: auto;
        width: 100%;
        margin: 0;
        animation: none;
    }

    #accordionSidebar.sidebar.toggled.submenu-open {
        width: 18rem !important;
    }

    #accordionSidebar.submenu-open .nav-item > .nav-link {
        width: 100%;
        justify-content: flex-start;
        text-align: left;
    }

    #accordionSidebar.submenu-open .nav-item > .nav-link span {
        display: inline;
        font-size: .85rem;
    }

    #accordionSidebar.submenu-open .nav-item > .nav-link .nav-icon-badge {
        margin: 0 10px 0 0;
    }

    #accordionSidebar.sidebar.toggled .nav-item .collapse .collapse-inner {
        min-width: 16rem;
        width: 100%;
        box-sizing: border-box;
    }

    #accordionSidebar.sidebar.toggled .nav-item .collapsing {
        display: block;
        transition: height .35s ease;
    }

    @media (max-width: 767.98px) {
        #accordionSidebar.submenu-open,
        #accordionSidebar.sidebar.toggled.submenu-open {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            width: min(18rem, 85vw) !important;
            max-width: 85vw;
        }

        #accordionSidebar.submenu-open .nav-item .collapse .collapse-inner {
            min-width: 0;
            width: 100%;
        }

        #accordionSidebar .nav-item .collapsing {
            transition: none;
        }
    }

    .nav-icon-badge {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: #fff !important;
        font-size: 0.78rem;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }
    .accordionSidebar .nav-link {
        display: flex;
        align-items: center;
    }

    /* ---- Mode sidebar di-toggle / collapse ke ikon saja ---- */
    .sidebar.toggled .nav-item .nav-link {
        text-align: center;
        justify-content: center;
    }
    .sidebar.toggled .nav-item .nav-link .nav-icon-badge {
        margin: 0 auto;
    }
    .collapse-inner .collapse-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.82rem;
        border-radius: 6px;
        margin: 2px 6px;
        padding: 7px 10px !important;
        width: calc(100% - 12px);
        transition: background .12s ease, color .12s ease;
    }
    .collapse-inner .collapse-item:hover {
        background: #f1f3f9;
        color: #1b3a5c;
    }
    .collapse-inner .collapse-item i {
        width: 16px;
        text-align: center;
        font-size: 0.85rem;
        opacity: 0.85;
    }
    .collapse-header {
        font-size: 0.68rem !important;
        letter-spacing: 0.04em;
        font-weight: 800 !important;
    }
    .nav-badge-admin {
        font-size: 0.6rem;
        font-weight: 800;
        background: #fdecea;
        color: #c0392b;
        border-radius: 20px;
        padding: 1px 7px;
        margin-left: auto;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    /* palet warna per grup */
    .icon-mukespi     { background: linear-gradient(135deg, #0f9b8e, #0c7b70); }
    .icon-dokumen      { background: linear-gradient(135deg, #2c5f8a, #1b3a5c); }
    .icon-akreditasi   { background: linear-gradient(135deg, #6a3fa0, #3d2266); }
    .icon-sertifikat   { background: linear-gradient(135deg, #c9971c, #a67c00); }
    .icon-password     { background: linear-gradient(135deg, #546e7a, #37474f); }
    .icon-akses        { background: linear-gradient(135deg, #c0392b, #922b21); }
    .icon-monitoring   { background: linear-gradient(135deg, #16a085, #0e6655); }
    .icon-pegawai      { background: linear-gradient(135deg, #4f46e5, #312e81); }
    .icon-elibrary     { background: linear-gradient(135deg, #1b7a6b, #0f4f45); }
    .icon-galeri       { background: linear-gradient(135deg, #b83227, #7b241c); }
    .icon-akuntansi    { background: linear-gradient(135deg, #0d6efd, #083b8c); }

    /* 1. Paksa Modal & Backdrop Bootstrap selalu berada di z-index paling atas */
    .modal-backdrop {
        z-index: 10000 !important;
    }
    .modal {
        z-index: 10001 !important;
    }

    /* 2. Normalkan stacking context pada wrapper & header agar tidak mengunci layer */
    .mutu-wrapper {
        position: static !important;
        overflow: visible !important;
    }
    .mutu-header {
        position: relative;
        z-index: 0 !important;
    }

    /* ================= TOOLTIP MENU SIDEBAR ================= */
    .sidebar .tooltip .tooltip-inner {
        background: #1b3a5c;
        color: #fff;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
        max-width: 240px;
        text-align: left;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }
    .sidebar .tooltip.bs-tooltip-right .arrow::before,
    .sidebar .tooltip.bs-tooltip-auto[x-placement^="right"] .arrow::before {
        border-right-color: #1b3a5c;
    }
</style>

<!-- ================= PORTAL SISTEM ================= -->
<?php if (is_menu_accessible('portal')) { ?>
<li class="nav-item">
    <a class="nav-link" href="<?=base_url();?>index.php/portal" title="Portal Sistem RS Airlangga" data-tooltip="true" data-placement="right">
        <i class="nav-icon-badge icon-monitoring fas fa-th-large"></i>
        <span>Portal Sistem</span>
    </a>
</li>
<?php } ?>

<?php $this->load->helper('accounting'); ?>
<?php if (accounting_can('accounting.view')) { ?>
<!-- ================= SISTEM AKUNTANSI ================= -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAccounting"
       aria-expanded="false" aria-controls="collapseAccounting"
       data-tooltip="true" data-placement="right"
       title="Sistem Akuntansi Rumah Sakit">
        <i class="nav-icon-badge icon-akuntansi fas fa-calculator"></i>
        <span>SISTEM AKUNTANSI</span>
    </a>
    <div id="collapseAccounting" class="collapse" aria-labelledby="headingAccounting" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Akuntansi:</h6>
            <a class="collapse-item" href="<?=site_url('accounting');?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            <?php if (accounting_can('accounting.coa.view')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/coa');?>"><i class="fas fa-sitemap"></i> Chart of Accounts</a>
            <?php } ?>
            <?php if (accounting_can('accounting.journal.view')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/journal');?>"><i class="fas fa-book"></i> Jurnal Umum</a>
            <?php } ?>
            <?php if (accounting_can('accounting.journal.create')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/journal/create');?>"><i class="fas fa-plus-square"></i> Buat Jurnal</a>
            <?php } ?>
            <?php if (accounting_can('accounting.cash.manage')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/cash');?>"><i class="fas fa-money-bill-wave"></i> Kas & Bank</a>
            <?php } ?>
            <?php if (accounting_can('accounting.bank.manage')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/bank');?>"><i class="fas fa-university"></i> Rekonsiliasi Bank</a>
            <?php } ?>
            <?php if (accounting_can('accounting.period.view')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/period');?>"><i class="fas fa-calendar-alt"></i> Periode Akuntansi</a>
            <?php } ?>
            <?php if (accounting_can('accounting.report.view')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/report');?>"><i class="fas fa-chart-line"></i> Laporan</a>
            <?php } ?>
            <?php if (accounting_can('accounting.master.view')) { ?>
            <a class="collapse-item" href="<?=site_url('accounting/master');?>"><i class="fas fa-database"></i> Master Data</a>
            <?php } ?>
        </div>
    </div>
</li>
<?php } ?>

<?php $pgw_role = (int) $this->session->userdata('role_id'); ?>
<?php $pid_pgw = current_pegawai_id(); ?>
<?php if ($pgw_role === 1 || $pgw_role === 6 || $pgw_role === 7 || $this->session->userdata('is_pegawai')) {?>
<!-- ================= DATA PEGAWAI ================= -->
<?php if ($pgw_role === 1 || $pgw_role === 6) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePegawai"
       aria-expanded="false" aria-controls="collapsePegawai"
       data-tooltip="true" data-placement="right"
       title="SIMPEG — Manajemen Data Pegawai, Mutasi & Riwayat">
        <i class="nav-icon-badge icon-pegawai fas fa-users"></i>
        <span>PEGAWAI</span>
    </a>
    <div id="collapsePegawai" class="collapse" aria-labelledby="headingPegawai" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Entry Pegawai:</h6>
            <a class="collapse-item" href="<?=base_url();?>index.php/pegawai"><i class="fas fa-users"></i> Data Pegawai</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/pegawai/create"><i class="fas fa-user-plus"></i> Tambah Pegawai</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/pegawai?status=nonaktif"><i class="fas fa-user-slash"></i> Pegawai Nonaktif</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/unit"><i class="fas fa-building"></i> Unit Kerja</a>
            <a class="collapse-item" href="<?=site_url('jenis_berkas_pegawai');?>"><i class="fas fa-file-alt"></i> Jenis Berkas Pegawai</a>
        </div>
    </div>
</li>
<?php } ?>

<?php if ($pid_pgw) { ?>
<!-- ================= DATA SAYA (Pegawai) ================= -->
<li class="nav-item">
    <a class="nav-link" href="<?=base_url();?>index.php/pegawai/detail/<?= (int) $pid_pgw; ?>"
       data-tooltip="true" data-placement="right"
       title="Data diri sebagai pegawai">
        <i class="nav-icon-badge icon-pegawai fas fa-id-badge"></i>
        <span>DATA SAYA</span>
    </a>
</li>
<?php } ?>
<?php } ?>

<?php if (is_menu_accessible('pelaporan')) { ?>
<!-- ================= PELAPORAN / PENGADUAN KARYAWAN ================= -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaporan"
       aria-expanded="false" aria-controls="collapsePelaporan"
       data-tooltip="true" data-placement="right"
       title="Pelaporan & pengaduan karyawan — penilaian sesama karyawan">
        <i class="nav-icon-badge icon-monitoring fas fa-star-half-alt"></i>
        <span>RATING PEGAWAI</span>
    </a>
    <div id="collapsePelaporan" class="collapse" aria-labelledby="headingPelaporan" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">RATING Karyawan:</h6>
            <a class="collapse-item" href="<?=base_url();?>index.php/pelaporan"><i class="fas fa-list"></i> Daftar Rating</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/pelaporan/create"><i class="fas fa-pen"></i> Buat Rating</a>
        </div>
    </div>
</li>
<?php } ?>

<?php if (is_menu_accessible('surat') || (int) $this->session->userdata('role_id') === 6) { ?>
<!-- ================= MANAJEMEN SURAT ================= -->
<?php $surat_role = (int) $this->session->userdata('role_id'); ?>
<?php $ci = get_instance(); $ci->load->model('Surat_model'); $surat_pending = $ci->Surat_model->pending_count($surat_role === 1 ? 'admin' : ($surat_role === 5 ? 'sekretaris' : ($surat_role === 4 ? 'direktur' : ($surat_role === 6 ? 'hrd' : 'user'))), $ci->session->userdata('id')); ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSurat" aria-expanded="false" title="Manajemen Surat Internal & Eksternal">
        <i class="nav-icon-badge icon-dokumen fas fa-envelope"></i><span>SI-OFFICE</span><?php if ($surat_pending > 0): ?><span class="nav-badge-admin"><?php echo $surat_pending; ?></span><?php endif; ?>
    </a>
    <div id="collapseSurat" class="collapse" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <?php if ($surat_role === 1): ?>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat"><i class="fas fa-tasks"></i>Kelola Semua Surat</a>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat_sekretaris/registrasi_lama"><i class="fas fa-file-upload"></i>Registrasi Dokumen Lama</a>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat/create"><i class="fas fa-plus"></i>Buat Pengajuan Surat</a>
            <?php elseif ($surat_role === 5): ?>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat_masuk"><i class="fas fa-inbox"></i>Surat Masuk Sekretaris <?php if ($surat_pending > 0): ?><span class="nav-badge-admin"><?php echo $surat_pending; ?></span><?php endif; ?></a>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat_sekretaris/registrasi_lama"><i class="fas fa-file-upload"></i>Registrasi Dokumen Lama</a>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat/create"><i class="fas fa-plus"></i>Buat Pengajuan Surat</a>
            <?php elseif ($surat_role === 4): ?>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat_direktur"><i class="fas fa-signature"></i>TTD & Disposisi <?php if ($surat_pending > 0): ?><span class="nav-badge-admin"><?php echo $surat_pending; ?></span><?php endif; ?></a>
            <?php elseif ($surat_role === 6): ?>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat"><i class="fas fa-eye"></i>Monitoring Surat Direktur <?php if ($surat_pending > 0): ?><span class="nav-badge-admin"><?php echo $surat_pending; ?></span><?php endif; ?></a>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat/create"><i class="fas fa-plus"></i>Pengajuan Baru</a>
            <?php else: ?>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat"><i class="fas fa-envelope-open-text"></i>Surat Saya <?php if ($surat_pending > 0): ?><span class="nav-badge-admin"><?php echo $surat_pending; ?></span><?php endif; ?></a>
                <a class="collapse-item" href="<?=base_url();?>index.php/surat/create"><i class="fas fa-plus"></i>Pengajuan Baru</a>
            <?php endif; ?>
        </div>
    </div>
</li>
<?php } ?>

<!-- Heading -->
<!--<div class="sidebar-heading">-->
<!--	FORM ENTRY-->
<!--</div>-->

<!-- ================= MUKESPI ================= -->
<?php if (is_menu_accessible('list_indikator')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
       aria-expanded="false" aria-controls="collapseTwo"
       data-tooltip="true" data-placement="right"
       title="MUKESPI — Mutu, Keselamatan Pasien, Inseden Keselamatan Pasien & PPI">
        <i class="nav-icon-badge icon-mukespi fas fa-heartbeat"></i>
        <span>MUKESPI</span>
    </a>
    <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Entry MUKESPI:</h6>
            <a class="collapse-item" href="<?=base_url();?>index.php/list_indikator"><i class="fas fa-list-alt"></i>Indikator Mutu RS</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/dashboard/allmutugrafik"><i class="fas fa-chart-line"></i> Dashboard Mutu</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/list_indikator"><i class="fas fa-clipboard-list"></i> Mutu RS</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/Ikp"><i class="fas fa-exclamation-triangle"></i> IKP</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/insiden/budaya_keselamatan"><i class="fas fa-shield-alt"></i> Budaya Keselamatan</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/insiden/pelanggaran"><i class="fas fa-user-shield"></i> Laporan Pelanggaran</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/insiden/insiden_k3rs"><i class="fas fa-hard-hat"></i> Insiden K3RS</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/cuci_tangan"><i class="fas fa-pump-soap"></i> Cuci Tangan</a>

            <h6 class="collapse-header">Report Cuci Tangan:</h6>
            <a class="collapse-item" href="<?=base_url();?>index.php/cuci_tangan/lprtunit"><i class="fas fa-user-md"></i> By Profesi</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/cuci_tangan/lprperunit"><i class="fas fa-building"></i> By Unit</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/cuci_tangan/lprmoment"><i class="fas fa-clock"></i> By Moment</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/cuci_tangan/lprtotal"><i class="fas fa-calendar-alt"></i> By Tanggal</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/dashboard"><i class="fas fa-chart-bar"></i> By Grafik</a>
          
        </div>
    </div>
</li>
<?php } ?>

<!-- ================= DOKUMEN UNIT ================= -->
<?php if (is_menu_accessible('dokumen_unit')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo4"
       aria-expanded="false" aria-controls="collapseTwo"
       data-tooltip="true" data-placement="right"
       title="SIDOKTA — Sistem Informasi Dokumen Terpadu Airlangga">
        <i class="nav-icon-badge icon-dokumen fas fa-folder-open"></i>
        <span>SIDOKTA</span>
    </a>
    <div id="collapseTwo4" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?=base_url();?>index.php/dokumen_unit"><i class="fas fa-file-alt"></i> Dokument Unit</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/dokumen_unit/dashboard"><i class="fas fa-chart-pie"></i> Dashboard Laporan</a>
            <?php if($this->session->userdata('email')=='admin@mail.com') {?>
            <a class="collapse-item" href="<?=base_url();?>index.php/User_unit"><i class="fas fa-user-lock"></i> Akses Dokument Unit</a>
            <?php } ?>
        </div>
    </div>
</li>
<?php } ?>

<!-- ================= AKREDITASI ================= -->
<?php if (is_menu_accessible('penilaian_ep')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo5"
       aria-expanded="false" aria-controls="collapseTwo"
       data-tooltip="true" data-placement="right"
       title="SIPARDI - Sistem Informasi Penilaian & Akreditasi">
        <i class="nav-icon-badge icon-akreditasi fas fa-award"></i>
        <span>SIPARDI</span>
    </a>
    <div id="collapseTwo5" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_ep"><i class="fas fa-clipboard-check"></i> Penilaian Akreditasi</a>
            <?php if($this->session->userdata('email')=='admin@mail.com') {?>
            <a class="collapse-item" href="<?=site_url('user_pokja_ep');?>"><i class="fas fa-user-shield"></i> Akses Pokja Penilaian <span class="nav-badge-admin">Admin</span></a>
            <a class="collapse-item" href="<?=site_url('master_ep/pokja');?>"><i class="fas fa-users"></i> Pokja <span class="nav-badge-admin">Admin</span></a>
            <a class="collapse-item" href="<?=site_url('master_ep/standar');?>"><i class="fas fa-list-ol"></i> Standar <span class="nav-badge-admin">Admin</span></a>
            <a class="collapse-item" href="<?=site_url('master_ep/elemen');?>"><i class="fas fa-tasks"></i> Element Penilaian <span class="nav-badge-admin">Admin</span></a>
            <?php } ?>
            <?php if ((int)$this->session->userdata('role_id') === 1) { ?>
            <a class="collapse-item" href="<?=site_url('log_akses_ep');?>"><i class="fas fa-history"></i> Log Akses EP <span class="nav-badge-admin">Admin</span></a>
            <?php } ?>
        </div>
    </div>
</li>
<?php } ?>

<!-- ================= E-LIBRARY ================= -->
<?php if (is_menu_accessible('e_library')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseELibrary"
       aria-expanded="false" aria-controls="collapseELibrary"
       data-tooltip="true" data-placement="right"
       title="E-Library - Portal Penemuan Literatur">
        <i class="nav-icon-badge icon-elibrary fas fa-book-open"></i>
        <span>E-Library</span>
    </a>
    <div id="collapseELibrary" class="collapse" aria-labelledby="headingELibrary" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?=base_url();?>index.php/e_library"><i class="fas fa-book-open"></i> Katalog Literatur</a>
            <?php if ((int)$this->session->userdata('role_id') == 1) { ?>
            <a class="collapse-item" href="<?=base_url();?>index.php/e_library/manage"><i class="fas fa-layer-group"></i> Kelola Entri</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/e_library/import"><i class="fas fa-file-import"></i> Impor CSV</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/e_library/source"><i class="fas fa-bookmark"></i> Kelola Sumber</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/e_library/subject"><i class="fas fa-tags"></i> Kelola Subjek</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/e_library/access_log"><i class="fas fa-chart-line"></i> Log Akses</a>
            <?php } ?>
        </div>
    </div>
</li>
<?php } ?>

<!-- ================= GALERI VIDEO DAN FOTO ================= -->
<?php if (is_menu_accessible('galeri_video') || (int) $this->session->userdata('role_id') === 5) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseGaleriVideo"
       aria-expanded="false" aria-controls="collapseGaleriVideo"
       data-tooltip="true" data-placement="right"
       title="Galeri Video dan Foto - Kumpulan Video Edukasi, Dokumentasi & Foto">
        <i class="nav-icon-badge icon-galeri fas fa-photo-video"></i>
        <span>GALERI VIDEO & FOTO</span>
    </a>
    <div id="collapseGaleriVideo" class="collapse" aria-labelledby="headingGaleriVideo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?=base_url();?>index.php/galeri_video"><i class="fas fa-th-large"></i> Galeri Video & Foto</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/galeri_video/riwayat"><i class="fas fa-history"></i> Riwayat</a>
            <?php if (in_array((int)$this->session->userdata('role_id'), array(1, 5), TRUE)) { ?>
            <a class="collapse-item" href="<?=base_url();?>index.php/galeri_video/admin"><i class="fas fa-layer-group"></i> Kelola Galeri</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/galeri_video/tambah?jenis=video"><i class="fas fa-video"></i> Tambah Video</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/galeri_video/tambah?jenis=foto"><i class="fas fa-image"></i> Tambah Foto</a>
            <?php } ?>
        </div>
    </div>
</li>
<?php } ?>

<?php if (is_menu_accessible('monitoring_pj')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMonitoringPj"
       aria-expanded="false" aria-controls="collapseMonitoringPj"
       data-tooltip="true" data-placement="right"
       title="SIMONIKA - Sistem Informasi Monitoring Aplikasi Kemenkes Airlangga">
        <i class="nav-icon-badge icon-monitoring fas fa-tasks"></i>
        <span>SIMON</span>
    </a>
    <div id="collapseMonitoringPj" class="collapse" aria-labelledby="headingMonitoringPj" data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <a class="collapse-item" href="<?=base_url();?>index.php/monitoring_pj"><i class="fas fa-list-alt"></i> Data Monitoring</a>
            <!--<a class="collapse-item" href="<?=base_url();?>index.php/monitoring_pj/excel"><i class="fas fa-file-excel-o"></i> Export Excel</a>-->

                <!--<a class="nav-link" href="<?=base_url();?>index.php/monitoring_pj/dashboard">-->
                <!--    <i class="nav-icon-badge icon-monitoring fas fa-chart-bar"></i>-->
                <!--    <span>Dashboard Progres PJ</span>-->
                <!--</a>-->
             <a class="collapse-item" href="<?=base_url();?>index.php/monitoring_pj/dashboard"><i class="fas fa-list-alt"></i> Dashboard Progres PJ</a>

        </div>

    </div>
</li>
<?php } ?>

<!-- ================= PENILAIAN KINERJA ================= -->
<?php if (is_menu_accessible('penilaian_kinerja') || is_menu_accessible('penilaian_otk')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenilaianKinerja"
       aria-expanded="false" aria-controls="collapsePenilaianKinerja"
       data-tooltip="true" data-placement="right"
       title="Penilaian Kinerja Pegawai per Unit">
        <i class="nav-icon-badge icon-monitoring fas fa-clipboard-check"></i>
        <span>SIPENA</span>
    </a>
    <div id="collapsePenilaianKinerja" class="collapse" aria-labelledby="headingPenilaianKinerja" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <!-- <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_kinerja"><i class="fas fa-clipboard-check"></i> Penilaian Kinerja</a> -->
            <?php if (is_menu_accessible('penilaian_otk')) { ?>
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_otk"><i class="fas fa-user-check"></i> Penilaian Kinerja</a>
            <?php } ?>
            <?php if ($pid_pgw) { ?>
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_otk/hasil"><i class="fas fa-chart-pie"></i> Hasil Penilaian Saya</a>
            <?php } ?>
            <?php if ((int)$this->session->userdata('role_id') == 1) { ?>
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_kinerja/kriteria"><i class="fas fa-sliders-h"></i> Kriteria &amp; Bobot</a>
            <!-- <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_kinerja/kepala_unit"><i class="fas fa-user-tie"></i> Kepala Unit</a> -->
            <?php } ?>
            <?php if ((int)$this->session->userdata('role_id') == 1 || (int)$this->session->userdata('role_id') == 6) { ?>
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_kinerja/periode"><i class="fas fa-calendar-alt"></i> Periode</a>
            <!-- <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_kinerja/rekap"><i class="fas fa-chart-bar"></i> Rekap Penilaian</a> -->
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_otk/kelola"><i class="fas fa-user-cog"></i> Kelola Penilai </a>
            <a class="collapse-item" href="<?=base_url();?>index.php/penilaian_otk/rekap"><i class="fas fa-chart-bar"></i> Rekap Penilai</a>
            <?php } ?>
        </div>
    </div>
</li>
<?php } ?>

<!-- ================= SURVEI KEPUASAN PASIEN ================= -->
<?php if (is_menu_accessible('survei_admin')) { ?>
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSurveiKepuasan"
       aria-expanded="false" aria-controls="collapseSurveiKepuasan"
       data-tooltip="true" data-placement="right"
       title="Survei Kepuasan Pasien — Monitoring Hasil Survei">
        <i class="nav-icon-badge icon-monitoring fas fa-star"></i>
        <span>SIBINTANG</span>
    </a>
    <div id="collapseSurveiKepuasan" class="collapse" aria-labelledby="headingSurveiKepuasan" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <a class="collapse-item" href="<?=base_url();?>index.php/survei_admin"><i class="fas fa-chart-line"></i> Dashboard Survei</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/survei_admin/data"><i class="fas fa-list"></i> Data Survei</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/survei_admin/laporan_aspek"><i class="fas fa-star-half-alt"></i> Detail Aspek</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/survei_admin/data?kritik=1"><i class="fas fa-exclamation-triangle"></i> Keluhan Pasien</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/survei_admin/aspek"><i class="fas fa-sliders-h"></i> Master Aspek</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/survei_admin/ekspor"><i class="fas fa-file-excel"></i> Ekspor Excel</a>
            <h6 class="collapse-header">Formulir Pasien:</h6>
            <a class="collapse-item" href="<?=base_url();?>index.php/survei" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i> Buka Survei Publik</a>
        </div>
    </div>
</li>
<?php } ?>

<?php if($this->session->userdata('email')=='admin@mail.com') {?>
<!-- ================= SERTIFIKAT ONLINE ================= -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo3"
       aria-expanded="false" aria-controls="collapseTwo3"
       data-tooltip="true" data-placement="right"
       title="Sertifikat Online — Penerbitan & Pengelolaan Sertifikat Digital">
        <i class="nav-icon-badge icon-sertifikat fas fa-certificate"></i>
        <span>SERTIFIKAT ONLINE</span>
    </a>
    <div id="collapseTwo3" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Entry Sertifikat:</h6>
            <a class="collapse-item" href="<?=base_url();?>index.php/sertifikat"><i class="fas fa-award"></i> Sertifikat</a>
        </div>
    </div>
</li>
<?php } ?>

<?php if($this->session->userdata('email')=='admin@mail.com') {?>
<!--  <li class="nav-item">-->
<!--    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo5" aria-expanded="false" aria-controls="collapseTwo3">-->
<!--        <i class="fas fa-fw fa-database"></i>-->
<!--        <span>INVENTARIS</span>-->
<!--    </a>-->
<!--    <div id="collapseTwo5" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="">-->
<!--        <div class="bg-white py-2 collapse-inner rounded">-->
<!--            <h6 class="collapse-header">Entry Inventaris:</h6>-->
<!--            <a class="collapse-item" href="https://api-rsa.com/mukespi/index.php/data_inventaris">Data Inventaris</a>-->
<!--        </div>-->
<!--    </div>-->
<!--</li>-->
<?php } ?>

<!--<li class="nav-item">-->
<!--    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">-->
<!--        <i class="fas fa-fw fa-file"></i>-->
<!--        <span>FEE RUJUKAN</span>-->
<!--    </a>-->
<!--    <div id="collapseTwo2" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar" style="">-->
<!--        <div class="bg-white py-2 collapse-inner rounded">-->
<!--            <h6 class="collapse-header">Entry Fee Rujukan:</h6>-->
<!--            <a class="collapse-item" href="https://api-rsa.com/mukespi/index.php/x">Data Perujuk</a>-->
<!--            <a class="collapse-item" href="https://api-rsa.com/mukespi/index.php/x">Verikasi Data</a>-->
<!--            <h6 class="collapse-header">Report Fee Rujukan:</h6>-->
<!--            <a class="collapse-item" href="https://api-rsa.com/mukespi/index.php/cuci_tangan/x">By Perujuk</a>-->
<!--            <a class="collapse-item" href="https://api-rsa.com/mukespi/index.php/cuci_tangan/x">By Tanggal</a>-->
<!--            <a class="collapse-item" href="https://api-rsa.com/mukespi/index.php/x">By Grafik</a>-->
<!--        </div>-->
<!--    </div>-->
<!--</li>-->
<!--         	<li class="nav-item">-->
<!--	<a class="nav-link" href="<?=base_url();?>index.php/list_indikator">-->
<!--		<i class="fa fa-h-square"></i>-->
<!--		<span>Mutu RS</span>-->
<!--	</a>-->
<!--</li>-->
<?php if($this->session->userdata('email')=='admin@mail.com') {?>
<!--<li class="nav-item">-->
<!--	<a class="nav-link" href="<?=base_url();?>index.php/cuci_tangan">-->
<!--		<i class="fa fa-h-square"></i>-->
<!--		<span>Cuci Tangan</span>-->
<!--	</a>-->
<!--</li>-->
<!--<div class="sidebar-heading">-->
<!--	Laporan cuci tangan-->
<!--</div>-->
<!--<li class="nav-item">-->
<!--	<a class="nav-link" href="<?=base_url();?>index.php/cuci_tangan">-->
<!--		<i class="fa fa-calendar"></i>-->
<!--		<span>Laporan By Profesi</span>-->
<!--	</a>-->
<!--</li>-->
<!--<li class="nav-item">-->
<!--	<a class="nav-link" href="<?=base_url();?>index.php/cuci_tangan/lprtunit">-->
<!--		<i class="fa fa-calendar"></i>-->
<!--		<span>Laporan Cuci Tangan</span>-->
<!--	</a>-->
<!--</li>-->
<!--<li class="nav-item">-->
<!--	<a class="nav-link" href="<?=base_url();?>index.php/cuci_tangan/lprtotal">-->
<!--		<i class="fa fa-calendar"></i>-->
<!--		<span>Laporan Per Tanggal</span>-->
<!--	</a>-->
<!--</li>-->
<!--<li class="nav-item">-->
<!--	<a class="nav-link" href="<?=base_url();?>index.php/dashboard">-->
<!--		<i class="fa fa-calendar"></i>-->
<!--		<span>Grafik Cuci Tangan</span>-->
<!--	</a>-->
<!--</li>-->
<?php } ?>



<?php if($this->session->userdata('role_id')==1) {?>
<!-- ================= AKSES UNIT USER ================= -->
<!-- <li class="nav-item">
    <a class="nav-link" href="<?=base_url();?>index.php/user_unit"
       data-tooltip="true" data-placement="right"
       title="Akses Unit User — Kelola Hak Akses User per Unit">
        <i class="nav-icon-badge icon-akses fas fa-user-shield"></i>
        <span>Akses Unit User</span>
    </a>
</li> -->

<!-- ================= MANAJEMEN USER ================= -->
<li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseManajemen"
       aria-expanded="false" aria-controls="collapseManajemen"
       data-tooltip="true" data-placement="right"
       title="Manajemen — Kelola User, Menu & Hak Akses Role">
        <i class="nav-icon-badge icon-akses fas fa-user-cog"></i>
        <span>MANAJEMEN USER</span>
    </a>
    <div id="collapseManajemen" class="collapse" aria-labelledby="headingManajemen" data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Pengelolaan Sistem:</h6>
            <a class="collapse-item" href="<?=site_url('users')?>"><i class="fas fa-user-cog"></i> User Management</a>
            <a class="collapse-item" href="<?=base_url();?>index.php/user_unit"><i class="fas fa-bars"></i> Akses User Unit</a>
            <a class="collapse-item" href="<?=site_url('user_list_indikator')?>"><i class="fas fa-list-check"></i> Akses Indikator User</a>
            <a class="collapse-item" href="<?=site_url('user_pokja_ep')?>"><i class="fas fa-user-lock"></i> Akses Pokja Penilaian</a>
            <a class="collapse-item" href="<?=site_url('menu')?>"><i class="fas fa-bars"></i> Menu Management</a>
            <a class="collapse-item" href="<?=site_url('menu/roles')?>"><i class="fas fa-user-tag"></i> Role Management</a>
            <a class="collapse-item" href="<?=site_url('menu/role_access/1')?>"><i class="fas fa-user-lock"></i> Role &amp; Hak Akses Menu</a>
        </div>
    </div>
</li>
<?php } ?>

<div class="sidebar-card d-none d-lg-flex">
    <img class="sidebar-card-illustration mb-2" src="<?=base_url('assets/');?>img/undraw_rocket.svg" alt="...">
    <p class="text-center mb-2"><strong>Dibuat Oleh</strong> Maz Roziq</p>
    <a class="btn btn-success btn-sm" href="https://www.facebook.com/musyafir.cinta.58?locale=id_ID" target="_blank">More Info</a>
</div>

<script>
window.addEventListener('load', function () {
    var $ = window.jQuery;
    if (!$) return;

    var sidebar = document.getElementById('accordionSidebar');
    if (sidebar && $.fn.collapse) {
        var pendingTargetId = null;
        var pendingCloseId = null;
        var updateSubmenuState = function () {
            sidebar.classList.toggle('submenu-open', !!sidebar.querySelector('.nav-item .collapse.show, .nav-item .collapsing'));
        };
        $(sidebar)
            .on('click', '.nav-item > .nav-link[data-toggle="collapse"]', function (event) {
                if (window.innerWidth >= 768) return;

                var selector = this.getAttribute('data-target');
                var target = selector ? sidebar.querySelector(selector) : null;
                if (!target) return;

                event.preventDefault();
                event.stopImmediatePropagation();

                if (target.classList.contains('collapsing')) {
                    if (this.getAttribute('aria-expanded') === 'true') {
                        pendingTargetId = null;
                        pendingCloseId = target.id;
                    } else {
                        pendingTargetId = target.id;
                        pendingCloseId = null;
                    }
                    return;
                }

                if (target.classList.contains('show')) {
                    pendingTargetId = null;
                    pendingCloseId = null;
                    $(target).collapse('hide');
                    return;
                }

                pendingTargetId = target.id;
                pendingCloseId = null;
                var openPanels = sidebar.querySelectorAll('.nav-item .collapse.show');
                if (!openPanels.length) {
                    var transitioningPanels = sidebar.querySelectorAll('.nav-item .collapsing');
                    if (!transitioningPanels.length) {
                        $(target).collapse('show');
                    }
                    return;
                }

                Array.prototype.forEach.call(openPanels, function (panel) {
                    $(panel).collapse('hide');
                });
            })
            .on('show.bs.collapse', '.nav-item .collapse', function () {
                sidebar.classList.add('submenu-open');
            })
            .on('shown.bs.collapse', '.nav-item .collapse', function () {
                if (pendingCloseId === this.id) {
                    pendingCloseId = null;
                    $(this).collapse('hide');
                    return;
                }
                if (pendingTargetId && pendingTargetId !== this.id) {
                    $(this).collapse('hide');
                    return;
                }
                updateSubmenuState();
            })
            .on('hidden.bs.collapse', '.nav-item .collapse', function () {
                var nextId = pendingTargetId;
                if (nextId) {
                    var remainingPanels = sidebar.querySelectorAll('.nav-item .collapse.show, .nav-item .collapsing');
                    var hasOtherPanel = false;
                    Array.prototype.forEach.call(remainingPanels, function (panel) {
                        if (panel.id !== nextId) hasOtherPanel = true;
                    });
                    if (!hasOtherPanel) {
                        pendingTargetId = null;
                        var nextPanel = document.getElementById(nextId);
                        if (nextPanel) $(nextPanel).collapse('show');
                    }
                }
                updateSubmenuState();
            });
    }

    if ($.fn.tooltip) {
        $('[data-tooltip="true"]').tooltip({
            placement: 'right',
            trigger: 'hover focus',
            boundary: 'window',
            container: 'body'
        });

        $('[data-tooltip="true"]').on('click', function () {
            $(this).tooltip('hide');
        });
    }
});
</script>