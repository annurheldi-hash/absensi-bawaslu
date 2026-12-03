<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- Tambahan Font Plus Jakarta Sans (Sama seperti pegawai) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --adm-side: #8b1118;          /* warna sidebar (marun) */
            --adm-line: rgba(255, 255, 255, .14);
            --adm-active: #82651f;        /* menu aktif */
            --adm-primary: #0e86d4;       /* tombol utama */
            --adm-primary-dark: #0b6fb0;
            --adm-gold: #ff9f55;          /* warna aksen emas/oranye */
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
        }

        /* ---------- Sidebar ---------- */
        .sidebar {
            align-self: flex-start;
            position: sticky;
            top: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow-y: auto;
            background: var(--adm-side);
            color: #fff;
        }

        /* UPDATE: Desain Brand disamakan dengan Navbar Pegawai */
        .sidebar-brand {
            display: flex;
            flex-direction: column;
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid var(--adm-line);
            text-decoration: none;
            line-height: 1.15;
        }

        .sidebar-brand .brand-name {
            color: #fff;
            font-size: 1.02rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .sidebar-brand .brand-sub {
            color: var(--adm-gold);
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sidebar-menu {
            padding: .9rem .6rem;
            gap: 2px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            padding: .6rem .9rem;
            border-radius: 8px;
            color: rgba(255, 255, 255, .88);
            font-size: .9rem;
            transition: background-color .2s ease, color .2s ease;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        .sidebar .nav-link.active {
            background: var(--adm-active);
            color: #fff;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            width: 1.25rem;
            margin-right: .7rem;
            text-align: center;
        }

        .sidebar-footer {
            margin: auto 0 0;
            padding: 1rem 1rem 1.25rem;
            border-top: 1px solid var(--adm-line);
        }

        .btn-logout-side {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .45rem .95rem;
            border: 1px solid rgba(0, 0, 0, .3);
            border-radius: 8px;
            background: rgba(0, 0, 0, .2);
            color: #fff;
            font-size: .85rem;
            font-weight: 600;
            transition: background-color .2s ease;
        }

        .btn-logout-side:hover,
        .btn-logout-side:focus-visible {
            background: rgba(0, 0, 0, .32);
        }

        /* ---------- Bar atas ---------- */
        .main-content {
            background: #f4f6f9;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: .7rem 1.25rem;
            background: #fff;
            border-bottom: 1px solid #e6eaf0;
        }

        .topbar-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
        }

        .topbar-title i {
            margin-right: .5rem;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .9rem;
            font-weight: 500;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid #e6eaf0;
        }

        .avatar-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--adm-active);
            color: #fff;
            font-weight: 600;
        }

        .page-body {
            padding: 1.25rem;
        }

        /* ---------- Komponen umum ---------- */
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: #fff;
            border-bottom: 2px solid #f0f0f0;
            font-weight: 600;
        }

        .btn-primary {
            background: var(--adm-primary);
            border: none;
        }

        .btn-primary:hover {
            background: var(--adm-primary-dark);
        }

        .btn-secondary {
            background: #64748b;
            border: none;
            color: #fff;
        }

        .btn-secondary:hover {
            background: #526074;
            color: #fff;
        }

        .btn-success {
            background: #27ae60;
            border: none;
        }

        .btn-success:hover {
            background: #229954;
        }

        .btn-danger {
            background: #e74c3c;
            border: none;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-warning {
            background: #f39c12;
            border: none;
            color: #fff;
        }

        .btn-warning:hover {
            background: #d68910;
            color: #fff;
        }

        .btn-info {
            background: #17a2b8;
            border: none;
            color: #fff;
        }

        .btn-info:hover {
            background: #138496;
            color: #fff;
        }

        .table th {
            background: #f8f9fa;
            font-weight: 600;
        }

        .alert {
            border-radius: 8px;
        }

        /* ---------- Layar kecil ---------- */
        @media (max-width: 767.98px) {
            .sidebar {
                position: static;
                align-self: stretch;
                height: auto;
            }

            .sidebar-footer {
                margin-top: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- ========== SIDEBAR ========== -->
        <aside class="col-md-2 col-lg-2 sidebar p-0">
            
            <!-- UPDATE: Brand diubah menjadi 2 baris -->
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <span class="brand-name">E-Presensi</span>
                <small class="brand-sub">Bawaslu Prov Kalsel</small>
            </a>

            <nav class="nav flex-column sidebar-menu">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pegawai.*') ? 'active' : '' }}"
                   href="{{ route('admin.pegawai.index') }}">
                    <i class="bi bi-people-fill" aria-hidden="true"></i> Pegawai
                </a>
                <a class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}"
                   href="{{ route('admin.absensi.index') }}">
                    <i class="bi bi-calendar-check-fill" aria-hidden="true"></i> Absensi
                </a>
                <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
                   href="{{ route('admin.laporan.index') }}">
                    <i class="bi bi-file-earmark-text-fill" aria-hidden="true"></i> Laporan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.setting.*') ? 'active' : '' }}"
                   href="{{ route('admin.setting.index') }}">
                    <i class="bi bi-gear-fill" aria-hidden="true"></i> Pengaturan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}"
                   href="{{ route('admin.profile.index') }}">
                    <i class="bi bi-person-circle" aria-hidden="true"></i> Profil
                </a>
            </nav>

            <form method="POST" action="{{ route('logout') }}" class="sidebar-footer">
                @csrf
                <button type="submit" class="btn-logout-side">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Logout
                </button>
            </form>
        </aside>

        <!-- ========== MAIN CONTENT ========== -->
        <main class="col-md-10 col-lg-10 main-content p-0">

            <!-- Bar atas -->
            <header class="topbar">
                <h5 class="topbar-title">
                    <i class="bi bi-folder2-open" aria-hidden="true"></i>@yield('title', 'Dashboard')
                </h5>

                <div class="topbar-user">
                    <span>
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>
                    @if(auth()->user()->foto_profil)
                        <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                             class="profile-avatar" alt="Foto Profil">
                    @else
                        <div class="profile-avatar avatar-initial">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    @endif
                </div>
            </header>

            <div class="page-body">

                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle"></i>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                <!-- Content -->
                @yield('content')

            </div>
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>