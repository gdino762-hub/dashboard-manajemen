<style>
/* ============================================================
   Global Dark Mode Rules — seluruh halaman Admin & Karyawan
   Sistem dark mode proyek: body.dark-mode (lihat footer.blade.php)
   ============================================================ */
<style>
    /* Redesign Topbar Modern (Override SB Admin 2) */
    .modern-topbar {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        height: 64px;
        padding: 0 1.5rem;
        background-color: #ffffff !important;
        border-bottom: 1px solid #e2e8f0;
        box-shadow: none !important;
    }

    .modern-topbar .navbar-nav {
        margin-left: auto !important;
        display: flex;
        align-items: center;
    }

    /* Tombol Profil User Minimalis di Kanan Atas */
    .user-profile-pill {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
        padding: 4px 6px !important;
        height: auto !important;
        background-color: transparent;
        border: none;
        border-radius: 8px;
        transition: background-color 0.15s ease;
        text-decoration: none !important;
    }

    .user-profile-pill:hover,
    .user-profile-pill:focus,
    .nav-item.show .user-profile-pill {
        background-color: #f1f5f9;
        border-radius: 8px;
    }

    .user-avatar-wrapper {
        position: relative;
        width: 34px;
        height: 34px;
        flex-shrink: 0;
    }

    .user-avatar-img,
    .user-avatar-initials {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.8rem;
        letter-spacing: 0.03em;
        background-color: #0d9488;
        color: #ffffff;
    }

    .user-meta-name {
        font-size: 0.875rem;
        font-weight: 700;
        color: #0f172a;
    }

    .user-pill-chevron {
        font-size: 0.7rem;
        color: #64748b;
        margin-left: 2px;
        transition: transform 0.2s ease;
    }

    .nav-item.show .user-pill-chevron {
        transform: rotate(180deg);
    }

    /* Dropdown Menu Profil */
    .modern-user-dropdown {
        min-width: 210px;
        padding: 0.5rem;
        right: 0 !important;
        left: auto !important;
        margin-top: 0.5rem !important;
        border-radius: 10px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08) !important;
    }

    .dropdown-user-header {
        padding: 0.55rem 0.65rem;
        margin-bottom: 0.35rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .dropdown-user-header .name {
        font-size: 0.88rem;
        font-weight: 700;
        color: #0f172a;
    }

    .dropdown-user-header .role-pill {
        display: inline-block;
        margin-top: 4px;
        font-size: 0.72rem;
        font-weight: 600;
        color: #0d9488;
    }

    .modern-dropdown-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0.5rem 0.65rem;
        border-radius: 8px;
        font-size: 0.84rem;
        font-weight: 600;
        color: #334155;
        transition: background-color 0.15s ease;
    }

    .modern-dropdown-item:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }

    .modern-dropdown-icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(13, 148, 136, 0.12);
        color: #0d9488;
        font-size: 0.8rem;
    }

    .modern-dropdown-item.logout-item {
        color: #e11d48;
    }

    .modern-dropdown-item.logout-item:hover {
        background-color: #fff1f2;
        color: #be123c;
    }

    .modern-dropdown-item.logout-item .modern-dropdown-icon {
        background-color: rgba(255, 107, 74, 0.14);
        color: #ff6b4a;
    }

    /* Dukungan Dark Mode */
    body.dark-mode .modern-topbar {
        background-color: #1e293b !important;
        border-bottom-color: #334155 !important;
    }

    body.dark-mode .user-profile-pill {
        background-color: transparent;
    }

    body.dark-mode .user-profile-pill:hover,
    body.dark-mode .user-profile-pill:focus,
    body.dark-mode .nav-item.show .user-profile-pill {
        background-color: #334155;
    }

    body.dark-mode .user-meta-name {
        color: #f8fafc;
    }

    body.dark-mode .user-pill-chevron {
        color: #94a3b8;
    }

    body.dark-mode .modern-user-dropdown {
        background-color: #1e293b !important;
        border-color: #334155 !important;
    }

    body.dark-mode .dropdown-user-header {
        border-bottom-color: #334155;
    }

    body.dark-mode .dropdown-user-header .name {
        color: #f8fafc;
    }

    body.dark-mode .dropdown-user-header .role-pill {
        color: #2dd4bf;
    }

    body.dark-mode .modern-dropdown-item {
        color: #e2e8f0;
    }

    body.dark-mode .modern-dropdown-item:hover {
        background-color: #334155;
        color: #ffffff;
    }

    body.dark-mode .modern-dropdown-item.logout-item:hover {
        background-color: rgba(255, 107, 74, 0.15);
        color: #ff8a70;
    }

