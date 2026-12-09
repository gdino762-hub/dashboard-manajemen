@include('layouts/header')

<style>
    .skeleton-box{
        background-color: #e2e8f0;
        border-radius: 10px;
        animation: skeletonPulse 1.2s ease-in-out infinite;
    }

    body.dark-mode .skeleton-box{
        background-color: #334155;
    }

    @keyframes skeletonPulse{
        0%, 100%{
            opacity: 1;
        }
        50%{
            opacity: 0.45;
        }
    }

    /* Satu gutter halaman per view: tidak menambah padding ganda */
    #page-real-content > .container-fluid,
    #page-skeleton {
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    /* Header halaman seragam untuk Admin & Karyawan */
    #page-real-content .app-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-bottom: 1.5rem;
    }

    #page-real-content .app-page-heading {
        display: flex;
        align-items: center;
        min-width: 0;
    }

    #page-real-content .app-page-header-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 46px;
        height: 46px;
        margin-right: 14px;
        border-radius: 10px;
        background-color: #0d9488;
        color: #ffffff;
        font-size: 1.15rem;
    }

    #page-real-content .app-page-title {
        margin: 0;
        color: #0f172a;
        font-size: 1.5rem;
        font-weight: 800;
        line-height: 1.2;
    }

    #page-real-content .app-page-subtitle {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 0.85rem;
    }

    body.dark-mode .app-page-title { color: #f8fafc !important; }
    body.dark-mode .app-page-subtitle { color: #94a3b8 !important; }
    body.dark-mode .app-page-header-icon { background-color: #0f766e !important; color: #ccfbf1 !important; }

    /* Tabel data seragam */
    #page-real-content .table {
        width: 100%;
        table-layout: auto;
    }

    #page-real-content .table thead th {
        padding: 13px 16px;
        white-space: nowrap;
    }

    #page-real-content .table tbody td {
        padding: 13px 16px;
    }

    /* Wrapper tabel: scroll horizontal rapi di mobile */
    #page-real-content .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }

    @media (max-width: 767.98px) {
        #page-real-content > .container-fluid,
        #page-skeleton {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        #page-real-content .table-responsive {
            border-radius: 10px;
        }
    }

    /* Form & modal: label dan input tersusun vertikal */
    #page-real-content .form-label,
    #page-real-content .modal .modal-body .form-group > label {
        display: block;
        width: 100%;
        margin-bottom: 6px;
        font-weight: 700;
    }

    #page-real-content .modal .modal-body .form-control,
    #page-real-content .modal .modal-body .custom-select,
    #page-real-content .modal .modal-body select,
    #page-real-content .modal .modal-body textarea {
        display: block;
        width: 100%;
    }

    /* Samakan komponen Bootstrap dengan palet aplikasi */
    #page-real-content .text-primary { color: #0d9488 !important; }

    #page-real-content .bg-primary,
    #page-real-content .btn-primary,
    #page-real-content .btn-primary:hover,
    #page-real-content .btn-primary:focus,
    #page-real-content .badge-primary {
        background-color: #0d9488 !important;
        border-color: #0d9488 !important;
        color: #ffffff !important;
    }

    #page-real-content .bg-info,
    #page-real-content .badge-info {
        background-color: #0f766e !important;
        color: #ffffff !important;
    }

    #page-real-content .bg-danger,
    #page-real-content .btn-danger,
    #page-real-content .btn-danger:hover,
    #page-real-content .btn-danger:focus {
        background-color: #ff6b4a !important;
        border-color: #ff6b4a !important;
        color: #ffffff !important;
    }

    #page-real-content .bg-warning {
        background-color: #f59e0b !important;
        border-color: #f59e0b !important;
    }

    #page-real-content .btn-warning,
    #page-real-content .btn-warning:hover,
    #page-real-content .btn-warning:focus {
        background-color: #f59e0b !important;
        border-color: #f59e0b !important;
        color: #0f172a !important;
    }

    #page-real-content .btn-success,
    #page-real-content .btn-success:hover,
    #page-real-content .btn-success:focus {
        background-color: #10b981 !important;
        border-color: #10b981 !important;
        color: #ffffff !important;
    }

#content-wrapper {
    flex: 1 1 auto;
    min-width: 0;
    width: 100%;
}

@media (max-width: 767.98px) {
    #content-wrapper {
        width: 100% !important;
        min-width: 0 !important;
    }
}

