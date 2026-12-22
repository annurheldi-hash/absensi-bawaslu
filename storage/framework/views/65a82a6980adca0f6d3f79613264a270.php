
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Pegawai - Sistem Presensi</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --navy: #921318;
            --blue: #e62129;
            --paper: #ffffff;
            --ink: #273142;
            --muted: #697386;
            --line: #dce1e8;

            --sensi-maroon: #921318;
            --sensi-red: #c5222b;
            --sensi-ink: #252936;
            --sensi-muted: #747b89;
            --sensi-border: #e5e7eb;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            min-height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', sans-serif;
            color: var(--ink);
            background: #f2f3f5;
        }

        /* =========================================
           LAYOUT UTAMA — SEAMLESS LOGIN
           ========================================= */
        .login-shell {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 !important;

            width: 100%;
            height: 100vh;
            height: 100dvh;
            min-height: 0;

            padding: 12px !important;
            box-sizing: border-box;
            overflow: hidden;

            border-radius: 22px;
            background: #f2f3f5;
        }

        /* Panel branding */
        .brand-panel {
            position: relative;
            isolation: isolate;

            /* KUNCI AGAR LOGO DI TENGAH */
            display: flex;
            flex-direction: column;

            height: 100%;
            min-height: 0;
            box-sizing: border-box;
            overflow: hidden;

            padding: clamp(28px, 4vw, 58px);

            border-radius: 15px 0 0 15px !important;

            background:
                radial-gradient(
                    circle at 15% 15%,
                    rgba(255,255,255,.08),
                    transparent 36%
                ),
                linear-gradient(
                    145deg,
                    #a51c23 0%,
                    #921318 50%,
                    #690e14 100%
                );

            color: #fff;
        }

        /* Pola heksagon: lebih redup & fokus ke sudut kiri atas */
        .brand-panel::before {
            content: '';
            position: absolute;
            z-index: -1;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='52' height='90' viewBox='0 0 52 90'%3E%3Cpath d='M26 0V15L52 30V60L26 75V90M26 15L0 30V60L26 75' fill='none' stroke='%23ffffff' stroke-opacity='.20' stroke-width='1'/%3E%3C/svg%3E");
            background-size: 78px 135px;
            background-position: top left;
            -webkit-mask-image: radial-gradient(circle at 0% 0%, #000 0%, transparent 55%);
            mask-image: radial-gradient(circle at 0% 0%, #000 0%, transparent 55%);
            pointer-events: none;
        }

        /* Ornamen dekoratif lingkaran di kanan bawah */
        .brand-panel::after {
            content: "";
            position: absolute;
            z-index: -1;

            width: 350px;
            height: 350px;

            right: -160px;
            bottom: -170px;

            border: 1px solid rgba(255,255,255,.13);
            border-radius: 50%;

            box-shadow:
                0 0 0 35px rgba(255,255,255,.025),
                0 0 0 75px rgba(255,255,255,.018);

            pointer-events: none;
        }

        .brand-panel > * {
            position: relative;
            z-index: 1;
        }

        /* Judul Bawaslu */
        .brand-title {
            margin: 0;
            color: #fff;
            font-size: clamp(1.5rem, 2.2vw, 2rem);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -.035em;
        }

        .brand-title::after {
            content: '';
            display: block;
            width: 42px;
            height: 3px;
            margin-top: .75rem;
            border-radius: 2px;
            background: #e62129;
        }

        /* Logo: mengisi sisa tinggi panel & tepat di tengah */
        .logo-stage {
            flex: 1;
            min-height: 0;
            display: grid;
            place-items: center;
        }

        .logo-tile {
            width: min(40%, 310px);
            min-width: 190px;
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            padding: 1.8rem;
            border-radius: 15px !important;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .15);
            transition: transform .2s ease;
        }

        .logo-tile:hover {
            transform: translateY(-2px);
        }

        .logo-tile img {
            display: block;
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .logo-fallback {
            display: none;
            color: var(--navy);
            font-size: 4.5rem;
            line-height: 1;
        }

        /* Panel form */
        .form-panel {
            display: flex;
            align-items: center;
            justify-content: center;

            height: 100%;
            min-height: 0;
            box-sizing: border-box;
            overflow: hidden;

            padding: clamp(24px, 4vw, 58px);

            border-radius: 0 15px 15px 0 !important;

            background: #fff;
        }

        .login-wrap {
            width: 100%;
            max-width: 520px;
            margin: auto;
        }

        /* Sembunyikan link kembali atas */
        .back-link {
            display: none;
        }

        /* Kontainer form */
        .login-card {
            width: 100%;
            max-width: 410px;
            margin: auto;
            padding: 0;
            border: 0 !important;
            border-radius: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        /* Judul */
        .login-card h1,
        .login-card h2 {
            color: var(--sensi-ink);
            font-weight: 750;
            letter-spacing: -.6px;
        }

        .login-card h1 {
            margin: 0 0 .45rem;
            font-size: clamp(1.35rem, 1.7vw, 1.65rem);
            line-height: 1.3;
            text-align: center;
        }

        /* Deskripsi */
        .login-card p,
        .login-card .lead-text {
            color: var(--sensi-muted);
            margin: 0 0 1.65rem;
            font-size: .78rem;
            line-height: 1.5;
            text-align: center;
        }

        .login-card hr {
            margin: 0 0 1.5rem;
            border-color: var(--line);
            opacity: .5;
        }

        /* Label */
        .login-card .form-label {
            display: block;
            margin-bottom: 8px;
            color: #343946;
            font-size: 13px;
            font-weight: 650;
        }

        /* Jarak antar input */
        .login-card .mb-3 {
            margin-bottom: 17px !important;
        }

        /* Input group */
        .input-group {
            flex-wrap: nowrap;
            border-radius: 10px;
            transition: box-shadow .15s ease;
        }

        .input-group:focus-within {
            box-shadow: 0 0 0 3px rgba(146, 19, 24, .08);
        }

        .input-group .input-group-text,
        .input-group .form-control,
        .input-group .btn-toggle {
            min-height: 47px;
            padding: .65rem .85rem;
            border-color: var(--sensi-border);
            font-size: 14px;
        }

        .input-group .input-group-text {
            color: #7b8493;
            background: #fafbfc;
            border-right: 1px solid var(--sensi-border);
            border-radius: 10px 0 0 10px !important;
        }

        .input-group .form-control {
            min-width: 0;
            color: var(--sensi-ink);
            background: #fafbfc !important;
            border: 1px solid var(--sensi-border) !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            transition: border-color .2s ease, background .2s ease;
        }

        .input-group .form-control::placeholder {
            color: #9aa3b2;
            opacity: 1;
        }

        .input-group .form-control:focus {
            border-color: var(--sensi-maroon) !important;
            background: #fff !important;
            box-shadow: none !important;
        }

        /* Border merah input pertama (NIP) seperti pada gambar */
        .login-card form > .mb-3:first-of-type .input-group .input-group-text,
        .login-card form > .mb-3:first-of-type .input-group .form-control {
            border-color: #ff777d !important;
            background: #fff !important;
        }

        /* Tombol lihat password */
        .input-group .btn-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 47px;
            color: var(--sensi-muted);
            background: #fafbfc !important;
            border: 1px solid var(--sensi-border) !important;
            border-left: 0 !important;
            border-radius: 0 10px 10px 0 !important;
            cursor: pointer;
        }

        .input-group .btn-toggle:hover,
        .input-group .btn-toggle:focus-visible {
            color: #273142;
            background: #f8f9fb !important;
        }

        /* Ingat saya */
        .form-check {
            min-height: auto;
            margin-bottom: 1.25rem !important;
            padding-left: 1.5rem;
        }

        .form-check-input {
            width: .9rem;
            height: .9rem;
            margin-top: .15rem;
            margin-left: -1.5rem;
            border-color: #cbd2dc;
        }

        .form-check-input:checked {
            border-color: #e62129;
            background-color: #e62129;
        }

        .form-check-label {
            color: #778091 !important;
            font-size: .72rem !important;
            line-height: 1.4;
        }

        /* Tombol Masuk */
        .login-card .btn-masuk,
        .btn-masuk {
            --bs-btn-bg: #e62129;
            --bs-btn-border-color: #e62129;
            --bs-btn-hover-bg: #c91b22;
            --bs-btn-hover-border-color: #c91b22;
            --bs-btn-active-bg: #ad171d;
            --bs-btn-active-border-color: #ad171d;
            --bs-btn-disabled-bg: #e62129;
            --bs-btn-disabled-border-color: #e62129;
            --bs-btn-focus-shadow-rgb: 230, 33, 41;

            width: 100%;
            min-height: 48px;
            margin-top: 5px;
            padding: .7rem 1rem;
            border-radius: 10px !important;
            color: #fff !important;
            font-size: .82rem;
            font-weight: 600;
            box-shadow: 0 6px 16px rgba(230, 33, 41, .16);
            transition: opacity .2s ease, box-shadow .2s ease, background-color .2s ease, transform .2s ease;
        }

        .btn-masuk:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 20px rgba(230, 33, 41, .23);
        }

        .btn-masuk:disabled {
            opacity: .85;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Tombol kembali ke dashboard */
        .btn-back-dashboard {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            width: 100%;
            margin-top: 14px;
            padding: 11px 16px;

            color: #555;
            background: transparent;

            border: 1px solid #e2e2e2;
            border-radius: 10px;

            font-size: 13px;
            font-weight: 600;
            text-decoration: none;

            transition: all .25s ease;
        }

        .btn-back-dashboard:hover {
            color: #a80000;
            background: #fff8f8;
            border-color: #c90000;
            transform: translateY(-2px);
        }

        /* Pemisah */
        .divider-atau {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1.1rem 0;
            color: #9aa2af;
            font-size: .72rem;
        }

        .divider-atau::before,
        .divider-atau::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e8ed;
        }

        /* Tombol Admin / Pegawai */
        .btn-admin {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            min-height: 48px;
            padding: .65rem 1rem;
            border-color: var(--line);
            border-radius: 10px !important;
            color: #273142;
            font-size: .78rem;
            font-weight: 500;
            background: #fff;
        }

        .btn-admin:hover {
            border-color: #c5ccd7;
            color: #202938;
            background: #f7f8fa;
        }

        .text-danger.small {
            font-size: .75rem;
        }

        /* Spinner loading */
        .sensi-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            margin-right: 9px;
            vertical-align: -3px;

            border: 2px solid rgba(255, 255, 255, .35);
            border-top-color: #fff;
            border-radius: 50%;

            animation: sensiSpin .7s linear infinite;
        }

        @keyframes sensiSpin {
            to { transform: rotate(360deg); }
        }

        /* Animasi masuk */
        @keyframes sensiBrandEnter {
            from { opacity: 0; transform: translateX(-8px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        @keyframes sensiFormEnter {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .brand-panel {
            animation: sensiBrandEnter .4s ease both;
        }

        .login-card {
            animation: sensiFormEnter .45s ease .05s both;
        }

        /* =========================================
           RESPONSIVE — TABLET & HP
           ========================================= */
        @media (max-width: 768px) {
            .login-shell {
                grid-template-columns: 1fr;
                grid-template-rows: 30% 70%;
                height: 100vh;
                height: 100dvh;
                padding: 9px !important;
                border-radius: 17px;
            }

            .brand-panel {
                height: 100%;
                min-height: 0;
                flex-direction: row;
                align-items: center;
                gap: 1rem;
                padding: 18px 22px;
                border-radius: 12px 12px 0 0 !important;
            }

            .brand-title {
                font-size: 1.25rem;
            }

            .brand-title::after {
                width: 36px;
                margin-top: .55rem;
            }

            .logo-stage {
                flex: 0 0 auto;
                order: -1;
            }

            .logo-tile {
                width: 72px;
                min-width: 72px;
                padding: .65rem;
                border-radius: 12px !important;
            }

            .form-panel {
                height: 100%;
                min-height: 0;
                padding: 15px 22px;
                border-radius: 0 0 12px 12px !important;
            }

            .login-card {
                max-width: 430px;
            }

            .login-card .mb-3 {
                margin-bottom: 12px !important;
            }

            .login-card .form-label {
                margin-bottom: 6px;
            }

            .login-card .form-control,
            .input-group .input-group-text,
            .input-group .btn-toggle {
                min-height: 43px;
            }

            .login-card .btn-masuk {
                min-height: 44px;
            }
        }

        @media (max-width: 768px) and (max-height: 700px) {
            .login-shell {
                grid-template-rows: 25% 75%;
                padding: 7px !important;
            }

            .brand-panel {
                padding: 12px 18px;
            }

            .form-panel {
                padding: 10px 18px;
            }

            .login-card .mb-3 {
                margin-bottom: 9px !important;
            }

            .login-card .form-control,
            .input-group .input-group-text,
            .input-group .btn-toggle {
                min-height: 40px;
            }

            .login-card .btn-masuk {
                min-height: 41px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .brand-panel,
            .login-card {
                animation: none !important;
            }

            *, *::before, *::after {
                transition: none !important;
            }
        }
    </style>
</head>
<body>

<div class="login-shell">
    <!-- Panel Kiri (Identitas) -->
    <div class="brand-panel">
        <h1 class="brand-title">Sistem Presensi<br>Bawaslu Prov Kalsel</h1>
        <div class="logo-stage">
            <div class="logo-tile">
                <!-- Pastikan gambar logo ada di public/images/logo-bawaslu.png -->
                <img src="<?php echo e(asset('images/logo-bawaslu.png')); ?>" alt="Logo Bawaslu"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <i class="bi bi-shield-check logo-fallback" aria-hidden="true"></i>
            </div>
        </div>
    </div>

    <!-- Panel Kanan (Form Login Pegawai) -->
    <div class="form-panel">
        <div class="login-wrap">
            <a href="<?php echo e(url('/')); ?>" class="back-link">
                <i class="bi bi-arrow-left"></i> Kembali ke halaman utama
            </a>

            <div class="login-card">
                <h1>Selamat Datang</h1>
                <p class="lead-text">Silahkan masuk menggunakan NIP untuk melanjutkan</p>
                <hr>

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger py-2 small" role="alert">
                        <?php echo e($errors->first()); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('error')): ?>
                    <div class="alert alert-danger py-2 small" role="alert">
                        <?php echo e(session('error')); ?>

                    </div>
                <?php endif; ?>

                <?php if(session('status')): ?>
                    <div class="alert alert-success py-2 small" role="alert">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <!-- Form Login Pegawai -->
                <form method="POST" action="<?php echo e(route('pegawai.login.post')); ?>" autocomplete="on">
                    <?php echo csrf_field(); ?>

                    <!-- Input NIP -->
                    <div class="mb-3">
                        <label class="form-label" for="nip">NIP</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" id="nip" name="nip"
                                   class="form-control <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   placeholder="Masukkan NIP" value="<?php echo e(old('nip')); ?>"
                                   required autofocus autocomplete="username">
                        </div>
                        <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Input Password -->
                    <div class="mb-3">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password"
                                   class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   placeholder="Masukkan password" required autocomplete="current-password">
                            <span class="btn-toggle" style="cursor:pointer;" onclick="togglePassword()">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </span>
                        </div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- INGAT SAYA (Remember Me) -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                               <?php echo e(old('remember') ? 'checked' : ''); ?>>
                        <label class="form-check-label text-muted" for="remember">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Tombol Masuk -->
                    <button type="submit" class="btn btn-masuk w-100">Masuk</button>

                    <!-- Tombol Kembali ke Halaman Utama -->
                    <a href="<?php echo e(url('/')); ?>" class="btn-back-dashboard">
                        <span>←</span>
                        Kembali ke Halaman Utama
                    </a>

                    <div class="divider-atau">atau</div>

                    <!-- Tombol ke Login Admin -->
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-secondary btn-admin w-100">
                        <i class="bi bi-shield-lock me-1"></i> Masuk sebagai Admin
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
/* =========================================
   SENSI LOGIN JAVASCRIPT
   Password Toggle + Submit Loading
   ========================================= */
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.getElementById('toggleIcon');

    if (!passwordInput || !toggleIcon) return;

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        passwordInput.type = 'password';
        toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const loginForms = document.querySelectorAll('.login-shell form');

    loginForms.forEach(function (form) {
        const button = form.querySelector('button[type="submit"]');
        if (!button) return;

        const originalContent = button.innerHTML;

        function restoreButton() {
            button.disabled = false;
            button.innerHTML = originalContent;
            button.removeAttribute('aria-busy');
            form.dataset.loading = 'false';
        }

        form.addEventListener('submit', function (event) {
            if (form.dataset.loading === 'true') {
                event.preventDefault();
                return;
            }

            form.dataset.loading = 'true';
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
            button.innerHTML = `
                <span class="sensi-spinner"></span>
                Memproses...
            `;
        });

        window.addEventListener('pageshow', function () {
            restoreButton();
        });
    });
});
</script>

</body>
</html><?php /**PATH C:\xampp\htdocs\absensi\resources\views/pegawai/login.blade.php ENDPATH**/ ?>