body.dark-mode {
    color-scheme: dark;
    background-color: #0f172a !important;
    color: #e2e8f0 !important;
}

/* ------------------------------------------------------------
   1. Kartu & Kontainer Putih -> #1e293b
   ------------------------------------------------------------ */
body.dark-mode .card,
body.dark-mode .card-header,
body.dark-mode .card-body,
body.dark-mode .card-footer,
body.dark-mode .bg-white,
body.dark-mode .bg-light,
body.dark-mode footer.sticky-footer,
body.dark-mode .dropdown-menu,
body.dark-mode .list-group-item {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}

/* Judul di dalam kartu/modal */
body.dark-mode .card-header h1,
body.dark-mode .card-header h2,
body.dark-mode .card-header h3,
body.dark-mode .card-header h4,
body.dark-mode .card-header h5,
body.dark-mode .card-header h6,
body.dark-mode .card-title,
body.dark-mode .modal-title {
    color: #f8fafc !important;
}

/* ------------------------------------------------------------
   2. Teks Gelap yang Tertinggal
   ------------------------------------------------------------ */
body.dark-mode .text-dark,
body.dark-mode .text-gray-900,
body.dark-mode .text-gray-800,
body.dark-mode .text-gray-700,
body.dark-mode .text-body,
body.dark-mode #page-real-content h1,
body.dark-mode #page-real-content h2,
body.dark-mode #page-real-content h3,
body.dark-mode #page-real-content h4,
body.dark-mode #page-real-content h5,
body.dark-mode #page-real-content h6,
body.dark-mode h1,
body.dark-mode h2,
body.dark-mode h3,
body.dark-mode h4,
body.dark-mode h5,
body.dark-mode h6 {
    color: #f8fafc !important;
}

body.dark-mode .text-muted,
body.dark-mode .text-secondary,
body.dark-mode .text-gray-600,
body.dark-mode .text-gray-500,
body.dark-mode .text-gray-400,
body.dark-mode small,
body.dark-mode .form-text {
    color: #94a3b8 !important;
}

/* ------------------------------------------------------------
   3. Tabel & DataTables
   ------------------------------------------------------------ */
body.dark-mode .table,
body.dark-mode .table.table-bordered,
body.dark-mode .table tbody tr,
body.dark-mode .table tbody td,
body.dark-mode .table tfoot td,
body.dark-mode .table td,
body.dark-mode table.table td,
body.dark-mode table.table th {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}