@media (min-width: 768px) {
    #wrapper .sidebar,
    #accordionSidebar {
        position: sticky !important;
        top: 0;
        align-self: flex-start;
        height: 100vh;
        width: 14rem !important;
        min-width: 14rem !important;
        max-width: 14rem !important;
        flex: 0 0 14rem !important;
        overflow-y: auto;
        scrollbar-width: none;
        -ms-overflow-style: none;
    }

    #wrapper .sidebar::-webkit-scrollbar,
    #accordionSidebar::-webkit-scrollbar {
        display: none;
    }

    #wrapper .sidebar.toggled,
    #accordionSidebar.toggled {
        width: 6.5rem !important;
        min-width: 6.5rem !important;
        max-width: 6.5rem !important;
        flex: 0 0 6.5rem !important;
    }
}
</style>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        @include('layouts/sidebar')
        <div id="sidebarBackdrop" class="sidebar-backdrop" aria-hidden="true"></div>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                @php
                    $currentUser = auth()->user();
                    $namaUser = $currentUser->nama ?? 'User';
                    $kataNama = preg_split('/\s+/', trim($namaUser));
                    $inisial = count($kataNama) >= 2 ? strtoupper(substr($kataNama[0], 0, 1) . substr($kataNama[1], 0, 1)) : strtoupper(substr($namaUser, 0, 2));

                    $fotoUrl = null;
                    if (!empty($currentUser->foto)) {
                        $fotoUrl = preg_match('/^https?:\/\//', $currentUser->foto)
                            ? $currentUser->foto
                            : asset('storage/' . ltrim($currentUser->foto, '/'));
                    }
                @endphp

                <nav class="navbar navbar-expand navbar-light modern-topbar mb-4 static-top">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2" style="color: #0d9488;">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle user-profile-pill" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <div class="user-avatar-wrapper">
                                    @if ($fotoUrl)
                                        <img src="{{ $fotoUrl }}" alt="{{ $namaUser }}" class="user-avatar-img"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                        <div class="user-avatar-initials" style="display: none;">{{ $inisial }}</div>
                                    @else
                                        <div class="user-avatar-initials">{{ $inisial }}</div>
                                    @endif
                                </div>

                                <span class="user-meta-name d-none d-lg-inline">{{ $namaUser }}</span>

                                <i class="fas fa-chevron-down user-pill-chevron d-none d-lg-inline"></i>
                            </a>

                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right modern-user-dropdown animated--grow-in"
                                aria-labelledby="userDropdown">
                                <div class="dropdown-user-header">
                                    <div class="name">{{ $namaUser }}</div>
                                    <span class="role-pill">{{ $currentUser->jabatan }}</span>
                                </div>

                                <div class="dropdown-item modern-dropdown-item d-flex align-items-center justify-content-between">
                                    <span class="d-flex align-items-center">
                                        <i class="fas fa-sun fa-sm fa-fw mr-2 text-warning" id="themeIcon"></i>
                                        <span id="themeLabel">Mode Cerah</span>
                                    </span>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" id="btnLight" class="btn btn-warning text-white px-2 py-0" title="Mode Cerah">
                                            <i class="fas fa-sun fa-xs"></i>
                                        </button>
                                        <button type="button" id="btnDark" class="btn btn-outline-secondary px-2 py-0" title="Mode Gelap">
                                            <i class="fas fa-moon fa-xs"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="dropdown-divider my-2"></div>

                                <a class="dropdown-item modern-dropdown-item logout-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <span class="modern-dropdown-icon">
                                        <i class="fas fa-sign-out-alt"></i>
                                    </span>
                                    <span>Logout</span>
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                {{-- Kerangka Skeleton --}}
                <div class="container-fluid" id="page-skeleton">
                    <div class="skeleton-box mb-4" style="height: 44px; width: 260px;"></div>
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <div class="skeleton-box" style="height: 105px;"></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="skeleton-box" style="height: 105px;"></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="skeleton-box" style="height: 105px;"></div>
                        </div>
                    </div>
                    <div class="skeleton-box" style="height: 300px; width: 100%;"></div>
                </div>

                <!-- Begin Page Content -->
                <div id="page-real-content" class="page-real-content" style="display: none">

                    @yield('content')

                </div>
                <!-- /.page-real-content -->

            </div>
            <!-- End of Main Content -->

            @include('layouts/footer')

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
