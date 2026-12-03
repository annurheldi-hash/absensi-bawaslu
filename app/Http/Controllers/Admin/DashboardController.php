<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use App\Models\Setting; // <-- 1. Tambahkan ini
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPegawai = User::where('role', 'pegawai')->count();
        $totalHadir = Attendance::whereDate('check_in_time', today())->count();
        $totalTerlambat = Attendance::whereDate('check_in_time', today())
                                    ->whereTime('check_in_time', '>', '08:00:00')
                                    ->count();
        $totalAlpha = $totalPegawai - Attendance::whereDate('check_in_time', today())->distinct('user_id')->count();

        // 2. Ambil data pengaturan dari database
        $setting = Setting::first(); 

        // 3. Tambahkan 'setting' ke dalam compact
        return view('admin.dashboard', compact('totalPegawai', 'totalHadir', 'totalTerlambat', 'totalAlpha', 'setting'));
    }
}