body.dark-mode .table thead th,
body.dark-mode .table thead td,
body.dark-mode .thead-light th,
body.dark-mode thead {
    background-color: #263348 !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}

body.dark-mode .table-hover tbody tr:hover,
body.dark-mode .table-striped tbody tr:nth-of-type(odd),
body.dark-mode .dataTables_wrapper .dataTables_scrollBody tbody tr:hover {
    background-color: #263349 !important;
}

body.dark-mode .dataTables_wrapper,
body.dark-mode .dataTables_wrapper .dataTables_length,
body.dark-mode .dataTables_wrapper .dataTables_filter,
body.dark-mode .dataTables_wrapper .dataTables_info,
body.dark-mode .dataTables_wrapper .dataTables_paginate,
body.dark-mode .dataTables_wrapper .dataTables_length label,
body.dark-mode .dataTables_wrapper .dataTables_filter label,
body.dark-mode .dataTables_wrapper .dataTables_info {
    background-color: transparent !important;
    color: #cbd5e1 !important;
}

body.dark-mode .dataTables_wrapper .dataTables_length select,
body.dark-mode .dataTables_wrapper .dataTables_filter input {
    background-color: #0f172a !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}

body.dark-mode .page-item .page-link {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
}

body.dark-mode .page-item.active .page-link,
body.dark-mode .page-link:hover,
body.dark-mode .page-link:focus {
    background-color: #0f766e !important;
    border-color: #334155 !important;
    color: #ffffff !important;
}

body.dark-mode .page-item.disabled .page-link,
body.dark-mode .dataTables_wrapper .dataTables_paginate .paginate_button.disabled .page-link {
    background-color: #162032 !important;
    border-color: #334155 !important;
    color: #64748b !important;
}

/* ------------------------------------------------------------
   4. Form, Input, Modal & Badge
   ------------------------------------------------------------ */
body.dark-mode .form-control,
body.dark-mode .custom-select,
body.dark-mode .custom-file-label,
body.dark-mode input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]):not([type="file"]),
body.dark-mode select,
body.dark-mode textarea,
body.dark-mode .izin-form-control,
body.dark-mode .sop-form-control,
body.dark-mode .sop-search-input {
    background-color: #0f172a !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}

body.dark-mode .form-control::placeholder,
body.dark-mode input::placeholder,
body.dark-mode textarea::placeholder,
body.dark-mode .sop-search-input::placeholder {
    color: #64748b !important;
}

body.dark-mode .form-control:focus,
body.dark-mode .custom-select:focus,
body.dark-mode input:focus,
body.dark-mode select:focus,
body.dark-mode textarea:focus,
body.dark-mode .izin-form-control:focus,
body.dark-mode .sop-form-control:focus {
    border-color: #0f766e !important;
    box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.25) !important;
    color: #f8fafc !important;
}

body.dark-mode .form-control:disabled,
body.dark-mode .form-control[readonly],
body.dark-mode input:disabled,
body.dark-mode input[readonly] {
    background-color: #162032 !important;
    color: #cbd5e1 !important;
}

body.dark-mode .input-group-text,
body.dark-mode .custom-file-label::after {
    background-color: #263348 !important;
    border-color: #334155 !important;
    color: #cbd5e1 !important;
}

