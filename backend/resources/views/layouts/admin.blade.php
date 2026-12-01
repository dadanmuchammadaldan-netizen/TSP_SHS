<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin TSP') — PT Sang Hyang Seri</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/icons/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/icons/favicon-16x16.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fonts/poppins/poppins.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/select2/css/select2-bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables/css/dataTables.bootstrap4.min.css') }}">
    <style>
        body { font-family: 'Poppins', system-ui, -apple-system, 'Segoe UI', sans-serif; }
        :root {
            --shs-navy: #0A3D7A;
            --shs-navy-dark: #062750;
            --shs-green: #2E8B57;
            --shs-gold: #F59E0B;
        }
        /* Sidebar biru gradasi hijau ke bawah nuansa PT SHS */
        .main-sidebar.shs-sidebar {
            background: linear-gradient(180deg, #062750 0%, #0A3D7A 52%, #1D6E55 82%, #2E8B57 100%) !important;
        }
        .shs-sidebar .brand-link {
            background: #ffffff !important;
            border-bottom: 3px solid var(--shs-gold);
            padding: 10px 10px !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .shs-sidebar .nav-header {
            color: rgba(253, 230, 138, 0.9) !important;
            font-size: 0.72rem;
            letter-spacing: .6px;
        }
        .shs-sidebar .nav-header:not(:first-child) {
            border-top: 1px solid rgba(255, 255, 255, 0.16);
            margin-top: 0.55rem;
            padding-top: 0.75rem;
        }
        .shs-sidebar .nav-sidebar .nav-link {
            color: rgba(255,255,255,0.88) !important;
        }
        .shs-sidebar .nav-sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.12) !important;
            color: #fff !important;
        }
        .shs-sidebar .nav-sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.18) !important;
            color: #fff !important;
            border-left: 3px solid var(--shs-gold);
            font-weight: 600;
        }
        .btn-shs-primary { background-color: var(--shs-navy); border-color: var(--shs-navy); color: #fff; }
        .btn-shs-primary:hover { background-color: var(--shs-navy-dark); border-color: var(--shs-navy-dark); color: #fff; }
        .btn-shs-green { background-color: var(--shs-green); border-color: var(--shs-green); color: #fff; }
        .btn-shs-green:hover { background-color: #236E44; border-color: #236E44; color: #fff; }
        .card-shs.card-outline { border-top: 3px solid var(--shs-gold); }
        .card-shs-green.card-outline { border-top: 3px solid var(--shs-gold); }
        .content .card > .card-header {
            background: linear-gradient(90deg, #062750 0%, #0A3D7A 58%, #2E8B57 100%) !important;
            color: #fff !important;
            border-bottom: 2px solid var(--shs-gold);
        }
        .content .card > .card-header .card-title,
        .content .card > .card-header h3,
        .content .card > .card-header h5,
        .content .card > .card-header h6 {
            color: #fff !important;
        }
        .content .card > .card-header small,
        .content .card > .card-header .text-muted {
            color: rgba(255, 255, 255, 0.8) !important;
        }
        .content .card > .card-header i.text-primary,
        .content .card > .card-header i.text-success {
            color: #FDE68A !important;
        }
        .content .card > .card-header .btn-outline-secondary {
            color: #fff;
            border-color: rgba(255,255,255,0.45);
        }
        .content .card > .card-header .btn-outline-secondary:hover {
            background-color: rgba(255,255,255,0.18);
            color: #fff;
        }
        .content .card > .card-header .btn-shs-primary,
        .content .card > .card-header .btn-shs-green {
            border-color: rgba(255,255,255,0.45);
        }
        .select2-container--bootstrap4 .select2-selection--single { height: calc(1.8125rem + 2px); }
        .shs-avatar-sm {
            width: 30px; height: 30px; border-radius: 50%;
            background: linear-gradient(135deg, var(--shs-navy), var(--shs-green));
            color: #fff; font-weight: 700; font-size: 0.78rem;
            display: inline-flex; align-items: center; justify-content: center;
            border: 2px solid var(--shs-gold);
        }
        .shs-avatar-lg {
            width: 78px; height: 78px; border-radius: 50%;
            background: rgba(255,255,255,0.2);
            color: #fff; font-weight: 700; font-size: 1.75rem;
            display: inline-flex; align-items: center; justify-content: center;
            border: 3px solid var(--shs-gold);
            margin: 0 auto 0.5rem;
        }
        .user-header.shs-user-header {
            background: linear-gradient(135deg, #062750 0%, #0A3D7A 55%, #2E8B57 100%) !important;
            height: auto !important;
            padding: 1.1rem 1rem !important;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <span class="nav-link font-weight-bold text-dark">{{ $appSettings['app_title'] ?? 'Trusted Supply Partner (TSP) — PT Sang Hyang Seri' }}</span>
            </li>
        </ul>

        @php
            $authUser = auth()->user();
            $words = preg_split('/\s+/', trim($authUser->name));
            $initials = strtoupper(substr($words[0] ?? 'U', 0, 1) . substr($words[1] ?? ($words[0] ?? 'S'), 0, 1));
            $photoUrl = $authUser->photoUrl();
            $notifTotal = $approvalNotifs['total'] ?? 0;
        @endphp
        <ul class="navbar-nav ml-auto align-items-center">
            <!-- Bell Notifikasi Persetujuan -->
            <li class="nav-item dropdown">
                <a class="nav-link" data-toggle="dropdown" href="#" title="Notifikasi Persetujuan">
                    <i class="far fa-bell"></i>
                    <span class="badge badge-warning navbar-badge {{ $notifTotal > 0 ? '' : 'd-none' }}" id="navBellBadge">{{ $notifTotal }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <span class="dropdown-item dropdown-header font-weight-bold" id="navBellHeader">
                        {{ $notifTotal }} Menunggu Persetujuan Anda
                    </span>
                    <div class="dropdown-divider"></div>
                    @if($authUser->hasPermission('applications', 'view'))
                        <a href="{{ route('applications.index', ['pending' => 1]) }}" class="dropdown-item">
                            <i class="fas fa-file-signature text-primary mr-2"></i> Pengajuan TSP
                            <span class="float-right badge badge-warning" id="dropBadgeApps">{{ $approvalNotifs['applications'] ?? 0 }}</span>
                        </a>
                        <div class="dropdown-divider"></div>
                    @endif
                    @if($authUser->hasPermission('dp_requests', 'view'))
                        <a href="{{ route('dp-requests.index', ['pending' => 1]) }}" class="dropdown-item">
                            <i class="fas fa-money-bill-wave text-success mr-2"></i> Uang Muka (DP)
                            <span class="float-right badge badge-warning" id="dropBadgeDp">{{ $approvalNotifs['dp_requests'] ?? 0 }}</span>
                        </a>
                        <div class="dropdown-divider"></div>
                    @endif
                    @if($authUser->hasPermission('settlements', 'view'))
                        <a href="{{ route('settlements.index', ['pending' => 1]) }}" class="dropdown-item">
                            <i class="fas fa-receipt text-info mr-2"></i> Pelunasan
                            <span class="float-right badge badge-warning" id="dropBadgeSettlements">{{ $approvalNotifs['settlements'] ?? 0 }}</span>
                        </a>
                    @endif
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Layar Penuh">
                    <i class="fas fa-expand-arrows-alt"></i>
                </a>
            </li>
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-toggle="dropdown">
                    @if($photoUrl)
                        <img src="{{ $photoUrl }}" alt="{{ $authUser->name }}"
                             class="shs-avatar-sm mr-2" style="object-fit:cover;"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                        <span class="shs-avatar-sm mr-2" style="display:none;">{{ $initials }}</span>
                    @else
                        <span class="shs-avatar-sm mr-2">{{ $initials }}</span>
                    @endif
                    <span class="d-none d-md-inline font-weight-bold text-dark">{{ $authUser->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                    <li class="user-header shs-user-header text-white text-center">
                        @if($photoUrl)
                            <img src="{{ $photoUrl }}" alt="{{ $authUser->name }}"
                                 class="shs-avatar-lg" style="object-fit:cover;"
                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                            <div class="shs-avatar-lg" style="display:none;">{{ $initials }}</div>
                        @else
                            <div class="shs-avatar-lg">{{ $initials }}</div>
                        @endif
                        <p class="mb-0 font-weight-bold">
                            {{ $authUser->name }}
                            <small class="d-block text-warning">{{ $authUser->roleLabel() }}</small>
                            <small class="d-block opacity-75">{{ $authUser->branch?->name ?? 'Kantor Pusat / Semua Cabang' }}</small>
                        </p>
                    </li>
                    <li class="user-footer d-flex justify-content-between align-items-center">
                        <span class="small text-muted">NPP: {{ $authUser->npp ?? '-' }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="m-0 ml-auto">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <!-- Main Sidebar Container -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4 shs-sidebar">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <img src="{{ asset('images/logo/tsp_sidebar.png') }}" alt="TSP PT SHS" style="max-height: 68px; width: 92%; height: auto; object-fit: contain; display: block; margin: 0 auto;">
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-header">UTAMA</li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    @if(auth()->user()->hasPermission('farmers', 'view') || auth()->user()->hasPermission('applications', 'view') || auth()->user()->hasPermission('contracts', 'view'))
                        <li class="nav-header">1. KEMITRAAN &amp; PENGAJUAN</li>
                    @endif
                    @if(auth()->user()->hasPermission('farmers', 'view'))
                        <li class="nav-item">
                            <a href="{{ route('farmers.index') }}" class="nav-link {{ request()->routeIs('farmers.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Petani Mitra TSP</p>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('applications', 'view'))
                        @php $isAppOpen = request()->routeIs('applications.*'); @endphp
                        <li class="nav-item {{ $isAppOpen ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $isAppOpen ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-signature"></i>
                                <p>
                                    Pengajuan TSP
                                    <i class="right fas fa-angle-left"></i>
                                    <span class="badge badge-warning right mr-2 {{ ($approvalNotifs['applications'] ?? 0) > 0 ? '' : 'd-none' }}" id="sideBadgeApps">{{ $approvalNotifs['applications'] ?? 0 }}</span>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(auth()->user()->hasPermission('applications', 'create'))
                                    <li class="nav-item">
                                        <a href="{{ route('applications.create') }}" class="nav-link {{ request()->routeIs('applications.create') ? 'active' : '' }}">
                                            <i class="far fa-edit nav-icon"></i>
                                            <p>Buat Pengajuan Baru</p>
                                        </a>
                                    </li>
                                @endif
                                <li class="nav-item">
                                    <a href="{{ route('applications.index', ['pending' => 1]) }}" class="nav-link {{ request()->routeIs('applications.index') && request()->boolean('pending') ? 'active' : '' }}">
                                        <i class="far fa-clock nav-icon"></i>
                                        <p>
                                            Menunggu Persetujuan
                                            <span class="right badge badge-warning {{ ($approvalNotifs['applications'] ?? 0) > 0 ? '' : 'd-none' }}">{{ $approvalNotifs['applications'] ?? 0 }}</span>
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('applications.index') }}" class="nav-link {{ request()->routeIs('applications.index') && ! request()->boolean('pending') ? 'active' : '' }}">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>Status Pengajuan</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('contracts', 'view'))
                        <li class="nav-item">
                            <a href="{{ route('contracts.index') }}" class="nav-link {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-file-contract"></i>
                                <p>Kontrak TSP</p>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('monitorings', 'view') || auth()->user()->hasPermission('dp_requests', 'view'))
                        <li class="nav-header">2. PENGAWALAN &amp; UANG MUKA</li>
                    @endif
                    @if(auth()->user()->hasPermission('monitorings', 'view'))
                        <li class="nav-item">
                            <a href="{{ route('monitorings.index') }}" class="nav-link {{ request()->routeIs('monitorings.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-map-marked-alt"></i>
                                <p>Monitoring Tanam</p>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('dp_requests', 'view'))
                        @php $isDpOpen = request()->routeIs('dp-requests.*'); @endphp
                        <li class="nav-item {{ $isDpOpen ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $isDpOpen ? 'active' : '' }}">
                                <i class="nav-icon fas fa-money-bill-wave"></i>
                                <p>
                                    Uang Muka (DP)
                                    <i class="right fas fa-angle-left"></i>
                                    <span class="right badge badge-warning mr-2 {{ ($approvalNotifs['dp_requests'] ?? 0) > 0 ? '' : 'd-none' }}" id="sideBadgeDp">{{ $approvalNotifs['dp_requests'] ?? 0 }}</span>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('dp-requests.index', ['pending' => 1]) }}" class="nav-link {{ request()->routeIs('dp-requests.index') && request()->boolean('pending') ? 'active' : '' }}">
                                        <i class="far fa-clock nav-icon"></i>
                                        <p>
                                            Menunggu Persetujuan
                                            <span class="right badge badge-warning {{ ($approvalNotifs['dp_requests'] ?? 0) > 0 ? '' : 'd-none' }}">{{ $approvalNotifs['dp_requests'] ?? 0 }}</span>
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('dp-requests.index') }}" class="nav-link {{ request()->routeIs('dp-requests.index') && ! request()->boolean('pending') ? 'active' : '' }}">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>Daftar Uang Muka (DP)</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('deliveries', 'view') || auth()->user()->hasPermission('qc_inspections', 'view') || auth()->user()->hasPermission('settlements', 'view'))
                        <li class="nav-header">3. PANEN, QC &amp; PELUNASAN</li>
                    @endif
                    @if(auth()->user()->hasPermission('deliveries', 'view'))
                        <li class="nav-item">
                            <a href="{{ route('deliveries.index') }}" class="nav-link {{ request()->routeIs('deliveries.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-truck"></i>
                                <p>Penerimaan CBKS</p>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('qc_inspections', 'view'))
                        <li class="nav-item">
                            <a href="{{ route('qc-inspections.index') }}" class="nav-link {{ request()->routeIs('qc-inspections.*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-check"></i>
                                <p>Uji QC & Rafaksi</p>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->hasPermission('settlements', 'view'))
                        @php $isSettlementOpen = request()->routeIs('settlements.*'); @endphp
                        <li class="nav-item {{ $isSettlementOpen ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $isSettlementOpen ? 'active' : '' }}">
                                <i class="nav-icon fas fa-receipt"></i>
                                <p>
                                    Pelunasan
                                    <i class="right fas fa-angle-left"></i>
                                    <span class="right badge badge-warning mr-2 {{ ($approvalNotifs['settlements'] ?? 0) > 0 ? '' : 'd-none' }}" id="sideBadgeSettlements">{{ $approvalNotifs['settlements'] ?? 0 }}</span>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('settlements.index', ['pending' => 1]) }}" class="nav-link {{ request()->routeIs('settlements.index') && request()->boolean('pending') ? 'active' : '' }}">
                                        <i class="far fa-clock nav-icon"></i>
                                        <p>
                                            Menunggu Persetujuan
                                            <span class="right badge badge-warning {{ ($approvalNotifs['settlements'] ?? 0) > 0 ? '' : 'd-none' }}">{{ $approvalNotifs['settlements'] ?? 0 }}</span>
                                        </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('settlements.index') }}" class="nav-link {{ request()->routeIs('settlements.index') && ! request()->boolean('pending') ? 'active' : '' }}">
                                        <i class="far fa-list-alt nav-icon"></i>
                                        <p>Daftar Pelunasan</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif

                    @if(auth()->user()->hasPermission('branches', 'view') || auth()->user()->hasPermission('users', 'view') || auth()->user()->role_tsp === 'superadmin')
                        <li class="nav-header">ADMINISTRASI</li>
                    @endif
                    @if(auth()->user()->hasPermission('branches', 'view') || auth()->user()->hasPermission('users', 'view'))
                        @php $isMasterOpen = request()->routeIs('branches.*') || request()->routeIs('users.*'); @endphp
                        <li class="nav-item {{ $isMasterOpen ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $isMasterOpen ? 'active' : '' }}">
                                <i class="nav-icon fas fa-database"></i>
                                <p>
                                    Master Data
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if(auth()->user()->hasPermission('branches', 'view'))
                                    <li class="nav-item">
                                        <a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                                            <i class="far fa-building nav-icon"></i>
                                            <p>Master Cabang</p>
                                        </a>
                                    </li>
                                @endif
                                @if(auth()->user()->hasPermission('users', 'view'))
                                    <li class="nav-item">
                                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                                            <i class="fas fa-user-shield nav-icon"></i>
                                            <p>Mapping Role HCM</p>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif
                    @if(auth()->user()->role_tsp === 'superadmin')
                        @php $isSettingsOpen = request()->routeIs('settings.*'); @endphp
                        <li class="nav-item {{ $isSettingsOpen ? 'menu-open' : '' }}">
                            <a href="#" class="nav-link {{ $isSettingsOpen ? 'active' : '' }}">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>
                                    Pengaturan Sistem
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.index') ? 'active' : '' }}">
                                        <i class="far fa-bell nav-icon"></i>
                                        <p>Notifikasi &amp; Suara</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <h1 class="m-0 font-weight-bold">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer small text-muted">
        <strong>PT Sang Hyang Seri (Persero)</strong> — Program Trusted Supply Partner (TSP).
    </footer>
