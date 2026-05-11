<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Katalog ATK | BTN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('image/logoBTN.png') }}" alt="Logo BTN">
        <div class="sidebar-subtitle">E-Katalog Alat Tulis Kantor</div>
    </div>

    @if(auth()->user()->isAdmin())
        <div class="sidebar-section">Menu Admin</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a class="nav-link {{ request()->routeIs('admin.barang*') ? 'active' : '' }}" href="{{ route('admin.barang.index') }}">
                <i class="bi bi-archive"></i> Data Barang
            </a>
            <a class="nav-link {{ request()->routeIs('admin.permintaan*') ? 'active' : '' }}" href="{{ route('admin.permintaan.index') }}">
                <i class="bi bi-clipboard-check"></i> Permintaan
            </a>
            <a class="nav-link {{ request()->routeIs('admin.riwayat-stok*') ? 'active' : '' }}" href="{{ route('admin.riwayat-stok.index') }}">
                <i class="bi bi-bar-chart-line"></i> Riwayat Stok
            </a>
            <a class="nav-link {{ request()->routeIs('admin.user*') ? 'active' : '' }}" href="{{ route('admin.user.index') }}">
                <i class="bi bi-people"></i> Kelola User
            </a>
        </nav>
    @else
        <div class="sidebar-section">Menu</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('user.katalog') ? 'active' : '' }}" href="{{ route('user.katalog') }}">
                <i class="bi bi-grid"></i> Katalog ATK
            </a>
            <a class="nav-link {{ request()->routeIs('user.permintaan*') ? 'active' : '' }}" href="{{ route('user.permintaan.index') }}">
                <i class="bi bi-send"></i> Permintaan Saya
            </a>
        </nav>
    @endif

    <div class="sidebar-footer">
        <div class="p-3 rounded-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="rounded-circle bg-white d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="bi bi-person-fill text-primary fs-5"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="user-name text-truncate" title="{{ auth()->user()->username }}">{{ auth()->user()->username }}</div>
                    <!-- <div class="user-info text-truncate small" style="font-size: 0.65rem;">{{ auth()->user()->nama_bidang }}</div> -->
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm w-100 rounded-pill fw-bold" style="background:rgba(255,255,255,0.15); color:#fff; border:1px solid rgba(255,255,255,0.25); font-size: 0.75rem;">
                    <i class="bi bi-power me-1"></i> LOGOUT
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Topbar -->
<div class="topbar">
    <span class="topbar-title me-2">PT Bank Tabungan Negara (Persero) Tbk</span>
    <span class="topbar-badge">{{ auth()->user()->isAdmin() ? 'Admin' : 'User / Bidang' }}</span>
    <div class="topbar-accent"></div>
</div>

<!-- Main -->
<main class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm">
            <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
