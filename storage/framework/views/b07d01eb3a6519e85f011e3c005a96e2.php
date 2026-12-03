
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - Sistem Absensi Bawaslu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --navy: #8b1118;      /* panel kiri (marun, sama dengan sidebar admin) */
            --blue: #E62129;      /* warna aksi: tombol Masuk, garis aksen, sorot fokus */
            --blue-dark: #c71a21;
            --paper: #fafafa;     /* latar panel kanan */
            --ink: #1f2937;
            --muted: #6b7280;
            --line: #e5e7eb;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: #fff;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        }

        /* ---------- Panel kiri: identitas ---------- */
        .brand-panel {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            padding: 3rem 3.5rem;
            background-color: var(--navy);
            color: #fff;
        }

        /* Hiasan segi enam tipis di sudut kiri atas */
        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='52' height='90' viewBox='0 0 52 90'%3E%3Cpath d='M26 0V15L52 30V60L26 75V90M26 15L0 30V60L26 75' fill='none' stroke='%23ffffff' stroke-opacity='.16'/%3E%3C/svg%3E");
            background-size: 84px 146px;
            -webkit-mask-image: radial-gradient(circle at 0% 0%, #000 0%, transparent 42%);
            mask-image: radial-gradient(circle at 0% 0%, #000 0%, transparent 42%);
            pointer-events: none;
        }

        .brand-panel > * {
            position: relative;
            z-index: 1;
        }

        .brand-title {
            margin: 0;
            font-size: clamp(1.75rem, 3vw, 2.4rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.01em;
        }

        /* Garis merah pendek di bawah judul */
        .brand-title::after {
            content: '';
            display: block;
            width: 44px;
            height: 3px;
            margin-top: 1rem;
            background: #d9b66a;
        }

        .logo-stage {
            flex: 1;
            display: grid;
            place-items: center;
        }

        .logo-tile {
            display: grid;
            place-items: center;
            width: min(300px, 62%);
            aspect-ratio: 1;
            padding: 2rem;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 14px 30px rgba(0, 0, 0, .25);
        }

        .logo-tile img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .logo-fallback {
            display: none;
            color: var(--navy);
            font-size: 5rem;
            line-height: 1;
        }

        /* ---------- Panel kanan: form ---------- */
        .form-panel {
            display: grid;
            place-items: center;
            padding: 2rem 1.25rem;
            background: var(--paper);
        }

        .login-wrap {
            width: 100%;
            max-width: 420px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            margin-bottom: .9rem;
            padding: .25rem .1rem;
            border-radius: .35rem;
            color: var(--ink);
            font-size: .9rem;
            font-weight: 500;
            text-decoration: none;
        }

        .back-link i {
            transition: transform .15s ease;
        }

        .back-link:hover {
            color: var(--navy);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .back-link:hover i {
            transform: translateX(-3px);
        }

        .back-link:focus-visible {
            outline: 2px solid var(--navy);
            outline-offset: 2px;
        }

        .login-card {
            padding: 2rem;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
        }

        .login-card h1 {
            margin: 0 0 .35rem;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
        }

        .login-card .lead-text {
            margin: 0 0 1.5rem;
            color: var(--muted);
            font-size: .85rem;
            text-align: center;
        }

        .form-label {
            margin-bottom: .4rem;
            font-size: .82rem;
            font-weight: 600;
        }

        /* Kolom isian: ikon di dalam kotak, sorot merah saat fokus */
        .field {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: 0 .85rem;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .field:focus-within {
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem rgba(230, 33, 41, .15);
        }

        .field > i {
            color: #94a3b8;
        }

        .field input {
            flex: 1;
            min-width: 0;
            padding: .7rem 0;
            border: 0;
            outline: 0;
            background: transparent;
            color: var(--ink);
            font-size: .92rem;
        }

        .field input::placeholder {
            color: #9ca3af;
        }

        .field input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #fff inset;
        }

        .field-toggle {
            padding: .25rem;
            border: 0;
            border-radius: .35rem;
            background: transparent;
            color: #94a3b8;
            line-height: 1;
        }

        .field-toggle:hover,
        .field-toggle:focus-visible {
            color: var(--ink);
        }

        .form-check-input:checked {
            background-color: var(--blue);
            border-color: var(--blue);
        }

        .form-check-input:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem rgba(230, 33, 41, .2);
        }

        /* Warna tombol lewat variabel Bootstrap agar hover/aktif tetap merah */
        .btn-masuk {
            --bs-btn-bg: var(--blue);
            --bs-btn-border-color: var(--blue);
            --bs-btn-hover-bg: var(--blue-dark);
            --bs-btn-hover-border-color: var(--blue-dark);
            --bs-btn-active-bg: #a8151b;
            --bs-btn-active-border-color: #a8151b;
            --bs-btn-disabled-bg: var(--blue);
            --bs-btn-disabled-border-color: var(--blue);
            --bs-btn-focus-shadow-rgb: 230, 33, 41;
            padding: .7rem 1rem;
            border-radius: 8px;
            font-weight: 600;
        }

        .divider-atau {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1.25rem 0;
            color: var(--muted);
            font-size: .8rem;
        }

        .divider-atau::before,
        .divider-atau::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--line);
        }

        .btn-alt {
            padding: .65rem 1rem;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            color: var(--ink);
            font-weight: 500;
        }

        .btn-alt:hover,
        .btn-alt:focus-visible {
            border-color: #cbd5e1;
            background: var(--paper);
            color: var(--ink);
        }

        /* ---------- Layar kecil ---------- */
        @media (max-width: 991.98px) {
            .login-shell {
                grid-template-columns: 1fr;
                grid-template-rows: auto 1fr;
            }

            .brand-panel {
                flex-direction: row;
                align-items: center;
                gap: 1rem;
                padding: 1.25rem;
            }

            .brand-title {
                font-size: 1.25rem;
            }

            .brand-title::after {
                width: 36px;
                height: 3px;
                margin-top: .6rem;
            }

            .logo-stage {
                flex: 0 0 auto;
                order: -1;
            }

            .logo-tile {
                width: 64px;
                padding: .6rem;
                border-radius: 14px;
            }

            .logo-fallback {
                font-size: 2rem;
            }

            .form-panel {
                align-items: start;
                padding-top: 1.5rem;
            }

            .login-card {
                padding: 1.5rem 1.25rem;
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
<main class="login-shell">

    
    <section class="brand-panel">
        <h2 class="brand-title">Sistem Absensi<br>Bawaslu Prov Kalsel</h2>

        <div class="logo-stage">
            <div class="logo-tile">
                
                <img src="<?php echo e(asset('images/logo-bawaslu.png')); ?>" alt="Logo Bawaslu"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <i class="bi bi-shield-check logo-fallback" aria-hidden="true"></i>
            </div>
        </div>
    </section>

    
    <section class="form-panel">
        <div class="login-wrap">
            <a href="<?php echo e(url('/')); ?>" class="back-link">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>Kembali ke halaman utama
            </a>

            <div class="login-card">
                <h1>Selamat Datang</h1>
                <p class="lead-text">Silakan masuk menggunakan email untuk melanjutkan</p>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger py-2" role="alert">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('status')): ?>
                    <div class="alert alert-success py-2" role="alert">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <form id="loginForm" action="<?php echo e(route('login')); ?>" method="POST" novalidate>
                    <?php echo csrf_field(); ?>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="field">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input type="email" id="email" name="email"
                                   placeholder="Masukkan email" value="<?php echo e(old('email')); ?>"
                                   autocomplete="username" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="field">
                            <i class="bi bi-lock" aria-hidden="true"></i>
                            <input type="password" id="password" name="password"
                                   placeholder="Masukkan password" autocomplete="current-password" required>
                            <button type="button" id="togglePassword" class="field-toggle"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                               <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-primary btn-masuk w-100">Masuk</button>
                </form>

                <div class="divider-atau">atau</div>

                <a href="<?php echo e(route('pegawai.login')); ?>" class="btn btn-alt w-100">
                    <i class="bi bi-person-badge me-2" aria-hidden="true"></i>Masuk sebagai Pegawai
                </a>
            </div>
        </div>
    </section>
</main>

<script>
    // Tampilkan / sembunyikan password
    const passwordInput = document.getElementById('password');
    const toggleBtn = document.getElementById('togglePassword');

    toggleBtn.addEventListener('click', () => {
        const show = passwordInput.type === 'password';
        passwordInput.type = show ? 'text' : 'password';
        toggleBtn.setAttribute('aria-pressed', String(show));
        toggleBtn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        toggleBtn.innerHTML = show
            ? '<i class="bi bi-eye-slash" aria-hidden="true"></i>'
            : '<i class="bi bi-eye" aria-hidden="true"></i>';
    });

    // Cegah klik ganda saat form sedang dikirim
    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Memproses...';
    });

    // Kembalikan tombol jika pengguna menekan "Back" di browser
    window.addEventListener('pageshow', () => {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Masuk';
    });
</script>
</body>
</html><?php /**PATH C:\xampp\htdocs\absensi\resources\views/auth/login.blade.php ENDPATH**/ ?>