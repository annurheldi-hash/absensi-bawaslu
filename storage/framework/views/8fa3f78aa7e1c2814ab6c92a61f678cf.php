<?php $__env->startSection('title', 'Dashboard Pegawai'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusText = $status ?? 'Belum absen';
    $state = $statusText === 'Belum absen'
        ? 'belum'
        : ($statusText === 'Sudah Check-In, belum Check-Out' ? 'masuk' : 'selesai');
    $stateIcon = ['belum' => 'bi-clock', 'masuk' => 'bi-clock-history', 'selesai' => 'bi-check-circle'][$state];

    // Pengaturan jam masuk dan toleransi, dipakai untuk menentukan kolom Keterangan
    $setting = \App\Models\Setting::first();
    $jamMasuk = $setting ? \Carbon\Carbon::parse($setting->jam_masuk)->format('H:i:s') : null;
    $toleransi = $setting ? (int) $setting->toleransi_keterlambatan : 0;
?>

<style>
    /* Palet mengikuti mockup. Ubah nilai di sini jika warna ingin disesuaikan. */
    .dash {
        --navy: #8b1118;        /* kartu sambutan (marun) */
        --accent: #f26a21;      /* tombol dan garis aksen (oranye) */
        --accent-dark: #d95a14;
        --gold: #b8860b;        /* label kecil di kartu sambutan */
        --ink: #1e293b;
        --muted: #64748b;
        --line: #e8ebf0;
        --head: #1b2333;       /* baris judul tabel */
        --paper: #f8fafc;
        color: var(--ink);
    }

    /* ---------- Kartu sambutan ---------- */
    .dash .hero {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1.25rem;
        padding: 1.5rem 1.75rem;
        border-left: 5px solid var(--accent);
        border-radius: 12px;
        background: var(--navy);
        color: #fff;
    }

    .dash .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        margin-bottom: .6rem;
        padding: .2rem .65rem;
        border-radius: 999px;
        background: var(--gold);
        color: #fff;
        font-size: .62rem;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .dash .hero h1 {
        margin: 0 0 .35rem;
        font-size: clamp(1.35rem, 2.4vw, 1.75rem);
        font-weight: 700;
        line-height: 1.2;
    }

    .dash .hero-date {
        display: flex;
        align-items: center;
        gap: .4rem;
        margin: 0;
        font-size: .82rem;
        opacity: .8;
    }

    .dash .btn-presensi {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .7rem 1.3rem;
        border: 0;
        border-radius: .55rem;
        background: var(--accent);
        color: #fff;
        font-size: .92rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .15s ease, transform .15s ease;
    }

    .dash .btn-presensi:hover {
        background: var(--accent-dark);
        color: #fff;
        transform: translateY(-1px);
    }

    .dash .btn-presensi:focus-visible {
        outline: 3px solid #fff;
        outline-offset: 3px;
    }

    .dash .btn-presensi.is-out {
        background: #fff;
        color: var(--navy);
    }

    .dash .btn-presensi.is-out:hover {
        background: #f3f4f6;
        color: var(--navy);
    }

    .dash .btn-presensi.is-done {
        background: rgba(255, 255, 255, .18);
        color: #fff;
        cursor: default;
        pointer-events: none;
    }

    /* ---------- Kartu status hari ini ---------- */
    .dash .status-card {
        --st: #f26a21;
        --st-soft: #fff1e8;
        --st-line: #fbcfb3;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .9rem;
        margin-top: 1rem;
        padding: 1rem 1.25rem;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .dash .status-card.state-masuk {
        --st: #d99a06;
        --st-soft: #fdf3d6;
        --st-line: #f3dc9c;
    }

    .dash .status-card.state-selesai {
        --st: #16a34a;
        --st-soft: #e3f6ea;
        --st-line: #b4e3c4;
    }

    .dash .status-bar {
        flex: none;
        width: 4px;
        height: 38px;
        border-radius: 2px;
        background: var(--st);
    }

    .dash .status-icon {
        display: grid;
        place-items: center;
        flex: none;
        width: 40px;
        height: 40px;
        border: 1px solid var(--st-line);
        border-radius: 50%;
        background: var(--st-soft);
        color: var(--st);
        font-size: 1.1rem;
    }

    .dash .status-label {
        display: block;
        color: var(--muted);
        font-size: .66rem;
        font-weight: 600;
        letter-spacing: .05em;
        text-transform: uppercase;
    }

    .dash .status-value {
        display: block;
        font-size: 1.3rem;
        font-weight: 700;
        line-height: 1.25;
    }

    .dash .status-note {
        display: flex;
        align-items: center;
        gap: .4rem;
        margin-left: auto;
        color: var(--muted);
        font-size: .8rem;
    }

    .dash .status-note i {
        color: #dc2626;
    }

    /* ---------- Riwayat presensi ---------- */
    .dash .panel {
        margin-top: 1rem;
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .dash .panel-head {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .9rem 1.25rem;
    }

    .dash .panel-head i {
        color: var(--accent);
    }

    .dash .panel-head h2 {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
    }

    .dash .tabel-wrap {
        overflow-x: auto;
    }

    .dash .tabel-riwayat {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .dash .tabel-riwayat th {
        padding: .75rem 1.25rem;
        background: var(--head);
        color: #fff;
        font-size: .68rem;
        font-weight: 600;
        letter-spacing: .05em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .dash .tabel-riwayat td {
        padding: .85rem 1.25rem;
        border-bottom: 1px solid #f0f2f5;
        font-size: .9rem;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .dash .tabel-riwayat tbody tr:last-child td {
        border-bottom: 0;
    }

    .dash .tabel-riwayat tbody tr:hover td {
        background: var(--paper);
    }

    .dash .tabel-riwayat .tengah {
        text-align: center;
    }

    .dash .pill {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .2rem .65rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 600;
    }

    .dash .pill-selesai { background: #e0f7e7; color: #15803d; }
    .dash .pill-belum   { background: #fef3c7; color: #92400e; }
    .dash .pill-tepat   { background: #15803d; color: #fff; }
    .dash .pill-telat   { background: #d97706; color: #fff; }
    .dash .pill-lain    { background: #e5e7eb; color: #374151; }

    .dash .kosong {
        padding: 2rem 1.25rem;
        text-align: center;
        opacity: .7;
    }

    @media (max-width: 575.98px) {
        .dash .hero {
            padding: 1.25rem;
        }

        .dash .hero-action,
        .dash .hero-action .btn-presensi {
            width: 100%;
            justify-content: center;
        }

        .dash .status-note {
            width: 100%;
            margin-left: 0;
        }

        .dash .tabel-riwayat th,
        .dash .tabel-riwayat td {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dash * {
            transition: none !important;
        }
    }
</style>

<div class="dash">

    
    <section class="hero">
        <div>
            <span class="hero-badge">
                <i class="bi bi-shield-check" aria-hidden="true"></i> Badan Pengawas Pemilihan Umum
            </span>
            <h1>Selamat Datang, <?php echo e(auth()->user()->name); ?></h1>
            <p class="hero-date">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                <?php echo e(now()->locale('id')->translatedFormat('l, d F Y')); ?>

            </p>
        </div>

        <div class="hero-action">
            <?php if($state === 'belum'): ?>
                <a href="<?php echo e(route('pegawai.absensi.index')); ?>" class="btn-presensi">
                    <i class="bi bi-camera-fill" aria-hidden="true"></i> Presensi Masuk
                </a>
            <?php elseif($state === 'masuk'): ?>
                <a href="<?php echo e(route('pegawai.absensi.index')); ?>" class="btn-presensi is-out">
                    <i class="bi bi-camera-fill" aria-hidden="true"></i> Presensi Keluar
                </a>
            <?php else: ?>
                <span class="btn-presensi is-done" aria-disabled="true">
                    <i class="bi bi-check-circle" aria-hidden="true"></i> Presensi Selesai
                </span>
            <?php endif; ?>
        </div>
    </section>

    
    <section class="status-card state-<?php echo e($state); ?>">
        <span class="status-bar" aria-hidden="true"></span>
        <span class="status-icon" aria-hidden="true"><i class="bi <?php echo e($stateIcon); ?>"></i></span>
        <div>
            <span class="status-label">Status kehadiran hari ini</span>
            <span class="status-value"><?php echo e($statusText); ?></span>
        </div>
        <div class="status-note">
            <i class="bi bi-geo-alt-fill" aria-hidden="true"></i> Terverifikasi GPS &amp; Face Recognition
        </div>
    </section>

    
    <section class="panel">
        <div class="panel-head">
            <i class="bi bi-calendar-check" aria-hidden="true"></i>
            <h2>Riwayat Presensi (7 Hari Terakhir)</h2>
        </div>

        <div class="tabel-wrap">
            <table class="tabel-riwayat">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Check-In</th>
                        <th>Jam Check-Out</th>
                        <th class="tengah">Status</th>
                        <th class="tengah">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $histories ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            // Memakai kolom status jika ada; jika tidak, dihitung dari jam check-in
                            // dibanding jam masuk + toleransi di Pengaturan.
                            $ket = $h->status ?? null;
                            $mulai = $jamMasuk ? $h->check_in_time->clone()->setTimeFromTimeString($jamMasuk) : null;

                            if (!$ket && $mulai) {
                                $ket = $h->check_in_time->greaterThan($mulai->clone()->addMinutes($toleransi))
                                    ? 'Terlambat' : 'Hadir';
                            }

                            // Lama keterlambatan dihitung dari jam masuk (bukan dari akhir toleransi)
                            $teksTelat = null;
                            if ($ket === 'Terlambat' && $mulai) {
                                $menit = max(0, intdiv($h->check_in_time->getTimestamp() - $mulai->getTimestamp(), 60));
                                $jam = intdiv($menit, 60);
                                $sisa = $menit % 60;

                                if ($menit < 1) {
                                    $teksTelat = 'kurang dari 1 menit';
                                } else {
                                    $teksTelat = trim(($jam ? $jam . ' jam ' : '') . ($sisa ? $sisa . ' menit' : ''));
                                }
                            }
                        ?>
                        <tr>
                            <td><?php echo e($h->check_in_time->format('d-m-Y')); ?></td>
                            <td><?php echo e($h->check_in_time->format('H:i:s')); ?></td>
                            <td><?php echo e($h->check_out_time ? $h->check_out_time->format('H:i:s') : '-'); ?></td>
                            <td class="tengah">
                                <?php if($h->check_out_time): ?>
                                    <span class="pill pill-selesai"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Selesai</span>
                                <?php else: ?>
                                    <span class="pill pill-belum"><i class="bi bi-clock-fill" aria-hidden="true"></i> Belum Check-Out</span>
                                <?php endif; ?>
                            </td>
                            <td class="tengah">
                                <?php if($ket === 'Terlambat'): ?>
                                    <span class="pill pill-telat">Terlambat<?php echo e($teksTelat ? ' ' . $teksTelat : ''); ?></span>
                                <?php elseif($ket === 'Hadir'): ?>
                                    <span class="pill pill-tepat">Tepat Waktu</span>
                                <?php elseif($ket): ?>
                                    <span class="pill pill-lain"><?php echo e($ket); ?></span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="kosong">Belum ada riwayat presensi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pegawai', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\absensi\resources\views/pegawai/dashboard.blade.php ENDPATH**/ ?>