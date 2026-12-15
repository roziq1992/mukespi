<?php
/**
 * Log Akses EP (admin).
 * Render oleh Log_akses_ep::index().
 */
?>
<style>
    .lae-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        background: #fff;
    }
    .lae-header {
        background: linear-gradient(135deg, #6a3fa0 0%, #3d2266 100%);
        color: #fff;
        padding: 22px 24px;
    }
    .lae-header h2 { margin: 0; font-size: 1.2rem; font-weight: 700; }
    .lae-header p { margin: 4px 0 0; font-size: 0.82rem; opacity: 0.9; }
    .lae-header-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .lae-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .lae-btn--light { background: rgba(255,255,255,0.16); border-color: rgba(255,255,255,0.35); color: #fff; }
    .lae-btn--light:hover { background: rgba(255,255,255,0.28); color: #fff; text-decoration: none; }
    .lae-btn--primary { background: #6a3fa0; color: #fff; }
    .lae-btn--primary:hover { background: #573285; color: #fff; text-decoration: none; }
    .lae-btn--ghost { background: #fff; color: #4f2f7a; border-color: #d9cfe8; }
    .lae-btn--ghost:hover { background: #f4effa; color: #3d2266; text-decoration: none; }
    .lae-body { padding: 22px; }
    .lae-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 12px;
        align-items: end;
    }
    .lae-field label {
        display: block;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #8a94a6;
        margin-bottom: 5px;
    }
    .lae-field input, .lae-field select {
        width: 100%;
        border: 1px solid #dde3ea;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 0.84rem;
        background: #fff;
        color: #33475b;
    }
    .lae-field input:focus, .lae-field select:focus {
        outline: none;
        border-color: #9b7cc4;
        box-shadow: 0 0 0 3px rgba(106, 63, 160, 0.12);
    }
    .lae-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .lae-total {
        display: inline-block;
        background: #f1ecf8;
        color: #5a3688;
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 0.76rem;
        font-weight: 700;
    }
    .lae-table-wrap { overflow-x: auto; margin-top: 16px; }
    .lae-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 0.82rem; }
    .lae-table th {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #8a94a6;
        font-weight: 700;
        border-bottom: 2px solid #eef0f3;
        padding: 10px 10px;
        white-space: nowrap;
        text-align: left;
    }
    .lae-table td {
        padding: 10px 10px;
        border-bottom: 1px solid #eef0f3;
        vertical-align: top;
        color: #33475b;
    }
    .lae-table tbody tr:hover { background: #faf8fd; }
    .lae-user { font-weight: 700; color: #33475b; }
    .lae-muted { color: #8a94a6; font-size: 0.76rem; }
    .lae-ep-code {
        display: inline-block;
        background: #eef7f3;
        color: #1f7a63;
        border-radius: 6px;
        padding: 2px 7px;
        font-size: 0.72rem;
        font-weight: 700;
        margin-bottom: 3px;
    }
    .lae-page-chip {
        display: inline-block;
        background: #f1ecf8;
        color: #5a3688;
        border-radius: 6px;
        padding: 2px 7px;
        font-size: 0.7rem;
        font-weight: 700;
        margin-bottom: 3px;
    }
    .lae-route {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.74rem;
        color: #4a5568;
        word-break: break-word;
    }
    .lae-empty { text-align: center; padding: 38px 16px; color: #8a94a6; }
    .lae-empty i { font-size: 2rem; margin-bottom: 8px; display: block; }
    .lae-pagination { margin-top: 16px; display: flex; justify-content: center; }
    .lae-pagination .pagination { margin: 0; }
    @media (max-width: 576px) {
        .lae-body { padding: 14px; }
        .lae-header { padding: 18px; }
    }
</style>

<div class="container-fluid">
    <div class="lae-card">
        <div class="lae-header">
            <h2><i class="fas fa-history mr-1"></i> Log Akses EP</h2>
            <p>Riwayat akses halaman modul Elemen Penilaian (SIPARDI)</p>
            <div class="lae-header-actions">
                <a class="lae-btn lae-btn--light" href="<?= site_url('penilaian_ep'); ?>">
                    <i class="fas fa-arrow-left"></i> Kembali ke Penilaian EP
                </a>
                <a class="lae-btn lae-btn--light" href="<?= site_url('master_ep/elemen'); ?>">
                    <i class="fas fa-tasks"></i> Data Elemen Penilaian
                </a>
            </div>
        </div>

        <div class="lae-body">
            <?php
            $flash = $this->session->flashdata('message');
            if ($flash <> '') {
                echo $flash;
            }
            ?>

            <?php if (empty($table_ready)): ?>
                <div class="alert alert-warning mb-0" role="alert">
                    Tabel <strong>log_akses_ep</strong> belum tersedia. Jalankan migrasi <code>database_log_akses_ep.sql</code> terlebih dahulu.
                </div>
            <?php else: ?>

                <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                    <span class="lae-total"><i class="fas fa-list mr-1"></i><?= number_format((int) $total_rows, 0, ',', '.'); ?> catatan</span>
                    <a class="lae-btn lae-btn--ghost" href="<?= html_escape($export_url); ?>">
                        <i class="fas fa-file-csv"></i> Export CSV (filter aktif)
                    </a>
                </div>

                <form action="<?= site_url('log_akses_ep'); ?>" method="get" autocomplete="off">
                    <div class="lae-filter-grid">
                        <div class="lae-field">
                            <label for="laeQ">Pencarian</label>
                            <input type="text" id="laeQ" name="q" placeholder="Nama, username, EP, route, IP..."
                                   value="<?= html_escape($filters['q']); ?>">
                        </div>
                        <div class="lae-field">
                            <label for="laeUser">User</label>
                            <select id="laeUser" name="user_id">
                                <option value="">Semua user</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= (int) $u->id; ?>" <?= ((int) $filters['id_user'] === (int) $u->id) ? 'selected' : ''; ?>>
                                        <?= html_escape($u->name); ?><?= !empty($u->email) ? ' (' . html_escape($u->email) . ')' : ''; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="lae-field">
                            <label for="laeRole">Role</label>
                            <select id="laeRole" name="role_id">
                                <option value="">Semua role</option>
                                <?php foreach ($roles as $r): ?>
                                    <option value="<?= (int) $r->id; ?>" <?= ((int) $filters['role_id'] === (int) $r->id) ? 'selected' : ''; ?>>
                                        <?= html_escape($r->name); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="lae-field">
                            <label for="laeEp">Kode / Nama EP</label>
                            <input type="text" id="laeEp" name="ep" placeholder="Mis. 1, 12, atau isi EP"
                                   value="<?= html_escape($filters['ep']); ?>">
                        </div>
                        <div class="lae-field">
                            <label for="laeDari">Tanggal Dari</label>
                            <input type="date" id="laeDari" name="tanggal_dari" value="<?= html_escape($filters['tanggal_dari']); ?>">
                        </div>
                        <div class="lae-field">
                            <label for="laeSampai">Tanggal Sampai</label>
                            <input type="date" id="laeSampai" name="tanggal_sampai" value="<?= html_escape($filters['tanggal_sampai']); ?>">
                        </div>
                    </div>
                    <div class="lae-actions mt-3">
                        <button type="submit" class="lae-btn lae-btn--primary">
                            <i class="fas fa-search"></i> Terapkan Filter
                        </button>
                        <a class="lae-btn lae-btn--ghost" href="<?= html_escape($reset_url); ?>">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </form>

                <div class="lae-table-wrap">
                    <table class="lae-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Role / Unit</th>
                                <th>EP / Halaman</th>
                                <th>Route</th>
                                <th>IP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="7">
                                        <div class="lae-empty">
                                            <i class="fas fa-history"></i>
                                            <div>Belum ada catatan akses EP yang sesuai filter.</div>
                                        </div>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                    <?php
                                    $waktu = !empty($log->accessed_at) ? date('d-m-Y H:i:s', strtotime($log->accessed_at)) : '-';
                                    $role_text = $log->role !== '' ? $log->role : ('Role #' . (int) $log->role_id);
                                    ?>
                                    <tr>
                                        <td style="white-space:nowrap;">
                                            <div class="lae-user"><?= html_escape($waktu); ?></div>
                                            <div class="lae-muted">ID log #<?= (int) $log->id_log; ?></div>
                                        </td>
                                        <td>
                                            <div class="lae-user"><?= html_escape($log->nama_user !== '' ? $log->nama_user : 'Tidak diketahui'); ?></div>
                                            <?php if (!empty($log->username)): ?>
                                                <div class="lae-muted"><?= html_escape($log->username); ?></div>
                                            <?php endif; ?>
                                            <?php if ((int) $log->id_user > 0): ?>
                                                <div class="lae-muted">User ID #<?= (int) $log->id_user; ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="lae-user"><?= html_escape($role_text); ?></div>
                                            <?php if (!empty($log->unit)): ?>
                                                <div class="lae-muted"><?= html_escape($log->unit); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if (!empty($log->kode_ep)): ?>
                                                <span class="lae-ep-code">EP <?= html_escape($log->kode_ep); ?></span>
                                            <?php endif; ?>
                                            <?php if (!empty($log->halaman)): ?>
                                                <span class="lae-page-chip"><?= html_escape($log->halaman); ?></span>
                                            <?php endif; ?>
                                            <div><?= html_escape($log->nama_ep !== '' ? $log->nama_ep : '-'); ?></div>
                                            <?php if ((int) $log->id_ep > 0): ?>
                                                <div class="lae-muted">ID EP #<?= (int) $log->id_ep; ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="lae-route"><?= html_escape($log->route); ?></div>
                                            <div class="lae-muted"><?= html_escape($log->controller . '/' . $log->method); ?></div>
                                        </td>
                                        <td style="white-space:nowrap;"><?= html_escape($log->ip_address); ?></td>
                                        <td style="white-space:nowrap;">
                                            <a class="lae-btn lae-btn--ghost" href="<?= site_url('log_akses_ep/detail/' . (int) $log->id_log); ?>">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (!empty($pagination)): ?>
                    <div class="lae-pagination">
                        <?= $pagination; ?>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </div>
    </div>
</div>
