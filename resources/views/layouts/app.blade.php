<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Manajemen Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --hijau-tua: #14532d;
            --hijau: #166534;
            --kuning: #facc15;
        }
        body { background-color: #f4f6f5; font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--hijau-tua), #052e16);
            color: #fff;
        }
        .sidebar .brand { color: var(--kuning); font-weight: 700; letter-spacing: .5px; }
        .sidebar .nav-link {
            color: rgba(255,255,255,.75);
            border-radius: .5rem;
            margin: 2px 10px;
            padding: 10px 14px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(250,204,21,.15);
            color: var(--kuning);
        }
        .sidebar .nav-link i { margin-right: 8px; }
        .topbar { background: #fff; border-bottom: 1px solid #e5e7eb; }
        .stat-card {
            border: none;
            border-radius: .9rem;
            box-shadow: 0 2px 10px rgba(0,0,0,.06);
            border-left: 5px solid var(--hijau);
        }
        .stat-card.kuning { border-left-color: var(--kuning); }
        .stat-card .stat-icon {
            width: 52px; height: 52px; border-radius: .8rem;
            display: flex; align-items: center; justify-content: center;
            background: #ecfdf5; color: var(--hijau); font-size: 1.4rem;
        }
        .table thead th { background: var(--hijau-tua); color: #fff; font-weight: 600; white-space: nowrap; }
        .badge-status-parkir { background: var(--kuning); color: #422006; }
        .badge-status-keluar { background: #166534; }
        .btn-primary-parkir { background: var(--hijau); border-color: var(--hijau); }
        .btn-primary-parkir:hover { background: var(--hijau-tua); border-color: var(--hijau-tua); }
        .card-parkir { border: none; border-radius: .9rem; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .progress-parkir { height: 10px; border-radius: 1rem; }
        .alert-custom { border-radius: .7rem; }
        @media (max-width: 991.98px) {
            .sidebar { min-height: auto; }
            .sidebar .nav { display: flex; flex-wrap: wrap; }
        }
        @@media print {
            .sidebar, .topbar, .no-print { display: none !important; }
            .content-wrapper { margin-left: 0 !important; }
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <div class="col-lg-2 col-md-3 px-0">
            <div class="sidebar p-3">
                <div class="brand mb-4 px-2">
                    <i class="bi bi-p-circle-fill"></i> PARKIR<br>
                    <small class="text-white-50" style="font-weight:400">Sistem Manajemen Parkir</small>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('tickets.*') ? 'active' : '' }}" href="{{ route('tickets.active') }}">
                        <i class="bi bi-ticket-perforated"></i> Tiket Parkir
                    </a>
                    <a class="nav-link {{ request()->routeIs('tickets.history') ? 'active' : '' }}" href="{{ route('tickets.history') }}">
                        <i class="bi bi-clock-history"></i> Riwayat Transaksi
                    </a>
                    <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                        <i class="bi bi-car-front"></i> Kendaraan
                    </a>
                    @if(auth()->user()->isAdmin())
                    <hr class="text-white-50 my-2">
                    <small class="text-white-50 px-3">ADMIN</small>
                    <a class="nav-link {{ request()->routeIs('area.*') ? 'active' : '' }}" href="{{ route('area.index') }}">
                        <i class="bi bi-geo-alt"></i> Area Parkir
                    </a>
                    <a class="nav-link {{ request()->routeIs('tarif.*') ? 'active' : '' }}" href="{{ route('tarif.index') }}">
                        <i class="bi bi-cash-coin"></i> Tarif Parkir
                    </a>
                    <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                        <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                    </a>
                    @endif
                </nav>
            </div>
        </div>

        <!-- KONTEN -->
        <div class="col-lg-10 col-md-9 content-wrapper p-4">
            <div class="topbar d-flex justify-content-between align-items-center mb-4 p-3 rounded shadow-sm">
                <h5 class="mb-0 text-dark">@yield('heading', 'Dashboard')</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-success-subtle text-success border">
                        <i class="bi bi-person-badge"></i>
                        {{ auth()->user()->name }} ({{ auth()->user()->role }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
