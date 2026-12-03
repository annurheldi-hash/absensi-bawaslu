@extends('layouts.pegawai')

@section('title', 'Riwayat Presensi')

@section('content')
@php
    $hariIni = now()->toDateString();
    $bulanLalu = now()->subMonthNoOverflow();

    // Pilihan cepat rentang tanggal
    $preset = [
        '7 hari terakhir'  => [now()->subDays(6)->toDateString(), $hariIni],
        '30 hari terakhir' => [now()->subDays(29)->toDateString(), $hariIni],
        'Bulan ini'        => [now()->startOfMonth()->toDateString(), $hariIni],
        'Bulan lalu'       => [$bulanLalu->copy()->startOfMonth()->toDateString(), $bulanLalu->copy()->endOfMonth()->toDateString()],
    ];

    $adaFilter = $dari || $sampai;
    $fmt = fn ($tgl) => \Carbon\Carbon::parse($tgl)->locale('id')->translatedFormat('d F Y');
@endphp

<div class="riwayat">

    {{-- Judul halaman --}}
    <div class="rw-top">
        <div>
            <h1 class="rw-title"><i class="bi bi-clock-history" aria-hidden="true"></i> Riwayat Presensi</h1>
            <p class="rw-sub">Lihat presensi Anda berdasarkan rentang tanggal.</p>
        </div>
        <a href="{{ route('pegawai.dashboard') }}" class="btn-kembali">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke Dashboard
        </a>
    </div>

    {{-- Filter tanggal --}}
    <section class="filter-card">
        <form method="GET" action="{{ route('pegawai.riwayat.index') }}" class="filter-form">
            <div class="filter-field">
                <label for="dari">Dari tanggal</label>
                <input type="date" id="dari" name="dari" value="{{ old('dari', $dari) }}" max="{{ $hariIni }}"
                       class="form-control @error('dari') is-invalid @enderror">
                @error('dari')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="filter-field">
                <label for="sampai">Sampai tanggal</label>
                <input type="date" id="sampai" name="sampai" value="{{ old('sampai', $sampai) }}" max="{{ $hariIni }}"
                       class="form-control @error('sampai') is-invalid @enderror">
                @error('sampai')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn-terapkan">
                    <i class="bi bi-funnel" aria-hidden="true"></i> Terapkan
                </button>
                @if($adaFilter)
                    <a href="{{ route('pegawai.riwayat.index') }}" class="btn-reset">Reset</a>
                @endif
            </div>
        </form>

        <div class="chips">
            <span class="chips-label">Pilih cepat:</span>
            @foreach($preset as $label => [$d, $s])
                <a href="{{ route('pegawai.riwayat.index', ['dari' => $d, 'sampai' => $s]) }}"
                   class="chip {{ $dari === $d && $sampai === $s ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
    </section>

    {{-- Ringkasan hasil --}}
    <p class="hasil-info">
        Menampilkan <strong>{{ $riwayat->total() }}</strong> presensi
        @if($dari && $sampai)
            pada <strong>{{ $fmt($dari) }}</strong> sampai <strong>{{ $fmt($sampai) }}</strong>
        @elseif($dari)
            sejak <strong>{{ $fmt($dari) }}</strong>
        @elseif($sampai)
            sampai <strong>{{ $fmt($sampai) }}</strong>
        @else
            (semua tanggal)
        @endif
    </p>

    {{-- Tabel riwayat --}}
    <section class="panel">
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
                    @forelse($riwayat as $a)
                        <tr>
                            <td>{{ $a->check_in_time->locale('id')->translatedFormat('l, d-m-Y') }}</td>
                            <td>{{ $a->check_in_time->format('H:i:s') }}</td>
                            <td>{{ $a->check_out_time ? $a->check_out_time->format('H:i:s') : '-' }}</td>
                            <td class="tengah">
                                @if($a->check_out_time)
                                    <span class="pill pill-selesai"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Selesai</span>
                                @else
                                    <span class="pill pill-belum"><i class="bi bi-clock-fill" aria-hidden="true"></i> Belum Check-Out</span>
                                @endif
                            </td>
                            <td class="tengah">
                                @if($a->ket_label === 'Terlambat')
                                    <span class="pill pill-telat">Terlambat{{ $a->teks_telat ? ' ' . $a->teks_telat : '' }}</span>
                                @elseif($a->ket_label === 'Hadir')
                                    <span class="pill pill-tepat">Tepat Waktu</span>
                                @elseif($a->ket_label)
                                    <span class="pill pill-lain">{{ $a->ket_label }}</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kosong">
                                @if($adaFilter)
                                    Tidak ada presensi pada rentang tanggal ini.
                                    <a href="{{ route('pegawai.riwayat.index') }}">Tampilkan semua</a>
                                @else
                                    Belum ada riwayat presensi.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Pindah halaman --}}
    @if($riwayat->hasPages())
        <nav class="pager" aria-label="Halaman riwayat">
            @if($riwayat->onFirstPage())
                <span class="pager-btn is-disabled"><i class="bi bi-chevron-left" aria-hidden="true"></i> Sebelumnya</span>
            @else
                <a href="{{ $riwayat->previousPageUrl() }}" class="pager-btn"><i class="bi bi-chevron-left" aria-hidden="true"></i> Sebelumnya</a>
            @endif

            <span class="pager-info">Halaman {{ $riwayat->currentPage() }} dari {{ $riwayat->lastPage() }}</span>

            @if($riwayat->hasMorePages())
                <a href="{{ $riwayat->nextPageUrl() }}" class="pager-btn">Berikutnya <i class="bi bi-chevron-right" aria-hidden="true"></i></a>
            @else
                <span class="pager-btn is-disabled">Berikutnya <i class="bi bi-chevron-right" aria-hidden="true"></i></span>
            @endif
        </nav>
    @endif

