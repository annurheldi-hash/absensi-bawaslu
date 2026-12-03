<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - Sistem Absensi Bawaslu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* Palet mengikuti mockup. Halaman Absensi dan Profil juga membaca variabel ini. */
        :root {
            --navy: #8b1118;        /* navbar dan elemen utama (marun) */
            --blue: #f26a21;        /* warna aksi: tombol utama, garis aksen (oranye) */
            --blue-dark: #d95a14;
            --paper: #eef1f6;       /* latar halaman */
            --ink: #1e293b;
            --muted: #64748b;
            --line: #e5e7eb;
            --gold: #d9b66a;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: var(--);
        }

        .page-main {
            flex: 1;
        }

        /* ---------- Navbar ---------- */
        .navbar-pegawai {
            padding-top: .7rem;
            padding-bottom: .7rem;
            border-bottom: 3px solid var(--blue);
            background-color: #8d1117 !important;
             box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .navbar-pegawai .brand {
            display: flex;
            flex-direction: column;
            margin-right: 1rem;
            padding: 0;
            line-height: 1.15;
        }

        .navbar-pegawai .brand-name {
            color: #fff;
            font-size: 1.02rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .navbar-pegawai .brand-sub {
            color: #ff9f55;
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .navbar-pegawai .navbar-nav {
            gap: .25rem;
        }

        .navbar-pegawai .navbar-nav .nav-link {
            display: flex;
            align-items: center;
            gap: .45rem;
            padding: .45rem .8rem;
            border-radius: .45rem;
            color: rgba(255, 255, 255, .9);
            font-size: .85rem;
            font-weight: 500;
            transition: background-color .15s ease, color .15s ease;
        }

        .navbar-pegawai .navbar-nav .nav-link:hover,
        .navbar-pegawai .navbar-nav .nav-link:focus-visible {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .navbar-pegawai .navbar-nav .nav-link.active {
            background: var(--ink);
            color: #fff;
            font-weight: 600;
        }

        .navbar-pegawai .nav-item form {
            margin: 0;
        }

        .navbar-pegawai .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            margin-left: .25rem;
            padding: .45rem .9rem;
            border: 1px solid rgba(0, 0, 0, .35);
            border-radius: .45rem;
            background: rgba(0, 0, 0, .18);
            color: #fff;
            font-size: .85rem;
            font-weight: 500;
            transition: background-color .15s ease;
        }

        .navbar-pegawai .btn-logout:hover,
        .navbar-pegawai .btn-logout:focus-visible {
            background: rgba(0, 0, 0, .3);
        }

        .navbar-pegawai .navbar-toggler {
            border-color: rgba(255, 255, 255, .45);
        }

        .navbar-pegawai .navbar-toggler:focus {
            box-shadow: 0 0 0 .2rem rgba(255, 255, 255, .3);
        }

        @media (max-width: 991.98px) {
            .navbar-pegawai .navbar-nav {
                padding-top: .75rem;
            }

            .navbar-pegawai .btn-logout {
                justify-content: center;
                width: 100%;
                margin: .5rem 0 0;
            }
        }

        /* ---------- Footer ---------- */
        .site-footer {
            padding: 1.25rem 0 1.5rem;
            color: var(--muted);
            font-size: .78rem;
            text-align: center;
        }

        .site-footer strong {
            color: var(--ink);
        }

        /* ---------- Warna komponen Bootstrap agar ikut palet ---------- */
        .btn-primary {
            --bs-btn-bg: var(--blue);
            --bs-btn-border-color: var(--blue);
            --bs-btn-hover-bg: var(--blue-dark);
            --bs-btn-hover-border-color: var(--blue-dark);
            --bs-btn-active-bg: #bf4f10;
            --bs-btn-active-border-color: #bf4f10;
            --bs-btn-disabled-bg: var(--blue);
            --bs-btn-disabled-border-color: var(--blue);
            --bs-btn-focus-shadow-rgb: 242, 106, 33;
        }

        .form-control:focus,
        .form-select:focus,
        .form-check-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem rgba(242, 106, 33, .2);
        }

        .form-check-input:checked {
            background-color: var(--blue);
            border-color: var(--blue);
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-pegawai">
        <div class="container">
            <a class="navbar-brand brand" href="<?php echo e(route('pegawai.dashboard')); ?>">
                <strong class="brand-name">E-Presensi</strong>
                <small class="brand-sub">Bawaslu Prov Kalsel</small>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNav" aria-controls="navbarNav"
                    aria-expanded="false" aria-label="Buka menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('pegawai.dashboard') ? 'active' : ''); ?>"
                           href="<?php echo e(route('pegawai.dashboard')); ?>"
                           <?php if(request()->routeIs('pegawai.dashboard')): ?> aria-current="page" <?php endif; ?>>
                            <i class="bi bi-grid-1x2" aria-hidden="true"></i> Dashboard
                        </a>
                    </li>
                    
                    <!-- MENU BARU: RIWAYAT -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('pegawai.riwayat.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('pegawai.riwayat.index')); ?>"
                           <?php if(request()->routeIs('pegawai.riwayat.*')): ?> aria-current="page" <?php endif; ?>>
                            <i class="bi bi-clock-history" aria-hidden="true"></i> Riwayat
                        </a>
                    </li>
                    <!-- END MENU BARU -->

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('pegawai.profile.*') ? 'active' : ''); ?>"
                           href="<?php echo e(route('pegawai.profile.index')); ?>"
                           <?php if(request()->routeIs('pegawai.profile.*')): ?> aria-current="page" <?php endif; ?>>
                            <i class="bi bi-person" aria-hidden="true"></i> Profil
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="<?php echo e(route('pegawai.logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-logout">
                                <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="page-main">
        <div class="container mt-4 pb-4">
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            &copy; <?php echo e(now()->year); ?> <strong>Badan Pengawas Pemilihan Umum.</strong> Sistem Absensi Berbasis Wajah &amp; GPS.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\xampp\htdocs\absensi\resources\views/layouts/pegawai.blade.php ENDPATH**/ ?>