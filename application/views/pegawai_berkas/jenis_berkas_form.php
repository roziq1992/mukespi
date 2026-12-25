<?php
$is_edit = !empty($id_jenis_berkas);
$active_value = set_value('is_active', isset($is_active) ? $is_active : 1);
$is_checked = ((string) $active_value === '1');
?>
<div class="container-fluid">
    <link rel="stylesheet" href="<?= base_url('assets/css/pegawai_berkas.css') ?>">

    <div class="jbk-page">
        <div class="jbk-hero">
            <div class="jbk-hero-main">
                <div class="jbk-hero-icon"><i class="fas fa-<?= $is_edit ? 'edit' : 'plus' ?>"></i></div>
                <div>
                    <h4><?= $is_edit ? 'Edit Jenis Berkas Pegawai' : 'Tambah Jenis Berkas Pegawai' ?></h4>
                    <p>Nama jenis berkas harus unik dan status aktif menentukan tampil atau tidaknya pada halaman pegawai.</p>
                </div>
            </div>
            <a class="jbk-btn-add" href="<?= site_url('jenis_berkas_pegawai') ?>">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="jbk-card jbk-form-wrap">
            <div class="jbk-form-card">
                <?= form_open($action, array('autocomplete' => 'off')) ?>
                    <?php if ($is_edit): ?>
                        <input type="hidden" name="id_jenis_berkas" value="<?= (int) $id_jenis_berkas ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label for="nama_berkas" class="jbk-form-label">Nama Jenis Berkas <span class="text-danger">*</span></label>
                        <input type="text"
                               class="jbk-form-control"
                               id="nama_berkas"
                               name="nama_berkas"
                               maxlength="150"
                               value="<?= html_escape(set_value('nama_berkas', isset($nama_berkas) ? $nama_berkas : '')) ?>"
                               placeholder="Contoh: STR (Surat Tanda Registrasi)"
                               required>
                        <?= form_error('nama_berkas') ?>
                    </div>

                    <div class="form-group">
                        <label for="keterangan" class="jbk-form-label">Keterangan</label>
                        <textarea class="jbk-form-control"
                                  id="keterangan"
                                  name="keterangan"
                                  rows="3"
                                  maxlength="500"
                                  placeholder="Penjelasan singkat mengenai jenis berkas ini (opsional)"><?= html_escape(set_value('keterangan', isset($keterangan) ? $keterangan : '')) ?></textarea>
                        <?= form_error('keterangan') ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="urutan" class="jbk-form-label">Urutan Tampil <span class="text-danger">*</span></label>
                            <input type="number"
                                   class="jbk-form-control"
                                   id="urutan"
                                   name="urutan"
                                   min="0"
                                   max="9999"
                                   value="<?= html_escape(set_value('urutan', isset($urutan) ? $urutan : 0)) ?>"
                                   required>
                            <?= form_error('urutan') ?>
                        </div>
                        <div class="form-group col-md-8 d-flex align-items-end">
                            <div class="jbk-check">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" id="is_active" name="is_active" value="1" <?= $is_checked ? 'checked' : '' ?>>
                                <label for="is_active" class="mb-0">Aktif (tampil pada halaman berkas pegawai)</label>
                            </div>
                        </div>
                    </div>

                    <div class="jbk-form-actions">
                        <button type="submit" class="btn jbk-btn-submit">
                            <i class="fas fa-save mr-1"></i> <?= html_escape($button) ?>
                        </button>
                        <a href="<?= site_url('jenis_berkas_pegawai') ?>" class="btn btn-light border">
                            <i class="fas fa-times mr-1"></i> Batal
                        </a>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>
