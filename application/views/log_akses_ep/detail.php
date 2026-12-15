<?php
/**
 * Detail Log Akses EP (admin).
 * Render oleh Log_akses_ep::detail().
 */
$label_aksi = array(
    'buka' => 'Buka halaman',
);
?>
<style>
    .lad-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        background: #fff;
    }
    .lad-header {
        background: linear-gradient(135deg, #6a3fa0 0%, #3d2266 100%);
        color: #fff;
        padding: 22px 24px;
    }
    .lad-header h2 { margin: 0; font-size: 1.2rem; font-weight: 700; }
    .lad-header p { margin: 4px 0 0; font-size: 0.82rem; opacity: 0.9; }
    .lad-header-actions { margin-top: 12px; }
    .lad-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
    }
    .lad-btn--light { background: rgba(255,255,255,0.16); border-color: rgba(255,255,255,0.35); color: #fff; }
    .lad-btn--light:hover { background: rgba(255,255,255,0.28); color: #fff; text-decoration: none; }
    .lad-btn--ghost { background: #fff; color: #4f2f7a; border-color: #d9cfe8; }
    .lad-btn--ghost:hover { background: #f4effa; color: #3d2266; text-decoration: none; }
    .lad-body { padding: 22px; }
    .lad-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 12px 22px;
    }
    .lad-item {
        border-bottom: 1px solid #eef0f3;
        padding: 10px 0;
    }
    .lad-item--wide { grid-column: 1 / -1; }
    .lad-label {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #8a94a6;
        margin-bottom: 3px;
    }
    .lad-value {
        font-size: 0.86rem;
        color: #33475b;
        word-break: break-word;
        white-space: pre-wrap;
    }
    .lad-route {
        font-family: SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        font-size: 0.78rem;
    }
    @media (max-width: 576px) {
        .lad-body { padding: 14px; }
        .lad-header { padding: 18px; }
    }
</style>

<div class="container-fluid">
    <div class="lad-card">
        <div class="lad-header">
            <h2><i class="fas fa-file-alt mr-1"></i> Detail Log Akses EP</h2>
            <p>Catatan lengkap satu aktivitas akses halaman Elemen Penilaian</p>
            <div class="lad-header-actions">
                <a class="lad-btn lad-btn--light" href="<?= site_url('log_akses_ep'); ?>">
                    <i class="fas fa-arrow-left"></i> Kembali ke Log Akses EP
                </a>
            </div>
        </div>

        <div class="lad-body">
            <div class="lad-grid">
                <div class="lad-item">
                    <div class="lad-label">Waktu Akses</div>
                    <div class="lad-value">
                        <?= !empty($log->accessed_at) ? html_escape(date('d-m-Y H:i:s', strtotime($log->accessed_at))) : '-'; ?>
                    </div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">ID Log</div>
                    <div class="lad-value">#<?= (int) $log->id_log; ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Nama User</div>
                    <div class="lad-value"><?= html_escape($log->nama_user !== '' ? $log->nama_user : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Username</div>
                    <div class="lad-value"><?= html_escape($log->username !== '' ? $log->username : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Role</div>
                    <div class="lad-value">
                        <?= html_escape($log->role !== '' ? $log->role : ('Role #' . (int) $log->role_id)); ?>
                        <?php if ((int) $log->role_id > 0): ?>
                            <span class="text-muted">(role_id <?= (int) $log->role_id; ?>)</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">User ID</div>
                    <div class="lad-value"><?= (int) $log->id_user > 0 ? '#' . (int) $log->id_user : '-'; ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Unit / Konteks</div>
                    <div class="lad-value"><?= html_escape($log->unit !== '' ? $log->unit : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Aksi</div>
                    <div class="lad-value"><?= html_escape(isset($label_aksi[$log->aksi]) ? $label_aksi[$log->aksi] : $log->aksi); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Halaman</div>
                    <div class="lad-value"><?= html_escape($log->halaman !== '' ? $log->halaman : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Kode EP</div>
                    <div class="lad-value"><?= html_escape($log->kode_ep !== '' ? $log->kode_ep : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">ID EP</div>
                    <div class="lad-value"><?= (int) $log->id_ep > 0 ? '#' . (int) $log->id_ep : '-'; ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Nama EP</div>
                    <div class="lad-value"><?= html_escape($log->nama_ep !== '' ? $log->nama_ep : '-'); ?></div>
                </div>
                <div class="lad-item lad-item--wide">
                    <div class="lad-label">Route</div>
                    <div class="lad-value lad-route"><?= html_escape($log->route !== '' ? $log->route : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Controller</div>
                    <div class="lad-value lad-route"><?= html_escape($log->controller !== '' ? $log->controller : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">Method</div>
                    <div class="lad-value lad-route"><?= html_escape($log->method !== '' ? $log->method : '-'); ?></div>
                </div>
                <div class="lad-item">
                    <div class="lad-label">IP Address</div>
                    <div class="lad-value"><?= html_escape($log->ip_address !== '' ? $log->ip_address : '-'); ?></div>
                </div>
                <div class="lad-item lad-item--wide">
                    <div class="lad-label">User Agent</div>
                    <div class="lad-value"><?= html_escape($log->user_agent !== '' ? $log->user_agent : '-'); ?></div>
                </div>
                <div class="lad-item lad-item--wide">
                    <div class="lad-label">Referrer</div>
                    <div class="lad-value lad-route"><?= html_escape($log->referrer !== '' ? $log->referrer : '-'); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