body.dark-mode .modal-content {
    background-color: #1e293b !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}

/* Header/footer modal = header sekunder */
body.dark-mode .modal-header,
body.dark-mode .modal-footer {
    background-color: #0f172a !important;
    border-color: #334155 !important;
    color: #f8fafc !important;
}

body.dark-mode .modal-body,
body.dark-mode .modal-body p,
body.dark-mode .modal-body label {
    color: #e2e8f0 !important;
}

body.dark-mode .close,
body.dark-mode button.close,
body.dark-mode .close:hover {
    color: #f8fafc !important;
    text-shadow: none !important;
    opacity: 1 !important;
}

/* Badge pastel yang tetap terang: teks gelap kontras, jangan dipaksa putih */
body.dark-mode .badge-light,
body.dark-mode .bg-light.badge {
    color: #0f172a !important;
}

/* Tombol secondary / light tetap kontras */
body.dark-mode .btn-secondary,
body.dark-mode .btn-secondary:hover,
body.dark-mode .btn-secondary:focus,
body.dark-mode .btn-light,
body.dark-mode .btn-light:hover,
body.dark-mode .btn-light:focus {
    background-color: #334155 !important;
    border-color: #475569 !important;
    color: #f8fafc !important;
}

body.dark-mode .btn-outline-secondary {
    color: #cbd5e1 !important;
    border-color: #475569 !important;
}

body.dark-mode .btn-outline-secondary:hover,
body.dark-mode .btn-outline-secondary:focus {
    background-color: #334155 !important;
    color: #f8fafc !important;
}

/* Alert */
body.dark-mode .alert {
    background-color: #162032 !important;
    border-color: #334155 !important;
    color: #e2e8f0 !important;
}

/* Topbar & dropdown */
body.dark-mode .topbar,
body.dark-mode .navbar.bg-white {
    background-color: #1e293b !important;
    border-color: #334155 !important;
}

body.dark-mode .topbar .nav-link,
body.dark-mode .topbar .dropdown-toggle {
    color: #e2e8f0 !important;
}

body.dark-mode .dropdown-item {
    color: #e2e8f0 !important;
}

body.dark-mode .dropdown-item:hover,
body.dark-mode .dropdown-item:focus,
body.dark-mode .dropdown-item.active {
    background-color: #334155 !important;
    color: #f8fafc !important;
}

/* Footer sticky */
body.dark-mode footer.sticky-footer,
body.dark-mode footer.sticky-footer span {
    color: #94a3b8 !important;
}

/* ------------------------------------------------------------
   5. Kotak ikon & badge aksen di Mode Gelap
   Warna aksen tetap tegas: latar gelap transparan + ikon cerah
   ------------------------------------------------------------ */

/* --- Peacock Teal --- */
body.dark-mode :is(
    .app-page-header-icon,
    .kt-header-icon,
    .kt-empty-icon,
    .pg-header-icon,
    .izin-jenis-badge--izin,
    .user-badge-admin,
    .kw-chip-start,
    .kw-empty-icon,
    .izin-stat-icon--total,
    .izin-header-icon,
    .izin-count-badge,
    .izin-num,
    .izin-durasi-badge,
    .izin-bukti-link,
    .izin-date-icon,
    .izin-upload-icon,
    .izin-empty-icon,
    .presensi-header-icon,
    .presensi-count-badge,
    .presensi-num,
    .presensi-role-badge,
    .presensi-date-icon,
    .presensi-empty-icon,
    .tugas-header-icon,
    .kpi-icon.teal,
    .kw-stat-teal .kw-stat-icon,
    .user-avatar,
    .user-avatar.avatar-blue,
    .info-tile-icon.navy,
    .info-tile-icon.teal,
    .info-tile-icon.slate,
    .profile-avatar-ring,
    .profile-badge-admin,
    .profile-badge-employee,
    .lb-header-icon,
    .pg-icon--total,
    .pg-badge--umum,
    .sop-intro-icon,
    .pill-start,
    .kt-badge-neutral,
    .kt-info-icon--start,
    .kt-info-icon--penerima,
    .tugas-action.show
),
body.dark-mode .admin-dashboard .stat-accent-blue .stat-icon-box,
body.dark-mode .admin-dashboard .admin-chart-icon,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #0d9488"] .sop-kpi-icon {
    background-color: rgba(13, 148, 136, 0.2) !important;
    border: 1px solid rgba(45, 212, 191, 0.28) !important;
    color: #2dd4bf !important;
}

