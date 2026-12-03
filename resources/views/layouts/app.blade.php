<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title>@yield('title')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-sucofindo.png') }}?v=1">
   
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: {{ auth()->check() ? '220px' : '0' }};
            --topbar-h: 74px;
            --sdm-50: #eef0f1;
            --sdm-500: var(--sl-primary);
            --sdm-600: var(--sl-primary);
            --sdm-700: var(--sl-primary-dark);
        }

        @php
            $useSidebar = auth()->check();
        @endphp

        #sidebar {
            min-width: 240px; max-width: 240px;
            height: 100vh; position: fixed; top: 0; left: 0;
            background-color: #ffffff; color: #334155; z-index: 1040;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(0,0,0,0.03);
            border-right: none;
        }

        #content {
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-left: {{ $useSidebar ? '240px' : '' }};
            padding: 16px 18px;
            padding-top: 94px;
            min-height: 100vh;
        }

        .top-navbar {
            background: var(--sdm-600);
            padding: 9px 26px;
            border-bottom: 1px solid var(--sdm-700);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-left: {{ $useSidebar ? '220px' : '0' }};
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1020;
            min-height: 60px;
            color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        body.sidebar-toggled #sidebar { transform: translateX(-100%); }
        body.sidebar-toggled #content { margin-left: 0; }
        body.sidebar-toggled .top-navbar { margin-left: 0; }

        @media (max-width: 991.98px) {
            #sidebar { transform: translateX(-100%); }
            #content { margin-left: 0; }
            .top-navbar { margin-left: 0; }
            body.sidebar-toggled #sidebar { transform: translateX(0); box-shadow: 0 0 15px rgba(0,0,0,0.1); }
            body.sidebar-toggled #content { margin-left: 0; }
            body.sidebar-toggled .top-navbar { margin-left: 0; }
            body.sidebar-toggled #sidebar-overlay { display: block; }
        }

        #sidebar-overlay { display: none; position: fixed; width: 100vw; height: 100vh; background: rgba(15,23,42,0.4); z-index: 1030; top: 0; left: 0; cursor: pointer; transition: opacity .2s ease; backdrop-filter: blur(2px); }

        #sidebar .sidebar-header {
            padding: 16px 16px;
            border-bottom: 1px solid #f1f5f9;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }
        #sidebar .sidebar-header:hover { background-color: #f8fafc; }

        #sidebar ul.components { padding: 16px 0; }

        #sidebar ul li a {
            padding: 10px 14px 10px 16px;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex; align-items: center; gap: 12px;
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            margin-right: 12px;
            border-radius: 0 8px 8px 0;
            margin-bottom: 2px;
        }

        #sidebar ul li a:hover {
            color: var(--sdm-600);
            background: rgba(26, 127, 196, 0.08);
            transform: translateX(4px);
        }

        #sidebar ul li.active > a {
            color: var(--sdm-600);
            background: rgba(26, 127, 196, 0.08);
            border-left-color: var(--sdm-600);
            font-weight: 600;
        }

        #sidebar ul li a i {
            font-size: 0.82rem;
            opacity: 0.75;
            width: 20px;
            margin-right: 0px;
        }
        #sidebar ul li a:hover i, #sidebar ul li.active > a i { opacity: 1; color: var(--sdm-600); }

        #sidebar .text-primary { color: var(--sdm-600) !important; }

        @media (min-width: 992px) {
            body.sidebar-toggled #sidebar-overlay { display: none; }
        }

        .top-navbar .text-secondary { color: rgba(255,255,255,.75) !important; }
        .top-navbar .fw-bold { color: #fff !important; }
        .top-navbar .btn-group .btn-light { color: var(--sl-primary) !important; }
        .top-navbar .dropdown .btn {
            background: rgba(255,255,255,.12);
            color: #fff;
            border-color: rgba(255,255,255,.18);
        }

        .nav-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #ffffff;
            color: var(--sl-primary);
            font-weight: 700;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        #profileDropdown {
            min-width: 240px;
            padding: 0 !important;
            border: none;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
            overflow: hidden;
        }
        #profileDropdown .profile-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            background: #f8fafc;
            border-bottom: 1px solid #f1f5f9;
        }
        #profileDropdown .profile-header .nav-avatar {
            width: 38px;
            height: 38px;
            font-size: 1rem;
            background: var(--sl-primary);
            color: #ffffff;
        }
        #profileDropdown .profile-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.2;
        }
        #profileDropdown .profile-email {
            font-size: 0.72rem;
            color: #64748b;
            line-height: 1.2;
            word-break: break-all;
        }
        #profileDropdown .profile-role {
            display: inline-block;
            margin-top: 3px;
            padding: 1px 8px;
            font-size: 0.65rem;
            font-weight: 600;
            color: var(--sl-primary);
            background: rgba(26, 127, 196, 0.1);
            border-radius: 10px;
        }
        #profileDropdown .dropdown-item {
            font-size: 0.8rem;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #profileDropdown .dropdown-item i {
            width: 16px;
            font-size: 0.85rem;
        }
        #profileDropdown .dropdown-item:hover {
            background: #eff6ff;
            color: var(--sl-primary);
        }
        #profileDropdown .dropdown-item.text-danger:hover {
            background: #fdf2f2;
            color: #dc3545;
        }
        #profileDropdown .dropdown-divider {
            margin: 0;
        }
        #profileDropdown li {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        #profileDropdown li form {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        #profileDropdown li > .dropdown-item,
        #profileDropdown li > form > .dropdown-item,
        #profileDropdown li > form > button.dropdown-item {
            display: flex !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            border: 0 !important;
            border-radius: 0 !important;
            box-sizing: border-box !important;
            text-align: left;
        }
        #profileDropdown li > form > button.dropdown-item.text-danger:hover,
        #profileDropdown li > form > button.dropdown-item.text-danger:focus {
            background: #fdf2f2 !important;
            color: #dc3545 !important;
        }

        .pagination svg, .card-body svg {
            width: 1rem !important; height: 1rem !important;
            max-width: 1rem !important; max-height: 1rem !important;
            display: inline-block;
        }
        .alert-warning {
            --bs-alert-color: #842029;
            --bs-alert-bg: #f8d7da;
            --bs-alert-border-color: #f1aeb5;
            --bs-alert-link-color: #6a1a21;
            font-family: inherit;
            font-size: 0.83rem;
            font-weight: 400;
        }
        .alert-warning strong,
        .alert-warning b {
            font-weight: 700;
        }

        #notifDropdown {
            width: 320px;
            padding: 0;
            border: none;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
            overflow: hidden;
        }
        #notifDropdown .notif-header {
            padding: 12px 16px;
            border-bottom: 1px solid #f1f5f9;
            background: #f8fafc;
        }
        #notifDropdown .notif-header .fw-bold {
            color: var(--sl-primary) !important;
        }
        #notifDropdown .notif-list {
            max-height: 340px;
            overflow-y: auto;
        }
        #notifDropdown .notif-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 16px;
            border-bottom: 1px solid #f1f5f9;
            white-space: normal;
            text-decoration: none;
        }
        #notifDropdown .notif-item:hover {
            background: #f8fafc;
        }
        #notifDropdown .notif-item.unread {
            background: rgba(37, 99, 235, 0.06);
        }
        #notifDropdown .notif-icon {
            width: 30px;
            height: 30px;
            flex-shrink: 0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
        }
        #notifDropdown .notif-msg {
            font-size: 0.83rem;
            color: #334155;
            margin-bottom: 2px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        #notifDropdown .notif-msg.text-danger-emphasis {
            color: #b91c1c !important;
        }
        #notifDropdown .notif-time {
            font-size: 0.72rem;
            color: #94a3b8;
        }
        #notifDropdown .notif-footer {
            padding: 10px 16px;
            text-align: center;
            border-top: 1px solid #f1f5f9;
            background: #f8fafc;
        }
        #notifDropdown .notif-footer a {
            font-size: 0.85rem;
            font-weight: 600;
            color: #2563eb;
            text-decoration: none;
        }
        #notifDropdown .notif-empty {
            padding: 28px 16px;
            text-align: center;
            color: #94a3b8;
            font-size: 0.85rem;
        }

        @media (max-width: 575.98px) {
            .top-navbar {
                padding-left: 14px !important;
                padding-right: 12px !important;
                min-height: 58px !important;
            }
            .top-navbar .fw-bold.text-uppercase {
                font-size: 0.95rem !important;
            }
            .top-navbar .gap-3 {
                gap: 0.5rem !important;
            }
            .top-navbar .btn-group .btn {
                padding: 0.2rem 0.5rem;
                font-size: 0.7rem !important;
            }
            #content {
                padding: 12px 12px !important;
                padding-top: 70px !important;
            }
            #notifDropdown {
                position: fixed !important;
                inset: 64px 8px auto 8px !important;
                transform: none !important;
                width: auto !important;
                margin: 0 !important;
            }
            #notifDropdown .notif-list {
                max-height: 60vh;
            }
        }

        @media (max-width: 379.98px) {
            .top-navbar .fw-bold.text-uppercase {
                display: none;
            }
        }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/sigma-ceria.css') }}?v=1" rel="stylesheet">
