<style>
    .pg-header-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background-color: #0d9488;
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }

    .pg-stat-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px 20px;
    }

    .pg-stat--total { border-top: 4px solid #0d9488; }
    .pg-stat--penting { border-top: 4px solid #ff6b4a; }
    .pg-stat--rapat { border-top: 4px solid #0284c7; }

    .pg-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
    }

    .pg-icon--total { background-color: #ccfbf1; color: #0f766e; }
    .pg-icon--penting { background-color: #ffedd5; color: #ea580c; }
    .pg-icon--rapat { background-color: #e0f2fe; color: #0284c7; }

    .pg-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .pg-filter-btn {
        background-color: #ffffff;
        color: #475569;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }

    .pg-filter-btn:hover {
        border-color: #0d9488;
        color: #0d9488;
    }

    .pg-filter-btn.active {
        background-color: #0d9488;
        border-color: #0d9488;
        color: #ffffff;
    }

    .pg-btn-tambah {
        background-color: #0d9488;
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 8px;
        padding: 9px 18px;
    }

    .pg-btn-tambah:hover {
        background-color: #0f766e;
        color: #ffffff;
    }

    .pg-item-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-left-width: 4px;
        border-radius: 12px;
        padding: 20px 22px;
        margin-bottom: 16px;
    }

    .pg-border--penting { border-left-color: #ff6b4a; }
    .pg-border--rapat { border-left-color: #0284c7; }
    .pg-border--libur { border-left-color: #10b981; }
    .pg-border--tenggat { border-left-color: #f59e0b; }
    .pg-border--umum { border-left-color: #0d9488; }

    .pg-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 11px;
        border-radius: 6px;
        font-size: 0.76rem;
        font-weight: 700;
    }

    .pg-badge--penting { background-color: #ffedd5; color: #9a3412; }
    .pg-badge--rapat { background-color: #e0f2fe; color: #075985; }
    .pg-badge--libur { background-color: #d1fae5; color: #065f46; }
    .pg-badge--tenggat { background-color: #fef3c7; color: #92400e; }
    .pg-badge--umum { background-color: #ccfbf1; color: #0f766e; }

    .pg-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #0f172a;
        margin-top: 10px;
        margin-bottom: 6px;
    }

    .pg-meta {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 12px;
    }

    .pg-body {
        font-size: 0.93rem;
        color: #334155;
        line-height: 1.6;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 15px;
    }

    .pg-btn-edit {
        background-color: #fef3c7;
        color: #92400e;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 5px 11px;
    }

    .pg-btn-edit:hover {
        background-color: #fde68a;
        color: #78350f;
    }

    .pg-btn-hapus {
        background-color: #ffedd5;
        color: #9a3412;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 5px 11px;
    }

    .pg-btn-hapus:hover {
        background-color: #fed7aa;
        color: #7c2d12;
    }

    /* Dukungan Mode Gelap */
    body.dark-mode .pg-stat-card,
    body.dark-mode .pg-item-card,
    body.dark-mode .pg-filter-btn:not(.active) {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .pg-title {
        color: #f8fafc !important;
    }

    body.dark-mode .pg-meta {
        color: #94a3b8 !important;
    }

    body.dark-mode .pg-body {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
</style>