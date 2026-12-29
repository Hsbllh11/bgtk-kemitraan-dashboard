<style>
    /* ===== Hanya mode terang ===== */

    /* Latar halaman: gradasi biru sangat muda, bukan putih polos */
    html:not(.dark) .fi-body {
        background: linear-gradient(180deg, #e8f0ff 0, #f4f7fc 340px, #f8fafc 100%) fixed;
    }

    /* ---------- TOPBAR ---------- */
    html:not(.dark) .fi-topbar,
    html:not(.dark) .fi-topbar > nav {
        background: linear-gradient(90deg, #1e3a8a 0%, #1d4ed8 55%, #2563eb 100%) !important;
        box-shadow: 0 4px 18px rgba(30, 58, 138, .25);
        border-bottom: 0 !important;
        --tw-ring-shadow: 0 0 #0000;
    }

    /* Teks dan ikon di topbar menjadi putih */
    html:not(.dark) .fi-topbar .fi-logo,
    html:not(.dark) .fi-topbar .fi-icon-btn,
    html:not(.dark) .fi-topbar .fi-icon-btn svg,
    html:not(.dark) .fi-topbar .tg-btn,
    html:not(.dark) .fi-topbar .tg-lang,
    html:not(.dark) .fi-topbar .fi-topbar-open-sidebar-btn,
    html:not(.dark) .fi-topbar .fi-topbar-close-sidebar-btn {
        color: #fff !important;
    }
    html:not(.dark) .fi-topbar .fi-logo { font-weight: 800; letter-spacing: .2px; }
    html:not(.dark) .fi-topbar .tg-btn:hover,
    html:not(.dark) .fi-topbar .fi-icon-btn:hover { background: rgba(255, 255, 255, .15) !important; }

    /* Toggle bahasa di atas latar biru */
    html:not(.dark) .fi-topbar .tg-lang { border-color: rgba(255, 255, 255, .45); }
    html:not(.dark) .fi-topbar .tg-lang a.on { background: #fff; color: #1d4ed8; }

    /* Kolom cari tetap putih agar terbaca */
    html:not(.dark) .fi-topbar .fi-global-search-field,
    html:not(.dark) .fi-topbar .fi-input-wrp {
        background: rgba(255, 255, 255, .96);
        border-radius: 10px;
    }

    /* ---------- SIDEBAR ---------- */
    html:not(.dark) .fi-sidebar,
    html:not(.dark) .fi-sidebar-nav {
        background: #ffffff;
        box-shadow: 2px 0 14px rgba(15, 23, 42, .06);
        border-right: 0 !important;
    }
    html:not(.dark) .fi-sidebar-group-label {
        color: #1d4ed8 !important;
        font-weight: 700;
        letter-spacing: .06em;
    }
    html:not(.dark) .fi-sidebar-item-btn { border-radius: 10px; transition: background .15s, transform .15s; }
    html:not(.dark) .fi-sidebar-item-btn:hover { background: #eef4ff !important; }
    html:not(.dark) .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
    html:not(.dark) .fi-sidebar-item-active > .fi-sidebar-item-btn {
        background: linear-gradient(90deg, #dbeafe, #eff6ff) !important;
        box-shadow: inset 3px 0 0 #2563eb;
    }

    /* ---------- JUDUL HALAMAN ---------- */
    html:not(.dark) .fi-header-heading { color: #0f172a; font-weight: 800; letter-spacing: -.02em; }

    /* ---------- KARTU / TABEL / WIDGET ---------- */
    html:not(.dark) .fi-section,
    html:not(.dark) .fi-ta-ctn,
    html:not(.dark) .fi-wi-stats-overview-stat,
    html:not(.dark) .fi-wi-chart {
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 8px 24px rgba(30, 58, 138, .07);
        --tw-ring-color: rgba(30, 64, 175, .08);
    }
    html:not(.dark) .fi-ta-header-cell { background: #f1f5fb; }

    /* ---------- HALAMAN ARSIP LAPORAN ---------- */
    html:not(.dark) .gd { --gd-bg: #eaf1fd; --gd-hover: #dbe7fb; --gd-border: #d3deef; --gd-sel: #cfe0ff; }
    html:not(.dark) .gd-search { background: #fff; box-shadow: 0 1px 3px rgba(15, 23, 42, .1); }
    html:not(.dark) .gd-chip { background: #fff; }
</style>