</head>

<body>
    <script>
        if (window.innerWidth >= 992) {
            const sidebarState = localStorage.getItem('desktopSidebarState');
            if (sidebarState === 'collapsed') {
                document.body.classList.add('sidebar-toggled');
            }
        }
    </script>

    @auth
        <div id="sidebar-overlay" onclick="toggleSidebar()"></div>
        <nav id="sidebar">
            <div class="sidebar-header d-flex justify-content-between align-items-center" onclick="toggleSidebar()" title="Klik untuk Buka/Tutup Sidebar" style="cursor:pointer;">
                <div class="d-flex align-items-center gap-2">
                    <img src="{{ asset('images/Logo_Suco_Nobg.png') }}" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=SL&background=0D8ABC&color=fff';" alt="Logo" style="height: 40px; width: auto; object-fit: contain;">
                    <div style="line-height: 1.2;">
                        <span class="text-dark" style="font-size: 1.2rem; font-weight: 800; letter-spacing: -0.5px;">SIGMA LAB</span><br>
                        <small class="text-muted fw-bold" style="font-size: 0.7rem;">PT Sucofindo - Cilacap</small>
                    </div>
                </div>
            </div>

            <ul class="list-unstyled components" id="sidebar-accordion" style="overflow-y: auto; max-height: calc(100vh - 80px);">
                @php
                    $wsAktif = session('workspace', 'LAB');
                    $isLabWs = $wsAktif === 'LAB';
                    $bolehLihat = fn (...$modul) => !$isLabWs || collect($modul)->contains(fn ($m) => Auth::user()->hasModulAccess($m));
                @endphp
                <li class="{{ request()->is('/') || request()->is('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') ?? url('/') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>

                @if($bolehLihat('sdm', 'manajemen_pengguna'))
                @php
                    $sdmMenuActive = request()->is('sdm*');
                    $hakAksesMenuActive = request()->is('hak-akses*');
                    $kelolaUserMenuActive = request()->is('kelola-user*');

                    $isHR = Auth::user()->role && Auth::user()->role->nama_role === 'HR';
                    $bisaLihatHakAkses = $isHR;

                    $personilMenuOpen = $sdmMenuActive || $hakAksesMenuActive || $kelolaUserMenuActive;
                @endphp

                @if($bisaLihatHakAkses)
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $personilMenuOpen ? 'active text-primary fw-bold' : 'collapsed' }}"
                       data-bs-toggle="collapse"
                       href="#menuPersonilKompetensi"
                       role="button"
                       aria-expanded="{{ $personilMenuOpen ? 'true' : 'false' }}"
                       aria-controls="menuPersonilKompetensi">
                        <span><i class="fas fa-users me-2"></i> Personil & Kompetensi</span>
                        <i class="fas fa-chevron-down small" style="font-size: 0.7rem;"></i>
                    </a>

                    <div class="collapse {{ $personilMenuOpen ? 'show' : '' }}" id="menuPersonilKompetensi">
                        <ul class="nav flex-column ms-3 ps-2 border-start mt-1" style="font-size: 0.9rem;">
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ $sdmMenuActive ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('sdm.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Data Personil
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ $kelolaUserMenuActive ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('kelola-user.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Kelola User
                                </a>
                            </li>
                            <!-- <li class="nav-item">
                                <a class="nav-link py-1 {{ $hakAksesMenuActive ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('hak-akses.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Manajemen Hak Akses
                                </a>
                            </li> -->
                        </ul>
                    </div>
                </li>
                @else
                <li class="{{ request()->is('sdm*') ? 'active' : '' }}">
                    <a href="{{ route('sdm.index') }}"><i class="fas fa-users"></i> Personil & Kompetensi</a>
                </li>
                @endif
                @endif
                
                @if($bolehLihat('alat') || in_array(Auth::user()->role?->nama_role, ['HR', 'GA']))
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ request()->is('alat*') || request()->routeIs('inventori.monitoring.*') || request()->routeIs('evaluasi-kalibrasi.*') ? 'active text-primary fw-bold' : 'collapsed' }}" 
                       data-bs-toggle="collapse" 
                       href="#menuManajemenPeralatan" 
                       role="button" 
                       aria-expanded="{{ request()->is('alat*') || request()->routeIs('inventori.monitoring.*') || request()->routeIs('evaluasi-kalibrasi.*') ? 'true' : 'false' }}" 
                       aria-controls="menuManajemenPeralatan">
                        <span><i class="fas fa-tools me-2"></i> Peralatan & Monitoring</span>
                        <i class="fas fa-chevron-down small" style="font-size: 0.7rem;"></i>
                    </a>
                
                    <div class="collapse {{ request()->is('alat*') || request()->routeIs('inventori.monitoring.*') || request()->routeIs('evaluasi-kalibrasi.*') ? 'show' : '' }}" id="menuManajemenPeralatan">
                        <ul class="nav flex-column ms-3 ps-2 border-start mt-1" style="font-size: 0.9rem;">
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->is('alat*') && !request()->routeIs('inventori.monitoring.*') && !request()->routeIs('evaluasi-kalibrasi.*') ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('alat.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Data Alat & Kalibrasi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('evaluasi-kalibrasi.*') ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('evaluasi-kalibrasi.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Evaluasi Kalibrasi
                                </a>
                            </li>
                            @if($isLabWs)
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ request()->routeIs('inventori.monitoring.*') ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('inventori.monitoring.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Monitoring Ruangan
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>
                </li>
                @endif

                @if($bolehLihat('barang', 'pengadaan'))
                @php
                    $barangMenuActive = request()->is('barang*');
                    $pengadaanMenuActive = request()->is('pengadaan*');
                    $acuanMenuActive = request()->is('historical-bahan-acuan*');
                    $inventoriMenuOpen = $barangMenuActive || $pengadaanMenuActive || $acuanMenuActive;
                @endphp
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center {{ $inventoriMenuOpen ? 'active text-primary fw-bold' : 'collapsed' }}" 
                       data-bs-toggle="collapse" 
                       href="#menuInventoriBarang" 
                       role="button" 
                       aria-expanded="{{ $inventoriMenuOpen ? 'true' : 'false' }}" 
                       aria-controls="menuInventoriBarang">
                        <span><i class="fas fa-boxes me-2"></i> Inventori Barang/Bahan</span>
                        <i class="fas fa-chevron-down small" style="font-size: 0.7rem;"></i>
                    </a>

                    <div class="collapse {{ $inventoriMenuOpen ? 'show' : '' }}" id="menuInventoriBarang">
                        <ul class="nav flex-column ms-3 ps-2 border-start mt-1" style="font-size: 0.9rem;">
                            @if($bolehLihat('barang'))
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ $barangMenuActive ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('barang.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Data Inventory Barang/Bahan
                                </a>
                            </li>
                            @endif
                            @if($bolehLihat('pengadaan'))
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ $pengadaanMenuActive ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('pengadaan.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Cek Pengadaan
                                </a>
                            </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link py-1 {{ $acuanMenuActive ? 'text-primary fw-bold' : 'text-muted' }}" href="{{ route('bahan-acuan.index') }}">
                                    <span style="font-size: 14px; line-height: 1;" class="me-2">•</span>Historical Penggunaan Bahan
                                </a>
                            </li>
                        </ul>
                    </div>

                </li>
                @endif

                @php
                    $userRole = Auth::user()->role->nama_role ?? '';
                    $canSeeVerifikasiMutu = in_array($userRole, [
                        'Koordinator Laboratorium',
                        'Analis Lab',
                        'Kabid Inspeksi dan Solusi Perdagangan',
                        'Kabid Dukungan Bisnis',
                        'Admin Aplikasi',
                    ]);
                @endphp

                @if($isLabWs && Auth::check() && $canSeeVerifikasiMutu && (Auth::user()->hasModulAccess('parameter_uji') || Auth::user()->hasModulAccess('proses_hasil') || Auth::user()->hasModulAccess('tindak_lanjut') || Auth::user()->hasModulAccess('reporting')))

                @php
                    $qcIndexPath = trim((string) parse_url(route('kegiatan.index'), PHP_URL_PATH), '/');
                    $qcActive = request()->is('verifikasi-mutu*', 'qc-inhouse*', 'parameter-uji*', 'kegiatan*', 'tindak-lanjut*', 'reporting*')
                        || request()->routeIs('verifikasi-mutu.*', 'qc-inhouse.*', 'kegiatan.*', 'parameter-uji.*', 'tindak-lanjut.*', 'reporting.*')
                        || ($qcIndexPath !== '' && request()->is($qcIndexPath . '*'));
                @endphp
                <li class="{{ $qcActive ? 'active' : '' }}">
                    <a href="{{ route('kegiatan.index') }}"><i class="fas fa-flask"></i> Verifikasi Mutu (QC)</a>
                </li>
                @endif

                @if(!$isLabWs)
                <li class="{{ request()->is('peminjaman*') ? 'active' : '' }}">
                    <a href="{{ route('peminjaman.index') }}"><i class="fas fa-hand-holding"></i> Peminjaman Alat</a>
                </li>
                @endif

                @if($bolehLihat('library_manage'))
                <li class="{{ request()->is('library*') ? 'active' : '' }}">
                    <a href="{{ route('library.index') }}"><i class="fas fa-book-open"></i> Library Digital</a>
                </li>
                @endif

                @if($bolehLihat('audit_log'))
                <li class="{{ request()->is('audit-log*') ? 'active' : '' }}">
                    <a href="{{ route('audit-log.index') }}"><i class="fas fa-history"></i> Audit Trail</a>
                </li>
                @endif
            </ul>
        </nav>
    @endauth

    <div class="top-navbar shadow-sm" style="padding-left: 25px; padding-right: 20px; min-height: 74px; display: flex; align-items: center; justify-content: space-between;">
        <div class="d-flex align-items-center gap-2">
            @auth
                <button class="btn text-white d-flex align-items-center justify-content-center p-1" onclick="toggleSidebar()" style="border:1px solid rgba(255,255,255,0.3); border-radius:6px; background:rgba(0,0,0,0.1); width:34px; height:34px;">
                    <i class="fas fa-bars"></i>
                </button>
            @endauth
            <div class="d-flex flex-column justify-content-center" style="gap: 0px;">
                <span class="fw-bold text-white text-uppercase" style="font-size: 1.10rem; letter-spacing: 0.5px; line-height: 1.1;">SIGMA-LAB</span>
                <span class="text-white-50 d-none d-sm-block" style="font-size: 0.80rem; line-height: 1;">Sistem Integrated General Management Analytics of Lab</span>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            @auth
            @php
                $navUser = Auth::user();
                $navWs = session('workspace', 'LAB');
            @endphp
            @if($navUser->workspaceAkun() === 'ALL')
                <form method="POST" action="{{ route('workspace.switch') }}" class="m-0">
                    @csrf
                    <div class="btn-group btn-group-sm" role="group" aria-label="Pilih workspace">
                        <button type="submit" name="workspace" value="LAB"
                                class="btn {{ $navWs === 'LAB' ? 'btn-light fw-bold' : 'btn-outline-light' }}" style="font-size:0.75rem;">Lab</button>
                        <button type="submit" name="workspace" value="NON_LAB"
                                class="btn {{ $navWs === 'NON_LAB' ? 'btn-light fw-bold' : 'btn-outline-light' }}" style="font-size:0.75rem;">Non-Lab</button>
                    </div>
                </form>
            @else
                <span class="badge bg-light text-dark d-none d-md-inline" style="font-size:0.7rem;">{{ $navWs === 'NON_LAB' ? 'Non-Lab' : 'Lab' }}</span>
            @endif
            @php
                $navName = $navUser->personil->nama ?? $navUser->username ?? 'Pengguna';
                $navInitial = strtoupper(mb_substr($navName, 0, 1));
            @endphp
            <div class="dropdown">
                <a href="#" class="btn btn-warning position-relative rounded-circle p-2 d-flex align-items-center justify-content-center dropdown-toggle" style="width: 36px; height: 36px;" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell text-white" style="font-size: 0.85rem;"></i>
                    @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.6rem;">
                            {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                            <span class="visually-hidden">unread messages</span>
                        </span>
                    @endif
                </a>

                <div class="dropdown-menu dropdown-menu-end shadow" id="notifDropdown">
                    <div class="notif-header d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="font-size: 0.85rem;">Notifikasi Terbaru</span>
                        @if(isset($unreadNotifCount) && $unreadNotifCount > 0)
                            <span class="badge bg-danger rounded-pill">{{ $unreadNotifCount }} baru</span>
                        @endif
                    </div>

                    <div class="notif-list">
                        @if(isset($recentNotifs) && $recentNotifs->count() > 0)
                            @foreach($recentNotifs as $notif)
                                @php
                                    $isDitolak = str_contains(strtolower($notif->pesan), 'ditolak');
                                    $iconBg = match($notif->jenis_notifikasi ?? '') {
                                        'qc' => 'bg-primary',
                                        'kalibrasi' => 'bg-warning',
                                        'stok' => 'bg-success',
                                        'sertifikasi' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                    $icon = match($notif->jenis_notifikasi ?? '') {
                                        'qc' => 'fa-flask',
                                        'kalibrasi' => 'fa-tools',
                                        'stok' => 'fa-box',
                                        'sertifikasi' => 'fa-certificate',
                                        default => 'fa-bell',
                                    };
                                @endphp
                                <a href="{{ route('notifikasi.klik', $notif->notifikasi_id) }}" class="notif-item {{ !$notif->is_read ? 'unread' : '' }}">
                                    <span class="notif-icon {{ $iconBg }}">
                                        <i class="fas {{ $icon }} text-white"></i>
                                    </span>
                                    <div class="flex-grow-1" style="min-width: 0;">
                                        <p class="notif-msg {{ $isDitolak ? 'text-danger-emphasis' : '' }}">{{ $notif->pesan }}</p>
                                        <span class="notif-time">{{ \Carbon\Carbon::parse($notif->created_at)->locale('id')->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @endforeach
                        @else
                            <div class="notif-empty">
                                <i class="fas fa-bell-slash fs-4 mb-2 d-block opacity-50"></i>
                                Tidak ada notifikasi baru
                            </div>
                        @endif
                    </div>

                    <div class="notif-footer">
                        <a href="{{ route('notifikasi.index') }}">Lihat Semua Notifikasi</a>
                    </div>
                </div>
            </div>

            <div class="dropdown">
                <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center py-1 px-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Akun Saya" style="border-color: rgba(255,255,255,0.2);">
                    <span class="nav-avatar">{{ $navInitial }}</span>
                    <div class="d-none d-sm-flex flex-column text-start ms-2 me-1 text-white" style="line-height: 1.1;">
                        <span class="fw-bold" style="font-size: 0.85rem;">{{ $navName }}</span>
                        <small style="font-size: 0.68rem; color: rgba(255,255,255,0.85);">{{ $navUser->role->nama_role ?? '-' }}</small>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end" id="profileDropdown">
                    <li>
                        <div class="profile-header">
                            <span class="nav-avatar">{{ $navInitial }}</span>
                            <div style="min-width: 0;">
                                <div class="profile-name">{{ $navName }}</div>
                                <div class="profile-email">{{ $navUser->email }}</div>
                                <span class="profile-role">{{ $navUser->role->nama_role ?? '-' }}</span>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profil.index') }}">
                            <i class="bi bi-person"></i> Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth
        </div>
    </div>

    <div id="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        function toggleSidebar() {
            document.body.classList.toggle('sidebar-toggled');
            if (window.innerWidth >= 992) {
                const isCollapsed = document.body.classList.contains('sidebar-toggled');
                localStorage.setItem('desktopSidebarState', isCollapsed ? 'collapsed' : 'expanded');
            }
        }
    </script>

    <script>
    function confirmDelete(button, customText) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: customText || 'Data akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
    document.addEventListener('click', function(e) {
        const btn = e.target.closest('[data-confirm-delete]');
        if (!btn) return;
        e.preventDefault();
        confirmDelete(btn, btn.dataset.confirmDelete || undefined);
    });
    </script>

    <script>
$('.select2-alat, #selectAlat, #selectTracking').select2({
    theme: 'bootstrap-5',
    width: 'auto',
    placeholder: '-- Pilih Barang / Alat --',
    allowClear: true
});;
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    @stack('scripts')
</body>
</html>