body.dark-mode :is(
    .app-page-header-icon,
    .kt-header-icon,
    .kt-empty-icon,
    .pg-header-icon,
    .izin-jenis-badge--izin,
    .user-badge-admin,
    .kw-chip-start,
    .kw-empty-icon,
    .izin-stat-icon--total,
    .izin-header-icon,
    .izin-count-badge,
    .izin-num,
    .izin-durasi-badge,
    .izin-bukti-link,
    .izin-date-icon,
    .izin-upload-icon,
    .izin-empty-icon,
    .presensi-header-icon,
    .presensi-count-badge,
    .presensi-num,
    .presensi-role-badge,
    .presensi-date-icon,
    .presensi-empty-icon,
    .tugas-header-icon,
    .kpi-icon.teal,
    .kw-stat-teal .kw-stat-icon,
    .user-avatar,
    .user-avatar.avatar-blue,
    .info-tile-icon.navy,
    .info-tile-icon.teal,
    .info-tile-icon.slate,
    .profile-avatar-ring,
    .profile-badge-admin,
    .profile-badge-employee,
    .lb-header-icon,
    .pg-icon--total,
    .pg-badge--umum,
    .sop-intro-icon,
    .pill-start,
    .kt-badge-neutral,
    .kt-info-icon--start,
    .kt-info-icon--penerima,
    .tugas-action.show
) i,
body.dark-mode :is(
    .app-page-header-icon,
    .kt-header-icon,
    .kt-empty-icon,
    .pg-header-icon,
    .izin-jenis-badge--izin,
    .user-badge-admin,
    .kw-chip-start,
    .kw-empty-icon,
    .izin-stat-icon--total,
    .izin-header-icon,
    .izin-count-badge,
    .izin-num,
    .izin-durasi-badge,
    .izin-bukti-link,
    .izin-date-icon,
    .izin-upload-icon,
    .izin-empty-icon,
    .presensi-header-icon,
    .presensi-count-badge,
    .presensi-num,
    .presensi-role-badge,
    .presensi-date-icon,
    .presensi-empty-icon,
    .tugas-header-icon,
    .kpi-icon.teal,
    .kw-stat-teal .kw-stat-icon,
    .user-avatar,
    .user-avatar.avatar-blue,
    .info-tile-icon.navy,
    .info-tile-icon.teal,
    .info-tile-icon.slate,
    .profile-avatar-ring,
    .profile-badge-admin,
    .profile-badge-employee,
    .lb-header-icon,
    .pg-icon--total,
    .pg-badge--umum,
    .sop-intro-icon,
    .pill-start,
    .kt-badge-neutral,
    .kt-info-icon--start,
    .kt-info-icon--penerima,
    .tugas-action.show
) svg,
body.dark-mode .admin-dashboard .stat-accent-blue .stat-icon-box i,
body.dark-mode .admin-dashboard .admin-chart-icon i,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #0d9488"] .sop-kpi-icon i {
    color: #2dd4bf !important;
    fill: currentColor;
}

/* --- Emerald / Hijau --- */
body.dark-mode :is(
    .izin-stat-icon--disetujui,
    .izin-status-badge--disetujui,
    .presensi-stat-icon--hadir,
    .presensi-badge--hadir,
    .kpi-icon.emerald,
    .user-badge-karyawan,
    .user-badge-done,
    .pg-badge--libur,
    .pg-badge--rapat,
    .sop-category-pill[style*="--sop-accent: #0f766e"],
    .sop-item-card[style*="--sop-accent: #0f766e"] .sop-category-pill,
    .user-avatar.avatar-emerald,
    .user-avatar.avatar-rose,
    .lb-badge-selesai,
    .pg-icon--rapat,
    .kw-status-selesai,
    .pill-done,
    .pill-finish
),
body.dark-mode .admin-dashboard .stat-accent-emerald .stat-icon-box,
body.dark-mode .admin-dashboard .stat-accent-cyan .stat-icon-box,
body.dark-mode .kw-stat-emerald .kw-stat-icon,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #0f766e"] .sop-kpi-icon,
body.dark-mode .sop-item-card[style*="--sop-accent: #0f766e"] .sop-item-icon,
body.dark-mode .kt-page .kt-badge-active,
body.dark-mode .kt-page .kt-info-icon--email {
    background-color: rgba(16, 185, 129, 0.2) !important;
    border: 1px solid rgba(52, 211, 153, 0.28) !important;
    color: #34d399 !important;
}

