<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        // Hanya presensi milik pegawai yang sedang login
        $query = Attendance::where('user_id', auth()->id());

        if (!empty($data['dari'])) {
            $query->whereDate('check_in_time', '>=', $data['dari']);
        }

        if (!empty($data['sampai'])) {
            $query->whereDate('check_in_time', '<=', $data['sampai']);
        }

        $riwayat = $query->orderByDesc('check_in_time')
            ->paginate(10)
            ->withQueryString();

        // Pengaturan jam masuk dan toleransi, dipakai untuk kolom Keterangan
        $setting = Setting::first();
        $jamMasuk = $setting ? Carbon::parse($setting->jam_masuk)->format('H:i:s') : null;
        $toleransi = $setting ? (int) $setting->toleransi_keterlambatan : 0;

        $riwayat->getCollection()->transform(function ($absen) use ($jamMasuk, $toleransi) {
            [$label, $teksTelat] = $this->hitungKeterangan($absen, $jamMasuk, $toleransi);
            $absen->ket_label = $label;
            $absen->teks_telat = $teksTelat;

            return $absen;
        });

        return view('pegawai.riwayat', [
            'riwayat' => $riwayat,
            'dari' => $data['dari'] ?? null,
            'sampai' => $data['sampai'] ?? null,
        ]);
    }

    /**
     * Keterangan memakai kolom status jika ada; jika tidak, dihitung dari jam check-in
     * dibanding jam masuk + toleransi. Lama keterlambatan dihitung dari jam masuk.
     *
     * @return array{0: ?string, 1: ?string}
     */
    private function hitungKeterangan($absen, ?string $jamMasuk, int $toleransi): array
    {
        $label = $absen->status ?? null;
        $mulai = $jamMasuk ? $absen->check_in_time->clone()->setTimeFromTimeString($jamMasuk) : null;

        if (!$label && $mulai) {
            $batas = $mulai->clone()->addMinutes($toleransi);
            $label = $absen->check_in_time->greaterThan($batas) ? 'Terlambat' : 'Hadir';
        }

        $teksTelat = null;

        if ($label === 'Terlambat' && $mulai) {
            $menit = max(0, intdiv($absen->check_in_time->getTimestamp() - $mulai->getTimestamp(), 60));
            $jam = intdiv($menit, 60);
            $sisa = $menit % 60;

            $teksTelat = $menit < 1
                ? 'kurang dari 1 menit'
                : trim(($jam ? $jam . ' jam ' : '') . ($sisa ? $sisa . ' menit' : ''));
        }

        return [$label, $teksTelat];
    }
}