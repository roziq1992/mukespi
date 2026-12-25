<style>
    .pe2-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.08);
        overflow: hidden;
        background: #fff;
    }
    .pe2-header {
        background: linear-gradient(135deg, #6a3fa0 0%, #3d2266 100%);
        color: #fff;
        padding: 20px 24px;
    }
    .pe2-header-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
    }
    .pe2-header .pe2-breadcrumb {
        font-size: 0.78rem;
        opacity: 0.85;
        margin-bottom: 6px;
    }
    .pe2-header .pe2-breadcrumb a { color: #fff; text-decoration: underline; }
    .pe2-header h2 { margin: 0; font-size: 1.2rem; font-weight: 700; }
    .pe2-header p { margin: 4px 0 0; font-size: 0.82rem; opacity: 0.9; }
    .pe2-master-toolbar { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .pe2-master-link {
        display: inline-flex; align-items: center; gap: 6px; padding: 7px 12px;
        border: 1px solid #dcc9f2; border-radius: 8px; background: #f7f2fc;
        color: #5a3487; font-size: .78rem; font-weight: 700; text-decoration: none;
    }
    .pe2-master-link:hover { background: #eee3f8; color: #3d2266; text-decoration: none; }
    .pe2-master-actions { display: flex; flex-wrap: wrap; gap: 6px; margin: 0 14px 10px 50px; }
    .pe2-master-actions .pe2-master-link { padding: 4px 9px; font-size: .7rem; }
    .pe2-ep-edit { color: #6a3fa0; font-size: .72rem; font-weight: 700; white-space: nowrap; }
    .pe2-ep-label-row,
    .pe2-kelengkapan-bukti-head {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 7px;
    }
    .pe2-ep-label-row .pe2-ep-no { margin-bottom: 0; }
    .pe2-kelengkapan-bukti-head strong { margin-bottom: 0; }
    .pe2-edit-window { margin-bottom: 16px; padding: 12px 14px; border-radius: 9px; font-size: .82rem; }
    .pe2-edit-window.open { color: #17653b; background: #eaf7ef; border: 1px solid #c9ead5; }
    .pe2-edit-window.closed { color: #4a5b70; background: #eef2f7; border: 1px solid #dce3eb; }
    .pe2-edit-window-form { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 10px; margin-top: 10px; }
    .pe2-edit-window-form label { display: block; margin-bottom: 4px; font-size: .7rem; font-weight: 700; }
    .pe2-edit-window-form input { padding: 6px 8px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: .78rem; }
    .pe2-btn-summary {
        background: rgba(255,255,255,0.16);
        border: 1px solid rgba(255,255,255,0.35);
        color: #fff;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pe2-btn-summary:hover { background: rgba(255,255,255,0.28); color: #fff; text-decoration: none; }
    .pe2-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
    }
    .pe2-btn-refresh {
        background: rgba(255,255,255,0.95);
        border: 1px solid rgba(255,255,255,0.95);
        color: #4f2f7a;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.78rem;
        font-weight: 800;
        white-space: nowrap;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(35,20,55,0.16);
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: transform .15s ease, background .15s ease, box-shadow .15s ease;
    }
    .pe2-btn-refresh:hover {
        background: #fff;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(35,20,55,0.22);
    }
    .pe2-btn-refresh:disabled { cursor: wait; opacity: 0.78; transform: none; }
    .pe2-btn-refresh .pe2-refresh-icon {
        display: inline-block;
        font-size: 0.9rem;
    }
    .pe2-btn-refresh.loading .pe2-refresh-icon {
        animation: pe2RefreshSpin .75s linear infinite;
    }
    @keyframes pe2RefreshSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @media (max-width: 576px) {
        .pe2-header-actions {
            width: 100%;
            justify-content: flex-start;
        }
    }

    .pe2-stats {
        display: flex;
        gap: 10px;
        margin-top: 14px;
        flex-wrap: wrap;
    }
    .pe2-stat-chip {
        background: rgba(255,255,255,0.16);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .pe2-body { padding: 22px; }
    @media (max-width: 576px) { .pe2-body { padding: 14px; } }

    .pe2-flash {
        background: #eaf3fb;
        color: #1b3a5c;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        margin-bottom: 18px;
    }
    .pe2-surveior-banner {
        background: #fff8e6;
        color: #8a6100;
        border-left: 4px solid #d4a017;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        margin-bottom: 18px;
    }
    .pe2-readonly-banner {
        background: #eef2f7;
        color: #4a5b70;
        border-left: 4px solid #8a94a6;
        padding: 10px 14px;
        border-radius: 8px;
        font-size: 0.85rem;
        margin-bottom: 18px;
    }
    .pe2-readonly-note {
        background: #eef2f7;
        color: #4a5b70;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 0.82rem;
    }
    .pe2-skor-pills.pe2-disabled { opacity: 0.55; pointer-events: none; }

    /* ---- Group Standar (bisa di-minimize) ---- */
    .pe2-standar {
        border: 1px solid #eef0f3;
        border-radius: 12px;
        margin-bottom: 14px;
        overflow: hidden;
        background: #fff;
    }
    .pe2-standar-head {
        width: 100%;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 16px;
        background: #faf8fd;
        border-bottom: 1px solid #efe6fa;
        text-align: left;
        cursor: pointer;
        user-select: none;
    }
    .pe2-standar-head:hover { background: #f3ecfb; }
    .pe2-standar-head:focus { outline: 2px solid #6a3fa0; outline-offset: -2px; }
    .pe2-standar-arrow {
        flex-shrink: 0;
        margin-top: 1px;
        width: 22px;
        height: 22px;
        border-radius: 6px;
        background: #6a3fa0;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        transition: transform .18s ease;
    }
    .pe2-standar:not(.pe2-standar-open) .pe2-standar-arrow { transform: rotate(-90deg); }
    .pe2-standar-title {
        flex: 1;
        min-width: 0;
        font-size: 0.8rem;
        font-weight: 800;
        color: #6a3fa0;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }
    .pe2-standar-isi {
        font-size: 0.78rem;
        font-weight: 400;
        color: #8a94a6;
        text-transform: none;
        letter-spacing: normal;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        overflow: hidden;
        margin-top: 2px;
    }
    .pe2-standar-more {
        display: none;
        margin-top: 3px;
        border: none;
        background: none;
        padding: 0;
        font-size: 0.7rem;
        font-weight: 800;
        color: #6a3fa0;
        cursor: pointer;
        text-decoration: underline;
        white-space: nowrap;
    }
    .pe2-standar-more:hover { color: #4f2f7a; }
    .pe2-standar-more.show { display: inline-block; }

    /* ---- Modal isi standar lengkap ---- */
    #modalStandar .modal-header { background: #6a3fa0; color: #fff; }
    #modalStandar .modal-header .close { color: #fff; opacity: 0.9; }
    #modalStandarNoStandar {
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        opacity: 0.9;
    }
    #modalStandarIsi {
        font-size: 0.88rem;
        line-height: 1.7;
        color: #33475b;
        white-space: pre-wrap;
    }

    .pe2-standar-count {
        flex-shrink: 0;
        margin-top: 2px;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 20px;
        background: #eef2f7;
        color: #33475b;
        white-space: nowrap;
    }
    .pe2-standar-count.selesai { background: #d4edda; color: #1e7e34; }
    .pe2-standar-bar { height: 4px; background: #f2ecfa; }
    .pe2-standar-bar > span { display: block; height: 100%; background: #6a3fa0; transition: width .2s ease; }
    .pe2-standar-body { padding: 16px 16px 0; }
    .pe2-standar:not(.pe2-standar-open) .pe2-standar-body,
    .pe2-standar:not(.pe2-standar-open) .pe2-standar-bar { display: none; }
    .pe2-standar-body .pe2-ep-card:last-child { margin-bottom: 0; }

    /* ---- Toolbar: cari EP + filter ---- */
    .pe2-toolbar {
        position: sticky;
        top: 0;
        z-index: 6;
        background: #fff;
        padding-bottom: 14px;
        margin-bottom: 16px;
        border-bottom: 1px solid #f1f3f6;
    }
    .pe2-search-wrap { position: relative; }
    .pe2-search-input {
        width: 100%;
        border: 1.5px solid #dde3ea;
        border-radius: 10px;
        padding: 10px 40px 10px 38px;
        font-size: 0.88rem;
    }
    .pe2-search-input:focus { border-color: #6a3fa0; outline: none; box-shadow: 0 0 0 3px rgba(106,63,160,0.12); }
    .pe2-search-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #8a94a6;
        pointer-events: none;
        font-size: 0.85rem;
    }
    .pe2-search-clear {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: none;
        color: #8a94a6;
        cursor: pointer;
        font-size: 1.1rem;
        line-height: 1;
        padding: 4px 6px;
        display: none;
    }
    .pe2-search-clear:hover { color: #c0392b; }
    .pe2-search-clear.show { display: block; }
    .pe2-search-row {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        align-items: center;
        margin-top: 10px;
    }
    .pe2-chip-btn {
        border: 1.5px solid #dde3ea;
        background: #fff;
        color: #556;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 0.76rem;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }
    .pe2-chip-btn:hover { border-color: #6a3fa0; color: #6a3fa0; }
    .pe2-chip-btn.active { background: #6a3fa0; border-color: #6a3fa0; color: #fff; }
    .pe2-search-info { font-size: 0.78rem; color: #8a94a6; margin-left: auto; }
    .pe2-no-result {
        display: none;
        text-align: center;
        color: #8a94a6;
        font-size: 0.85rem;
        padding: 30px 12px;
    }
    .pe2-no-result.show { display: block; }
    mark.pe2-hl { background: #fff2a8; color: inherit; padding: 0 1px; border-radius: 2px; }
    .pe2-ep-card.pe2-dim { display: none; }
    .pe2-standar.pe2-dim { display: none; }
    /* dipakai sesaat untuk mengukur tinggi teks standar yang lagi tersembunyi */
    .pe2-standar.pe2-ukur { display: block !important; }

    .pe2-ep-card {
        border: 1px solid #eef0f3;
        border-radius: 12px;
        padding: 16px 18px;
        margin-bottom: 14px;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .pe2-ep-card.pe2-saved { border-color: #cfe8d8; background: #fbfdfc; }
    .pe2-ep-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
    }
    .pe2-ep-no {
        display: inline-block;
        background: #eef2f7;
        color: #33475b;
        font-size: 0.72rem;
        font-weight: 800;
        padding: 2px 9px;
        border-radius: 20px;
        margin-bottom: 6px;
    }
    .pe2-ep-resmi {
        display: inline-block;
        background: #f8f9fa;
        border: 1px dashed #cfd4dc;
        color: #6c757d;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        margin-bottom: 6px;
        margin-left: 4px;
    }
    .pe2-ep-isi { font-size: 0.88rem; color: #33475b; font-weight: 600; margin-bottom: 2px; }
    .pe2-ep-maks { font-size: 0.75rem; color: #8a94a6; }
    .pe2-kelengkapan-bukti {
        margin-top: 9px;
        padding: 9px 11px;
        border-left: 3px solid #6a3fa0;
        border-radius: 6px;
        background: #f8f5fc;
        color: #4a3c5f;
        font-size: 0.78rem;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }
    .pe2-kelengkapan-bukti strong { display: inline-block; margin-bottom: 0; color: #5a3487; }
    .pe2-kelengkapan-bukti-text { white-space: pre-line; }

    .pe2-status-badge {
        font-size: 0.7rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 20px;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .pe2-status-belum { background: #fff3cd; color: #856404; }
    .pe2-status-sudah { background: #d4edda; color: #1e7e34; }

    .pe2-track-label {
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #6a3fa0;
        margin: 14px 0 6px;
    }

    .pe2-skor-pills {
        display: flex;
        gap: 8px;
        margin: 6px 0 10px;
        flex-wrap: wrap;
    }
    .pe2-skor-pill { position: relative; }
    .pe2-skor-pill input { position: absolute; opacity: 0; pointer-events: none; }
    .pe2-skor-pill label {
        display: inline-block;
        padding: 7px 16px;
        border-radius: 20px;
        border: 1.5px solid #dde3ea;
        font-size: 0.82rem;
        font-weight: 700;
        color: #556;
        cursor: pointer;
        margin: 0;
        transition: all .12s ease;
        user-select: none;
    }
    .pe2-skor-pill input:checked + label {
        border-color: #6a3fa0;
        background: #6a3fa0;
        color: #fff;
    }
    .pe2-skor-pill.pe2-pill-0 input:checked + label { border-color: #c0392b; background: #c0392b; }
    .pe2-skor-pill.pe2-pill-half input:checked + label { border-color: #b8860b; background: #b8860b; }
    .pe2-skor-pill.pe2-pill-full input:checked + label { border-color: #1e8449; background: #1e8449; }

    .pe2-keterangan {
        width: 100%;
        border: 1px solid #dde3ea;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 0.82rem;
        resize: vertical;
        min-height: 44px;
    }

    /* ---- Banding skor track lain (read-only) ---- */
    .pe2-banding-box {
        margin-top: 12px;
        padding: 10px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #eef0f3;
        font-size: 0.8rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .pe2-banding-box .pe2-banding-label { color: #8a94a6; font-weight: 700; }
    .pe2-banding-box .pe2-banding-skor { font-weight: 800; color: #33475b; }
    .pe2-selisih-badge {
        font-size: 0.68rem;
        font-weight: 800;
        padding: 3px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }
    .pe2-selisih-sama { background: #d4edda; color: #1e7e34; }
    .pe2-selisih-beda { background: #fdecea; color: #c0392b; }
    .pe2-belum-dinilai-track { color: #8a94a6; font-style: italic; }

    .pe2-ep-actions {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        align-items: center;
        margin-top: 12px;
        gap: 10px;
    }
    .pe2-save-area {
        grid-column: 1;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        flex-wrap: wrap;
        gap: 10px;
    }
    .pe2-btn-simpan {
        background: #6a3fa0;
        border: none;
        color: #fff;
        border-radius: 8px;
        padding: 7px 18px;
        font-size: 0.82rem;
        font-weight: 700;
    }
    .pe2-btn-simpan:hover { background: #4f2f7a; }
    .pe2-btn-simpan:disabled { opacity: 0.6; }
    .pe2-btn-refresh-catatan {
        background: #edf3f8;
        border: 1px solid #cdd8e4;
        color: #40566d;
        border-radius: 8px;
        padding: 7px 12px;
        font-size: 0.78rem;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pe2-btn-refresh-catatan:hover { background: #dfeaf3; color: #30465d; }
    .pe2-btn-refresh-catatan:disabled { cursor: wait; opacity: 0.65; }
    .pe2-btn-refresh-catatan.loading .pe2-refresh-catatan-icon {
        display: inline-block;
        animation: pe2CatatanSpin .75s linear infinite;
    }
    @keyframes pe2CatatanSpin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .pe2-btn-bukti {
        background: #f3eefb;
        border: 1px solid #dcc9f2;
        color: #6a3fa0;
        border-radius: 8px;
        padding: 7px 16px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pe2-btn-bukti:hover { background: #e9dbf7; }

    .pe2-ep-action-right {
        grid-column: 3;
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
        margin-left: 0;
    }
    @media (max-width: 576px) {
        .pe2-ep-actions {
            grid-template-columns: 1fr;
        }
        .pe2-save-area,
        .pe2-ep-action-right {
            grid-column: 1;
            justify-self: start;
        }
    }
    .pe2-btn-dok {
        background: #edf7f4;
        border: 1px solid #c3e5db;
        color: #1f7a63;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .pe2-btn-dok:hover { background: #dff1ec; }

    /* ===== Modal Ket. Dokumen / Data Dukung ===== */
    #modalDokDukung .modal-header { background: #1f7a63; color: #fff; }
    #modalDokDukung .modal-header .close { color: #fff; opacity: 0.9; }
    .pe2-dok-meta { font-size: 0.76rem; color: #8a94a6; margin-bottom: 12px; }
    .pe2-dok-ringkasan {
        background: #f3faf8;
        border-left: 4px solid #1f7a63;
        padding: 10px 12px;
        border-radius: 8px;
        font-size: 0.86rem;
        color: #33475b;
        margin-bottom: 14px;
    }
    .pe2-dok-section-title {
        font-size: 0.72rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #1f7a63;
        margin: 14px 0 6px;
    }
    .pe2-dok-list { margin: 0 0 12px 20px; padding: 0; font-size: 0.86rem; color: #33475b; }
    .pe2-dok-list li { margin-bottom: 6px; line-height: 1.55; }
    .pe2-dok-catatan {
        background: #fff8e6;
        color: #8a6100;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        margin-top: 14px;
    }
    .pe2-dok-source { font-size: 0.72rem; color: #8a94a6; }
    .pe2-bukti-count {
        background: #6a3fa0;
        color: #fff;
        font-size: 0.68rem;
        font-weight: 800;
        border-radius: 50%;
        min-width: 18px;
        height: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
    }
    .pe2-bukti-count.empty {
        background: #e74c3c;
    }
    .pe2-upload-warning {
        margin: 14px 0 18px;
        border: 1px solid #f5c6cb;
        border-left: 5px solid #dc3545;
        border-radius: 10px;
        background: #fff5f5;
        padding: 12px 14px;
        color: #7a1f1f;
    }
    .pe2-upload-warning.complete {
        border-color: #b7dfb9;
        border-left-color: #28a745;
        background: #f2fff4;
        color: #1e6b32;
    }
    .pe2-upload-warning-title {
        font-size: 0.88rem;
        font-weight: 800;
        margin-bottom: 6px;
    }
    .pe2-upload-warning-list {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }
    .pe2-upload-warning-list a {
        display: inline-flex;
        align-items: center;
        min-height: 26px;
        border-radius: 999px;
        background: #fff;
        border: 1px solid #efadb3;
        color: #a12828;
        padding: 4px 9px;
        font-size: 0.75rem;
        font-weight: 800;
    }
    .pe2-upload-warning-list a:hover {
        background: #dc3545;
        color: #fff;
        text-decoration: none;
    }
    .pe2-ep-card.pe2-highlight {
        box-shadow: 0 0 0 4px rgba(220,53,69,.20), 0 12px 28px rgba(15,23,42,.12);
        transition: box-shadow .25s ease;
    }

    .pe2-save-tick { font-size: 0.75rem; color: #1e8449; font-weight: 700; opacity: 0; transition: opacity .2s ease; }
    .pe2-save-tick.show { opacity: 1; }

    /* ===== Modal Bukti ===== */
    #modalBukti .modal-header { background: #6a3fa0; color: #fff; }
    #modalBukti .modal-header .close { color: #fff; opacity: 0.9; }
    .pe2-upload-box {
        border: 2px dashed #d8c7ec;
        border-radius: 10px;
        padding: 16px;
        text-align: center;
        background: #faf7fd;
        cursor: pointer;
        position: relative;
        margin-bottom: 14px;
    }
    .pe2-upload-box:hover { border-color: #6a3fa0; }
    .pe2-upload-box input[type="file"] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
    .pe2-upload-box .pe2-upload-text { font-size: 0.85rem; font-weight: 700; color: #6a3fa0; }
    .pe2-upload-box .pe2-upload-hint { font-size: 0.72rem; color: #8a94a6; margin-top: 3px; }
    .pe2-selected-files { font-size: 0.78rem; color: #556; margin-bottom: 10px; }

    .pe2-file-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 10px;
        border: 1px solid #eef0f3;
        border-radius: 8px;
        margin-bottom: 8px;
    }
    .pe2-file-icon-sm {
        width: 28px; height: 28px;
        border-radius: 6px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.55rem; font-weight: 800; color: #fff; flex-shrink: 0;
        background: #8a94a6;
    }
    .pe2-file-icon-sm.pdf { background: #e74c3c; }
    .pe2-file-icon-sm.img { background: #b8860b; }
    .pe2-file-name { flex: 1; font-size: 0.82rem; color: #33475b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .pe2-file-meta { font-size: 0.7rem; color: #8a94a6; }
    .pe2-file-jenis {
        font-size: 0.62rem;
        font-weight: 800;
        text-transform: uppercase;
        padding: 1px 7px;
        border-radius: 20px;
        margin-left: 6px;
    }
    .pe2-file-jenis.internal { background: #eef2f7; color: #33475b; }
    .pe2-file-jenis.surveior { background: #fff3cd; color: #856404; }
    .pe2-file-del { color: #c0392b; border: none; background: none; font-size: 0.9rem; cursor: pointer; }
    .pe2-file-dl { color: #6a3fa0; border: none; background: none; font-size: 0.9rem; cursor: pointer; text-decoration: none; }
    .pe2-file-dl:hover { color: #3d2266; }
    .pe2-empty-file { text-align: center; color: #8a94a6; font-size: 0.82rem; padding: 14px; }
</style>

<?php
    // Tampilan nomor EP memakai huruf, tetapi no_ep/no_urut tetap disimpan
    // apa adanya di database. Mapping mengikuti urutan kolom spreadsheet: 1=A, 2=B, ... 27=AA.
    if (!function_exists('pe_nomer_ep_huruf')) {
        function pe_nomer_ep_huruf($angka) {
            $angka = intval($angka);
            if ($angka < 1) return '';

            $huruf = '';
            while ($angka > 0) {
                $angka--;
                $huruf = chr(65 + ($angka % 26)) . $huruf;
                $angka = intval($angka / 26);
            }
            return $huruf;
        }
    }

    // Kelompokkan EP per Standar supaya tiap standar bisa di-minimize sendiri2
    $grup_standar = array();
    foreach ($standar_list as $standar) {
        $kunci = (int)$standar->id_standar;
        $grup_standar[$kunci] = array(
            'id_standar'  => $kunci,
            'no_standar'  => $standar->no_standar,
            'isi_standar' => $standar->isi_standar,
            'ep'          => array(),
        );
    }
    foreach ($ep_list as $ep) {
        $kunci = (int)$ep->id_standar;
        if (isset($grup_standar[$kunci])) {
            $grup_standar[$kunci]['ep'][] = $ep;
        }
    }

    // EP yang siap diinput = belum dinilai di track user yang sedang login
    $jml_belum_saya = 0;
    $track_tampil = isset($track_tampil) ? $track_tampil : $jenis_saya;
    foreach ($ep_list as $ep) {
        $sudah = ($track_tampil === 'surveior') ? ($ep->skor_surveior !== NULL) : ($ep->skor_internal !== NULL);
        if (!$sudah) $jml_belum_saya++;
    }

    // Daftar EP yang belum memiliki file bukti pada track Internal.
    // Informasi ini ditampilkan sebagai peringatan agar tidak ada EP terlewat.
    $jml_belum_upload = 0;
    $ep_belum_upload = array();
    foreach ($ep_list as $ep) {
        if (intval($ep->jml_bukti_internal) <= 0) {
            $jml_belum_upload++;
            $no_tampil = ($ep->no_urut !== NULL) ? (int)$ep->no_urut : (int)$ep->no_ep;
            $ep_belum_upload[] = array(
                'id_ep' => (int)$ep->id_ep,
                'nomor' => pe_nomer_ep_huruf($no_tampil),
            );
        }
    }
?>
<div class="container-fluid">
    <div class="pe2-card">
        <div class="pe2-header">
            <div class="pe2-header-top">
                <div>
                    <div class="pe2-breadcrumb">
                        <a href="<?php echo site_url('penilaian_ep') ?>">← Daftar Pokja</a>
                    </div>
                    <h2><?php echo $pokja->bab ?> — <?php echo $pokja->ket ?></h2>
                    <p>Isi skor tiap EP lalu lampirkan bukti dokumen (boleh lebih dari 1 file per EP)</p>
                </div>
                <div class="pe2-header-actions">
                    <button type="button" class="pe2-btn-refresh" id="pe2BtnRefresh" title="Memuat ulang halaman">
                        <span class="pe2-refresh-icon" aria-hidden="true">↻</span>
                        <span>Refresh</span>
                    </button>
                    <?php if (!empty($summary_visible)): ?>
                    <a href="<?php echo site_url('penilaian_ep/summary') ?>" class="pe2-btn-summary">📊 Summary</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="pe2-stats">
                <span class="pe2-stat-chip">📅 <?php echo $periode->nama_periode ?></span>
                <span class="pe2-stat-chip" id="statTotalEp">📋 <?php echo count($ep_list) ?> EP</span>
                <?php if (empty($is_surveior)): ?>
                <span class="pe2-stat-chip" id="statDinilai">
                    ✅ <?php echo count(array_filter($ep_list, function($e) use ($jenis_saya) {
                        return $e->skor_internal !== NULL;
                    })) ?> sudah dinilai (Internal)
                </span>
                <?php endif; ?>
            </div>
        </div>

        <div class="pe2-body">
            <?php
                $flash = $this->session->flashdata('message');
                if ($flash) {
                    echo '<div class="pe2-flash">' . $flash . '</div>';
                }
            ?>

            <?php if (!empty($is_surveior)): ?>
                <div class="pe2-surveior-banner">
                    🧑‍💼 Anda login sebagai <strong>Surveior</strong>.
                    <?php if (empty($surveior_can_score)): ?>
                        Mode saat ini: <strong>lihat dokumen saja</strong>, penilaian skor dinonaktifkan oleh admin.
                    <?php elseif (empty($boleh_nilai)): ?>
                        Pokja ini belum ditugaskan sebagai penilaian kepada akun Anda. Halaman tetap dapat dibuka untuk melihat dokumen.
                    <?php else: ?>
                        Anda mengisi skor sebagai <strong>Surveior</strong> — terpisah dari skor tim internal.
                    <?php endif; ?>
                    Halaman ini menampilkan <strong>total capaian upload bukti</strong> dan tidak menampilkan penilaian skor Internal.
                </div>
            <?php endif; ?>

            <?php if (empty($boleh_nilai)): ?>
                <div class="pe2-readonly-banner">
                    👁️ <strong>Mode lihat saja.</strong> Anda bukan penilai pokja ini, jadi skor tidak bisa diisi
                    dan bukti tidak bisa diupload. Dokumen masih bisa dibuka, tapi tidak bisa diunduh.
                </div>
            <?php endif; ?>

            <?php if ($jml_belum_upload > 0): ?>
                <div class="pe2-upload-warning">
                    <div class="pe2-upload-warning-title">
                        ⚠️ <?php echo $jml_belum_upload ?> dari <?php echo count($ep_list) ?> EP belum memiliki file upload bukti
                    </div>
                    <div>EP berikut perlu ditinjau agar bukti dokumen tidak terlewat:</div>
                    <div class="pe2-upload-warning-list">
                        <?php foreach ($ep_belum_upload as $item): ?>
                            <a href="#ep-card-<?php echo $item['id_ep'] ?>" onclick="peLompatEp(<?php echo $item['id_ep'] ?>); return false;">
                                EP <?php echo html_escape($item['nomor']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="pe2-upload-warning complete">
                    <div class="pe2-upload-warning-title">✅ Semua <?php echo count($ep_list) ?> EP sudah memiliki file upload bukti</div>
                </div>
            <?php endif; ?>

            <?php if (!empty($is_admin)): ?>
                <div class="pe2-edit-window closed">
                    <strong><i class="fas fa-user-shield"></i> Akses master admin selalu aktif.</strong>
                    Jadwal di bawah ini menentukan kapan pengguna yang ditugaskan ke Pokja ini dapat mengedit Standar, EP, dan Kelengkapan Bukti.
                </div>
            <?php elseif (!empty($boleh_kelola_master)): ?>
                <div class="pe2-edit-window open">
                    <strong><i class="fas fa-lock-open"></i> Pengeditan Standar, EP, dan Kelengkapan Bukti dibuka.</strong>
                    Anda dapat mengubah master pada Pokja ini sampai
                    <strong><?php echo html_escape(date('d-m-Y H:i', strtotime($master_edit_window->ends_at))); ?></strong>.
                </div>
            <?php else: ?>
                <div class="pe2-edit-window closed">
                    <strong><i class="fas fa-lock"></i> Pengeditan Standar, EP, dan Kelengkapan Bukti sedang ditutup.</strong>
                    Pengeditan hanya tersedia bagi pengguna yang ditugaskan ke Pokja ini selama jadwal yang ditentukan admin.
                </div>
            <?php endif; ?>

            <?php if (!empty($is_admin)): ?>
                <?php
                    $window_start = $master_edit_window && !empty($master_edit_window->starts_at)
                        ? date('Y-m-d\TH:i', strtotime($master_edit_window->starts_at)) : '';
                    $window_end = $master_edit_window && !empty($master_edit_window->ends_at)
                        ? date('Y-m-d\TH:i', strtotime($master_edit_window->ends_at)) : '';
                ?>
                <div class="pe2-edit-window closed">
                    <strong><i class="fas fa-clock"></i> Atur jadwal edit Standar dan EP</strong>
                    <form class="pe2-edit-window-form" method="post" action="<?php echo site_url('penilaian_ep/set_master_edit_window'); ?>">
                        <input type="hidden" name="id_pokja" value="<?php echo (int)$pokja->id; ?>">
                        <div>
                            <label for="peEditStartsAt">Mulai</label>
                            <input id="peEditStartsAt" type="datetime-local" name="starts_at" value="<?php echo html_escape($window_start); ?>">
                        </div>
                        <div>
                            <label for="peEditEndsAt">Selesai</label>
                            <input id="peEditEndsAt" type="datetime-local" name="ends_at" value="<?php echo html_escape($window_end); ?>">
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan Jadwal</button>
                    </form>
                    <small class="d-block mt-2">Kosongkan kedua waktu dan simpan untuk menutup jadwal. Pengaturan jadwal tidak membatasi hak admin.</small>
                </div>
            <?php endif; ?>

            <?php if (!empty($boleh_kelola_master) || (!empty($boleh_download) && empty($is_surveior))): ?>
                <div class="pe2-master-toolbar">
                    <?php if (!empty($boleh_kelola_master)): ?>
                    <a class="pe2-master-link" href="<?php echo site_url('master_ep/standar_form') . '?penilaian_bab=' . rawurlencode($pokja->bab); ?>">
                        <i class="fas fa-plus"></i> Tambah Standar
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($boleh_download) && empty($is_surveior)): ?>
                    <a class="pe2-master-link"
                       href="<?php echo site_url('penilaian_ep/unduh_bukti_pokja/' . rawurlencode($pokja->bab)); ?>">
                        <i class="fas fa-file-archive"></i> Download Semua Bukti Standar (ZIP)
                    </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (empty($standar_list)): ?>
                <div class="pe2-empty-file">Belum ada standar aktif untuk pokja ini.</div>
            <?php endif; ?>

            <?php if (!empty($ep_list)): ?>
                <div class="pe2-toolbar">
                    <div class="pe2-search-wrap">
                        <span class="pe2-search-icon">🔍</span>
                        <input type="text" id="peSearch" class="pe2-search-input"
                               placeholder="Cari EP yang mau diinput — ketik nomor EP, isi EP, atau nama standar..."
                               autocomplete="off">
                        <button type="button" class="pe2-search-clear" id="peSearchClear" title="Bersihkan pencarian">&times;</button>
                    </div>
                    <div class="pe2-search-row">
                        <?php if (!empty($boleh_nilai) && empty($is_surveior)): ?>
                        <button type="button" class="pe2-chip-btn" id="peFilterBelum">⏳ Belum Dinilai (<?php echo $jml_belum_saya ?>)</button>
                        <?php endif; ?>
                        <button type="button" class="pe2-chip-btn" id="peFilterBelumUpload">📎 Belum Upload (<?php echo $jml_belum_upload ?>)</button>
                        <button type="button" class="pe2-chip-btn" id="peExpandAll">▼ Buka Semua Standar</button>
                        <button type="button" class="pe2-chip-btn" id="peCollapseAll">▶ Minimize Semua Standar</button>
                        <span class="pe2-search-info" id="peSearchInfo"></span>
                    </div>
                </div>

                <div class="pe2-no-result" id="peNoResult">
                    🔎 EP tidak ditemukan. Coba kata kunci lain atau klik <strong>Buka Semua Standar</strong>.
                </div>
            <?php endif; ?>

                <?php $grup_idx = 0; ?>
                <?php foreach ($grup_standar as $grup):
                    $grup_idx++;
                    $ep_grup     = $grup['ep'];
                    $total_grup  = count($ep_grup);
                    $sudah_grup  = 0;
                    foreach ($ep_grup as $e) {
                        $s = ($track_tampil === 'surveior') ? ($e->skor_surveior !== NULL) : ($e->skor_internal !== NULL);
                        if ($s) $sudah_grup++;
                    }
                    $persen_grup = $total_grup > 0 ? round($sudah_grup / $total_grup * 100) : 0;
                    // standar yang belum tuntas otomatis dibuka, yang sudah tuntas default minimize
                    $default_open = ($total_grup === 0 || $sudah_grup < $total_grup) ? 1 : 0;
                ?>
                <div class="pe2-standar<?php echo $default_open ? ' pe2-standar-open' : '' ?>"
                     data-standar="<?php echo html_escape((string) $grup_idx) ?>"
                     data-default-open="<?php echo $default_open ?>">
                    <div class="pe2-standar-head" role="button" tabindex="0"
                         aria-expanded="<?php echo $default_open ? 'true' : 'false' ?>"
                         onclick="peToggleStandar(this)"
                         onkeydown="if ((event.key === 'Enter' || event.key === ' ') && event.target === this) { event.preventDefault(); peToggleStandar(this); }">
                        <span class="pe2-standar-arrow">▼</span>
                        <span class="pe2-standar-title">
                            Standar <?php echo $grup['no_standar'] ?>
                            <span class="pe2-standar-isi"><?php echo $grup['isi_standar'] ?></span>
                            <button type="button" class="pe2-standar-more" onclick="peBukaModalStandar(event, this)">Selengkapnya…</button>
                        </span>
                        <span class="pe2-standar-count <?php echo $sudah_grup === $total_grup ? 'selesai' : '' ?>">
                            <?php if (empty($is_surveior)): ?>
                            <?php echo $sudah_grup ?>/<?php echo $total_grup ?> Dinilai
                            <?php else: ?>
                            <?php echo $total_grup ?> EP
                            <?php endif; ?>
                        </span>
                    </div>

                    <?php if (!empty($boleh_download) && empty($is_surveior)): ?>
                        <div class="pe2-master-actions">
                            <a class="pe2-master-link"
                               href="<?php echo site_url('penilaian_ep/unduh_bukti_standar/' . (int) $grup['id_standar']); ?>">
                                <i class="fas fa-file-archive"></i> Download Bukti Standar <?php echo html_escape($grup['no_standar']); ?> (ZIP)
                            </a>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($boleh_kelola_master)): ?>
                        <div class="pe2-master-actions">
                            <a class="pe2-master-link" href="<?php echo site_url('master_ep/standar_form/' . $grup['id_standar']) . '?penilaian_bab=' . rawurlencode($pokja->bab); ?>">
                                <i class="fas fa-pen"></i> Edit Standar
                            </a>
                            <a class="pe2-master-link" href="<?php echo site_url('master_ep/elemen_form') . '?penilaian_bab=' . rawurlencode($pokja->bab) . '&id_standar=' . (int)$grup['id_standar']; ?>">
                                <i class="fas fa-plus"></i> Tambah EP
                            </a>
                        </div>
                    <?php endif; ?>
                    <?php if (empty($is_surveior)): ?>
                    <div class="pe2-standar-bar"><span style="width: <?php echo $persen_grup ?>%"></span></div>
                    <?php endif; ?>
                    <div class="pe2-standar-body">
                <?php if (empty($ep_grup)): ?>
                    <div class="pe2-empty-file">Belum ada EP pada standar ini.</div>
                <?php endif; ?>
                <?php foreach ($ep_grup as $ep):
                    $skor_maks = intval($ep->skor_maks);
                    $skor_half = (int) round($skor_maks / 2);

                    // skor & keterangan milik user yang sedang login (track yang bisa diedit)
                    $skor_saya       = ($jenis_saya === 'surveior') ? $ep->skor_surveior : $ep->skor_internal;
                    $keterangan_saya = ($jenis_saya === 'surveior') ? $ep->keterangan_surveior : $ep->keterangan_internal;
                    $sudah_dinilai   = ($track_tampil === 'surveior')
                        ? ($ep->skor_surveior !== NULL)
                        : ($ep->skor_internal !== NULL);

                    // skor track SEBALAH (buat dibandingkan, read-only)
                    $skor_lain      = ($jenis_saya === 'surveior') ? $ep->skor_internal : $ep->skor_surveior;
                    $label_lain     = ($jenis_saya === 'surveior') ? 'Skor Internal (Tim RS)' : 'Skor Surveior';
                    $ada_selisih    = ($skor_saya !== NULL && $skor_lain !== NULL && intval($skor_saya) !== intval($skor_lain));

                    // Progres bukti dan status kartu mengikuti track Internal,
                    // termasuk saat halaman dibuka oleh akun Surveior.
                    $jml_bukti_total = intval($ep->jml_bukti_internal);

                    // Nomor tampilan (no_urut) dipakai kalau sudah diisi, fallback ke nomor resmi.
                    $no_tampil = ($ep->no_urut !== NULL) ? (int)$ep->no_urut : (int)$ep->no_ep;
                    $no_tampil_huruf = pe_nomer_ep_huruf($no_tampil);

                    // teks yang dipakai kolom pencarian
                    $teks_cari = trim('EP ' . $no_tampil_huruf . ' EP ' . $no_tampil . ' ' . $ep->no_ep . ' ' . $ep->isi_ep . ' ' . $grup['no_standar'] . ' ' . $grup['isi_standar']);
                ?>
                <div class="pe2-ep-card <?php echo $sudah_dinilai ? 'pe2-saved' : '' ?>" id="ep-card-<?php echo $ep->id_ep ?>" data-id-ep="<?php echo $ep->id_ep ?>" data-dinilai="<?php echo $sudah_dinilai ? 1 : 0 ?>" data-uploaded="<?php echo intval($ep->jml_bukti_internal) > 0 ? '1' : '0' ?>" data-dinilai-internal="<?php echo (!empty($is_surveior) ? 0 : ($ep->skor_internal !== NULL ? 1 : 0)) ?>" data-search="<?php echo html_escape($teks_cari) ?>">
                    <div class="pe2-ep-top">
                        <div>
                            <div class="pe2-ep-label-row">
                                <span class="pe2-ep-no">EP <?php echo html_escape($no_tampil_huruf) ?></span>
                                <?php if ($ep->no_urut !== NULL && (int)$ep->no_urut !== (int)$ep->no_ep): ?>
                                    <span class="pe2-ep-resmi" title="Nomor resmi dari dokumen SIPARDI/Kemenkes">no. resmi <?php echo (int)$ep->no_ep ?></span>
                                <?php endif; ?>
                                <?php if (!empty($boleh_kelola_master)): ?>
                                    <a class="pe2-ep-edit" href="<?php echo site_url('master_ep/elemen_form/' . (int)$ep->id_ep) . '?penilaian_bab=' . rawurlencode($pokja->bab) . '&id_standar=' . (int)$grup['id_standar']; ?>">
                                        <i class="fas fa-pen"></i> Edit EP
                                    </a>
                                <?php endif; ?>
                            </div>
                            <div class="pe2-ep-isi"><?php echo $ep->isi_ep ?></div>
                            <?php if (!empty($ep->kelengkapan_bukti) || !empty($boleh_kelola_master)): ?>
                                <div class="pe2-kelengkapan-bukti">
                                    <div class="pe2-kelengkapan-bukti-head">
                                        <strong>Kelengkapan Bukti</strong>
                                        <?php if (!empty($boleh_kelola_master)): ?>
                                            <a class="pe2-ep-edit" href="<?php echo site_url('master_ep/elemen_form/' . (int)$ep->id_ep) . '?mode=kelengkapan_bukti&penilaian_bab=' . rawurlencode($pokja->bab) . '&id_standar=' . (int)$grup['id_standar']; ?>">
                                                <i class="fas fa-list-check"></i> Edit Kelengkapan
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($ep->kelengkapan_bukti)): ?>
                                        <div class="pe2-kelengkapan-bukti-text"><?php echo html_escape($ep->kelengkapan_bukti); ?></div>
                                    <?php else: ?>
                                        <div class="pe2-kelengkapan-bukti-text text-muted">Belum diisi.</div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (empty($is_surveior)): ?>
                            <div class="pe2-ep-maks">Skor maksimal: <?php echo $skor_maks ?></div>
                            <?php endif; ?>
                        </div>
                        <?php if (empty($is_surveior)): ?>
                        <span class="pe2-status-badge <?php echo $sudah_dinilai ? 'pe2-status-sudah' : 'pe2-status-belum' ?>" id="status-badge-<?php echo $ep->id_ep ?>">
                            <?php echo $sudah_dinilai ? 'Sudah Dinilai' : 'Belum Dinilai' ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <?php if (empty($is_surveior)): ?>
                    <div class="pe2-track-label">Skor Anda (Internal)</div>
                    <div class="pe2-skor-pills <?php echo empty($boleh_nilai) ? 'pe2-disabled' : '' ?>">
                        <div class="pe2-skor-pill pe2-pill-0">
                            <input type="radio" name="skor_<?php echo $ep->id_ep ?>" id="skor_<?php echo $ep->id_ep ?>_0" value="0" <?php echo empty($boleh_nilai) ? 'disabled' : '' ?> <?php echo ($sudah_dinilai && intval($skor_saya) === 0) ? 'checked' : '' ?>>
                            <label for="skor_<?php echo $ep->id_ep ?>_0">Tidak Terpenuhi (0)</label>
                        </div>
                        <div class="pe2-skor-pill pe2-pill-half">
                            <input type="radio" name="skor_<?php echo $ep->id_ep ?>" id="skor_<?php echo $ep->id_ep ?>_half" value="<?php echo $skor_half ?>" <?php echo empty($boleh_nilai) ? 'disabled' : '' ?> <?php echo ($sudah_dinilai && intval($skor_saya) === $skor_half) ? 'checked' : '' ?>>
                            <label for="skor_<?php echo $ep->id_ep ?>_half">Sebagian (<?php echo $skor_half ?>)</label>
                        </div>
                        <div class="pe2-skor-pill pe2-pill-full">
                            <input type="radio" name="skor_<?php echo $ep->id_ep ?>" id="skor_<?php echo $ep->id_ep ?>_full" value="<?php echo $skor_maks ?>" <?php echo empty($boleh_nilai) ? 'disabled' : '' ?> <?php echo ($sudah_dinilai && intval($skor_saya) === $skor_maks) ? 'checked' : '' ?>>
                            <label for="skor_<?php echo $ep->id_ep ?>_full">Terpenuhi Penuh (<?php echo $skor_maks ?>)</label>
                        </div>
                    </div>
                    <textarea class="pe2-keterangan" placeholder="Catatan / keterangan (opsional)" <?php echo empty($boleh_nilai) ? 'readonly' : '' ?>><?php echo html_escape($keterangan_saya); ?></textarea>
                    <?php endif; ?>

                    <?php if (empty($is_surveior)): ?>
                   <div class="pe2-banding-box" data-skor-lain="<?php echo ($skor_lain !== NULL) ? intval($skor_lain) : '' ?>">
    <span class="pe2-banding-label"><?php echo $label_lain ?>:</span>
                        <?php if ($skor_lain !== NULL): ?>
                            <span class="pe2-banding-skor"><?php echo intval($skor_lain) ?> / <?php echo $skor_maks ?></span>
                            <span class="pe2-selisih-badge <?php echo $ada_selisih ? 'pe2-selisih-beda' : 'pe2-selisih-sama' ?>">
                                <?php echo $ada_selisih ? '⚠ Beda Skor' : '✔ Sama' ?>
                            </span>
                        <?php else: ?>
                            <span class="pe2-belum-dinilai-track">Belum dinilai</span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                    <div class="pe2-ep-actions">
                        <?php if (!empty($boleh_nilai) && empty($is_surveior)): ?>
                        <div class="pe2-save-area">
                            <button type="button" class="pe2-btn-simpan" onclick="peSimpanSkor(<?php echo $ep->id_ep ?>)">💾 Simpan Skor</button>
                            <?php if (empty($is_surveior)): ?>
                            <button type="button" class="pe2-btn-refresh-catatan" onclick="peRefreshCatatan(<?php echo $ep->id_ep ?>)">
                                <span class="pe2-refresh-catatan-icon">↻</span>
                                <span>Refresh Catatan</span>
                            </button>
                            <?php endif; ?>
                            <span class="pe2-save-tick" id="tick-<?php echo $ep->id_ep ?>">✔ Tersimpan</span>
                        </div>
                        <?php else: ?>
                        <div class="pe2-save-area">
                            <?php if (empty($is_surveior)): ?>
                            <button type="button" class="pe2-btn-refresh-catatan" onclick="peRefreshCatatan(<?php echo $ep->id_ep ?>)">
                                <span class="pe2-refresh-catatan-icon">↻</span>
                                <span>Refresh Catatan</span>
                            </button>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        <div class="pe2-ep-action-right">
                            <?php if (!empty($boleh_dok)): ?>
                                <button type="button" class="pe2-btn-dok" onclick='peBukaModalDokDukung(<?php echo (int) $ep->id_ep ?>, <?php echo json_encode((string) $no_tampil_huruf) ?>)'>
                                    Ket. Dokumen
                                </button>
                            <?php endif; ?>
                            <button type="button" class="pe2-btn-bukti" onclick='peBukaModalBukti(<?php echo (int) $ep->id_ep ?>, <?php echo json_encode((string) $no_tampil_huruf) ?>)'>
                                <?php echo !empty($boleh_nilai) ? '📎 Kelola Bukti' : '👁️ Lihat Bukti'; ?>
                                <span class="pe2-bukti-count <?php echo $jml_bukti_total <= 0 ? 'empty' : '' ?>" id="badge-bukti-<?php echo $ep->id_ep ?>"><?php echo $jml_bukti_total ?></span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                    </div><!-- /.pe2-standar-body -->
                </div><!-- /.pe2-standar -->
                <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ================= MODAL ISI STANDAR LENGKAP ================= -->
<div class="modal fade" id="modalStandar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" style="margin-bottom:2px;">Isi Standar</h5>
                    <div id="modalStandarNoStandar"></div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="modalStandarIsi"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm" style="background:#6a3fa0; border:none;" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($boleh_dok)): ?>
<!-- ================= MODAL KET. DOKUMEN / DATA DUKUNG ================= -->
<div class="modal fade" id="modalDokDukung" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title" style="margin-bottom:2px;">Data Dukung yang Diperlukan</h5>
                    <div class="pe2-dok-meta" style="color:rgba(255,255,255,.85); margin:0;">EP <span id="modalDokEp"></span></div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="modalDokLoading" class="text-muted" style="font-size:.85rem;">Menyiapkan saran data dukung...</div>
                <div id="modalDokError" class="alert alert-warning" style="display:none;"></div>
                <div id="modalDokBody" style="display:none;">
                    <div id="modalDokRingkasan" class="pe2-dok-ringkasan"></div>

                    <div class="pe2-dok-section-title">Dokumen / data dukung</div>
                    <ul id="modalDokList" class="pe2-dok-list"></ul>

                    <div id="modalDokObsWrap" style="display:none;">
                        <div class="pe2-dok-section-title">Observasi / wawancara / simulasi</div>
                        <ul id="modalDokObs" class="pe2-dok-list"></ul>
                    </div>

                    <?php if (empty($is_surveior)): ?>
                    <div id="modalDokCatatan" class="pe2-dok-catatan" style="display:none;"></div>
                    <?php endif; ?>
                    <div id="modalDokSource" class="pe2-dok-source mt-2"></div>
                </div>
            </div>
            <div class="modal-footer">
                <?php if (!empty($boleh_nilai)): ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="modalDokRefresh">Minta Saran Ulang</button>
                <?php endif; ?>
                <button type="button" class="btn btn-sm" style="background:#1f7a63; border:none; color:#fff;" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- ================= MODAL BUKTI ================= -->
<div class="modal fade" id="modalBukti" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header">
                <h5 class="modal-title">📎 Bukti Dokumen — EP <span id="modalBuktiNoEp"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php if (!empty($boleh_nilai)): ?>
                <label class="pe2-upload-box" id="peUploadBox">
                    <input type="file" id="peFileBukti" multiple accept=".pdf,.jpg,.jpeg" />
                    <div class="pe2-upload-text">⬆️ Ketuk untuk pilih file (boleh lebih dari 1)</div>
                    <div class="pe2-upload-hint">Format PDF atau JPG saja — maksimal 5 MB per file. File akan tercatat sebagai bukti dari track Anda.</div>
                </label>
                <div class="pe2-selected-files" id="peSelectedFiles"></div>

                <?php if (empty($is_surveior)): ?>
                <div class="form-group">
                    <input type="text" class="form-control" id="peKeteranganBukti" placeholder="Keterangan file (opsional)" style="font-size:0.85rem;">
                </div>
                <?php endif; ?>

                <button type="button" class="btn btn-primary btn-block" id="peBtnUpload" onclick="peUploadBukti()" style="background:#6a3fa0; border:none;">Upload File</button>

                <hr>
                <?php else: ?>
                <div class="pe2-readonly-note">
                    👁️ Mode lihat saja — dokumen bisa dibuka di browser, tidak bisa diunduh atau diubah.
                </div>
                <hr>
                <?php endif; ?>

                <div id="peDaftarBukti">
                    <div class="pe2-empty-file">Memuat...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
window.addEventListener('load', function() {
    var $ = window.jQuery;
    if (!$) { console.error('jQuery tidak tersedia'); return; }

    var CI_BASE = '<?php echo site_url('penilaian_ep') ?>';
    var BISA_NILAI = <?php echo !empty($boleh_nilai) ? 'true' : 'false' ?>;
    var BISA_DOWNLOAD = <?php echo !empty($boleh_download) ? 'true' : 'false' ?>;
    var TRACK_TAMPIL = <?php echo json_encode(isset($track_tampil) ? $track_tampil : $jenis_saya); ?>;
    var currentIdEp = null;
    var currentDokEp = null;
    var pickedFiles = [];

    $(function() {
        $('#pe2BtnRefresh').on('click', function() {
            var $btn = $(this);
            if ($btn.prop('disabled')) return;

            $btn.prop('disabled', true).addClass('loading');
            $btn.find('span:last').text('Memuat...');
            window.setTimeout(function() {
                window.location.reload();
            }, 180);
        });
    });

    window.peLompatEp = function(idEp) {
        var $card = $('#ep-card-' + idEp);
        if (!$card.length) return;
        var $standar = $card.closest('.pe2-standar');
        $standar.addClass('pe2-standar-open');
        $standar.find('.pe2-standar-head').attr('aria-expanded', 'true');
        peSimpanStateStandar();
        $('html, body').animate({ scrollTop: $card.offset().top - 90 }, 350);
        $card.addClass('pe2-highlight');
        window.setTimeout(function() { $card.removeClass('pe2-highlight'); }, 1800);
    };

    // =========================================================
    //  MINIMIZE / EXPAND GROUP STANDAR
    // =========================================================
    var COLLAPSE_KEY = 'pe2_collapse_<?php echo rawurlencode($pokja->bab . '_' . $periode->id_periode) ?>';

    function peSimpanStateStandar() {
        var state = {};
        $('.pe2-standar').each(function() {
            state[String($(this).attr('data-standar'))] = $(this).hasClass('pe2-standar-open') ? 1 : 0;
        });
        try { window.sessionStorage.setItem(COLLAPSE_KEY, JSON.stringify(state)); } catch (e) {}
    }

    function peMuatStateStandar() {
        var state = null;
        try { state = JSON.parse(window.sessionStorage.getItem(COLLAPSE_KEY) || 'null'); } catch (e) {}

        $('.pe2-standar').each(function() {
            var $g = $(this);
            var key = String($g.attr('data-standar'));
            var open = (state && Object.prototype.hasOwnProperty.call(state, key))
                ? !!state[key]
                : ($g.attr('data-default-open') === '1');
            $g.toggleClass('pe2-standar-open', open);
            $g.find('.pe2-standar-head').attr('aria-expanded', open ? 'true' : 'false');
        });
    }

    window.peToggleStandar = function(head) {
        var $g = $(head).closest('.pe2-standar');
        $g.toggleClass('pe2-standar-open');
        $(head).attr('aria-expanded', $g.hasClass('pe2-standar-open') ? 'true' : 'false');
        peSimpanStateStandar();
    };

    $(function() {
        $('#peExpandAll').on('click', function() {
            $('.pe2-standar').not('.pe2-dim').addClass('pe2-standar-open')
                .find('.pe2-standar-head').attr('aria-expanded', 'true');
            peSimpanStateStandar();
        });

        $('#peCollapseAll').on('click', function() {
            $('.pe2-standar').removeClass('pe2-standar-open')
                .find('.pe2-standar-head').attr('aria-expanded', 'false');
            peSimpanStateStandar();
        });
    });

    // =========================================================
    //  ISI STANDAR: RINGKAS DI HEADER, LENGKAP DI MODAL
    // =========================================================
    // Teks penuh tetap ada di .pe2-standar-isi, cuma "dipotong" sama
    // line-clamp CSS. Jadi buat modal kita baca dari DOM, bukan simpan
    // salinan kedua -> tidak ada data yang dobel.
    window.peBukaModalStandar = function(ev, btn) {
        // jangan sampai klik "Selengkapnya" ikut minimize/maximize standarnya
        ev.stopPropagation();
        ev.preventDefault();

        var $title = $(btn).closest('.pe2-standar-title');
        var noStandar = $.trim($title.clone().children().remove().end().text());

        $('#modalStandarNoStandar').text(noStandar);
        $('#modalStandarIsi').text($title.find('.pe2-standar-isi').text());
        $('#modalStandar').modal('show');
    };

    // Tombol "Selengkapnya" hanya muncul kalau teksnya benar-benar terpotong
    function peCekTeksStandarTerpotong() {
        $('.pe2-standar').each(function() {
            var $g = $(this);
            var $isi  = $g.find('.pe2-standar-isi');
            var $more = $g.find('.pe2-standar-more');
            if (!$isi.length) return;

            // standar yang lagi disembunyikan filter ga bisa diukur, jadi dibuka
            // sesaat biar scrollHeight-nya bener
            var tersembunyi = $g.hasClass('pe2-dim');
            if (tersembunyi) $g.addClass('pe2-ukur');

            var terpotong = ($isi[0].scrollHeight - $isi[0].clientHeight) > 1;

            if (tersembunyi) $g.removeClass('pe2-ukur');
            $more.toggleClass('show', terpotong);
        });
    }

    // =========================================================
    //  CARI EP YANG MAU DIINPUT
    // =========================================================
    function peNormalize(teks) {
        return (teks === undefined || teks === null) ? '' : String(teks).toLowerCase().replace(/\s+/g, ' ').trim();
    }

    // Sorot kata kunci di dalam nomor EP / isi EP (pakai <mark>)
    function peSorotTeks($card, qRaw) {
        if (!qRaw) return;
        $card.find('.pe2-ep-no, .pe2-ep-isi').each(function() {
            var $el = $(this);
            if ($el.data('peOrig') === undefined) $el.data('peOrig', $el.html());
            var re = new RegExp('(' + qRaw.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'ig');
            $el.html($el.data('peOrig').replace(re, '<mark class="pe2-hl">$1</mark>'));
        });
    }

    function peHapusSorot($card) {
        $card.find('.pe2-ep-no, .pe2-ep-isi').each(function() {
            var $el = $(this);
            if ($el.data('peOrig') !== undefined) $el.html($el.data('peOrig'));
        });
    }

    function peTerapkanFilter() {
        var qRaw = $.trim($('#peSearch').val() || '');
        var q    = peNormalize(qRaw);
        var hanyaBelum = $('#peFilterBelum').hasClass('active');
        var hanyaBelumUpload = $('#peFilterBelumUpload').hasClass('active');
        var jmlCocok = 0;

        $('.pe2-standar').each(function() {
            var $g = $(this);
            var adaCocok = 0;

            $g.find('.pe2-ep-card').each(function() {
                var $c = $(this);
                var cocokTeks   = (q === '') || (peNormalize($c.attr('data-search')).indexOf(q) > -1);
                var cocokFilter = !hanyaBelum || ($c.attr('data-dinilai') !== '1');
                if (hanyaBelumUpload) {
                    cocokFilter = cocokFilter && ($c.attr('data-uploaded') !== '1');
                }
                var tampil = cocokTeks && cocokFilter;

                $c.toggleClass('pe2-dim', !tampil);
                if (tampil) {
                    adaCocok++;
                    peSorotTeks($c, qRaw);
                } else {
                    peHapusSorot($c);
                }
            });

            $g.toggleClass('pe2-dim', adaCocok === 0);
            // standar yang punya hasil pencarian otomatis dibuka
            if (q !== '' && adaCocok > 0) {
                $g.addClass('pe2-standar-open').find('.pe2-standar-head').attr('aria-expanded', 'true');
            }
            jmlCocok += adaCocok;
        });

        var adaFilter = (q !== '' || hanyaBelum || hanyaBelumUpload);
        var totalEp   = $('.pe2-ep-card').length;

        $('#peNoResult').toggleClass('show', adaFilter && jmlCocok === 0);
        $('#peSearchClear').toggleClass('show', qRaw !== '');
        $('#peSearchInfo').text(adaFilter
            ? jmlCocok + ' dari ' + totalEp + ' EP cocok'
            : 'Total ' + totalEp + ' EP');

        peCekTeksStandarTerpotong();
    }

    function peResetFilter() {
        $('#peSearch').val('');
        $('#peFilterBelum').removeClass('active');
        $('#peFilterBelumUpload').removeClass('active');
        peTerapkanFilter();
    }

    $(function() {
        var timer = null;
        $('#peSearch').on('input', function() {
            clearTimeout(timer);
            timer = setTimeout(peTerapkanFilter, 180);
        });

        $('#peSearchClear').on('click', function() {
            $('#peSearch').val('').trigger('focus');
            peTerapkanFilter();
        });

        $('#peFilterBelum').on('click', function() {
            $(this).toggleClass('active');
            if ($(this).hasClass('active')) $('#peFilterBelumUpload').removeClass('active');
            peTerapkanFilter();
        });

        $('#peFilterBelumUpload').on('click', function() {
            $(this).toggleClass('active');
            if ($(this).hasClass('active')) $('#peFilterBelum').removeClass('active');
            peTerapkanFilter();
        });

        // tombol "/" buat fokus ke kolom pencarian
        $(document).on('keydown', function(e) {
            if (e.key === '/' && !$(e.target).is('input, textarea')) {
                e.preventDefault();
                $('#peSearch').trigger('focus').trigger('select');
            }
            if (e.key === 'Escape' && $(e.target).is('#peSearch')) {
                peResetFilter();
            }
        });

        peMuatStateStandar();
        peTerapkanFilter();

        // jumlah baris yang kepotong berubah kalau lebar layar berubah
        var timerResize = null;
        $(window).on('resize', function() {
            clearTimeout(timerResize);
            timerResize = setTimeout(peCekTeksStandarTerpotong, 200);
        });
    });

    // =========================================================
    //  SIMPAN SKOR PER EP
    // =========================================================
    window.peRefreshCatatan = function(idEp) {
        var $card = $('#ep-card-' + idEp);
        var $btn = $card.find('.pe2-btn-refresh-catatan');
        $btn.prop('disabled', true).addClass('loading');
        $btn.find('span:last').text('Memuat...');

        $.ajax({
            url: CI_BASE + '/refresh_skor',
            method: 'POST',
            dataType: 'json',
            data: { id_ep: idEp },
            success: function(res) {
                if (!res || !res.status) {
                    alert((res && res.message) ? res.message : 'Gagal memuat ulang catatan');
                    return;
                }

                $card.find('.pe2-keterangan').val(res.keterangan_saya || '');

                var skor = res.skor_saya;
                var sudah = (skor !== null && skor !== undefined && String(skor) !== '');
                $card.find('input[type="radio"]').prop('checked', false);
                if (sudah) {
                    $card.find('input[type="radio"]').each(function() {
                        if (String($(this).val()) === String(skor)) $(this).prop('checked', true);
                    });
                }

                var sudahTampil = (TRACK_TAMPIL === 'internal')
                    ? (res.skor_internal !== null && res.skor_internal !== undefined && String(res.skor_internal) !== '')
                    : sudah;
                $card.attr('data-dinilai-internal', res.skor_internal !== null && res.skor_internal !== undefined && String(res.skor_internal) !== '' ? '1' : '0');
                $card.attr('data-dinilai', sudahTampil ? '1' : '0');
                $card.toggleClass('pe2-saved', sudahTampil);
                $('#status-badge-' + idEp)
                    .toggleClass('pe2-status-sudah', sudahTampil)
                    .toggleClass('pe2-status-belum', !sudahTampil)
                    .text(sudahTampil ? 'Sudah Dinilai' : 'Belum Dinilai');

                var skorLain = (res.jenis_saya === 'surveior')
                    ? res.skor_internal
                    : res.skor_surveior;
                var $banding = $card.find('.pe2-banding-box');
                $banding.attr('data-skor-lain', skorLain !== null && skorLain !== undefined ? String(skorLain) : '');

                var $skor = $banding.find('.pe2-banding-skor');
                var $badge = $banding.find('.pe2-selisih-badge');
                var $belum = $banding.find('.pe2-belum-dinilai-track');

                if (skorLain !== null && skorLain !== undefined && String(skorLain) !== '') {
                    var skorMaks = $card.find('.pe2-pill-full input[type="radio"]').val();
                    var sama = (sudah && String(skor) === String(skorLain));
                    if (!$skor.length) $banding.append('<span class="pe2-banding-skor"></span>');
                    if (!$badge.length) $banding.append('<span class="pe2-selisih-badge"></span>');
                    $banding.find('.pe2-banding-skor').text(String(skorLain) + ' / ' + String(skorMaks));
                    $banding.find('.pe2-selisih-badge')
                        .removeClass('pe2-selisih-beda pe2-selisih-sama')
                        .addClass(sama ? 'pe2-selisih-sama' : 'pe2-selisih-beda')
                        .text(sama ? '✔ Sama' : '⚠ Beda Skor');
                    $belum.remove();
                } else {
                    $skor.remove();
                    $badge.remove();
                    if (!$belum.length) $banding.append('<span class="pe2-belum-dinilai-track">Belum dinilai</span>');
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat memuat ulang catatan');
            },
            complete: function() {
                $btn.prop('disabled', false).removeClass('loading');
                $btn.find('span:last').text('Refresh Catatan');
            }
        });
    };

    window.peSimpanSkor = function(idEp) {
        if (!BISA_NILAI) { alert('Anda tidak punya hak menilai pada pokja ini'); return; }
    var $card = $('#ep-card-' + idEp);
    var skor = $card.find('input[type="radio"]:checked').val();
    var keterangan = $card.find('.pe2-keterangan').val();
    var $btn = $card.find('.pe2-btn-simpan');

    $btn.prop('disabled', true).text('Menyimpan...');

    $.ajax({
        url: CI_BASE + '/save_skor',
        method: 'POST',
        dataType: 'json',
        data: { id_ep: idEp, skor: skor || '', keterangan: keterangan },
        success: function(res) {
            if (res && res.status) {
                peUpdateTampilanSetelahSimpan($card, idEp, skor);

                var $tick = $('#tick-' + idEp);
                $tick.addClass('show');
                setTimeout(function() { $tick.removeClass('show'); }, 1800);
            } else {
                alert((res && res.message) ? res.message : 'Gagal menyimpan skor');
            }
        },
        error: function() {
            alert('Terjadi kesalahan saat menyimpan skor');
        },
        complete: function() {
            $btn.prop('disabled', false).text('💾 Simpan Skor');
        }
    });
};

// Update badge status + kotak banding (Sama/Beda) + ringkasan header, tanpa reload
function peUpdateTampilanSetelahSimpan($card, idEp, skorBaru) {
    var sudahDinilai = (skorBaru !== undefined && skorBaru !== '');
    if (TRACK_TAMPIL === 'internal') {
        var sudahInternal = $card.attr('data-dinilai-internal');
        sudahDinilai = (sudahInternal === '1');
    }

    // 1) badge "Sudah/Belum Dinilai" + style card
    $card.toggleClass('pe2-saved', sudahDinilai);
    $('#status-badge-' + idEp)
        .toggleClass('pe2-status-sudah', sudahDinilai)
        .toggleClass('pe2-status-belum', !sudahDinilai)
        .text(sudahDinilai ? 'Sudah Dinilai' : 'Belum Dinilai');

    // 2) kotak banding: badge Sama / Beda dihitung ulang pakai skor track sebelah
    //    yang sudah dititip di data-skor-lain (skor track sebelah sendiri tidak berubah)
    var $banding    = $card.find('.pe2-banding-box');
    var skorLainRaw = $banding.attr('data-skor-lain');
    var $selisih    = $banding.find('.pe2-selisih-badge');

    if (skorLainRaw !== '' && skorLainRaw !== undefined && $selisih.length) {
        var adaSelisih = sudahDinilai
            ? (parseInt(skorBaru, 10) !== parseInt(skorLainRaw, 10))
            : false; // skor saya kosong -> anggap "Sama" (samakan dgn logika PHP di server)

        $selisih
            .toggleClass('pe2-selisih-beda', adaSelisih)
            .toggleClass('pe2-selisih-sama', !adaSelisih)
            .text(adaSelisih ? '⚠ Beda Skor' : '✔ Sama');
    }
    // kalau data-skor-lain kosong (track sebelah "Belum dinilai"), tidak perlu diubah

    // 3) hitung ulang chip "✅ X sudah Dinilai" di header, tanpa call server lagi
    var totalSudah = $('.pe2-status-badge.pe2-status-sudah').length;
    $('#statDinilai').text('✅ ' + totalSudah + ' sudah Dinilai (Internal)');

    // 4) tandai status EP ini untuk filter "Belum Dinilai"
    $card.attr('data-dinilai', sudahDinilai ? '1' : '0');

    // 5) segarkan chip + progress bar group standar EP ini
    peSegarkanProgresStandar($card);

    // 6) kalau filter "Belum Dinilai" sedang aktif, card ini harus langsung hilang
    if ($('#peFilterBelum').hasClass('active')) {
        peTerapkanFilter();
    }
}

    // Chip "n/m dinilai" + bar progres tiap group standar
    function peSegarkanProgresStandar($card) {
        var $g = $card.closest('.pe2-standar');
        if (!$g.length) return;

        var total = $g.find('.pe2-ep-card').length;
        var sudah = $g.find('.pe2-status-badge.pe2-status-sudah').length;
        var persen = total > 0 ? Math.round(sudah / total * 100) : 0;

        $g.find('.pe2-standar-count')
            .text(sudah + '/' + total + ' Dinilai')
            .toggleClass('selesai', total > 0 && sudah === total);
        $g.find('.pe2-standar-bar > span').css('width', persen + '%');

        // chip jumlah EP yang belum dinilai di toolbar
        var belum = $('.pe2-ep-card[data-dinilai="0"]').length;
        $('#peFilterBelum').text('⏳ Belum Dinilai (' + belum + ')');
    }


    // ---------- Modal Ket. Dokumen / Data Dukung ----------
    window.peBukaModalDokDukung = function(idEp, noEp) {
        currentDokEp = idEp;
        $('#modalDokEp').text(noEp);
        $('#modalDokDukung').modal('show');
        peMuatDokDukung(false);
    };

    function peMuatDokDukung(refresh) {
        if (!currentDokEp) return;

        var url = CI_BASE + '/data_dukung/' + currentDokEp + (refresh ? '?refresh=1' : '');
        $('#modalDokLoading').show().text(refresh ? 'Meminta saran baru...' : 'Menyiapkan saran data dukung...');
        $('#modalDokError').hide().text('');
        $('#modalDokBody').hide();
        $('#modalDokRefresh').prop('disabled', true);

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                $('#modalDokLoading').hide();
                $('#modalDokRefresh').prop('disabled', false);
                if (!res || !res.status) {
                    $('#modalDokError').text((res && res.message) ? res.message : 'Gagal memuat saran data dukung.').show();
                    return;
                }
                peRenderDokDukung(res);
            },
            error: function() {
                $('#modalDokLoading').hide();
                $('#modalDokRefresh').prop('disabled', false);
                $('#modalDokError').text('Terjadi kesalahan saat memuat saran data dukung.').show();
            }
        });
    }

    function peRenderDokDukung(res) {
        var dokumen = res.dokumen || [];
        var observasi = res.observasi || [];

        $('#modalDokRingkasan').text(res.ringkasan || '').toggle((res.ringkasan || '') !== '');

        var $list = $('#modalDokList').empty();
        if (!dokumen.length) {
            $('<li>').text('Belum ada saran dokumen.').appendTo($list);
        } else {
            dokumen.forEach(function(item) { $('<li>').text(item).appendTo($list); });
        }

        var $obs = $('#modalDokObs').empty();
        observasi.forEach(function(item) { $('<li>').text(item).appendTo($obs); });
        $('#modalDokObsWrap').toggle(observasi.length > 0);

        var catatan = res.catatan || '';
        $('#modalDokCatatan').text(catatan).toggle(catatan !== '');

        var sumber = 'Template otomatis';
        if (res.sumber === 'gemini') sumber = 'AI Gemini';
        if (res.dari_cache) sumber += ' • tersimpan';
        if (res.model) sumber += ' • ' + res.model;
        if (res.sumber === 'template') sumber += ' • AI belum aktif/gagal';
        $('#modalDokSource').text(sumber);

        $('#modalDokBody').show();
    }

    $('#modalDokRefresh').on('click', function() { peMuatDokDukung(true); });

    // ---------- Modal bukti ----------
    window.peBukaModalBukti = function(idEp, noEp) {
        currentIdEp = idEp;
        pickedFiles = [];
        $('#modalBuktiNoEp').text(noEp);
        $('#peSelectedFiles').text('');
        $('#peKeteranganBukti').val('');
        $('#peFileBukti').val('');
        $('#modalBukti').modal('show');
        peMuatDaftarBukti();
    };

    function iconClassFor(namaFile) {
        var ext = (namaFile.split('.').pop() || '').toLowerCase();
        if (ext === 'pdf') return ['pdf', 'PDF'];
        if (ext === 'jpg' || ext === 'jpeg') return ['img', 'JPG'];
        return ['', 'FILE'];
    }

    function peMuatDaftarBukti() {
        $('#peDaftarBukti').html('<div class="pe2-empty-file">Memuat...</div>');

        $.ajax({
            url: CI_BASE + '/list_bukti/' + currentIdEp,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                if (!res || !res.status) {
                    $('#peDaftarBukti').html('<div class="pe2-empty-file">Gagal memuat data</div>');
                    return;
                }

                var $card = $('#ep-card-' + currentIdEp);
                var jmlInternal = 0;
                res.files.forEach(function(f) {
                    if (f.jenis_penilaian === 'internal') jmlInternal++;
                });
                $card.attr('data-uploaded', jmlInternal > 0 ? '1' : '0');
                $('#badge-bukti-' + currentIdEp)
                    .text(jmlInternal)
                    .toggleClass('empty', jmlInternal <= 0);
                var belumUpload = $('.pe2-ep-card[data-uploaded="0"]').length;
                $('#peFilterBelumUpload').text('📎 Belum Upload (' + belumUpload + ')');

                if (!res.files.length) {
                    $('#peDaftarBukti').html('<div class="pe2-empty-file">Belum ada bukti diupload untuk EP ini</div>');
                    return;
                }

                var bolehDownload = (typeof res.boleh_download !== 'undefined') ? res.boleh_download : BISA_DOWNLOAD;

                var html = '';
                res.files.forEach(function(f) {
                    var ic = iconClassFor(f.nama_file);
                    var jenisLabel = f.jenis_penilaian === 'surveior' ? 'Surveior' : 'Internal';
                    var actions = '';
                    if (bolehDownload && f.url_unduh) {
                        actions += '<a class="pe2-file-dl" title="Unduh dokumen" href="' + f.url_unduh + '">⬇️</a>';
                    }
                    if (BISA_NILAI) {
                        actions += '<button type="button" class="pe2-file-del" title="Hapus" onclick="peHapusBukti(' + f.id_upload + ')">🗑️</button>';
                    }
                    var sourceBadge = '';
                    var sourceMeta = '';
                    if (f.is_si_office) {
                        sourceBadge = '<span class="badge badge-info ml-1" style="font-size:0.65rem;" title="Disalin dari SI Office">Dari SI Office</span>';
                        var sourceParts = [];
                        if (f.no_surat) sourceParts.push('No. ' + f.no_surat);
                        if (f.judul_surat) sourceParts.push(f.judul_surat);
                        if (f.tanggal_surat) sourceParts.push(f.tanggal_surat);
                        if (sourceParts.length) {
                            sourceMeta = '<div class="pe2-file-meta">Sumber SI Office: ' + sourceParts.join(' • ') + '</div>';
                        }
                        if (f.url_sumber) {
                            sourceMeta += '<div class="pe2-file-meta"><a href="' + f.url_sumber + '" target="_blank" rel="noopener">Lihat dokumen asli' + (f.nama_dokumen_asli ? ' (' + f.nama_dokumen_asli + ')' : '') + '</a></div>';
                        }
                    }
                    var uploader = f.uploaded_by_name || f.uploaded_by || '';
                    html += '<div class="pe2-file-item" data-id-upload="' + f.id_upload + '">' +
                        '<div class="pe2-file-icon-sm ' + ic[0] + '">' + ic[1] + '</div>' +
                        '<div style="flex:1; min-width:0;">' +
                        '<div class="pe2-file-name"><a href="' + f.url + '" target="_blank" rel="noopener">' + f.nama_file + '</a><span class="pe2-file-jenis ' + f.jenis_penilaian + '">' + jenisLabel + '</span>' + sourceBadge + '</div>' +
                        '<div class="pe2-file-meta">' + uploader + ' • ' + (f.uploaded_at || '') + '</div>' +
                        sourceMeta +
                        '</div>' +
                        actions +
                        '</div>';
                });
                $('#peDaftarBukti').html(html);
            },
            error: function() {
                $('#peDaftarBukti').html('<div class="pe2-empty-file">Terjadi kesalahan saat memuat data</div>');
            }
        });
    }

    // Hanya PDF dan JPG. WAJIB sama dengan $ekstensi_bukti di Penilaian_ep.php
    var EKSTENSI_BUKTI = ['pdf', 'jpg', 'jpeg'];

    function ekstensiFile(namaFile) {
        return (namaFile.split('.').pop() || '').toLowerCase();
    }

    $('#peFileBukti').on('change', function() {
        pickedFiles = Array.prototype.slice.call(this.files);

        // Buang file yang formatnya salah supaya tidak terkirim ke server
        var sah = [], tolak = [];
        pickedFiles.forEach(function (f) {
            if (EKSTENSI_BUKTI.indexOf(ekstensiFile(f.name)) > -1) sah.push(f);
            else tolak.push(f.name);
        });
        pickedFiles = sah;

        if (pickedFiles.length) {
            $('#peSelectedFiles').text(pickedFiles.length + ' file dipilih: ' + pickedFiles.map(function (f) { return f.name; }).join(', '));
        } else {
            $('#peSelectedFiles').text('');
        }

        if (tolak.length) {
            alert('Format tidak diizinkan. Hanya PDF atau JPG.\n\nDilewati: ' + tolak.join(', '));
            if (!pickedFiles.length) $('#peFileBukti').val('');
        }
    });

    window.peUploadBukti = function() {
        if (!BISA_NILAI) { alert('Anda tidak punya hak upload bukti pada pokja ini'); return; }
        if (!currentIdEp) return;
        if (!pickedFiles.length) { alert('Pilih minimal 1 file PDF atau JPG terlebih dahulu'); return; }

        // Validasi kedua di sisi client, accommodate file yang lolos
        // (mis. diubah ekstensi lewat dialog di sebagian OS)
        var formatBuruk = pickedFiles.filter(function (f) {
            return EKSTENSI_BUKTI.indexOf(ekstensiFile(f.name)) === -1;
        });
        if (formatBuruk.length) {
            alert('Format tidak diizinkan. Hanya PDF atau JPG.\n\nDilewati: ' + formatBuruk.map(function (f) { return f.name; }).join(', '));
            return;
        }

        var fd = new FormData();
        fd.append('id_ep', currentIdEp);
        fd.append('keterangan', $('#peKeteranganBukti').val());
        pickedFiles.forEach(function(f) { fd.append('file_bukti[]', f); });

        var $btn = $('#peBtnUpload');
        $btn.prop('disabled', true).text('Mengupload...');

        $.ajax({
            url: CI_BASE + '/upload_bukti',
            method: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res && res.status) {
                    pickedFiles = [];
                    $('#peFileBukti').val('');
                    $('#peSelectedFiles').text('');
                    $('#peKeteranganBukti').val('');
                    peMuatDaftarBukti();
                    peSegarkanBadge(currentIdEp);
                } else {
                    alert((res && res.message) ? res.message : 'Gagal upload file');
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat upload file');
            },
            complete: function() {
                $btn.prop('disabled', false).text('Upload File');
            }
        });
    };

    window.peHapusBukti = function(idUpload) {
        if (!BISA_NILAI) { alert('Anda tidak punya hak menghapus bukti pada pokja ini'); return; }
        if (!confirm('Hapus file bukti ini?')) return;

        $.ajax({
            url: CI_BASE + '/delete_bukti',
            method: 'POST',
            dataType: 'json',
            data: { id_upload: idUpload },
            success: function(res) {
                if (res && res.status) {
                    peMuatDaftarBukti();
                    peSegarkanBadge(currentIdEp);
                } else {
                    alert((res && res.message) ? res.message : 'Gagal menghapus file');
                }
            },
            error: function() {
                alert('Terjadi kesalahan saat menghapus file');
            }
        });
    };

    function peSegarkanBadge(idEp) {
        $.ajax({
            url: CI_BASE + '/list_bukti/' + idEp,
            method: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res && res.status) {
                    $('#badge-bukti-' + idEp).text(res.files.length);
                }
            }
        });
    }
});
</script>