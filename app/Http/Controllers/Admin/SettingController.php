<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Office;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();
        if (!$setting) {
            $setting = Setting::create([
                'jam_masuk' => '08:00:00',
                'jam_pulang' => '16:00:00',
                'toleransi_keterlambatan' => 15,
                'wfo_days' => ['monday', 'tuesday', 'wednesday', 'thursday'],
                'wfh_days' => ['friday'],
            ]);
        }

        $office = Office::first();
        if (!$office) {
            $office = Office::create([
                'name' => 'Kantor Utama',
                'address' => '-',
                'latitude' => -3.3161764,
                'longitude' => 114.5891709,
                'radius' => 100,
            ]);
        }

        return view('admin.setting.index', compact('setting', 'office'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'jam_masuk' => 'required|date_format:H:i',
            'jam_pulang' => 'required|date_format:H:i|after:jam_masuk',
            'toleransi_keterlambatan' => 'required|integer|min:0|max:120',
            'radius_default' => 'required|integer|min:10|max:100000',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'wfo_days' => 'nullable|array',
            'wfh_days' => 'nullable|array',
        ]);

        // Simpan ke tabel pengaturan
        $setting = Setting::first() ?? new Setting();
        $setting->jam_masuk = $request->jam_masuk . ':00';
        $setting->jam_pulang = $request->jam_pulang . ':00';
        $setting->toleransi_keterlambatan = $request->toleransi_keterlambatan;
        $setting->wfo_days = $request->wfo_days ?? [];
        $setting->wfh_days = $request->wfh_days ?? [];
        $setting->save();

        // Simpan ke tabel kantor (Office)
        $office = Office::first() ?? new Office();
        $office->name = $office->name ?: 'Kantor Utama';
        $office->address = $office->address ?: '-';
        $office->latitude = $request->latitude;
        $office->longitude = $request->longitude;
        $office->radius = $request->radius_default;
        $office->save();

        return redirect()->route('admin.setting.index')->with('success', 'Pengaturan berhasil disimpan!');
    }
}