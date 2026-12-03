@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    /* Palet Warna Dashboard */
    :root {
        --navy: #1b2636;
        --maroon: #8d1117;
        --gold: #b98212;
        --maroon-soft: rgba(141, 17, 23, 0.05);
        --gold-soft: rgba(185, 130, 18, 0.05);
    }

    .card-header { background-color: #fff; border-bottom: 2px solid #f1f3f5; padding: 20px 25px; }
    .form-label { font-weight: 600; font-size: 14px; color: #333; margin-bottom: 6px; }
    .form-control, .form-select { border: 1px solid #ced4da; border-radius: 6px; padding: 10px 12px; font-size: 14px; color: #333; }
    .form-control:focus { border-color: var(--maroon); box-shadow: 0 0 0 0.2rem rgba(141, 17, 23, 0.15); }
    
    .section-title { 
        font-size: 15px; font-weight: 700; color: var(--navy); margin-top: 30px; margin-bottom: 15px; 
        padding-bottom: 8px; border-bottom: 1px solid #e9ecef; display: flex; align-items: center; 
    }
    
    /* Styling Kotak Jadwal */
    .schedule-box { border: 1px solid #ced4da; border-radius: 8px; padding: 20px; height: 100%; transition: 0.2s; }
    .schedule-box:hover { box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
    
    .schedule-box-wfo { background-color: var(--maroon-soft); border-color: rgba(141, 17, 23, 0.2); }
    .schedule-box-wfh { background-color: var(--gold-soft); border-color: rgba(185, 130, 18, 0.2); }
    
    .schedule-box-title { font-size: 14px; font-weight: 700; margin-bottom: 15px; display: flex; align-items: center; }
    .text-wfo { color: var(--maroon); }
    .text-wfh { color: var(--gold); }
    
    .form-check-label { font-size: 13px; cursor: pointer; font-weight: 500; }
    
    /* Checkbox Warna Maroon & Emas */
    .wfo-checkbox:checked { background-color: var(--maroon); border-color: var(--maroon); }
    .wfh-checkbox:checked { background-color: var(--gold); border-color: var(--gold); }
    .wfo-checkbox:focus, .wfh-checkbox:focus { box-shadow: none; }

    #map { height: 350px; width: 100%; border: 1px solid #ced4da; border-radius: 8px; z-index: 1; }
    
    .btn-maroon { background-color: var(--maroon); color: white; font-weight: 600; padding: 12px 24px; border-radius: 8px; border: none; transition: 0.2s; }
    .btn-maroon:hover { background-color: #6b0c11; color: white; }
</style>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header rounded-top-4">
                <h5 class="mb-0 fw-bold" style="color: var(--navy);"><i class="bi bi-gear-fill me-2" style="color: var(--maroon);"></i>Pengaturan Sistem</h5>
            </div>
            <div class="card-body p-4">      
                <form action="{{ route('admin.setting.update') }}" method="POST" id="formSetting">
                    @csrf @method('PUT')

                    <!-- JAM KERJA -->
                    <div class="section-title"><i class="bi bi-clock me-2" style="color: var(--maroon);"></i> Waktu Operasional</div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Jam Masuk Kerja</label>
                            <input type="time" name="jam_masuk" class="form-control" value="{{ old('jam_masuk', $setting->jam_masuk ? \Carbon\Carbon::parse($setting->jam_masuk)->format('H:i') : '08:00') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Pulang Kerja</label>
                            <input type="time" name="jam_pulang" class="form-control" value="{{ old('jam_pulang', $setting->jam_pulang ? \Carbon\Carbon::parse($setting->jam_pulang)->format('H:i') : '16:00') }}" required>
                        </div>
                    </div>

                    <!-- TOLERANSI & RADIUS -->
                    <div class="section-title"><i class="bi bi-sliders me-2" style="color: var(--maroon);"></i> Batasan Absensi</div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Toleransi Keterlambatan (menit)</label>
                            <input type="number" name="toleransi_keterlambatan" class="form-control" value="{{ old('toleransi_keterlambatan', $setting->toleransi_keterlambatan ?? 15) }}" min="0" max="120" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Radius Default Kantor (meter)</label>
                            <input type="number" name="radius_default" id="radius_input" class="form-control" value="{{ old('radius_default', $setting->radius_default ?? 100) }}" min="10" max="100000" required>
                        </div>
                    </div>

                    <!-- JADWAL WFO/WFH -->
                    <div class="section-title"><i class="bi bi-calendar-week me-2" style="color: var(--maroon);"></i> Jadwal Kerja (WFO & WFH)</div>
                    <p class="text-muted mb-3" style="font-size: 13px;">Pilih hari untuk masing-masing jadwal. (Sistem akan mengunci otomatis jika Anda memilih hari yang sama).</p>
                    
                    <div class="row mb-4 g-3">
                        <!-- KOTAK WFO (MAROON) -->
                        <div class="col-md-6">
                            <div class="schedule-box schedule-box-wfo">
                                <div class="schedule-box-title text-wfo">
                                    <i class="bi bi-building me-2"></i> WFO (Wajib di Kantor)
                                </div>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach(['monday'=>'Senin', 'tuesday'=>'Selasa', 'wednesday'=>'Rabu', 'thursday'=>'Kamis', 'friday'=>'Jumat'] as $eng => $indo)
                                        <div class="form-check">
                                            <input class="form-check-input wfo-checkbox" type="checkbox" name="wfo_days[]" value="{{ $eng }}" id="wfo_{{ $eng }}" {{ in_array($eng, old('wfo_days', $setting->wfo_days ?? [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="wfo_{{ $eng }}">{{ $indo }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- KOTAK WFH (EMAS) -->
                        <div class="col-md-6">
                            <div class="schedule-box schedule-box-wfh">
                                <div class="schedule-box-title text-wfh">
                                    <i class="bi bi-house-door me-2"></i> WFH (Bisa dari Rumah)
                                </div>
                                <div class="d-flex flex-wrap gap-3">
                                    @foreach(['monday'=>'Senin', 'tuesday'=>'Selasa', 'wednesday'=>'Rabu', 'thursday'=>'Kamis', 'friday'=>'Jumat'] as $eng => $indo)
                                        <div class="form-check">
                                            <input class="form-check-input wfh-checkbox" type="checkbox" name="wfh_days[]" value="{{ $eng }}" id="wfh_{{ $eng }}" {{ in_array($eng, old('wfh_days', $setting->wfh_days ?? [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="wfh_{{ $eng }}">{{ $indo }}</label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- LOKASI KANTOR -->
                    <div class="section-title"><i class="bi bi-geo-alt me-2" style="color: var(--maroon);"></i> Lokasi Kantor</div>
                    <p class="text-muted mb-3" style="font-size: 13px;">Geser Pin pada peta untuk mengatur titik koordinat kantor.</p>
                    <div id="map" class="mb-4 shadow-sm"></div>

                    <!-- NAMA INPUT DISESUAIKAN DENGAN CONTROLLER (latitude & longitude) -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Latitude</label>
                            <input type="text" name="latitude" id="latitude" class="form-control bg-light" value="{{ old('latitude', $office->latitude ?? '-3.3282') }}" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Longitude</label>
                            <input type="text" name="longitude" id="longitude" class="form-control bg-light" value="{{ old('longitude', $office->longitude ?? '114.587919') }}" readonly required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end border-top pt-4 mt-2">
                        <button type="submit" class="btn btn-maroon px-5"><i class="bi bi-save me-1"></i> Simpan Pengaturan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var lat = document.getElementById('latitude').value || -3.3282;
        var lng = document.getElementById('longitude').value || 114.587919;
        var radiusInput = document.getElementById('radius_input');
        var initialRadius = parseInt(radiusInput.value) || 100;

        var map = L.map('map').setView([lat, lng], 16); 
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

        var marker = L.marker([lat, lng], { draggable: true }).addTo(map);
        var radiusCircle = L.circle([lat, lng], { color: '#8d1117', fillColor: '#8d1117', fillOpacity: 0.15, radius: initialRadius }).addTo(map);

        marker.on('dragend', function (e) {
            var position = marker.getLatLng();
            document.getElementById('latitude').value = position.lat.toFixed(8);
            document.getElementById('longitude').value = position.lng.toFixed(8);
            radiusCircle.setLatLng(position);
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            document.getElementById('latitude').value = e.latlng.lat.toFixed(8);
            document.getElementById('longitude').value = e.latlng.lng.toFixed(8);
            radiusCircle.setLatLng(e.latlng);
        });

        radiusInput.addEventListener('input', function() {
            radiusCircle.setRadius(parseInt(this.value) || 0);
        });

        // Kunci Otomatis WFO & WFH
        document.querySelectorAll('.wfo-checkbox').forEach(wfo => {
            wfo.addEventListener('change', function() {
                if (this.checked) {
                    const wfh = document.querySelector(`.wfh-checkbox[value="${this.value}"]`);
                    if (wfh) wfh.checked = false;
                }
            });
        });
        document.querySelectorAll('.wfh-checkbox').forEach(wfh => {
            wfh.addEventListener('change', function() {
                if (this.checked) {
                    const wfo = document.querySelector(`.wfo-checkbox[value="${this.value}"]`);
                    if (wfo) wfo.checked = false;
                }
            });
        });
    });
</script>
@endsection