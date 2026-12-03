<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <style>
        /* Mengatur margin halaman (DomPDF) */
        @page {
            margin: 40px 45px; /* Atas-Bawah 40px, Kiri-Kanan 45px */
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: Arial, Helvetica, sans-serif; 
            font-size: 11px; 
            color: #000; 
            line-height: 1.5; 
            /* Padding tambahan untuk berjaga-jaga jika @page diabaikan */
            padding: 10px 20px; 
        }

        /* --- KOP SURAT --- */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .header-table td { vertical-align: middle; padding: 0; }
        .header-logo { width: 90px; text-align: center; }
        .header-text { text-align: center; padding-right: 90px; }
        .header-text h3 { font-size: 14px; font-weight: bold; margin-bottom: 3px; text-transform: uppercase; letter-spacing: 0.5px; }
        .header-text h2 { font-size: 16px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .header-text p { font-size: 9px; color: #333; }
        
        /* Garis Ganda Kop Surat */
        .garis-tebal { border-top: 3px solid #000; margin-top: 5px; margin-bottom: 2px; }
        .garis-tipis { border-top: 1px solid #000; margin-bottom: 30px; } /* Jarak ke judul diperlebar */

        /* --- JUDUL LAPORAN --- */
        .judul-laporan { 
            text-align: center; 
            font-size: 14px; 
            font-weight: bold; 
            text-decoration: underline; 
            margin-bottom: 25px; /* Jarak ke tabel info diperlebar */
            text-transform: uppercase; 
            letter-spacing: 0.5px;
        }
        
        /* --- INFO PERIODE --- */
        .info-periode { width: 100%; margin-bottom: 25px; font-size: 11px; } /* Jarak ke tabel data diperlebar */
        .info-periode td { padding: 4px 0; vertical-align: top; }

        /* --- TABEL DATA --- */
        .table-data { width: 100%; border-collapse: collapse; margin-bottom: 40px; } /* Jarak ke TTD diperlebar */
        .table-data th, .table-data td { border: 1px solid #444; padding: 10px 8px; text-align: center; } /* Padding sel diperbesar */
        .table-data th { background-color: #f2f2f2; font-weight: bold; font-size: 11px; }
        .table-data td { font-size: 10px; }
        .text-left { text-align: left !important; }

        /* Status Warna */
        .text-danger { color: #b30000; font-weight: bold; }
        .text-success { color: #006600; font-weight: bold; }

        /* --- TANDA TANGAN --- */
        .tanda-tangan { width: 100%; margin-top: 50px; page-break-inside: avoid; }
        .tanda-tangan td { vertical-align: top; }
        .ttd-space { height: 70px; }
        .ttd-nama { font-weight: bold; text-decoration: underline; margin-bottom: 2px; }

    </style>
</head>
<body>

    <!-- KOP SURAT -->
    <table class="header-table">
        <tr>
            <td class="header-logo">
                @php
                    $logoPath = public_path('images/logo-bawaslu.png');
                @endphp
                
                @if(file_exists($logoPath))
                    <img src="{{ $logoPath }}" style="width: 75px;" alt="Logo Bawaslu">
                @else
                    <div style="border: 1px dashed #ccc; padding: 10px; font-size: 8px;">LOGO</div>
                @endif
            </td>
            <td class="header-text">
                <h3>Badan Pengawas Pemilihan Umum</h3>
                <h2>Provinsi Kalimantan Selatan</h2>
                <p>Jl. RE Martadinata No.3, Kertak Baru Ilir, Kec. Banjarmasin Tengah, Kota Banjarmasin, Kalimantan Selatan 70231</p>
            </td>
        </tr>
    </table>
    
    <div class="garis-tebal"></div>
    <div class="garis-tipis"></div>

    <!-- JUDUL -->
    <div class="judul-laporan">Laporan Rekapitulasi Absensi Pegawai</div>

    <!-- INFO PERIODE -->
    <table class="info-periode">
        <tr>
            <td width="15%"><strong>Periode</strong></td>
            <td width="35%">: {{ \Carbon\Carbon::parse($request->tanggal_mulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($request->tanggal_selesai)->translatedFormat('d F Y') }}</td>
            
            <td width="15%"><strong>Dicetak Pada</strong></td>
            <td width="35%">: {{ now()->translatedFormat('d F Y, H:i') }} WITA</td>
        </tr>
        <tr>
            <td><strong>Total Data</strong></td>
            <td>: {{ count($attendances) }} Record</td>
            
            <td><strong>Dicetak Oleh</strong></td>
            <td>: {{ auth()->user()->name ?? 'Administrator' }}</td>
        </tr>
    </table>

    <!-- TABEL DATA -->
    <table class="table-data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%" class="text-left">Nama Pegawai</th>
                <th width="15%">Tanggal</th>
                <th width="12%">Check-In</th>
                <th width="12%">Check-Out</th>
                <th width="15%">Status Wajah</th>
                <th width="16%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $a)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $a->user->name ?? '-' }}</td>
                <td>{{ $a->check_in_time ? $a->check_in_time->format('d-m-Y') : '-' }}</td>
                <td>{{ $a->check_in_time ? $a->check_in_time->format('H:i:s') : '-' }}</td>
                <td>{{ $a->check_out_time ? $a->check_out_time->format('H:i:s') : '-' }}</td>
                <td>
                    @if($a->face_verified)
                        <span class="text-success">Terverifikasi</span>
                    @else
                        <span class="text-danger">Gagal</span>
                    @endif
                </td>
                <td>
                    @if($a->check_in_time && isset($setting) && $setting->jam_masuk)
                        @php
                            $jamMasuk = \Carbon\Carbon::parse($setting->jam_masuk);
                            $toleransi = $setting->toleransi_keterlambatan ?? 0;
                            $batasTepatWaktu = $jamMasuk->copy()->addMinutes($toleransi);
                            
                            if ($a->check_in_time->gt($batasTepatWaktu)) {
                                $selisih = abs(round($a->check_in_time->diffInMinutes($batasTepatWaktu)));
                                echo '<span class="text-danger">Terlambat (' . $selisih . ' Menit)</span>';
                            } else {
                                echo '<span class="text-success">Tepat Waktu</span>';
                            }
                        @endphp
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="padding: 30px; text-align: center;">Tidak ada data absensi pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- TANDA TANGAN -->
    <table class="tanda-tangan">
        <tr>
            <td width="60%"></td>
            <td width="40%" style="text-align: center;">
                <p>Banjarmasin, {{ now()->translatedFormat('d F Y') }}</p>
                <p style="margin-bottom: 5px;">Administrator Sistem,</p>
                <div class="ttd-space"></div>
                <p class="ttd-nama">{{ auth()->user()->name ?? 'Super Admin' }}</p>
                <p>NIP. {{ auth()->user()->nip ?? '-' }}</p>
            </td>
        </tr>
    </table>

</body>
</html>