<style>
    .presensi-page-title {
        color: #0d9488;
        font-weight: 800;
    }

    .presensi-date-chip {
        display: inline-flex;
        align-items: center;
        background: #ccfbf1;
        color: #0f766e;
        border: 1px solid #99f6e4;
        border-radius: 999px;
        padding: 0.4rem 0.85rem;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .presensi-stat {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-top-width: 4px;
        border-radius: 10px;
    }

    .presensi-stat--hadir { border-top-color: #10b981; }
    .presensi-stat--terlambat { border-top-color: #f59e0b; }
    .presensi-stat--izin { border-top-color: #ff6b4a; }

    .presensi-stat-label {
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .presensi-stat-value {
        color: #0f172a;
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .presensi-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .presensi-stat-icon--hadir { background-color: #d1fae5; color: #047857; }
    .presensi-stat-icon--terlambat { background-color: #fef3c7; color: #b45309; }
    .presensi-stat-icon--izin { background-color: #ffe3dc; color: #c2410c; }

    .presensi-panel {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
    }

    .presensi-panel-title {
        color: #0f766e;
        font-weight: 800;
    }

    .presensi-filter-label {
        color: #475569;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .presensi-btn-filter,
    .presensi-btn-filter:hover,
    .presensi-btn-filter:focus {
        background-color: #0d9488;
        border-color: #0d9488;
        color: #ffffff;
        font-weight: 700;
    }

    .presensi-btn-filter:hover { background-color: #0f766e; border-color: #0f766e; }

    .presensi-btn-reset,
    .presensi-btn-reset:hover,
    .presensi-btn-reset:focus {
        background-color: #ccfbf1;
        border-color: #99f6e4;
        color: #0f766e;
        font-weight: 700;
    }

    .presensi-badge {
        display: inline-block;
        border-radius: 999px;
        padding: 0.3rem 0.65rem;
        font-size: 0.75rem;
        font-weight: 800;
        line-height: 1;
    }

    .presensi-badge--hadir { background-color: #d1fae5; color: #065f46; }
    .presensi-badge--terlambat { background-color: #fef3c7; color: #92400e; }
    .presensi-badge--izin { background-color: #ffe3dc; color: #9a3412; }

    .presensi-badge i { font-size: 0.7rem; }

    .presensi-header-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        margin-right: 10px;
        border-radius: 9px;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.9rem;
    }

    .presensi-count-badge {
        display: inline-block;
        margin-left: 10px;
        padding: 4px 10px;
        border-radius: 999px;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .presensi-table {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }

    .presensi-table thead th {
        padding: 13px 16px;
        background-color: #0f766e;
        border-top: none;
        border-bottom: none;
        color: #ffffff;
        font-size: 0.76rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .presensi-table tbody td {
        padding: 13px 16px;
        border-top: 1px solid #f1f5f9;
        border-left: none;
        border-right: none;
        color: #334155;
        vertical-align: middle;
    }

    .presensi-row { transition: background-color 0.15s ease; }

    .presensi-row--hadir td:first-child { border-left: 4px solid #10b981; }
    .presensi-row--terlambat td:first-child { border-left: 4px solid #f59e0b; }
    .presensi-row--izin td:first-child { border-left: 4px solid #ff6b4a; }

    .presensi-row--hadir:hover td { background-color: #f0fdf4; }
    .presensi-row--terlambat:hover td { background-color: #fffbeb; }
    .presensi-row--izin:hover td { background-color: #fff7ed; }

    .presensi-num {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .presensi-person {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .presensi-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        color: #ffffff;
        font-size: 0.85rem;
        font-weight: 800;
    }

    .presensi-table tbody tr:nth-child(4n+1) .presensi-avatar { background-color: #0d9488; }
    .presensi-table tbody tr:nth-child(4n+2) .presensi-avatar { background-color: #ff6b4a; }
    .presensi-table tbody tr:nth-child(4n+3) .presensi-avatar { background-color: #f59e0b; }
    .presensi-table tbody tr:nth-child(4n+4) .presensi-avatar { background-color: #0284c7; }

    .presensi-person-name { font-weight: 600; }

    .presensi-role-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .presensi-date-icon { color: #0d9488; }

    .presensi-time-chip {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .presensi-time-chip--masuk { background-color: #d1fae5; color: #065f46; }
    .presensi-time-chip--pulang { background-color: #ffedd5; color: #9a3412; }

    .presensi-empty { padding: 1.75rem 1rem; text-align: center; }

    .presensi-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background-color: #ccfbf1;
        color: #0d9488;
        font-size: 1.35rem;
    }

    .presensi-empty-title {
        display: block;
        margin-top: 0.75rem;
        color: #0f766e;
        font-weight: 700;
    }

    .presensi-empty-text {
        display: block;
        margin-top: 0.25rem;
        color: #64748b;
        font-size: 0.85rem;
    }

    .presensi-clock-banner {
        background-color: #0f766e;
        color: #ffffff;
        border-radius: 12px;
        padding: 1.5rem;
    }

    .presensi-clock-label {
        color: #ccfbf1;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .presensi-clock {
        font-size: 2.4rem;
        font-weight: 800;
        letter-spacing: 0.03em;
        line-height: 1.2;
    }

    .presensi-clock-date {
        color: #d5f5ee;
        font-size: 0.85rem;
    }

    .presensi-limit {
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 700;
    }

    .presensi-limit-note,
    .presensi-today-note {
        color: #d5f5ee;
        font-size: 0.8rem;
        margin-top: 0.35rem;
    }

    .presensi-btn-masuk,
    .presensi-btn-masuk:hover,
    .presensi-btn-masuk:focus {
        background-color: #10b981;
        border-color: #10b981;
        color: #ffffff;
        font-weight: 800;
    }

    .presensi-btn-masuk:hover { background-color: #059669; border-color: #059669; }

    .presensi-btn-pulang,
    .presensi-btn-pulang:hover,
    .presensi-btn-pulang:focus {
        background-color: #ff6b4a;
        border-color: #ff6b4a;
        color: #ffffff;
        font-weight: 800;
    }

    .presensi-btn-pulang:hover { background-color: #e85434; border-color: #e85434; }

    .presensi-btn-masuk:disabled,
    .presensi-btn-pulang:disabled {
        opacity: 0.55;
        cursor: not-allowed;
    }

    body.dark-mode .presensi-stat,
    body.dark-mode .presensi-panel {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    body.dark-mode .presensi-stat--hadir { border-top-color: #10b981 !important; }
    body.dark-mode .presensi-stat--terlambat { border-top-color: #f59e0b !important; }
    body.dark-mode .presensi-stat--izin { border-top-color: #ff6b4a !important; }

    body.dark-mode .presensi-stat-label,
    body.dark-mode .presensi-filter-label {
        color: #94a3b8 !important;
    }

    body.dark-mode .presensi-today-note {
        color: #d5f5ee !important;
    }

    body.dark-mode .presensi-stat-value,
    body.dark-mode .presensi-page-title {
        color: #f8fafc !important;
    }

    body.dark-mode .presensi-panel-title {
        color: #5eead4 !important;
    }

    body.dark-mode .presensi-date-chip {
        background-color: #134e4a !important;
        border-color: #0f766e !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .presensi-stat-icon {
        background-color: #263348 !important;
        color: #cbd5e1 !important;
    }

    body.dark-mode .presensi-panel thead th {
        background-color: #263348 !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .presensi-badge {
        background-color: #263348 !important;
        border: 1px solid #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .presensi-clock-banner {
        background-color: #0f766e !important;
        color: #ffffff !important;
    }

    body.dark-mode .presensi-filter .form-control {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .presensi-header-icon {
        background-color: #134e4a !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .presensi-count-badge {
        background-color: #134e4a !important;
        border: 1px solid #0f766e !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .presensi-table { border-color: #334155 !important; }

    body.dark-mode .presensi-table thead th {
        background-color: #134e4a !important;
        border-color: #0f766e !important;
        color: #ccfbf1 !important;
    }

    body.dark-mode .presensi-table tbody td {
        background-color: #1e293b !important;
        border-top-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .presensi-row:hover td { background-color: #263348 !important; }

    body.dark-mode .presensi-num {
        background-color: #134e4a !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .presensi-person-name { color: #f1f5f9 !important; }

    body.dark-mode .presensi-role-badge {
        background-color: #134e4a !important;
        border: 1px solid #0f766e !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .presensi-date-icon { color: #5eead4 !important; }

    body.dark-mode .presensi-time-chip--masuk {
        background-color: #064e3b !important;
        color: #a7f3d0 !important;
    }

    body.dark-mode .presensi-time-chip--pulang {
        background-color: #7c2d12 !important;
        color: #fed7aa !important;
    }

    body.dark-mode .presensi-badge--hadir { color: #a7f3d0 !important; }
    body.dark-mode .presensi-badge--terlambat { color: #fde68a !important; }
    body.dark-mode .presensi-badge--izin { color: #fed7aa !important; }

    body.dark-mode .presensi-empty-icon {
        background-color: #134e4a !important;
        color: #5eead4 !important;
    }

    body.dark-mode .presensi-empty-title { color: #5eead4 !important; }
    body.dark-mode .presensi-empty-text { color: #94a3b8 !important; }

    @media (max-width: 575.98px) {
        .presensi-clock { font-size: 1.9rem; }
        .presensi-clock-banner { padding: 1.1rem; }
    }
</style>