body.dark-mode :is(
    .izin-stat-icon--disetujui,
    .izin-status-badge--disetujui,
    .presensi-stat-icon--hadir,
    .presensi-badge--hadir,
    .kpi-icon.emerald,
    .user-badge-karyawan,
    .user-badge-done,
    .pg-badge--libur,
    .pg-badge--rapat,
    .sop-category-pill[style*="--sop-accent: #0f766e"],
    .sop-item-card[style*="--sop-accent: #0f766e"] .sop-category-pill,
    .user-avatar.avatar-emerald,
    .user-avatar.avatar-rose,
    .lb-badge-selesai,
    .pg-icon--rapat,
    .kw-status-selesai,
    .pill-done,
    .pill-finish
) i,
body.dark-mode .admin-dashboard .stat-accent-emerald .stat-icon-box i,
body.dark-mode .admin-dashboard .stat-accent-cyan .stat-icon-box i,
body.dark-mode .kw-stat-emerald .kw-stat-icon i,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #0f766e"] .sop-kpi-icon i,
body.dark-mode .sop-item-card[style*="--sop-accent: #0f766e"] .sop-item-icon i,
body.dark-mode .kt-page .kt-badge-active i,
body.dark-mode .kt-page .kt-info-icon--email {
    color: #34d399 !important;
    fill: currentColor;
}

/* --- Marigold / Kuning-Amber --- */
body.dark-mode :is(
    .izin-stat-icon--menunggu,
    .izin-status-badge--menunggu,
    .izin-jenis-badge--cuti,
    .presensi-stat-icon--terlambat,
    .presensi-badge--terlambat,
    .presensi-time-chip--pulang,
    .kpi-icon.amber,
    .kw-chip-deadline,
    .sop-category-pill[style*="--sop-accent: #10b981"],
    .sop-item-card[style*="--sop-accent: #10b981"] .sop-category-pill,
    .user-avatar.avatar-amber,
    .user-badge-standby,
    .info-tile-icon.amber,
    .kw-stat-amber .kw-stat-icon,
    .kw-status-proses,
    .lb-badge-lanjut,
    .pg-badge--tenggat,
    .pill-progress,
    .tugas-action.edit
),
body.dark-mode .admin-dashboard .stat-accent-amber .stat-icon-box,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #10b981"] .sop-kpi-icon,
body.dark-mode .sop-item-card[style*="--sop-accent: #10b981"] .sop-item-icon,
body.dark-mode .kt-page .kt-deadline-badge {
    background-color: rgba(245, 158, 11, 0.2) !important;
    border: 1px solid rgba(251, 191, 36, 0.28) !important;
    color: #fbbf24 !important;
}

body.dark-mode :is(
    .izin-stat-icon--menunggu,
    .izin-status-badge--menunggu,
    .izin-jenis-badge--cuti,
    .presensi-stat-icon--terlambat,
    .presensi-badge--terlambat,
    .presensi-time-chip--pulang,
    .kpi-icon.amber,
    .kw-chip-deadline,
    .sop-category-pill[style*="--sop-accent: #10b981"],
    .sop-item-card[style*="--sop-accent: #10b981"] .sop-category-pill,
    .user-avatar.avatar-amber,
    .user-badge-standby,
    .info-tile-icon.amber,
    .kw-stat-amber .kw-stat-icon,
    .kw-status-proses,
    .lb-badge-lanjut,
    .pg-badge--tenggat,
    .pill-progress,
    .tugas-action.edit
) i,
body.dark-mode .admin-dashboard .stat-accent-amber .stat-icon-box i,
body.dark-mode .kw-stat-amber .kw-stat-icon i,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #10b981"] .sop-kpi-icon i,
body.dark-mode .sop-item-card[style*="--sop-accent: #10b981"] .sop-item-icon i,
body.dark-mode .kt-page .kt-deadline-badge i {
    color: #fbbf24 !important;
    fill: currentColor;
}

