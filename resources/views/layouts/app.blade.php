<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Flowers - Toko Bunga Online')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --pink-dark:#c2185b; --pink-light:#fce4ec; --sidebar-width:240px; }
        body { font-family:'Poppins',sans-serif; background:#fff9fb; }
        h1,h2,h3,h4,h5 { font-family:'Playfair Display',serif; }

        /* SIDEBAR */
        #user-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #fff0f5 0%, #fff 100%);
            border-right: 1px solid #f8bbd0;
            position: fixed; top:0; left:0; z-index:1000;
            overflow-y: auto;
            transition: transform .3s;
        }
        #user-sidebar .sidebar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            color: var(--pink-dark);
            padding: 1.4rem 1.25rem 1rem;
            border-bottom: 1px solid #f8bbd0;
            display: block;
            text-decoration: none;
        }
        #user-sidebar .nav-link {
            color: #555;
            padding: .6rem 1.25rem;
            border-radius: 10px;
            margin: 2px 10px;
            font-weight: 500;
            font-size: .9rem;
            transition: all .2s;
        }
        #user-sidebar .nav-link:hover,
        #user-sidebar .nav-link.active {
            background: var(--pink-light);
            color: var(--pink-dark);
        }
        #user-sidebar .nav-link i { width:20px; }
        #user-sidebar .nav-section {
            font-size: .68rem;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #bbb;
            padding: .75rem 1.25rem .2rem;
        }
        #user-sidebar .sidebar-footer {
            border-top: 1px solid #f8bbd0;
            padding: 1rem 1.25rem;
            position: sticky; bottom:0;
            background: #fff0f5;
        }

        /* MAIN */
        #user-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Topbar mobile */
        .mobile-topbar {
            display: none;
            background: #fff;
            border-bottom: 1px solid #f8bbd0;
            padding: .6rem 1rem;
        }

        /* Cards */
        .flower-card { border:none; border-radius:16px; box-shadow:0 2px 14px rgba(0,0,0,.06); transition:transform .2s,box-shadow .2s; overflow:hidden; }
        .flower-card:hover { transform:translateY(-4px); box-shadow:0 8px 30px rgba(194,24,91,.15); }
        .btn-primary { background:var(--pink-dark); border-color:var(--pink-dark); }
        .btn-primary:hover { background:#880e4f; border-color:#880e4f; }
        .btn-outline-primary { color:var(--pink-dark); border-color:var(--pink-dark); }
        .btn-outline-primary:hover { background:var(--pink-dark); color:#fff; }
        .form-control:focus,.form-select:focus { border-color:var(--pink-dark); box-shadow:0 0 0 .2rem rgba(194,24,91,.15); }

        footer { background:#2c2c2c; color:#ccc; }

        @media (max-width: 768px) {
            #user-sidebar { transform: translateX(-100%); }
            #user-sidebar.show { transform: translateX(0); }
            #user-main { margin-left: 0; }
            .mobile-topbar { display: flex; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<nav id="user-sidebar">
    <a class="sidebar-brand" href="{{ route('user.home') }}">🌸 Flowers</a>

    <ul class="nav flex-column py-2">
        <li class="nav-section">Menu</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}" href="{{ route('user.home') }}">
                <i class="bi bi-house-door me-2"></i> Beranda
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.home') && request('kategori') ? '' : '' }}" href="{{ route('user.home', ['kategori' => '']) }}">
                <i class="bi bi-flower1 me-2"></i> Semua Bunga
            </a>
        </li>

        @auth
        <li class="nav-section">Akun Saya</li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.orders.*') ? 'active' : '' }}" href="{{ route('user.orders.index') }}">
                <i class="bi bi-bag-check me-2"></i> Pesanan Saya
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                <i class="bi bi-person-circle me-2"></i> Profil Saya
            </a>
        </li>
        @if(auth()->user()->isAdmin())
        <li class="nav-section">Admin</li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-shield-lock me-2"></i> Panel Admin
            </a>
        </li>
        @endif
        @endauth
    </ul>

    <div class="sidebar-footer">
        @guest
            <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2 btn-sm">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary w-100 btn-sm">
                <i class="bi bi-person-plus me-1"></i> Daftar
            </a>
        @else
            <div class="d-flex align-items-center gap-2 mb-2">
                <div style="width:34px;height:34px;background:var(--pink-light);border-radius:50%;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-person-fill" style="color:var(--pink-dark);"></i>
                </div>
                <div style="overflow:hidden;">
                    <div class="fw-semibold small text-truncate" style="max-width:140px;">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size:.7rem;">{{ ucfirst(auth()->user()->role) }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        @endguest
    </div>
</nav>

<!-- MOBILE TOPBAR -->
<div class="mobile-topbar align-items-center justify-content-between">
    <button class="btn btn-sm" onclick="document.getElementById('user-sidebar').classList.toggle('show')">
        <i class="bi bi-list fs-4" style="color:var(--pink-dark);"></i>
    </button>
    <a href="{{ route('user.home') }}" style="font-family:'Playfair Display',serif;color:var(--pink-dark);text-decoration:none;font-size:1.2rem;">🌸 Flowers</a>
    <div style="width:32px;"></div>
</div>

<!-- MAIN CONTENT -->
<div id="user-main">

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
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    @yield('content')

    <!-- Footer -->
    <footer class="py-4 mt-5">
        <div class="container text-center">
            <p class="mb-1">🌸 <strong style="color:#f48fb1;">Flowers</strong> — Toko Bunga Online Terpercaya</p>
            <small>&copy; {{ date('Y') }} Flowers. All rights reserved.</small>
        </div>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>