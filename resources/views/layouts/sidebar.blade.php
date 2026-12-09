<!-- Sidebar -->
        <style>
            #accordionSidebar.custom-vibrant-sidebar {
                background: #0b1f3a !important;
                box-shadow: 4px 0 24px rgba(9, 21, 38, 0.22);
            }

            #accordionSidebar.custom-vibrant-sidebar hr.sidebar-divider {
                border-top: 1px solid rgba(125, 211, 252, 0.16);
                margin: 0.65rem 1.1rem;
            }

            #accordionSidebar.custom-vibrant-sidebar .sidebar-brand {
                background: rgba(9, 21, 38, 0.28);
                border-bottom: 1px solid rgba(125, 211, 252, 0.12);
                padding: 1rem 1rem;
                min-height: 4.5rem;
                height: auto;
            }

            #accordionSidebar.custom-vibrant-sidebar .sidebar-brand .sidebar-brand-icon {
                width: 38px;
                height: 38px;
                border-radius: 11px;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                background: #7dd3fc;
                box-shadow: 0 4px 14px rgba(16, 185, 129, 0.42);
            }

            #accordionSidebar.custom-vibrant-sidebar .sidebar-brand .sidebar-brand-icon i {
                font-size: 1.1rem;
                color: #ffffff;
            }

            #accordionSidebar.custom-vibrant-sidebar .sidebar-brand .sidebar-brand-text {
                color: #f8fafc;
                font-weight: 800;
                letter-spacing: 0.04em;
                line-height: 1.25;
                text-align: left;
            }

            #accordionSidebar.custom-vibrant-sidebar .sidebar-heading {
                color: #7dd3fc;
                font-size: 0.68rem;
                font-weight: 800;
                letter-spacing: 0.09em;
                padding: 0.45rem 1.25rem 0.35rem;
                text-transform: uppercase;
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item .nav-link {
                display: flex;
                align-items: center;
                width: auto;
                border-radius: 11px;
                margin: 3px 12px;
                padding: 11px 14px;
                color: rgba(241, 245, 249, 0.84);
                transition: all 0.22s ease;
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item .nav-link i {
                width: 1.25rem;
                text-align: center;
                margin-right: 0.65rem;
                font-size: 0.92rem;
                color: #38bdf8;
                transition: color 0.22s ease;
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item:not(.active) .nav-link:hover,
            #accordionSidebar.custom-vibrant-sidebar .nav-item:not(.active) .nav-link:focus {
                background: rgba(6, 182, 212, 0.16);
                color: #ffffff;
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item:not(.active) .nav-link:hover {
                transform: translateX(4px);
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item:not(.active) .nav-link:hover i,
            #accordionSidebar.custom-vibrant-sidebar .nav-item:not(.active) .nav-link:focus i {
                color: #22d3ee;
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item.active .nav-link {
                background: #06b6d4;
                color: #ffffff;
                font-weight: 700;
                box-shadow: 0 6px 18px rgba(6, 182, 212, 0.38);
            }

            #accordionSidebar.custom-vibrant-sidebar .nav-item.active .nav-link i {
                color: #ffffff;
            }

            #accordionSidebar.custom-vibrant-sidebar #sidebarToggle {
                background-color: rgba(56, 189, 248, 0.18);
                margin-top: 0.5rem;
                transition: background-color 0.22s ease, box-shadow 0.22s ease;
            }

            #accordionSidebar.custom-vibrant-sidebar #sidebarToggle::after {
                color: #e0f2fe;
            }

            #accordionSidebar.custom-vibrant-sidebar #sidebarToggle:hover {
                background-color: #06b6d4;
                box-shadow: 0 4px 12px rgba(6, 182, 212, 0.42);
            }

            #accordionSidebar.custom-vibrant-sidebar #sidebarToggle:hover::after {
                color: #ffffff;
            }

            /* Tombol close + backdrop untuk drawer mobile */
            #sidebarCloseMobile {
                display: none;
            }

            #sidebarBackdrop {
                display: none;
            }

            @media (max-width: 767.98px) {
                #accordionSidebar.custom-vibrant-sidebar,
                #accordionSidebar.custom-vibrant-sidebar.toggled {
                    position: fixed !important;
                    top: 0;
                    left: 0;
                    bottom: 0;
                    width: 255px !important;
                    min-width: 255px !important;
                    max-width: 255px !important;
                    height: 100dvh;
                    z-index: 1050;
                    transform: translateX(-100%);
                    transition: transform 0.28s cubic-bezier(0.4, 0, 0.2, 1);
                    overflow-y: auto !important;
                    overflow-x: hidden;
                    box-shadow: none;
                    visibility: visible;
                }

                #accordionSidebar.custom-vibrant-sidebar.mobile-open,
                #accordionSidebar.custom-vibrant-sidebar.mobile-open.toggled {
                    transform: translateX(0);
                    box-shadow: 8px 0 24px rgba(15, 23, 42, 0.28);
                }

                #accordionSidebar.custom-vibrant-sidebar .sidebar-brand {
                    position: relative;
                    justify-content: flex-start !important;
                    padding: 1rem 3rem 1rem 1rem;
                    min-height: 4.25rem;
                }

                #accordionSidebar.custom-vibrant-sidebar .sidebar-brand .sidebar-brand-text {
                    display: block !important;
                    font-size: 0.85rem;
                    white-space: normal;
                }

                #sidebarCloseMobile {
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    position: absolute;
                    top: 12px;
                    right: 12px;
                    width: 34px;
                    height: 34px;
                    border: 0;
                    border-radius: 10px;
                    background: rgba(255, 255, 255, 0.08);
                    color: #e2e8f0;
                    font-size: 1.35rem;
                    line-height: 1;
                    cursor: pointer;
                    transition: background-color 0.2s ease, color 0.2s ease;
                }

                #sidebarCloseMobile:hover,
                #sidebarCloseMobile:focus {
                    background: rgba(6, 182, 212, 0.22);
                    color: #ffffff;
                    outline: none;
                }

                #accordionSidebar.custom-vibrant-sidebar .sidebar-heading {
                    text-align: left;
                    padding: 0 20px;
                }

                #accordionSidebar.custom-vibrant-sidebar .nav-item .nav-link {
                    display: flex;
                    flex-direction: row;
                    align-items: center;
                    justify-content: flex-start;
                    gap: 12px;
                    width: auto;
                    margin: 4px 12px;
                    padding: 11px 16px;
                    border-radius: 12px;
                    text-align: left;
                }

                #accordionSidebar.custom-vibrant-sidebar .nav-item .nav-link i {
                    display: inline-block;
                    width: 1.25rem;
                    margin: 0;
                    font-size: 0.92rem;
                    flex-shrink: 0;
                }

                #accordionSidebar.custom-vibrant-sidebar .nav-item .nav-link span {
                    display: inline-block;
                    font-size: 0.84rem;
                    line-height: 1.35;
                    white-space: normal;
                }

                #accordionSidebar.custom-vibrant-sidebar .nav-item:not(.active) .nav-link:hover {
                    transform: none;
                }

                #sidebarBackdrop {
                    display: block;
                    position: fixed;
                    inset: 0;
                    background: rgba(15, 23, 42, 0.45);
                    backdrop-filter: blur(2px);
                    -webkit-backdrop-filter: blur(2px);
                    z-index: 1040;
                    opacity: 0;
                    visibility: hidden;
                    pointer-events: none;
                    transition: opacity 0.28s ease, visibility 0.28s ease;
                }

                #sidebarBackdrop.show {
                    opacity: 1;
                    visibility: visible;
                    pointer-events: auto;
                }

                /* Pastikan content full width saat sidebar jadi drawer */
                #content-wrapper {
                    width: 100% !important;
                    min-width: 0;
                }
            }

            @media (min-width: 768px) {
                #accordionSidebar.custom-vibrant-sidebar.toggled .sidebar-brand {
                    padding: 0.9rem 0.5rem;
                }

                #accordionSidebar.custom-vibrant-sidebar.toggled .sidebar-heading {
                    text-align: center;
                    padding: 0.4rem 0.5rem 0.35rem;
                }

                #accordionSidebar.custom-vibrant-sidebar.toggled .nav-item .nav-link {
                    display: block;
                    width: auto;
                    margin: 4px 8px;
                    padding: 12px 8px;
                    text-align: center;
                }

                #accordionSidebar.custom-vibrant-sidebar.toggled .nav-item .nav-link i {
                    display: block;
                    width: auto;
                    margin: 0 auto 4px;
                    font-size: 1.05rem;
                }

                #accordionSidebar.custom-vibrant-sidebar.toggled .nav-item .nav-link span {
                    display: block;
                    font-size: 0.65rem;
                    line-height: 1.2;
                }

                #accordionSidebar.custom-vibrant-sidebar.toggled .nav-item:not(.active) .nav-link:hover {
                    transform: none;
                }
            }
        </style>
        <ul class="navbar-nav sidebar sidebar-dark accordion custom-vibrant-sidebar" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <div class="sidebar-brand d-flex align-items-center justify-content-center">
                <a class="d-flex align-items-center justify-content-center text-decoration-none" href="{{ route('welcome') }}" style="color: inherit; min-width: 0;">
                    <div class="sidebar-brand-icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <div class="sidebar-brand-text mx-3">Employee Operations</div>
                </a>
                <button type="button" id="sidebarCloseMobile" class="sidebar-close-mobile" aria-label="Tutup menu">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item {{ $menuDashboard ?? '' }}">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            @if (auth()->user()->jabatan=='Admin')
                <!-- Heading -->
            <div class="sidebar-heading">
                MENU ADMIN
            </div>

            <!-- Nav Item - Charts -->
            <li class="nav-item {{ $menuAdminUser ?? '' }}">
                <a class="nav-link" href="{{ route('user') }}">
                    <i class="fas fa-user"></i>
                    <span>Data User</span></a>
            </li>

            <!-- Nav Item - Tables -->
            <li class="nav-item {{ $menuAdminTugas ?? '' }}">
                <a class="nav-link" href="{{ route('tugas') }}">
                    <i class="fas fa-tasks"></i>
                    <span>Data Tugas</span></a>
            </li>
            <!-- Divider -->
            <hr class="sidebar-divider">
            @else
                <!-- Heading -->
            <div class="sidebar-heading">
                Menu Karyawan
            </div>

            <!-- Nav Item - Tugas -->
            <li class="nav-item {{ $menuKaryawanTugas ?? '' }}">
                <a class="nav-link" href="{{ route('tugas') }}">
                    <i class="fas fa-tasks"></i>
                    <span>Daftar Tugas</span></a>
            </li>
            @endif

            <li class="nav-item {{ request()->routeIs('presensi.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('presensi.index') }}">
                    <i class="fas fa-user-check"></i>
                    <span>Presensi Harian</span></a>
            </li>

            <li class="nav-item {{ request()->routeIs('izin.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('izin.index') }}">
                    <i class="fas fa-calendar-minus"></i>
                    <span>Pengajuan Izin</span></a>
            </li>

            @php
                $jumlahPenting = \App\Models\Pengumuman::where('is_penting', true)->count();
            @endphp

            <li class="nav-item {{ request()->routeIs('pengumuman.*') ? 'active' : '' }}">
                <a href="{{ route('pengumuman.index') }}" class="nav-link">
                    <i class="fas fa-bullhorn"></i>
                    <span>Pengumuman</span>
                    @if ($jumlahPenting > 0)
                        <span class="badge badge-pill ml-1" style="background-color: #ff6b4a; color: #ffffff; font-size: 0.68rem;">
                            {{ $jumlahPenting }}
                        </span>
                    @endif
                </a>
            </li>

            @php
                $belumLogbook = Auth::user()->jabatan !== 'Admin' && !\App\Models\Logbook::where('user_id', Auth::id())->whereDate('tanggal', now()->toDateString())->exists();
            @endphp

            <li class="nav-item {{ request()->routeIs('logbook.*') ? 'active' : ''}}">
                <a href="{{ route('logbook.index') }}" class="nav-link">
                    <i class="fas fa-book"></i>
                    <span>Logbook Harian</span>
                    @if ($belumLogbook)
                        <span class="badge bagde-pill ml-1" style="background-color: #ff6b4a; color: #ffffff; font-size: 0.65rem;">!</span>
                    @endif
                </a>
            </li>
            


            <li class="nav-item {{ request()->routeIs('sop.*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('sop.index') }}">
                    <i class="fas fa-book-open"></i>
                    <span>Panduan & SOP</span></a>
            </li>

            <li class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <a href="{{ route('profile.index') }}" class="nav-link">
                    <i class="fas fa-fw fa-user"></i>
                    <span>Profile</span>
                </a>
            </li>

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->