/* --- Warm Coral / Oranye-Merah --- */
body.dark-mode :is(
    .izin-stat-icon--ditolak,
    .izin-status-badge--ditolak,
    .izin-jenis-badge--sakit,
    .presensi-stat-icon--izin,
    .presensi-badge--izin,
    .kpi-icon.rose,
    .sop-wajib-pill,
    .sop-category-pill[style*="--sop-accent: #f59e0b"],
    .sop-item-card[style*="--sop-accent: #f59e0b"] .sop-category-pill,
    .user-avatar.avatar-coral,
    .user-badge-pending,
    .kw-chip-overdue,
    .pg-icon--penting,
    .pg-badge--penting,
    .pill-late,
    .tugas-action.destroy
),
body.dark-mode .admin-dashboard .stat-accent-rose .stat-icon-box,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #f59e0b"] .sop-kpi-icon,
body.dark-mode .sop-item-card[style*="--sop-accent: #f59e0b"] .sop-item-icon,
body.dark-mode .kt-page .kt-info-icon--deadline {
    background-color: rgba(255, 107, 74, 0.2) !important;
    border: 1px solid rgba(255, 138, 101, 0.28) !important;
    color: #ff8a65 !important;
}

body.dark-mode :is(
    .izin-stat-icon--ditolak,
    .izin-status-badge--ditolak,
    .izin-jenis-badge--sakit,
    .presensi-stat-icon--izin,
    .presensi-badge--izin,
    .kpi-icon.rose,
    .sop-wajib-pill,
    .sop-category-pill[style*="--sop-accent: #f59e0b"],
    .sop-item-card[style*="--sop-accent: #f59e0b"] .sop-category-pill,
    .user-avatar.avatar-coral,
    .user-badge-pending,
    .kw-chip-overdue,
    .pg-icon--penting,
    .pg-badge--penting,
    .pill-late,
    .tugas-action.destroy
) i,
body.dark-mode .admin-dashboard .stat-accent-rose .stat-icon-box i,
body.dark-mode .sop-kpi-card[style*="--sop-accent: #f59e0b"] .sop-kpi-icon i,
body.dark-mode .sop-item-card[style*="--sop-accent: #f59e0b"] .sop-item-icon i,
body.dark-mode .kt-page .kt-info-icon--deadline {
    color: #ff8a65 !important;
    fill: currentColor;
}

/* Ikon sebaris bukan kotak: cukup warna aksen, tanpa latar/border */
body.dark-mode .izin-date-icon,
body.dark-mode .presensi-date-icon,
body.dark-mode .kt-page .kt-info-icon--start,
body.dark-mode .kt-page .kt-info-icon--penerima,
body.dark-mode .kt-page .kt-info-icon--deadline,
body.dark-mode .kt-page .kt-info-icon--email {
    background-color: transparent !important;
    border-color: transparent !important;
}

/* SOP: bagian atas kartu daftar ikut gelap, judul tetap terang */
body.dark-mode .sop-item-head {
    background-color: #1e293b !important;
    border-color: #334155 !important;
}

body.dark-mode .sop-item-title {
    color: #f8fafc !important;
}

/* Presensi: badge status di banner hijau perlu latar gelap tegas */
body.dark-mode .presensi-clock-banner .presensi-badge {
    background-color: #0f172a !important;
    border-color: #334155 !important;
}

body.dark-mode .presensi-clock-banner .presensi-badge--hadir {
    border-color: rgba(52, 211, 153, 0.45) !important;
    color: #34d399 !important;
}

body.dark-mode .presensi-clock-banner .presensi-badge--terlambat {
    border-color: rgba(251, 191, 36, 0.45) !important;
    color: #fbbf24 !important;
}

body.dark-mode .presensi-clock-banner .presensi-badge--izin {
    border-color: rgba(255, 138, 101, 0.45) !important;
    color: #ff8a65 !important;
}

/* ============================================================
   Sticky Name Column — hanya pada tampilan mobile/layar kecil.
   Kolom identitas utama (Nama User / Nama Karyawan) tetap
   diam di sisi kiri saat tabel digeser horizontal.
   ============================================================ */
