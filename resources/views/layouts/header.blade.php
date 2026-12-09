<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>{{ $title }}</title>

    <!-- Custom fonts for this template-->
<link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
<link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('sbadmin2/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">

    @stack('styles')

<style>
    body.dark-mode {
        color-scheme: dark;
        background-color: #0f172a !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode #wrapper,
    body.dark-mode #content-wrapper,
    body.dark-mode #content,
    body.dark-mode .sticky-footer {
        background-color: #0f172a !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .card,
    body.dark-mode .topbar,
    body.dark-mode .dropdown-menu,
    body.dark-mode .modal-content,
    body.dark-mode .modal-body,
    body.dark-mode .list-group-item {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    body.dark-mode .card-header,
    body.dark-mode .card-footer,
    body.dark-mode .modal-header,
    body.dark-mode .modal-footer {
        background-color: #162032 !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .table,
    body.dark-mode .table td {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .table thead th,
    body.dark-mode .table th,
    body.dark-mode .thead-light th,
    body.dark-mode thead {
        background-color: #263348 !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .table-hover tbody tr:hover,
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) {
        background-color: #263348 !important;
    }

    body.dark-mode .dataTables_wrapper,
    body.dark-mode .dataTables_wrapper .dataTables_length,
    body.dark-mode .dataTables_wrapper .dataTables_filter,
    body.dark-mode .dataTables_wrapper .dataTables_info,
    body.dark-mode .dataTables_wrapper .dataTables_paginate,
    body.dark-mode .page-link {
        color: #cbd5e1 !important;
    }

    body.dark-mode .dataTables_wrapper .dataTables_length select,
    body.dark-mode .dataTables_wrapper .dataTables_filter input,
    body.dark-mode .page-link {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    body.dark-mode .page-link:hover,
    body.dark-mode .page-link:focus,
    body.dark-mode .page-item.active .page-link {
        background-color: #263348 !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .dataTables_wrapper .dataTables_paginate .paginate_button.disabled .page-link {
        background-color: #162032 !important;
        color: #64748b !important;
    }

    body.dark-mode h1,
    body.dark-mode h2,
    body.dark-mode h3,
    body.dark-mode h4,
    body.dark-mode h5,
    body.dark-mode h6,
    body.dark-mode .text-gray-900,
    body.dark-mode .text-gray-800,
    body.dark-mode .text-gray-700,
    body.dark-mode .text-dark,
    body.dark-mode .dropdown-item {
        color: #f8fafc !important;
    }

    body.dark-mode .text-gray-600,
    body.dark-mode .text-gray-500,
    body.dark-mode .text-gray-400,
    body.dark-mode .text-secondary,
    body.dark-mode .text-muted,
    body.dark-mode small {
        color: #94a3b8 !important;
    }

    body.dark-mode p,
    body.dark-mode td,
    body.dark-mode th,
    body.dark-mode label {
        color: #cbd5e1 !important;
    }

    body.dark-mode .bg-white,
    body.dark-mode .bg-light,
    body.dark-mode .bg-gray-100,
    body.dark-mode .bg-gray-200,
    body.dark-mode .btn-light {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    body.dark-mode .form-control,
    body.dark-mode .custom-select,
    body.dark-mode .custom-file-label,
    body.dark-mode .izin-form-control,
    body.dark-mode .sop-form-control {
        background-color: #0f172a !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .form-control::placeholder,
    body.dark-mode .sop-search-input::placeholder {
        color: #64748b !important;
    }

    body.dark-mode .form-control:focus,
    body.dark-mode .custom-select:focus,
    body.dark-mode .izin-form-control:focus,
    body.dark-mode .sop-form-control:focus {
        border-color: #0f766e !important;
        box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.25) !important;
    }

    body.dark-mode .form-control:disabled,
    body.dark-mode .form-control[readonly] {
        background-color: #162032 !important;
        color: #cbd5e1 !important;
    }

    body.dark-mode .form-control-file,
    body.dark-mode .input-group-text,
    body.dark-mode .custom-file-label::after {
        background-color: #263348 !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    body.dark-mode .custom-control-label::before {
        background-color: #0f172a !important;
        border-color: #334155 !important;
    }

    body.dark-mode .dropdown-item-hover,
    body.dark-mode .dropdown-item:hover,
    body.dark-mode .dropdown-item:focus,
    body.dark-mode .dropdown-item.active {
        background-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .dropdown-divider,
    body.dark-mode .sop-item-divider,
    body.dark-mode .profile-divider,
    body.dark-mode .kw-tasks-header,
    body.dark-mode .standby-row,
    body.dark-mode .kt-top-meta,
    body.dark-mode .kt-info-item,
    body.dark-mode .user-table tbody td,
    body.dark-mode .tugas-table tbody td {
        border-color: #334155 !important;
    }

    body.dark-mode .close,
    body.dark-mode .topbar .nav-link {
        color: #cbd5e1 !important;
    }

    body.dark-mode .close {
        text-shadow: none !important;
    }

    body.dark-mode .btn-outline-secondary,
    body.dark-mode .btn-outline-secondary:focus {
        color: #cbd5e1 !important;
        border-color: #334155 !important;
    }

    body.dark-mode .btn-outline-secondary:hover {
        background-color: #334155 !important;
        color: #f8fafc !important;
    }

    body.dark-mode .alert {
        background-color: #162032 !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .sidebar-brand-icon {
        background-color: #0f766e !important;
    }

    body.dark-mode .sidebar-brand-icon i,
    body.dark-mode .sidebar .nav-item.active .nav-link,
    body.dark-mode .sidebar .nav-item.active .nav-link i {
        color: #f8fafc !important;
    }

    body.dark-mode .sidebar .nav-item.active .nav-link {
        background-color: #0d9488 !important;
    }

    body.dark-mode .admin-banner,
    body.dark-mode .admin-stat-card,
    body.dark-mode .admin-summary-card,
    body.dark-mode .admin-chart-card,
    body.dark-mode .kw-tasks-panel,
    body.dark-mode .kw-task-card,
    body.dark-mode .user-metric,
    body.dark-mode .tugas-header-card,
    body.dark-mode .kpi-card,
    body.dark-mode .tugas-card,
    body.dark-mode .deadline-item,
    body.dark-mode .izin-card,
    body.dark-mode .izin-header-card,
    body.dark-mode .izin-kpi-card,
    body.dark-mode .izin-history-item,
    body.dark-mode .izin-document,
    body.dark-mode .sop-card,
    body.dark-mode .sop-item-card,
    body.dark-mode .sop-item-body,
    body.dark-mode .sop-item-footer,
    body.dark-mode .sop-document,
    body.dark-mode .kt-card,
    body.dark-mode .kt-empty,
    body.dark-mode .profile-shell {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    /* Icon boxes dikecualikan dari abu-abu global; warna aksen diatur di layouts.styles */
    body.dark-mode .admin-progress,
    body.dark-mode .user-progress,
    body.dark-mode .kw-filter-group,
    body.dark-mode .kw-empty-state,
    body.dark-mode .kw-stat-teal,
    body.dark-mode .kw-stat-amber,
    body.dark-mode .kw-stat-emerald,
    body.dark-mode .kw-chip-deadline,
    body.dark-mode .deadline-empty,
    body.dark-mode .sop-intro-banner,
    body.dark-mode .sop-alert,
    body.dark-mode .sop-empty,
    body.dark-mode .sop-kpi-card,
    body.dark-mode .sop-filter-btn,
    body.dark-mode .sop-modal-header,
    body.dark-mode .sop-modal-meta,
    body.dark-mode .kt-task-box,
    body.dark-mode .kt-info-item,
    body.dark-mode .info-tile {
        background-color: #162032 !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }

    body.dark-mode .info-tile:hover,
    body.dark-mode .kw-task-card:hover,
    body.dark-mode .sop-filter-btn:hover,
    body.dark-mode .standby-row:hover,
    body.dark-mode .user-table tbody tr:hover,
    body.dark-mode .tugas-table tbody tr:hover {
        background-color: #263348 !important;
        border-color: #334155 !important;
    }

    body.dark-mode .user-badge-admin,
    body.dark-mode .user-badge-karyawan,
    body.dark-mode .user-badge-done,
    body.dark-mode .user-badge-pending,
    body.dark-mode .user-badge-standby,
    body.dark-mode .pill-done,
    body.dark-mode .pill-progress,
    body.dark-mode .pill-start,
    body.dark-mode .pill-finish,
    body.dark-mode .pill-late,
    body.dark-mode .pill-planned,
    body.dark-mode .kt-badge-active,
    body.dark-mode .kt-badge-neutral,
    body.dark-mode .kt-badge-warn,
    body.dark-mode .kt-badge-danger,
    body.dark-mode .sop-category-pill,
    body.dark-mode .profile-badge-admin,
    body.dark-mode .profile-badge-employee,
    body.dark-mode .kw-status-proses,
    body.dark-mode .kw-status-selesai,
    body.dark-mode .kw-chip-start,
    body.dark-mode .kw-chip-deadline,
    body.dark-mode .kw-chip-overdue {
        background-color: #263348 !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }

    body.dark-mode .admin-banner-title,
    body.dark-mode .stat-value,
    body.dark-mode .kw-stat-label,
    body.dark-mode .kw-stat-value,
    body.dark-mode .kw-tasks-title,
    body.dark-mode .kw-empty-title,
    body.dark-mode .kw-task-title,
    body.dark-mode .user-name,
    body.dark-mode .user-metric strong,
    body.dark-mode .standby-copy strong,
    body.dark-mode .tugas-header-title,
    body.dark-mode .kpi-value,
    body.dark-mode .tugas-name,
    body.dark-mode .tugas-text,
    body.dark-mode .deadline-name,
    body.dark-mode .izin-page,
    body.dark-mode .sop-intro-title,
    body.dark-mode .sop-item-title,
    body.dark-mode .kt-title,
    body.dark-mode .kt-info-value,
    body.dark-mode .kt-empty-title,
    body.dark-mode .kt-back-btn,
    body.dark-mode .profile-name,
    body.dark-mode .info-value,
    body.dark-mode .profile-input {
        color: #f8fafc !important;
    }

    body.dark-mode .admin-banner-text,
    body.dark-mode .stat-label,
    body.dark-mode .kw-tasks-subtitle,
    body.dark-mode .kw-filter-btn,
    body.dark-mode .kw-filter-empty,
    body.dark-mode .kw-empty-text,
    body.dark-mode .user-email,
    body.dark-mode .user-metric span,
    body.dark-mode .standby-copy small,
    body.dark-mode .tugas-header-subtitle,
    body.dark-mode .kpi-label,
    body.dark-mode .deadline-task,
    body.dark-mode .izin-card p,
    body.dark-mode .sop-intro-copy,
    body.dark-mode .sop-kpi-label,
    body.dark-mode .sop-item-summary,
    body.dark-mode .sop-date,
    body.dark-mode .sop-form-label,
    body.dark-mode .sop-search-input,
    body.dark-mode .sop-search-icon,
    body.dark-mode .kt-subtitle,
    body.dark-mode .kt-section-label,
    body.dark-mode .kt-info-label,
    body.dark-mode .kt-empty-desc,
    body.dark-mode .profile-mail,
    body.dark-mode .info-label,
    body.dark-mode .info-note,
    body.dark-mode .profile-label,
    body.dark-mode .profile-input:disabled,
    body.dark-mode .password-toggle,
    body.dark-mode .form-text {
        color: #94a3b8 !important;
    }

    body.dark-mode .password-toggle {
        background-color: #162032 !important;
        border-color: #334155 !important;
        color: #99f6e4 !important;
    }

    /* SOP: angka KPI & tombol baca memakai var inline, perlu ditimpa di mode gelap */
    body.dark-mode .sop-kpi-value,
    body.dark-mode .sop-read-btn {
        color: #f8fafc !important;
    }

    body.dark-mode .sop-read-btn {
        background-color: #0f172a !important;
        border-color: #334155 !important;
    }
</style>

@include('layouts.styles')

</head>
