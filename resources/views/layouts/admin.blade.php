<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - @yield('title', 'Panel Admin Flowers')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* ─── Variables ─────────────────────────────── */
        :root {
            --sidebar-bg      : #1a1a2e;
            --sidebar-accent  : #c2185b;
            --sidebar-width   : 260px;
            --topbar-height   : 56px;
        }

        /* ─── Base ──────────────────────────────────── */
        * { box-sizing: border-box; }

        body {
            font-family : 'Poppins', sans-serif;
            background  : #f4f6fb;
            color       : #2c2c2c;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family : 'Playfair Display', serif;
        }

        /* ─── Sidebar ───────────────────────────────── */
        #sidebar {
            width      : var(--sidebar-width);
            min-height : 100vh;
            background : var(--sidebar-bg);
            position   : fixed;
            top        : 0;
            left       : 0;
            z-index    : 1000;
            overflow-y : auto;
            transition : transform .3s ease;
        }

        #sidebar .brand {
            font-family   : 'Playfair Display', serif;
            font-size     : 1.4rem;
            color         : #f48fb1;
            padding       : 1.5rem 1.25rem 1rem;
            border-bottom : 1px solid rgba(255, 255, 255, .08);
            display       : block;
        }

        #sidebar .nav-section {
            font-size      : .68rem;
            text-transform : uppercase;
            letter-spacing : 1.2px;
            color          : rgba(255, 255, 255, .3);
            padding        : .85rem 1.25rem .25rem;
        }

        #sidebar .nav-link {
            color         : rgba(255, 255, 255, .72);
            padding       : .65rem 1.1rem;
            border-radius : 8px;
            margin        : 2px 10px;
            font-weight   : 500;
            font-size     : .88rem;
            transition    : background .2s, color .2s;
            display       : flex;
            align-items   : center;
            gap           : 8px;
        }

        #sidebar .nav-link:hover,
        #sidebar .nav-link.active {
            background : var(--sidebar-accent);
            color      : #fff;
        }

        #sidebar .nav-link i {
            font-size  : 1rem;
            flex-shrink: 0;
            width      : 18px;
            text-align : center;
        }

        /* Logout button inherits nav-link look */
        #sidebar .btn-logout {
            background  : transparent;
            border      : none;
            width       : 100%;
            text-align  : left;
            cursor      : pointer;
        }

        /* ─── Main Content ──────────────────────────── */
        #main-content {
            margin-left : var(--sidebar-width);
            min-height  : 100vh;
            display     : flex;
            flex-direction: column;
        }

        /* ─── Topbar ────────────────────────────────── */
        .topbar {
            position    : sticky;
            top         : 0;
            z-index     : 900;
            background  : #fff;
            box-shadow  : 0 2px 8px rgba(0, 0, 0, .06);
            padding     : .75rem 1.5rem;
            display     : flex;
            align-items : center;
            justify-content: space-between;
            min-height  : var(--topbar-height);
        }

        .topbar h5 {
            margin      : 0;
            font-size   : 1.05rem;
            font-weight : 600;
        }

        /* ─── Cards ─────────────────────────────────── */
        .card {
            border        : none;
            border-radius : 14px;
            box-shadow    : 0 2px 12px rgba(0, 0, 0, .06);
        }

        .card-body {
            padding : 1.25rem;
        }

        /* ─── Tables ────────────────────────────────── */
        .table th {
            font-weight    : 600;
            font-size      : .82rem;
            text-transform : uppercase;
            letter-spacing : .5px;
            color          : #999;
            border-bottom  : 2px solid #f0f0f0;
        }

        .table td {
            vertical-align : middle;
            font-size      : .9rem;
        }

        /* ─── Buttons ───────────────────────────────── */
        .btn-primary {
            background   : var(--sidebar-accent);
            border-color : var(--sidebar-accent);
        }

        .btn-primary:hover {
            background   : #880e4f;
            border-color : #880e4f;
        }

        .btn-outline-primary {
            color        : var(--sidebar-accent);
            border-color : var(--sidebar-accent);
        }

        .btn-outline-primary:hover {
            background   : var(--sidebar-accent);
            color        : #fff;
        }

        /* ─── Form Controls ─────────────────────────── */
        .form-control:focus,
        .form-select:focus {
            border-color : var(--sidebar-accent);
            box-shadow   : 0 0 0 .2rem rgba(194, 24, 91, .15);
        }

        /* ─── Alerts ────────────────────────────────── */
        .alert {
            border-radius : 10px;
            font-size     : .9rem;
        }

        /* ─── Responsive ────────────────────────────── */
        @media (max-width: 768px) {
            #sidebar           { transform: translateX(-100%); }
            #sidebar.show      { transform: translateX(0); }
            #main-content      { margin-left: 0; }
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- ═══════════════════════════════════════
     SIDEBAR
════════════════════════════════════════ -->
<nav id="sidebar">
    <div class="brand">🌸 Flowers Admin</div>

    <ul class="nav flex-column py-2">

        <li class="nav-section">Menu Utama</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>

        <li class="nav-section">Produk</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
               href="{{ route('admin.kategori.index') }}">
                <i class="bi bi-tags"></i> Kategori Bunga
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.bunga.*') ? 'active' : '' }}"
               href="{{ route('admin.bunga.index') }}">
                <i class="bi bi-flower1"></i> Jenis Bunga
            </a>
        </li>

        <li class="nav-section">Transaksi</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
               href="{{ route('admin.orders.index') }}">
                <i class="bi bi-cart-check"></i> Kelola Order
            </a>
        </li>

        <li class="nav-section">Pengguna</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               href="{{ route('admin.users.index') }}">
                <i class="bi bi-people"></i> Manajemen User
            </a>
        </li>

        <li class="nav-section">Lainnya</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('user.home') }}" target="_blank">
                <i class="bi bi-globe"></i> Lihat Website
            </a>
        </li>
        <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </button>
            </form>
        </li>

    </ul>
</nav>


<!-- ═══════════════════════════════════════
     MAIN CONTENT
════════════════════════════════════════ -->
<div id="main-content">

    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm d-md-none"
                    onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <h5>@yield('title', 'Dashboard')</h5>
        </div>
        <span class="text-muted small">
            Halo, <strong>{{ auth()->user()->name }}</strong>
        </span>
    </div>

    <!-- Flash Messages -->
    <div class="container-fluid px-4 mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Page Content -->
    <div class="container-fluid px-4 py-3 flex-grow-1">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>