</div>

<script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('vendor/adminlte/js/adminlte.min.js') }}"></script>
<script src="{{ asset('vendor/select2/js/select2.full.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('vendor/datatables/js/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(function () {
        $('.select2').each(function () {
            var $el = $(this);
            var $modal = $el.closest('.modal');
            $el.select2({
                theme: 'bootstrap4',
                width: '100%',
                dropdownParent: $modal.length ? $modal : $(document.body)
            });
        });

        $('.datatable').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Data tidak ditemukan",
                paginate: { next: "Berikutnya", previous: "Sebelumnya" }
            }
        });
    });

    // Suara Notifikasi Lokal (Web Audio API - tanpa file eksternal)
    window.playTspNotifSound = function (type) {
        try {
            var AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            var ctx = new AudioCtx();
            var now = ctx.currentTime;

            function tone(freq, start, dur, gainVal) {
                var osc = ctx.createOscillator();
                var gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(freq, now + start);
                gain.gain.setValueAtTime(gainVal, now + start);
                gain.gain.exponentialRampToValueAtTime(0.001, now + start + dur);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(now + start);
                osc.stop(now + start + dur);
            }

            if (type === 'bell') {
                tone(880, 0, 0.45, 0.22);
                tone(1318.5, 0.08, 0.45, 0.14);
            } else if (type === 'soft_ping') {
                tone(784, 0, 0.22, 0.18);
            } else {
                tone(659.25, 0, 0.18, 0.18);
                tone(880, 0.14, 0.30, 0.20);
            }
        } catch (e) {}
    };

    (function () {
        var soundEnabled = {{ ($appSettings['notification_sound_enabled'] ?? '1') === '1' ? 'true' : 'false' }};
        var soundType = @json($appSettings['notification_sound_type'] ?? 'chime');
        var pollMs = Math.max(10, parseInt(@json($appSettings['notification_poll_seconds'] ?? '30'), 10) || 30) * 1000;
        var currentTotal = {{ (int) ($approvalNotifs['total'] ?? 0) }};
        var lastKnown = parseInt(sessionStorage.getItem('tsp_last_notif_total') || currentTotal, 10);

        if (soundEnabled && currentTotal > lastKnown) {
            window.playTspNotifSound(soundType);
        }
        sessionStorage.setItem('tsp_last_notif_total', String(currentTotal));

        function updateBadge(id, val) {
            var $el = $('#' + id);
            if (!$el.length) return;
            $el.text(val);
            if (val > 0) $el.removeClass('d-none'); else $el.addClass('d-none');
        }

        setInterval(function () {
            $.getJSON('{{ route('notifications.summary') }}', function (res) {
                if (!res) return;
                updateBadge('navBellBadge', res.total);
                updateBadge('sideBadgeApps', res.applications);
                updateBadge('sideBadgeDp', res.dp_requests);
                updateBadge('sideBadgeSettlements', res.settlements);
                $('#navBellHeader').text(res.total + ' Menunggu Persetujuan Anda');
                $('#dropBadgeApps').text(res.applications);
                $('#dropBadgeDp').text(res.dp_requests);
                $('#dropBadgeSettlements').text(res.settlements);

                var prev = parseInt(sessionStorage.getItem('tsp_last_notif_total') || '0', 10);
                if (soundEnabled && res.total > prev) {
                    window.playTspNotifSound(soundType);
                }
                sessionStorage.setItem('tsp_last_notif_total', String(res.total));
            });
        }, pollMs);
    })();
</script>
@stack('scripts')
</body>
</html>
