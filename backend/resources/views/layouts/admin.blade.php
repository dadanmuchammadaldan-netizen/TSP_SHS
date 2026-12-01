<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin TSP') — PT Sang Hyang Seri</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --shs-navy: #0A3D7A;
            --shs-navy-dark: #062750;
            --shs-green: #2E8B57;
            --shs-gold: #F59E0B;
            --shs-bg: #F3F6FA;
        }
        body { background-color: var(--shs-bg); font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .shs-sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, var(--shs-navy-dark) 0%, var(--shs-navy) 65%, #165B4A 100%);
            color: #fff;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
        }
        .shs-brand {
            padding: 1.4rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }
        .shs-brand small { color: #FDE68A; font-weight: 600; letter-spacing: .5px; }
        .shs-nav .nav-link {
            color: rgba(255,255,255,0.82);
            padding: 0.72rem 1.25rem;
            border-radius: 0.6rem;
            margin: 0.2rem 0.75rem;
            display: flex; align-items: center; gap: 0.65rem;
            font-weight: 500;
            transition: all .15s ease;
        }
        .shs-nav .nav-link:hover, .shs-nav .nav-link.active {
            background: rgba(255,255,255,0.16);
            color: #fff;
        }
        .shs-nav .nav-link.active {
            border-left: 3px solid var(--shs-gold);
        }
        .shs-main { margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column; }
        .shs-topbar {
            background: #fff;
            border-bottom: 1px solid #E2E8F0;
            padding: 0.9rem 1.75rem;
            display: flex; justify-content: space-between; align-items: center;
        }
        .shs-card {
            background: #fff;
            border: 1px solid #E5ECF6;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(10, 61, 122, 0.04);
        }
        .btn-shs-primary {
            background-color: var(--shs-navy); border-color: var(--shs-navy); color: #fff;
        }
        .btn-shs-primary:hover { background-color: var(--shs-navy-dark); border-color: var(--shs-navy-dark); color: #fff; }
        .btn-shs-green {
            background-color: var(--shs-green); border-color: var(--shs-green); color: #fff;
        }
        .btn-shs-green:hover { background-color: #246E45; border-color: #246E45; color: #fff; }
        .badge-shs { background-color: #E8F1FC; color: var(--shs-navy); font-weight: 600; }
        @media (max-width: 991.98px) {
            .shs-sidebar { position: relative; width: 100%; min-height: auto; }
            .shs-main { margin-left: 0; }
        }
    </style>
</head>
<body>
<aside class="shs-sidebar">
    <div class="shs-brand">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:rgba(255,255,255,0.18);">
                <i class="bi bi-flower1 text-warning fs-5"></i>
            </span>
            <div>
                <div class="fw-bold fs-6 lh-sm">PT Sang Hyang Seri</div>
                <small>PROGRAM TSP</small>
            </div>
        </div>
    </div>
    <nav class="shs-nav nav flex-column py-3">
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('farmers.index') }}" class="nav-link {{ request()->routeIs('farmers.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Petani Mitra TSP
        </a>
        <a href="{{ route('applications.index') }}" class="nav-link {{ request()->routeIs('applications.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check"></i> Pengajuan TSP
        </a>
        <a href="{{ route('contracts.index') }}" class="nav-link {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i> Kontrak TSP
        </a>
        <a href="{{ route('monitorings.index') }}" class="nav-link {{ request()->routeIs('monitorings.*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Monitoring Tanam
        </a>
        <a href="{{ route('dp-requests.index') }}" class="nav-link {{ request()->routeIs('dp-requests.*') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i> Uang Muka (DP)
        </a>
        <a href="{{ route('deliveries.index') }}" class="nav-link {{ request()->routeIs('deliveries.*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Penerimaan CBKS
        </a>
        <a href="{{ route('qc-inspections.index') }}" class="nav-link {{ request()->routeIs('qc-inspections.*') ? 'active' : '' }}">
            <i class="bi bi-clipboard2-check"></i> Uji QC & Rafaksi
        </a>
        <a href="{{ route('settlements.index') }}" class="nav-link {{ request()->routeIs('settlements.*') ? 'active' : '' }}">
            <i class="bi bi-receipt-cutoff"></i> Pelunasan
        </a>
        @if(in_array(auth()->user()->role_tsp, ['superadmin', 'no', 'scm', 'dirkom']))
            <a href="{{ route('branches.index') }}" class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Master Cabang
            </a>
        @endif
        @if(auth()->user()->role_tsp === 'superadmin')
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Mapping Role HCM
            </a>
        @endif
    </nav>
</aside>

<div class="shs-main">
    <header class="shs-topbar">
        <div>
            <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
            <small class="text-muted">Trusted Supply Partner Management System</small>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                <span class="badge badge-shs">{{ auth()->user()->roleLabel() }}</span>
                @if(auth()->user()->branch)
                    <span class="badge bg-success-subtle text-success">{{ auth()->user()->branch->name }}</span>
                @endif
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </div>
    </header>

    <main class="p-4 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
