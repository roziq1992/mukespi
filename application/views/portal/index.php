<style>
   .portal { --portal-ink:#172b4d; --portal-muted:#718096; --portal-line:#e4eaf2; color:var(--portal-ink); }
.portal-hero { background:linear-gradient(135deg,#102a43 0%,#1f4e79 62%,#2c7a9d 100%); color:#fff; border-radius:14px; padding:18px 22px; margin-bottom:16px; position:relative; overflow:hidden; }
.portal-hero:after { content:''; position:absolute; width:160px; height:160px; border:20px solid rgba(255,255,255,.08); border-radius:50%; right:-50px; top:-65px; }
.portal-eyebrow { font-size:.6rem; text-transform:uppercase; letter-spacing:.12em; font-weight:800; opacity:.72; margin-bottom:5px; }
.portal-tagline { display:inline-flex; align-items:center; gap:7px; margin-top:10px; background:rgba(255,255,255,.14); border:1px solid rgba(255,255,255,.25); padding:4px 12px; border-radius:999px; font-size:.64rem; font-weight:800; letter-spacing:.14em; text-transform:uppercase; color:#fff; }
.portal-tagline i { font-style:normal; width:7px; height:7px; border-radius:50%; background:linear-gradient(135deg,#34d399,#a78bfa); }
.portal-hero h1 { font-size:1.15rem; font-weight:800; margin:0 0 5px; }
.portal-hero p { font-size:.74rem; opacity:.86; margin:0; max-width:650px; }
.portal-section-title { display:flex; align-items:end; justify-content:space-between; margin:0 0 10px; }
.portal-section-title h2 { font-size:.92rem; font-weight:800; margin:0; }
.portal-section-title span { font-size:.65rem; color:var(--portal-muted); }
.portal-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; }
.portal-card { min-height:130px; display:flex; flex-direction:column; text-decoration:none!important; background:#fff; border:1px solid var(--portal-line); border-radius:10px; padding:13px; box-shadow:0 4px 14px rgba(23,43,77,.05); transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease; }
.portal-card:hover { transform:translateY(-3px); border-color:#9dbbe8; box-shadow:0 8px 20px rgba(23,43,77,.1); }
.portal-card.portal-disabled { opacity:.5; filter:grayscale(.45); cursor:not-allowed; pointer-events:none; }
.portal-card.portal-disabled:hover { transform:none; border-color:var(--portal-line); box-shadow:0 4px 14px rgba(23,43,77,.05); }
.portal-card.portal-disabled .portal-open { color:#94a3b8; }
.portal-icon { width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:.85rem; margin-bottom:10px; }
.portal-card h3 { color:var(--portal-ink); font-size:.78rem; font-weight:800; margin:0 0 4px; }
.portal-card p { color:var(--portal-muted); font-size:.66rem; line-height:1.4; margin:0; }
.portal-open { margin-top:auto; padding-top:9px; color:#2563eb; font-size:.63rem; font-weight:800; }
.portal-open i { margin-left:4px; transition:margin .16s ease; }
.portal-card:hover .portal-open i { margin-left:8px; }
.portal-office .portal-icon { background:linear-gradient(135deg,#e38b27,#be6418); }
.portal-mukespi .portal-icon { background:linear-gradient(135deg,#0f9f72,#087f5b); }
.portal-sidokta .portal-icon { background:linear-gradient(135deg,#3b82f6,#2456b8); }
.portal-sipardi .portal-icon { background:linear-gradient(135deg,#8b5cf6,#6337b5); }
.portal-simonika .portal-icon { background:linear-gradient(135deg,#0891b2,#0e7490); }
.portal-website .portal-icon { background:linear-gradient(135deg,#e11d48,#9f1239); }
.portal-insiden .portal-icon { background:linear-gradient(135deg,#ef4444,#b91c1c); }
.portal-sheet .portal-icon { background:linear-gradient(135deg,#16a34a,#15803d); }
/* SIASSET - Sistem Informasi Aset */
.portal-siasset .portal-icon { background:linear-gradient(135deg,#7c3aed,#5b21b6); }
/* E-Library - Portal Penemuan Literatur */
.portal-elibrary .portal-icon { background:linear-gradient(135deg,#1b7a6b,#0f4f45); }
/* Galeri Video dan Foto - Kumpulan Video Edukasi, Dokumentasi & Foto */
.portal-galeri .portal-icon { background:linear-gradient(135deg,#b83227,#7b241c); }
/* Sistem Akuntansi Rumah Sakit */
.portal-akuntansi .portal-icon { background:linear-gradient(135deg,#0d6efd,#083b8c); }
.portal-new-link {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    min-height:44px;
    margin:-2px 0 14px;
    padding:10px 18px;
    color:#fff;
    background:linear-gradient(135deg,#dc2626,#991b1b);
    border-radius:10px;
    box-shadow:0 6px 16px rgba(185,28,28,.18);
    font-size:.82rem;
    font-weight:800;
    letter-spacing:.02em;
    text-decoration:none!important;
}
.portal-new-link i { font-size:.78rem; }
.portal-new-link:hover {
    color:#fff;
    background:linear-gradient(135deg,#ef4444,#b91c1c);
    transform:translateY(-1px);
    box-shadow:0 8px 20px rgba(185,28,28,.24);
}
@media(max-width:1100px){.portal-grid{grid-template-columns:repeat(3,1fr)}}
@media(max-width:650px){.portal-hero{padding:15px}.portal-hero h1{font-size:1rem}.portal-grid{grid-template-columns:1fr 1fr;gap:8px}.portal-card{min-height:120px;padding:11px}}
@media(max-width:420px){.portal-grid{grid-template-columns:1fr}}
</style>

<div class="container-fluid portal">
    <?php $is_survior = ((int) $this->session->userdata('role_id') === 3); ?>
    <div class="portal-hero">
        <!-- <div class="portal-eyebrow">One-Stop Digital Services</div> -->
        <h1>RSA-ONE — RS Airlangga Integrated Operation &amp; Network </h1>
          <h1>#One-Stop Digital Services</h1>
        <p>Satu halaman untuk mengakses seluruh layanan digital mutu, dokumen, penilaian, monitoring dan evaluasi, dan manajemen surat.</p>
        <!-- <span class="portal-tagline"><i></i> Full Digital &middot; Tanpa Kertas</span> -->
    </div>
    
    <div class="portal-section-title">
        <h2>Pilih layanan sistem</h2>
        <span>Akses sesuai kewenangan akun Anda</span>
    </div>
    <a class="portal-new-link" href="<?php echo site_url('insiden/create'); ?>" target="_blank" rel="noopener noreferrer">
        <i class="fas fa-bullhorn"></i>
        Ayo Berani Lapor
        <i class="fas fa-external-link-alt"></i>
    </a>
    
    <div class="portal-grid">
        <!-- WEBSITE RSA -->
        <a class="portal-card portal-website" href="https://rumahsakitairlangga.com/" target="_blank" rel="noopener noreferrer">
            <span class="portal-icon"><i class="fas fa-globe"></i></span>
            <h3>WEBSITE RSA</h3>
            <p>Kunjungi website resmi RS Airlangga untuk informasi layanan publik.</p>
            <span class="portal-open">Buka website <i class="fas fa-arrow-right"></i></span>
        </a>
        
        <?php $can_surat = is_menu_accessible('surat'); if ($can_surat || $is_survior) { ?>
        <!-- E-OFFICE RSA -->
        <a class="portal-card portal-office<?php echo ($is_survior && !$can_surat) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('surat'); ?>">
            <span class="portal-icon"><i class="fas fa-envelope-open-text"></i></span>
            <h3>SI-OFFICE</h3>
            <p>Sistem Informasi Administrasi Office</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <?php $can_akuntansi = accounting_can('accounting.view'); if ($can_akuntansi) { ?>
        <!-- SISTEM AKUNTANSI -->
        <a class="portal-card portal-akuntansi" href="<?php echo site_url('accounting'); ?>">
            <span class="portal-icon"><i class="fas fa-calculator"></i></span>
            <h3>AKUNTANSI</h3>
            <p>Kelola COA, jurnal umum, kas/bank, rekonsiliasi, periode, dan laporan keuangan.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <?php $can_list_indikator = is_menu_accessible('list_indikator'); if ($can_list_indikator || $is_survior) { ?>
        <!-- MUKESPI -->
        <a class="portal-card portal-mukespi<?php echo ($is_survior && !$can_list_indikator) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('list_indikator'); ?>">
            <span class="portal-icon"><i class="fas fa-heartbeat"></i></span>
            <h3>MUKESPI</h3>
            <p>Manajemen mutu, keselamatan pasien, insiden, dan PPI.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <!-- PELAPORAN INSIDEN -->
        <a class="portal-card portal-insiden" href="<?php echo site_url('insiden/create'); ?>">
            <span class="portal-icon"><i class="fas fa-exclamation-triangle"></i></span>
            <h3>LAPOR</h3>
            <p>Laporkan insiden pasien, budaya keselamatan, pelanggaran, atau insiden K3RS.</p>
            <span class="portal-open">Isi pelaporan <i class="fas fa-arrow-right"></i></span>
        </a>

        <?php $can_e_library = is_menu_accessible('e_library'); if ($can_e_library || $is_survior) { ?>
        <!-- E-LIBRARY -->
        <a class="portal-card portal-elibrary<?php echo ($is_survior && !$can_e_library) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('e_library'); ?>">
            <span class="portal-icon"><i class="fas fa-book-open"></i></span>
            <h3>E-LIBRARY</h3>
            <p>Portal penemuan literatur untuk telaah dan pengembangan mutu.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <?php $can_galeri_video = is_menu_accessible('galeri_video') || ((int) $this->session->userdata('role_id') === 5); if ($can_galeri_video || $is_survior) { ?>
        <!-- GALERI VIDEO DAN FOTO -->
        <a class="portal-card portal-galeri<?php echo ($is_survior && !$can_galeri_video) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('galeri_video'); ?>">
            <span class="portal-icon"><i class="fas fa-photo-video"></i></span>
            <h3>GALERI VIDEO & FOTO</h3>
            <p>Kumpulan video edukasi, sosialisasi, dokumentasi, dan foto kegiatan.</p>
            <span class="portal-open">Buka galeri <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <?php $can_data_inventaris = is_menu_accessible('data_inventaris'); if ($can_data_inventaris || $is_survior) { ?>
        <!-- SIASSET - Sistem Informasi Aset (BARU) -->
        <a class="portal-card portal-siasset<?php echo ($is_survior && !$can_data_inventaris) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('data_inventaris'); ?>">
            <span class="portal-icon"><i class="fas fa-boxes"></i></span>
            <h3>SIASSET</h3>
            <p>Sistem informasi manajemen aset</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>
        
        <?php $can_dokumen_unit = is_menu_accessible('dokumen_unit'); if ($can_dokumen_unit || $is_survior) { ?>
        <!-- SIDOKTA -->
        <a class="portal-card portal-sidokta<?php echo ($is_survior && !$can_dokumen_unit) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('dokumen_unit'); ?>">
            <span class="portal-icon"><i class="fas fa-folder-open"></i></span>
            <h3>SIDOKTA</h3>
            <p>Sistem informasi dokumen unit terpadu.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>
        
        <?php $can_penilaian_ep = is_menu_accessible('penilaian_ep'); if ($can_penilaian_ep || $is_survior) { ?>
        <!-- SIPARDI -->
        <a class="portal-card portal-sipardi<?php echo ($is_survior && !$can_penilaian_ep) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('penilaian_ep'); ?>">
            <span class="portal-icon"><i class="fas fa-award"></i></span>
            <h3>SIPARDI</h3>
            <p> Sistem Informasi Penilaian akreditasi .</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>
        
        <?php $can_monitoring_pj = is_menu_accessible('monitoring_pj'); if ($can_monitoring_pj || $is_survior) { ?>
        <!-- SIMONIKA -->
        <a class="portal-card portal-simonika<?php echo ($is_survior && !$can_monitoring_pj) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('monitoring_pj'); ?>">
            <span class="portal-icon"><i class="fas fa-chart-line"></i></span>
            <h3>SIMON</h3>
            <p>Sistem Informasi Monitoring pelaoran Online.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <?php $can_penilaian_otk = is_menu_accessible('penilaian_otk'); if ($can_penilaian_otk || $is_survior) { ?>
        <!-- PENILAIAN KINERJA -->
        <a class="portal-card portal-sipardi<?php echo ($is_survior && !$can_penilaian_otk) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('penilaian_otk'); ?>">
            <span class="portal-icon"><i class="fas fa-clipboard-check"></i></span>
            <h3>SIPENA</h3>
            <p>Sistem Informasi Penilaian Pegawai</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>
        
        <!-- Monitoring Document Akreditasi -->
        <!--<a class="portal-card portal-sheet" href="https://docs.google.com/spreadsheets/d/1EZyX69HEBVTDsRIH8S0db70Gn7hSq5jp/edit?usp=sharing&ouid=106587354370618703140&rtpof=true&sd=true" target="_blank" rel="noopener noreferrer">-->
        <!--    <span class="portal-icon"><i class="fas fa-table"></i></span>-->
        <!--    <h3>Monitoring Document Akreditasi</h3>-->
        <!--    <p>Akses data dan rekap dalam format spreadsheet Google Sheets.</p>-->
        <!--    <span class="portal-open">Buka sheet <i class="fas fa-arrow-right"></i></span>-->
        <!--</a>-->

        <?php $can_pelaporan = is_menu_accessible('pelaporan'); if ($can_pelaporan || $is_survior) { ?>
        <!-- PELAPORAN KARYAWAN -->
        <a class="portal-card portal-office<?php echo ($is_survior && !$can_pelaporan) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('pelaporan'); ?>">
            <span class="portal-icon"><i class="fas fa-star-half-alt"></i></span>
            <h3>SIRETA</h3>
            <p>Sistem Rating dan Aduan.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <?php $can_survei_admin = is_menu_accessible('survei_admin'); if ($can_survei_admin || $is_survior) { ?>
        <!-- SURVEI KEPUASAN PASIEN -->
        <a class="portal-card portal-simonika<?php echo ($is_survior && !$can_survei_admin) ? ' portal-disabled' : ''; ?>" href="<?php echo site_url('survei_admin'); ?>">
            <span class="portal-icon"><i class="fas fa-star"></i></span>
            <h3>SIBINTANG</h3>
            <p>Sistem Informasi Survei Pelanggan.</p>
            <span class="portal-open">Buka sistem <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>

        <script>
        (function () {
            document.querySelectorAll('.portal-card.portal-disabled').forEach(function (el) {
                el.setAttribute('aria-disabled', 'true');
                el.setAttribute('tabindex', '-1');
                el.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); return false; });
                var openEl = el.querySelector('.portal-open');
                if (openEl) { openEl.innerHTML = 'Tidak ada akses <i class="fas fa-lock"></i>'; }
            });
        })();
        </script>
        <?php if (current_pegawai_id()) { ?>
        <!-- DATA SAYA PEGAWAI -->
        <a class="portal-card portal-siasset" href="<?php echo site_url('pegawai/detail/' . current_pegawai_id()); ?>">
            <span class="portal-icon"><i class="fas fa-id-badge"></i></span>
            <h3>DATA SAYA</h3>
            <p>Lihat dan perbarui data diri Anda sebagai pegawai.</p>
            <span class="portal-open">Buka data <i class="fas fa-arrow-right"></i></span>
        </a>
        <?php } ?>
    </div>
</div>