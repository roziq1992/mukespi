<!-- ===== MODAL UNGGAH BERKAS ===== -->
<div class="modal fade berkas-modal" id="berkasUploadModal" tabindex="-1" role="dialog" aria-labelledby="berkasUploadModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formUploadBerkas" method="post" enctype="multipart/form-data" class="modal-content" autocomplete="off">
            <input type="hidden" name="id_pegawai" value="<?= (int) $pegawai->id_pegawai ?>">
            <input type="hidden" name="id_jenis_berkas" id="berkasUploadJenisId" value="">
            <div class="modal-header">
                <h5 class="modal-title" id="berkasUploadModalLabel"><i class="fas fa-file-pdf mr-2"></i>Unggah Berkas PDF</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="berkasUploadError" class="berkas-modal-error"></div>
                <div class="berkas-modal-target">
                    Jenis berkas: <strong id="berkasUploadJenisNama"></strong>
                </div>
                <div class="form-group mb-0">
                    <label for="berkasUploadFile" class="jbk-form-label">File PDF <span class="text-danger">*</span></label>
                    <input type="file" name="file_berkas" id="berkasUploadFile" class="form-control-file" accept="application/pdf,.pdf" required>
                    <small class="berkas-hint">
                        Hanya file PDF asli, maksimal 5 MB. File baru akan ditambahkan ke jenis berkas ini tanpa menggantikan file yang sudah ada.
                    </small>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
                <button type="submit" id="berkasUploadSubmit" class="btn btn-primary px-3">
                    <i class="fas fa-upload mr-1"></i> Unggah
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL TAUTAN GOOGLE DRIVE ===== -->
<div class="modal fade berkas-modal" id="berkasLinkModal" tabindex="-1" role="dialog" aria-labelledby="berkasLinkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formLinkBerkas" method="post" class="modal-content" autocomplete="off">
            <input type="hidden" name="id_pegawai" value="<?= (int) $pegawai->id_pegawai ?>">
            <input type="hidden" name="id_jenis_berkas" id="berkasLinkJenisId" value="">
            <div class="modal-header">
                <h5 class="modal-title" id="berkasLinkModalLabel"><i class="fab fa-google-drive mr-2"></i>Tautan Google Drive</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="berkasLinkError" class="berkas-modal-error"></div>
                <div class="berkas-modal-target">
                    Jenis berkas: <strong id="berkasLinkJenisNama"></strong>
                </div>
                <div class="form-group mb-0">
                    <label for="berkasLinkUrl" class="jbk-form-label">URL Google Drive / Google Docs <span class="text-danger">*</span></label>
                    <input type="url" name="url_drive" id="berkasLinkUrl" class="form-control" placeholder="https://drive.google.com/file/d/.../view" required>
                    <small class="berkas-hint">
                        Format yang didukung: https://drive.google.com/file/d/.../view, https://drive.google.com/open?id=..., atau https://docs.google.com/document/d/.../edit.
                        Tautan baru akan ditambahkan ke jenis berkas ini. Pastikan akses file diatur agar dapat dibuka oleh pihak yang berwenang.
                    </small>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
                <button type="submit" id="berkasLinkSubmit" class="btn btn-primary px-3">
                    <i class="fas fa-save mr-1"></i> Simpan Tautan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL HAPUS BERKAS ===== -->
<div class="modal fade berkas-modal" id="berkasHapusModal" tabindex="-1" role="dialog" aria-labelledby="berkasHapusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formHapusBerkas" method="post" class="modal-content">
            <input type="hidden" name="id_berkas" id="berkasHapusId" value="">
            <div class="modal-header">
                <h5 class="modal-title" id="berkasHapusModalLabel"><i class="fas fa-trash-alt mr-2"></i>Hapus Berkas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="berkasHapusError" class="berkas-modal-error"></div>
                <p class="mb-2">
                    Yakin ingin menghapus berkas untuk jenis <strong id="berkasHapusNama"></strong>?
                </p>
                <p class="mb-0 text-muted" style="font-size: .78rem;">
                    Hanya berkas yang dipilih yang akan dihapus. File fisik PDF (jika berupa unggahan) juga akan dihapus. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary px-3" data-dismiss="modal">Batal</button>
                <button type="submit" id="berkasHapusSubmit" class="btn btn-danger px-3">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus
                </button>
            </div>
        </form>
    </div>
</div>