</div>
@endsection

@push('styles')
<style>
    .riwayat {
        --accent: #f26a21;
        --accent-dark: #d95a14;
        --ink: #1e293b;
        --muted: #64748b;
        --line: #e8ebf0;
        --head: #1b2333;
        --paper: #f8fafc;
        color: var(--ink);
    }

    /* ---------- Judul ---------- */
    .riwayat .rw-top {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
    }

    .riwayat .rw-title {
        display: flex;
        align-items: center;
        gap: .6rem;
        margin: 0;
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .riwayat .rw-title i {
        color: var(--accent);
    }

    .riwayat .rw-sub {
        margin: .35rem 0 0;
        color: var(--muted);
        font-size: .85rem;
    }

    .riwayat .btn-kembali {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .5rem .95rem;
        border: 1px solid var(--line);
        border-radius: .55rem;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .05);
        color: var(--ink);
        font-size: .82rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .riwayat .btn-kembali:hover {
        border-color: #cbd5e1;
        background: var(--paper);
        color: var(--ink);
    }

    /* ---------- Filter ---------- */
    .riwayat .filter-card {
        margin-top: 1.25rem;
        padding: 1.1rem 1.25rem;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .riwayat .filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 1rem;
    }

    .riwayat .filter-field {
        flex: 1 1 180px;
        max-width: 240px;
    }

    .riwayat .filter-field label {
        margin-bottom: .35rem;
        color: var(--muted);
        font-size: .78rem;
        font-weight: 600;
    }

    .riwayat .filter-field .form-control {
        padding: .55rem .75rem;
        border-color: #dbe2ec;
        border-radius: 8px;
        font-size: .9rem;
    }

    .riwayat .filter-actions {
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .riwayat .btn-terapkan {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        padding: .6rem 1.1rem;
        border: 0;
        border-radius: 8px;
        background: var(--accent);
        color: #fff;
        font-size: .88rem;
        font-weight: 600;
        cursor: pointer;
        transition: background-color .15s ease;
    }

    .riwayat .btn-terapkan:hover {
        background: var(--accent-dark);
    }

    .riwayat .btn-reset {
        color: var(--muted);
        font-size: .85rem;
        font-weight: 600;
        text-decoration: none;
    }

    .riwayat .btn-reset:hover {
        color: var(--ink);
        text-decoration: underline;
    }

    .riwayat .chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .5rem;
        margin-top: 1rem;
        padding-top: .9rem;
        border-top: 1px solid var(--line);
    }

    .riwayat .chips-label {
        color: var(--muted);
        font-size: .78rem;
        font-weight: 600;
    }

    .riwayat .chip {
        padding: .3rem .8rem;
        border: 1px solid var(--line);
        border-radius: 999px;
        background: #fff;
        color: var(--ink);
        font-size: .8rem;
        font-weight: 500;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .riwayat .chip:hover {
        border-color: #cbd5e1;
        background: var(--paper);
        color: var(--ink);
    }

    .riwayat .chip.is-active {
        border-color: var(--accent);
        background: #fff1e8;
        color: var(--accent-dark);
        font-weight: 600;
    }

    .riwayat .hasil-info {
        margin: 1rem 0 .6rem;
        color: var(--muted);
        font-size: .85rem;
    }

    .riwayat .hasil-info strong {
        color: var(--ink);
    }

    /* ---------- Tabel ---------- */
    .riwayat .panel {
        overflow: hidden;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    }

    .riwayat .tabel-wrap {
        overflow-x: auto;
    }

    .riwayat .tabel-riwayat {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
    }

    .riwayat .tabel-riwayat th {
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

    .riwayat .tabel-riwayat td {
        padding: .85rem 1.25rem;
        border-bottom: 1px solid #f0f2f5;
        font-size: .9rem;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .riwayat .tabel-riwayat tbody tr:last-child td {
        border-bottom: 0;
    }

    .riwayat .tabel-riwayat tbody tr:hover td {
        background: var(--paper);
    }

    .riwayat .tabel-riwayat .tengah {
        text-align: center;
    }

    .riwayat .pill {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        padding: .2rem .65rem;
        border-radius: 999px;
        font-size: .72rem;
        font-weight: 600;
    }

    .riwayat .pill-selesai { background: #e0f7e7; color: #15803d; }
    .riwayat .pill-belum   { background: #fef3c7; color: #92400e; }
    .riwayat .pill-tepat   { background: #15803d; color: #fff; }
    .riwayat .pill-telat   { background: #d97706; color: #fff; }
    .riwayat .pill-lain    { background: #e5e7eb; color: #374151; }

    .riwayat .kosong {
        padding: 2rem 1.25rem;
        color: var(--muted);
        text-align: center;
        white-space: normal;
    }

    .riwayat .kosong a {
        color: var(--accent-dark);
        font-weight: 600;
    }

    /* ---------- Pindah halaman ---------- */
    .riwayat .pager {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 1rem;
        margin-top: 1rem;
    }

    .riwayat .pager-btn {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .45rem .9rem;
        border: 1px solid var(--line);
        border-radius: 8px;
        background: #fff;
        color: var(--ink);
        font-size: .82rem;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .riwayat a.pager-btn:hover {
        border-color: #cbd5e1;
        background: var(--paper);
        color: var(--ink);
    }

    .riwayat .pager-btn.is-disabled {
        background: var(--paper);
        color: #94a3b8;
        cursor: not-allowed;
    }

    .riwayat .pager-info {
        color: var(--muted);
        font-size: .82rem;
    }

    @media (max-width: 575.98px) {
        .riwayat .filter-field {
            max-width: none;
        }

        .riwayat .filter-actions {
            width: 100%;
        }

        .riwayat .btn-terapkan {
            flex: 1;
            justify-content: center;
        }

        .riwayat .tabel-riwayat th,
        .riwayat .tabel-riwayat td {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .riwayat * {
            transition: none !important;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Pastikan rentang tanggal masuk akal: "sampai" tidak boleh sebelum "dari"
    (function () {
        const dari = document.getElementById('dari');
        const sampai = document.getElementById('sampai');

        function sinkron() {
            sampai.min = dari.value || '';
        }

        dari.addEventListener('change', sinkron);
        sinkron();
    })();
</script>
@endpush