@media (max-width: 767.98px) {
    /* Pembungkus tabel harus bisa digeser horizontal & tidak memotong sticky */
    .table-responsive,
    .dataTables_wrapper .dataTables_scrollBody,
    .dataTables_wrapper .dataTables_scrollHead {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    .table-responsive > .table,
    .dataTables_wrapper .dataTables_scrollBody > .table {
        margin-bottom: 0;
    }

    .table-responsive,
    .dataTables_wrapper,
    #page-real-content .card,
    .presensi-table {
        overflow: visible;
    }

    /* Kolom nama: tetap menempel di kiri */
    .sticky-col-name {
        position: sticky !important;
        left: 0;
        min-width: 135px;
        max-width: 165px;
        vertical-align: middle;
        white-space: normal;
        word-break: break-word;
    }

    /* Header sticky di atas konten kolom lain */
    thead th.sticky-col-name,
    .table thead th.sticky-col-name {
        z-index: 3;
        background-color: #0f766e !important;
        color: #ffffff !important;
        border-right: none !important;
        box-shadow: none;
        transition: box-shadow 0.2s ease;
    }

    /* Sel data sticky dengan latar solid agar kolom lain tidak menembus */
    tbody td.sticky-col-name,
    .table tbody td.sticky-col-name {
        z-index: 2;
        background-color: #ffffff !important;
        border-right: none !important;
        box-shadow: none;
        transition: box-shadow 0.2s ease;
    }

    /* Bayangan pemisah hanya muncul saat tabel digeser horizontal */
    .table-responsive.is-scrolled tbody td.sticky-col-name {
        box-shadow: 6px 0 12px -4px rgba(15, 23, 42, 0.12);
    }

    .table-responsive.is-scrolled thead th.sticky-col-name {
        box-shadow: 6px 0 12px -4px rgba(0, 0, 0, 0.16);
    }

    /* Samakan warna hover dengan tema masing-masing tabel */
    tbody tr:hover td.sticky-col-name {
        background-color: #f0fdfa !important;
    }

    .user-table tbody tr:hover td.sticky-col-name {
        background-color: #f0fdfa !important;
    }

    .tugas-table tbody tr:hover td.sticky-col-name {
        background-color: #f8fafc !important;
    }

    .izin-row--menunggu:hover td.sticky-col-name {
        background-color: #fffbeb !important;
    }

    .izin-row--disetujui:hover td.sticky-col-name {
        background-color: #ecfdf5 !important;
    }

    .izin-row--ditolak:hover td.sticky-col-name {
        background-color: #fff7ed !important;
    }

    .presensi-row--hadir:hover td.sticky-col-name {
        background-color: #f0fdf4 !important;
    }

    .presensi-row--terlambat:hover td.sticky-col-name {
        background-color: #fffbeb !important;
    }

    .presensi-row--izin:hover td.sticky-col-name {
        background-color: #fff7ed !important;
    }

    /* Dashboard performa: header tabel berlatar terang, jaga konsistensi */
    .admin-dashboard #tabelPerformaKaryawan thead th.sticky-col-name {
        background-color: #f1f5f9 !important;
        color: #0f172a !important;
    }

    /* Dark mode: tetap solid, bukan transparan */
    body.dark-mode thead th.sticky-col-name,
    body.dark-mode .table thead th.sticky-col-name,
    body.dark-mode .admin-dashboard #tabelPerformaKaryawan thead th.sticky-col-name {
        background-color: #134e4a !important;
        color: #f8fafc !important;
        border-right: none !important;
    }

    body.dark-mode tbody td.sticky-col-name,
    body.dark-mode .table tbody td.sticky-col-name {
        background-color: #1e293b !important;
        border-right: none !important;
    }

    body.dark-mode tbody tr:hover td.sticky-col-name {
        background-color: #263348 !important;
    }
}
</style>