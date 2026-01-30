<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $header ?? 'Dashboard' }} - KlinikPro</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0d6efd;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: #fff;
            border-right: 1px solid #e9ecef;
            z-index: 1000;
            padding-top: 70px;
        }

        .sidebar .nav-link {
            color: #495057;
            padding: 12px 20px;
            margin: 2px 12px;
            border-radius: 8px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar .nav-link:hover {
            background: #e9ecef;
            color: #212529;
        }

        .sidebar .nav-link.active {
            background: #e7f1ff;
            color: var(--primary-color);
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            width: 24px;
        }

        /* Navbar */
        .top-navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            z-index: 1001;
            padding: 0 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 80px 24px 24px 24px;
            min-height: 100vh;
        }

        /* Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e9ecef;
            padding: 20px;
            height: 100%;
        }

        .stat-card .icon-box {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .card-custom {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e9ecef;
        }

        .card-custom .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 16px 20px;
            border-radius: 12px 12px 0 0;
        }

        .table-custom thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            font-weight: 600;
            color: #495057;
            padding: 14px 16px;
        }

        .table-custom tbody td {
            padding: 14px 16px;
            vertical-align: middle;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    {{-- NAVBAR --}}
    <nav class="top-navbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center"
                    style="width:36px;height:36px;">
                    <i class="bi bi-heart-pulse"></i>
                </div>
                <span class="fw-bold fs-5 text-dark">Klinik<span class="text-primary">Pro</span></span>
            </a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light position-relative">
                <i class="bi bi-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    style="font-size:0.6rem;">3</span>
            </button>
            <div class="d-flex align-items-center gap-2">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=e7f1ff&color=0d6efd&bold=true"
                    class="rounded-circle" width="36" height="36" alt="Avatar">
                <span class="fw-medium d-none d-md-block">{{ Auth::user()->name ?? 'User' }}</span>
            </div>
        </div>
    </nav>

    {{-- SIDEBAR --}}
    <aside class="sidebar">
        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i> Dashboard
            </a>
            <a href="{{ route('pasien.index') }}" class="nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Pasien
            </a>
            <a href="{{ route('antrian.index') }}"
                class="nav-link {{ request()->routeIs('antrian.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> Antrian
            </a>
            <a href="{{ route('rekam-medis.index') }}"
                class="nav-link {{ request()->routeIs('rekam-medis.*') ? 'active' : '' }}">
                <i class="bi bi-file-medical"></i> Rekam Medis
            </a>
            <a href="{{ route('obat.index') }}" class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}">
                <i class="bi bi-capsule"></i> Obat
            </a>
            <a href="{{ route('resep.index') }}" class="nav-link {{ request()->routeIs('resep.*') ? 'active' : '' }}">
                <i class="bi bi-prescription2"></i> Resep
            </a>
            <a href="{{ route('pembayaran.index') }}"
                class="nav-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i> Pembayaran
            </a>
            <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                <i class="bi bi-person-gear"></i> User
            </a>
        </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="main-content">
        @isset($header)
            <h4 class="fw-bold mb-4">{{ $header }}</h4>
        @endisset

        {{ $slot }}
    </main>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>