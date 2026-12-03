@extends('layouts.admin')

@section('title', 'Registrasi Wajah')

@section('content')
<style>
    /* [PERTAHANKAN CSS ASLI ANDA UNTUK KAMERA] */
    .reg-camera {
        position: relative;
        overflow: hidden;
        max-width: 480px;
        margin: 1.25rem auto 0;
        aspect-ratio: 4 / 3;
        border-radius: 12px;
        background: #e9edf3;
        box-shadow: inset 0 0 24px rgba(15, 23, 42, .18);
        /* Tambahan: Sembunyikan kamera secara default jika wajah sudah terdaftar */
        {{ $hasFace ? 'display: none;' : '' }}
    }
    .reg-camera .camera-placeholder {
        position: absolute; inset: 0; display: grid; place-items: center;
        color: #111827; font-size: clamp(4rem, 22vw, 8rem); line-height: 1;
    }
    .reg-camera .camera-stage {
        position: absolute; inset: 0; transform: scaleX(-1); opacity: 0; transition: opacity .2s ease;
    }
    .reg-camera.is-live .camera-stage { opacity: 1; }
    .reg-camera.is-live .camera-placeholder { display: none; }
    .reg-camera video { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .reg-camera .face-box {
        --fb: #f59e0b; --fb-glow: rgba(245, 158, 11, .45);
        position: absolute; border: 3px solid var(--fb); border-radius: 42%;
        box-shadow: 0 0 14px var(--fb-glow); pointer-events: none;
        transition: left .3s ease-out, top .3s ease-out, width .3s ease-out, height .3s ease-out, border-color .2s ease, box-shadow .2s ease;
    }
    .reg-camera .face-box[data-state="ok"] { --fb: #22c55e; --fb-glow: rgba(34, 197, 94, .5); }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Registrasi Wajah</h4>
        <p class="text-muted mb-0 small">Pendaftaran biometrik untuk: <strong>{{ $pegawai->name }}</strong></p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 text-center">
                
                @if($hasFace)
                    <div class="alert alert-success border-0 shadow-sm rounded-3 text-start mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> Wajah sudah terdaftar
                    </div>
                    @if($pegawai->faceEmbedding->photo_path)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $pegawai->faceEmbedding->photo_path) }}" alt="Foto Wajah" class="rounded shadow-sm border" width="200">
                        </div>
                    @endif
                    <form action="{{ route('admin.pegawai.face.destroy', $pegawai->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm shadow-sm mb-4" onclick="return confirm('Hapus data wajah?')">
                            <i class="bi bi-trash me-1"></i> Hapus Data Wajah
                        </button>
                    </form>
                    <hr class="my-4 text-muted">
                @else
                    <div class="alert alert-warning border-0 shadow-sm rounded-3 mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i> Belum ada data wajah. Silakan lakukan registrasi di bawah ini.
                    </div>
                @endif

                <!-- Kamera Area (Disembunyikan via CSS jika $hasFace true) -->
                <div class="reg-camera" id="cameraBox">
                    <div class="camera-placeholder" aria-hidden="true"><i class="bi bi-camera-fill"></i></div>
                    <div class="camera-stage">
                        <video id="video" autoplay muted playsinline></video>
                        <div class="face-box" id="faceBox" data-state="found" hidden aria-hidden="true"></div>
                    </div>
                    <canvas id="canvas" style="display:none;"></canvas>
                </div>
                <div id="status" class="mt-3 text-muted small fw-medium" role="status" aria-live="polite"></div>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
                    <a href="{{ route('admin.pegawai.index') }}" class="btn btn-light border shadow-sm px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                    <!-- Tombol ini berfungsi ganda: Jika belum ada wajah, jalankan kamera. Jika sudah ada, tampilkan kamera untuk perbarui -->
                    <button id="captureBtn" class="btn btn-primary px-4 shadow-sm" style="background-color: #8b1118; border-color: #8b1118;">
                        <i class="bi bi-camera me-1"></i> {{ $hasFace ? 'Perbarui Wajah' : 'Ambil Wajah' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script Face-API -->
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const cameraBox = document.getElementById('cameraBox');
    const faceBox = document.getElementById('faceBox');
    const statusDiv = document.getElementById('status');
    const captureBtn = document.getElementById('captureBtn');

    const sudahTerdaftar = {{ $hasFace ? 'true' : 'false' }};

    let descriptor = null;
    let cameraError = null;
    let modelsReady = false;
    let sibukDeteksi = false;
    let sedangMengambil = false;
    let cameraStarted = false; // Flag untuk mencegah start kamera berulang

    video.addEventListener('playing', () => cameraBox.classList.add('is-live'));

    function sembunyikanKotak() {
        faceBox.dataset.state = 'found';
        faceBox.hidden = true;
        cameraBox.classList.remove('has-face');
    }

    function posisikanKotak(box) {
        const cw = cameraBox.clientWidth, ch = cameraBox.clientHeight;
        const vw = video.videoWidth, vh = video.videoHeight;
        if (!vw || !vh) return;

        const skala = Math.max(cw / vw, ch / vh);
        const ox = (cw - vw * skala) / 2;
        const oy = (ch - vh * skala) / 2;

        const padX = box.width * 0.2;
        const padAtas = box.height * 0.3;
        const padBawah = box.height * 0.12;

        faceBox.style.left = (ox + (box.x - padX) * skala) + 'px';
        faceBox.style.top = (oy + (box.y - padAtas) * skala) + 'px';
        faceBox.style.width = ((box.width + padX * 2) * skala) + 'px';
        faceBox.style.height = ((box.height + padAtas + padBawah) * skala) + 'px';

        faceBox.hidden = false;
        cameraBox.classList.add('has-face');
    }

    async function startCamera() {
        if (cameraStarted) return; // Jangan mulai jika sudah berjalan
        cameraStarted = true;
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
        } catch (err) {
            cameraError = '❌ Gagal akses kamera: ' + err.message;
            statusDiv.innerText = cameraError;
            cameraStarted = false; // Reset jika gagal
        }
    }

    async function loadModels() {
        try {
            const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights/';
            await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
            modelsReady = true;
            
            // Hanya jalankan deteksi jika kamera sudah menyala
            if (cameraStarted) {
                statusDiv.innerText = cameraError ? cameraError : '✅ Silakan posisikan wajah Anda.';
                jalankanDeteksiWajah();
            }
        } catch (err) {
            statusDiv.innerText = '❌ Gagal load model: ' + err.message;
        }
    }

    function jalankanDeteksiWajah() {
        setInterval(async () => {
            if (!modelsReady || sibukDeteksi || sedangMengambil || video.readyState < 2) return;
            sibukDeteksi = true;
            try {
                const hasil = await faceapi.detectSingleFace(
                    video, new faceapi.TinyFaceDetectorOptions({ inputSize: 224, scoreThreshold: 0.3 })
                );
                if (hasil) {
                    posisikanKotak(hasil.box);
                } else {
                    sembunyikanKotak();
                }
            } catch (e) {
                console.error(e);
            } finally {
                sibukDeteksi = false;
            }
        }, 400);
    }

    // Jika wajah BELUM terdaftar, langsung nyalakan kamera saat halaman dimuat
    if (!sudahTerdaftar) {
        startCamera();
        loadModels();
    }

    // Event Listener untuk Tombol
    captureBtn.addEventListener('click', async () => {
        // 1. Jika wajah SUDAH terdaftar dan kamera BELUM menyala -> Nyalakan Kamera
        if (sudahTerdaftar && !cameraStarted) {
            // Tampilkan kontainer kamera
            cameraBox.style.display = 'block';
            captureBtn.innerHTML = '<i class="bi bi-camera me-1"></i> Ambil Wajah';
            
            // Nyalakan kamera dan model
            await startCamera();
            await loadModels(); 
            
            // Ubah status flag agar klik berikutnya memproses foto
            sudahTerdaftar = false; // Trik agar klik kedua langsung masuk ke logika pengambilan foto
            return;
        }

        // 2. Logika Pengambilan Foto (Sama seperti sebelumnya)
        if (video.readyState !== 4) {
            alert('Kamera belum siap');
            return;
        }
        
        // Konfirmasi hanya jika ini adalah perbarui (karena kita mengubah flag sudahTerdaftar)
        if (!sudahTerdaftar && !confirm('Ambil foto wajah ini?')) {
            return;
        }

        sedangMengambil = true;
        try {
            const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                .withFaceLandmarks()
                .withFaceDescriptor();

            if (!detection) {
                alert('Tidak ada wajah terdeteksi. Pastikan wajah terlihat jelas.');
                return;
            }

            descriptor = Array.from(detection.descriptor);
            faceBox.dataset.state = 'ok';
            statusDiv.innerText = '✅ Wajah berhasil diambil, menyimpan data...';

            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
            const photoData = canvas.toDataURL('image/jpeg', 0.8);

            const response = await fetch('{{ route("admin.pegawai.face.store", $pegawai->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ descriptor: descriptor, photo: photoData })
            });

            const text = await response.text();
            let data;
            try { data = JSON.parse(text); } catch (e) { alert('Server error: ' + text.substring(0, 300)); return; }

            if (response.ok) {
                alert(data.message);
                location.reload();
            } else {
                alert('Error: ' + (data.error || data.message || 'Gagal menyimpan'));
            }
        } catch (err) {
            alert('Error: ' + err.message);
        } finally {
            sedangMengambil = false;
        }
    });
</script>
@endsection