<style>
    .izin-page-title {
        color: #0f172a;
        font-weight: 800;
    }

    .izin-page-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background-color: #0d9488;
        color: #ffffff;
        font-size: 1.25rem;
    }

    .izin-alert {
        border: 1px solid transparent;
        border-radius: 12px;
        font-weight: 600;
    }

    .izin-stat-card,
    .izin-panel {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .izin-stat-card {
        border-top: 4px solid #0d9488;
    }

    .izin-stat-card--menunggu { border-top-color: #f59e0b; }
    .izin-stat-card--disetujui { border-top-color: #10b981; }
    .izin-stat-card--ditolak { border-top-color: #ff6b4a; }
    .izin-form-card { border-top: 4px solid #0d9488; }

    .izin-stat-card > .card-body {
        padding: 18px 20px;
    }

    .izin-form-card > .card-body,
    .izin-panel > .card-body {
        padding: 20px;
    }

    .izin-stat-label {
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .izin-stat-value {
        color: #0f172a;
        font-size: 1.9rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .izin-stat-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        border-radius: 12px;
        font-size: 1.2rem;
    }

    .izin-stat-icon--total { background-color: #ccfbf1; color: #0f766e; }
    .izin-stat-icon--menunggu { background-color: #fef3c7; color: #92400e; }
    .izin-stat-icon--disetujui { background-color: #d1fae5; color: #065f46; }
    .izin-stat-icon--ditolak { background-color: #ffedd5; color: #9a3412; }

    .izin-panel-title {
        color: #0f766e;
        font-weight: 800;
    }

    .izin-panel-subtitle {
        color: #64748b;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .izin-header-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 32px;
        height: 32px;
        margin-right: 10px;
        border-radius: 9px;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.9rem;
    }

    .izin-count-badge {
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

    .izin-form-grid {
        margin-left: -10px;
        margin-right: -10px;
    }

    .izin-form-grid > [class*="col-"] {
        padding-left: 10px;
        padding-right: 10px;
    }

    .izin-label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .izin-input {
        display: block;
        width: 100%;
        min-height: 42px;
        padding: 0.6rem 0.75rem;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background-color: #ffffff;
        color: #334155;
        font-size: 0.9rem;
    }

    .izin-input:focus {
        outline: none;
        border-color: #0d9488;
        box-shadow: none;
    }

    textarea.izin-input {
        min-height: 68px;
        resize: vertical;
    }

    .izin-upload-box {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        min-height: 68px;
        padding: 8px 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background-color: #f0fdfa;
    }

    .izin-upload-icon {
        color: #0d9488;
    }

    .izin-file-input {
        flex: 1 1 180px;
        min-width: 0;
        color: #475569;
        font-size: 0.8rem;
    }

    .izin-file-input::file-selector-button {
        margin-right: 8px;
        padding: 5px 10px;
        border: none;
        border-radius: 6px;
        background-color: #0d9488;
        color: #ffffff;
        font-weight: 700;
        cursor: pointer;
    }

    .izin-file-hint {
        flex-basis: 100%;
        margin-top: 4px;
        color: #64748b;
        font-size: 0.72rem;
    }

    .izin-form-actions {
        border-top: 1px solid #f1f5f9;
        padding-top: 14px;
        margin-top: 6px;
    }

    .izin-btn-submit,
    .izin-btn-proses {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 18px;
        border: none;
        border-radius: 8px;
        background-color: #0d9488;
        color: #ffffff;
        font-weight: 700;
    }

    .izin-btn-submit:hover,
    .izin-btn-submit:focus,
    .izin-btn-proses:hover,
    .izin-btn-proses:focus {
        background-color: #0f766e;
        color: #ffffff;
    }

    .izin-btn-proses.btn-sm {
        height: 32px;
        padding: 0 12px;
        font-size: 0.8rem;
    }

    .izin-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 32px;
        padding: 0 12px;
        border: none;
        border-radius: 8px;
        background-color: #ff6b4a;
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 700;
    }

    .izin-btn-cancel:hover,
    .izin-btn-cancel:focus {
        background-color: #9a3412;
        color: #ffffff;
    }

    .izin-table-wrap {
        width: 100%;
    }

    .izin-table {
        width: 100% !important;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 0;
    }

    .izin-table thead th {
        padding: 13px 16px;
        border: 0;
        background-color: #0f766e;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
        vertical-align: middle;
    }

    .izin-table thead th:first-child {
        border-top-left-radius: 10px;
    }

    .izin-table thead th:last-child {
        border-top-right-radius: 10px;
    }

    .izin-table tbody td {
        padding: 13px 16px;
        border: 0;
        border-bottom: 1px solid #e2e8f0;
        color: #334155;
        vertical-align: middle;
        overflow-wrap: anywhere;
    }

    .izin-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .izin-table thead th:first-child,
    .izin-table tbody td:first-child {
        width: 68px !important;
        min-width: 68px !important;
        white-space: nowrap;
        text-align: center;
    }

    .izin-table--admin thead th:nth-child(2),
    .izin-table--admin tbody td:nth-child(2) {
        min-width: 170px !important;
        white-space: nowrap;
    }

    .izin-table--karyawan thead th:nth-child(2),
    .izin-table--karyawan tbody td:nth-child(2),
    .izin-table--admin thead th:nth-child(3),
    .izin-table--admin tbody td:nth-child(3) {
        width: 115px !important;
        min-width: 115px !important;
        white-space: nowrap;
    }

    .izin-table--karyawan thead th:nth-child(3),
    .izin-table--karyawan tbody td:nth-child(3),
    .izin-table--admin thead th:nth-child(4),
    .izin-table--admin tbody td:nth-child(4) {
        min-width: 235px !important;
        padding-right: 24px;
        white-space: nowrap;
    }

    .izin-table--karyawan thead th:nth-child(4),
    .izin-table--karyawan tbody td:nth-child(4),
    .izin-table--admin thead th:nth-child(5),
    .izin-table--admin tbody td:nth-child(5) {
        min-width: 220px !important;
        white-space: normal;
        word-break: break-word;
    }

    .izin-table--karyawan thead th:nth-child(5),
    .izin-table--karyawan tbody td:nth-child(5),
    .izin-table--admin thead th:nth-child(6),
    .izin-table--admin tbody td:nth-child(6) {
        min-width: 175px !important;
        white-space: normal;
    }

    .izin-table thead th:last-child,
    .izin-table tbody td:last-child {
        width: 120px !important;
        min-width: 120px !important;
        white-space: nowrap;
        text-align: center;
    }

    .izin-row--menunggu td:first-child { border-left: 4px solid #f59e0b; }
    .izin-row--disetujui td:first-child { border-left: 4px solid #10b981; }
    .izin-row--ditolak td:first-child { border-left: 4px solid #ff6b4a; }

    .izin-row--menunggu:hover td { background-color: #fffbeb; }
    .izin-row--disetujui:hover td { background-color: #ecfdf5; }
    .izin-row--ditolak:hover td { background-color: #fff7ed; }

    .izin-num {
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

    .izin-person {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .izin-avatar {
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

    .izin-table tbody tr:nth-child(4n+1) .izin-avatar { background-color: #0d9488; }
    .izin-table tbody tr:nth-child(4n+2) .izin-avatar { background-color: #ff6b4a; }
    .izin-table tbody tr:nth-child(4n+3) .izin-avatar { background-color: #f59e0b; }
    .izin-table tbody tr:nth-child(4n+4) .izin-avatar { background-color: #065f46; }

    .izin-person-name {
        font-weight: 600;
        overflow-wrap: anywhere;
    }

    .izin-jenis-badge,
    .izin-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .izin-jenis-badge i,
    .izin-status-badge i {
        font-size: 0.7rem;
    }

    .izin-jenis-badge--sakit { background-color: #ffedd5; color: #9a3412; }
    .izin-jenis-badge--izin { background-color: #ccfbf1; color: #0f766e; }
    .izin-jenis-badge--cuti { background-color: #fef3c7; color: #92400e; }

    .izin-date-cell {
        white-space: nowrap;
    }

    .izin-date-icon {
        color: #0d9488;
    }

    .izin-date-range {
        color: #64748b;
    }

    .izin-durasi-badge {
        display: inline-block;
        margin-top: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.72rem;
        font-weight: 700;
    }

    .izin-bukti-link {
        display: inline-block;
        margin-top: 6px;
        padding: 3px 9px;
        border-radius: 6px;
        background-color: #ccfbf1;
        color: #0f766e;
        font-size: 0.78rem;
        font-weight: 600;
    }

    .izin-bukti-link:hover {
        background-color: #99f6e4;
        color: #0f766e;
    }

    .izin-status-badge {
        font-weight: 800;
    }

    .izin-status-badge--menunggu { background-color: #fef3c7; color: #92400e; }
    .izin-status-badge--disetujui { background-color: #d1fae5; color: #065f46; }
    .izin-status-badge--ditolak { background-color: #ffedd5; color: #9a3412; }

    .izin-catatan,
    .izin-muted {
        color: #64748b;
    }

    .izin-table .izin-catatan {
        margin-top: 4px !important;
    }

    .izin-action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 6px;
    }

    .izin-action-group form {
        margin: 0;
    }

    .izin-empty {
        padding: 1.75rem 1rem;
        text-align: center;
    }

    .izin-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 52px;
        height: 52px;
        border-radius: 12px;
        background-color: #ccfbf1;
        color: #0d9488;
        font-size: 1.35rem;
    }

    .izin-empty-title {
        display: block;
        margin-top: 0.75rem;
        color: #0f766e;
        font-weight: 700;
    }

    .izin-empty-text {
        display: block;
        margin-top: 0.25rem;
        color: #64748b;
        font-size: 0.85rem;
    }

    .modal .modal-content {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
    }

    .modal .modal-header {
        background-color: #f0fdfa;
        border-bottom: 1px solid #ccfbf1;
        padding: 16px 20px;
    }

    .modal .modal-title {
        color: #0f766e;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .modal .modal-body {
        padding: 20px;
    }

    .modal .modal-body .form-group {
        display: block !important;
        width: 100% !important;
        min-width: 0 !important;
        margin-bottom: 16px;
    }

    .modal .modal-body label {
        display: block !important;
        width: 100% !important;
        margin-bottom: 6px;
        color: #334155;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .modal .modal-body .form-control,
    .modal .modal-body .izin-input {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        padding: 9px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-sizing: border-box !important;
        height: auto;
        font-size: 0.9rem;
    }

    .modal .modal-body .form-control:focus,
    .modal .modal-body .izin-input:focus {
        border-color: #0d9488;
        box-shadow: none;
    }

    .modal .modal-body .izin-modal-person {
        display: block;
        margin-bottom: 16px !important;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background-color: #f0fdfa;
        color: #334155;
        font-size: 0.9rem;
    }

    .modal .modal-body .izin-modal-person strong {
        color: #0f766e;
    }

    .modal .modal-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        padding: 14px 20px;
        border-top: 1px solid #e2e8f0;
    }

    .modal .modal-footer > * {
        margin-left: 0 !important;
        margin-right: 0 !important;
    }

    .modal .modal-footer button {
        border-radius: 8px;
    }

    body.dark-mode .izin-page-title {
        color: #f8fafc !important;
    }

    body.dark-mode .izin-page-icon {
        background-color: #134e4a !important;
        border: 1px solid #0f766e !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .izin-stat-card,
    body.dark-mode .izin-panel {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    body.dark-mode .izin-stat-card--total { border-top-color: #0d9488 !important; }
    body.dark-mode .izin-stat-card--menunggu { border-top-color: #f59e0b !important; }
    body.dark-mode .izin-stat-card--disetujui { border-top-color: #10b981 !important; }
    body.dark-mode .izin-stat-card--ditolak { border-top-color: #ff6b4a !important; }
    body.dark-mode .izin-form-card { border-top-color: #0d9488 !important; }

    body.dark-mode .izin-stat-label,
    body.dark-mode .izin-panel-subtitle,
    body.dark-mode .izin-label,
    body.dark-mode .izin-file-hint,
    body.dark-mode .izin-catatan,
    body.dark-mode .izin-muted,
    body.dark-mode .izin-date-range,
    body.dark-mode .izin-empty-text {
        color: #94a3b8 !important;
    }

    body.dark-mode .izin-stat-value {
        color: #f8fafc !important;
    }

    body.dark-mode .izin-panel-title,
    body.dark-mode .izin-empty-title {
        color: #5eead4 !important;
    }

    body.dark-mode .izin-header-icon,
    body.dark-mode .izin-count-badge,
    body.dark-mode .izin-num,
    body.dark-mode .izin-durasi-badge,
    body.dark-mode .izin-bukti-link {
        background-color: #134e4a !important;
        border: 1px solid #0f766e !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .izin-bukti-link:hover {
        color: #ccfbf1 !important;
    }

    body.dark-mode .izin-stat-icon--total,
    body.dark-mode .izin-date-icon {
        color: #5eead4 !important;
    }

    body.dark-mode .izin-stat-icon,
    body.dark-mode .izin-upload-icon,
    body.dark-mode .izin-empty-icon {
        background-color: #134e4a !important;
        color: #99f6e4 !important;
    }

    body.dark-mode .izin-stat-icon--menunggu { color: #fcd34d !important; }
    body.dark-mode .izin-stat-icon--disetujui { color: #6ee7b7 !important; }
    body.dark-mode .izin-stat-icon--ditolak { color: #fdba74 !important; }

    body.dark-mode .izin-input {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .izin-input:focus {
        border-color: #5eead4 !important;
        box-shadow: none !important;
    }

    body.dark-mode .izin-upload-box {
        background-color: #134e4a !important;
        border-color: #334155 !important;
    }

    body.dark-mode .izin-file-input {
        color: #cbd5e1 !important;
    }

    body.dark-mode .izin-file-input::file-selector-button {
        background-color: #0f766e !important;
        color: #ffffff !important;
    }

    body.dark-mode .izin-form-actions {
        border-top-color: #334155 !important;
    }

    body.dark-mode .izin-table {
        border-color: #334155 !important;
    }

    body.dark-mode .izin-table thead th {
        background-color: #134e4a !important;
        border-color: #0f766e !important;
        color: #ccfbf1 !important;
    }

    body.dark-mode .izin-table tbody td {
        background-color: #1e293b !important;
        border-bottom-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .izin-table tbody tr.izin-row:hover td {
        background-color: #263348 !important;
    }

    body.dark-mode .izin-person-name {
        color: #f1f5f9 !important;
    }

    body.dark-mode .izin-jenis-badge--sakit { background-color: #7c2d12 !important; color: #fed7aa !important; }
    body.dark-mode .izin-jenis-badge--izin { background-color: #134e4a !important; color: #99f6e4 !important; }
    body.dark-mode .izin-jenis-badge--cuti { background-color: #78350f !important; color: #fde68a !important; }

    body.dark-mode .izin-status-badge--menunggu { background-color: #78350f !important; color: #fde68a !important; }
    body.dark-mode .izin-status-badge--disetujui { background-color: #064e3b !important; color: #a7f3d0 !important; }
    body.dark-mode .izin-status-badge--ditolak { background-color: #7c2d12 !important; color: #fed7aa !important; }

    body.dark-mode .izin-btn-submit,
    body.dark-mode .izin-btn-proses {
        background-color: #0f766e !important;
        color: #ffffff !important;
    }

    body.dark-mode .izin-btn-submit:hover,
    body.dark-mode .izin-btn-proses:hover {
        background-color: #115e59 !important;
    }

    body.dark-mode .izin-btn-cancel {
        background-color: #9a3412 !important;
        color: #ffffff !important;
    }

    body.dark-mode .izin-btn-cancel:hover {
        background-color: #7c2d12 !important;
    }

    body.dark-mode .modal .modal-content {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    body.dark-mode .modal .modal-header {
        background-color: #134e4a !important;
        border-bottom-color: #0f766e !important;
        color: #f0fdfa !important;
    }

    body.dark-mode .modal .modal-title {
        color: #f0fdfa !important;
    }

    body.dark-mode .modal .modal-body {
        background-color: #1e293b !important;
    }

    body.dark-mode .modal .modal-body .izin-modal-person {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .modal .modal-body .izin-modal-person strong {
        color: #5eead4 !important;
    }

    body.dark-mode .modal .modal-body label {
        color: #e2e8f0 !important;
    }

    body.dark-mode .modal .modal-body .form-control,
    body.dark-mode .modal .modal-body .izin-input {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .modal .modal-body .form-control:focus,
    body.dark-mode .modal .modal-body .izin-input:focus {
        border-color: #0d9488 !important;
        box-shadow: none !important;
    }

    body.dark-mode .modal .modal-footer {
        background-color: #1e293b !important;
        border-top-color: #334155 !important;
    }

    @media (max-width: 767.98px) {
        .izin-table-wrap {
            overflow-x: auto;
        }
    }

    @media (max-width: 575.98px) {
        .izin-page-title { font-size: 1.6rem; }
        .izin-btn-submit { width: 100%; }
    }
</style>
