<?php
$flash = $this->session->flashdata('message');
if (!$flash) {
    $flash = $this->session->userdata('message');
}

$base_url = site_url('jenis_berkas_pegawai');
$base_params = array();
if ($q !== '') {
    $base_params['q'] = $q;
}
if ($status_filter !== 'semua') {
    $base_params['status'] = $status_filter;
}

$make_url = function ($overrides = array()) use ($base_url, $base_params, $sort, $order) {
    $params = array_merge($base_params, array('sort' => $sort, 'order' => $order), $overrides);
    foreach ($params as $key => $value) {
        if ($value === '' || $value === NULL) {
            unset($params[$key]);
        }
        if ($key === 'status' && $value === 'semua') {
            unset($params[$key]);
        }
    }
    return $base_url . (empty($params) ? '' : '?' . http_build_query($params));
};

$sort_link = function ($column, $label) use ($sort, $order, $make_url) {
    $new_order = ($sort === $column && $order === 'asc') ? 'desc' : 'asc';
    $url = $make_url(array('sort' => $column, 'order' => $new_order));
    if ($sort === $column) {
        $icon = '<i class="fas fa-sort-' . ($order === 'asc' ? 'up' : 'down') . '"></i>';
    } else {
        $icon = '<i class="fas fa-sort text-muted"></i>';
    }
    return '<a href="' . html_escape($url) . '" class="text-dark font-weight-bold text-decoration-none">' . $label . ' ' . $icon . '</a>';
};

$tabs = array(
    'semua' => 'Semua',
    'aktif' => 'Aktif',
    'nonaktif' => 'Nonaktif',
);
?>
<div class="container-fluid">
    <link rel="stylesheet" href="<?= base_url('assets/css/pegawai_berkas.css') ?>">

    <div class="jbk-page">
        <div class="jbk-hero">
            <div class="jbk-hero-main">
                <div class="jbk-hero-icon"><i class="fas fa-file-alt"></i></div>
                <div>
                    <h4>Master Jenis Berkas Pegawai</h4>
                    <p>Kelola kategori dokumen karyawan yang tampil pada halaman berkas pegawai.</p>
                </div>
            </div>
            <a class="jbk-btn-add" href="<?= site_url('jenis_berkas_pegawai/create') ?>">
                <i class="fas fa-plus"></i> Tambah Jenis Berkas
            </a>
        </div>

        <?= $flash ?: '' ?>

        <div class="jbk-card">
            <div class="jbk-toolbar">
                <div class="jbk-tabs">
                    <?php foreach ($tabs as $value => $label): ?>
                        <a class="jbk-tab <?= $status_filter === $value ? 'active' : '' ?>"
                           href="<?= html_escape($make_url(array('status' => $value))) ?>">
                            <?= html_escape($label) ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <form method="get" action="<?= site_url('jenis_berkas_pegawai') ?>" class="jbk-search">
                    <input type="text" name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama atau keterangan...">
                    <input type="hidden" name="status" value="<?= html_escape($status_filter) ?>">
                    <input type="hidden" name="sort" value="<?= html_escape($sort) ?>">
                    <input type="hidden" name="order" value="<?= html_escape($order) ?>">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search mr-1"></i> Cari
                    </button>
                    <?php if ($q !== '' || $status_filter !== 'semua'): ?>
                        <a href="<?= site_url('jenis_berkas_pegawai') ?>" class="btn btn-light border">
                            <i class="fas fa-undo mr-1"></i> Reset
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="jbk-table-wrap">
                <table class="jbk-table">
                    <thead>
                        <tr>
                            <th style="width: 52px;">No</th>
                            <th><?= $sort_link('nama_berkas', 'Nama Jenis Berkas') ?></th>
                            <th style="width: 90px;"><?= $sort_link('urutan', 'Urutan') ?></th>
                            <th style="width: 110px;"><?= $sort_link('is_active', 'Status') ?></th>
                            <th style="width: 150px;"><?= $sort_link('updated_at', 'Diperbarui') ?></th>
                            <th style="width: 230px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jenis_berkas_data)): ?>
                            <?php foreach ($jenis_berkas_data as $index => $row): ?>
                                <tr>
                                    <td><span class="jbk-number"><?= ((int) $start + $index + 1) ?></span></td>
                                    <td>
                                        <span class="jbk-name"><?= html_escape($row->nama_berkas) ?></span>
                                        <span class="jbk-note"><?= html_escape($row->keterangan ?: 'Tanpa keterangan') ?></span>
                                    </td>
                                    <td><span class="jbk-number"><?= (int) $row->urutan ?></span></td>
                                    <td>
                                        <?php if ((int) $row->is_active === 1): ?>
                                            <span class="jbk-badge is-active"><i class="fas fa-check-circle"></i> Aktif</span>
                                        <?php else: ?>
                                            <span class="jbk-badge is-inactive"><i class="fas fa-ban"></i> Nonaktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="jbk-date">
                                            <?= $row->updated_at ? date('d M Y H:i', strtotime($row->updated_at)) : '-' ?>
                                            <?php if (!empty($row->created_at)): ?>
                                                <br>Dibuat <?= date('d M Y', strtotime($row->created_at)) ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="jbk-actions">
                                            <a class="jbk-btn jbk-btn-edit" href="<?= site_url('jenis_berkas_pegawai/update/' . (int) $row->id_jenis_berkas) ?>">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>

                                            <?= form_open('jenis_berkas_pegawai/toggle/' . (int) $row->id_jenis_berkas, array('class' => 'd-inline')) ?>
                                                <?php if ((int) $row->is_active === 1): ?>
                                                    <button type="submit" class="jbk-btn jbk-btn-off" title="Sembunyikan dari form berkas pegawai">
                                                        <i class="fas fa-toggle-on"></i> Nonaktifkan
                                                    </button>
                                                <?php else: ?>
                                                    <button type="submit" class="jbk-btn jbk-btn-on" title="Tampilkan kembali di form berkas pegawai">
                                                        <i class="fas fa-toggle-off"></i> Aktifkan
                                                    </button>
                                                <?php endif; ?>
                                            <?= form_close() ?>

                                            <?= form_open(
                                                'jenis_berkas_pegawai/delete/' . (int) $row->id_jenis_berkas,
                                                array(
                                                    'class' => 'd-inline',
                                                    'onsubmit' => "return confirm('Hapus jenis berkas ini? Tindakan ini tidak dapat dibatalkan.');",
                                                )
                                            ) ?>
                                                <button type="submit" class="jbk-btn jbk-btn-del" title="Hapus jenis berkas">
                                                    <i class="fas fa-trash-alt"></i> Hapus
                                                </button>
                                            <?= form_close() ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="jbk-empty">
                                        <i class="fas fa-inbox"></i>
                                        Belum ada jenis berkas yang sesuai dengan pencarian/filter.
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="jbk-footer">
                <div>
                    Total <strong><?= (int) $total_rows ?></strong> jenis berkas
                    <?php if ($q !== ''): ?>
                        untuk pencarian &ldquo;<?= html_escape($q) ?>&rdquo;
                    <?php endif; ?>
                </div>
                <div class="jbk-pagination"><?= $pagination ?></div>
            </div>
        </div>
    </div>
</div>
