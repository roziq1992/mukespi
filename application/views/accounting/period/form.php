<?php $this->load->view('accounting/_style'); ?>
<?php $f = (array) $fy; ?>
<div class="accounting-page">
    <?php $this->load->view('accounting/_flash'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <div class="page-title">Buat Tahun Fiskal & Periode</div>
            <div class="page-subtitle">Sistem otomatis membuat 12 periode bulanan dengan status terbuka</div>
        </div>
        <a href="<?=site_url('accounting/period');?>" class="btn btn-sm btn-light border"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="post" action="<?=html_escape($action);?>">
                <div class="form-row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="small font-weight-bold">Kode Tahun Fiskal <span class="text-danger">*</span></label>
                            <input type="text" name="kode" value="<?=html_escape(isset($f['kode']) ? $f['kode'] : '');?>" class="form-control form-control-sm" maxlength="20" required placeholder="cth: FY<?=date('Y');?>">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label class="small font-weight-bold">Nama Tahun Fiskal <span class="text-danger">*</span></label>
                            <input type="text" name="nama" value="<?=html_escape(isset($f['nama']) ? $f['nama'] : '');?>" class="form-control form-control-sm" maxlength="100" required placeholder="cth: Tahun Fiskal <?=date('Y');?>">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" value="<?=html_escape(isset($f['tanggal_mulai']) ? $f['tanggal_mulai'] : date('Y-01-01'));?>" class="form-control form-control-sm" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="small font-weight-bold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" value="<?=html_escape(isset($f['tanggal_selesai']) ? $f['tanggal_selesai'] : date('Y-12-31'));?>" class="form-control form-control-sm" required>
                        </div>
                    </div>
                </div>
                <div class="alert alert-info small">
                    <i class="fas fa-info-circle mr-1"></i> Kode tahun fiskal harus unik dan rentang tanggal tidak boleh bertabrakan dengan tahun fiskal lain. Periode bulanan dibuat otomatis untuk setiap bulan di dalam rentang dan dimulai dengan status terbuka.
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save mr-1"></i> Simpan</button>
                <a href="<?=site_url('accounting/period');?>" class="btn btn-light border btn-sm">Batal</a>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('accounting/_script'); ?>
