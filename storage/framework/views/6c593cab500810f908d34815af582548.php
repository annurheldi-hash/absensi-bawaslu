

<?php $__env->startSection('title', 'Presensi Wajah'); ?>

<?php $__env->startSection('content'); ?>
<style>
    /* === CUSTOM THEME BAWASLU === */
    :root {
        --navy: #1b2636;
        --maroon: #8d1117;
        --gold: #b98212;
        --maroon-soft: rgba(141, 17, 23, 0.05);
        --gold-soft: rgba(185, 130, 18, 0.05);
        
        --a-navy: var(--navy, #8b1118);
        --a-action: var(--maroon, #f26a21);
        --a-ink: var(--ink, #1e293b);
        --a-muted: var(--muted, #64748b);
        --a-line: var(--line, #e5e7eb);
    }

    .absen-container {
        max-width: 520px;
        margin: 2rem auto;
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .absen-header {
        padding: 20px 25px;
        border-bottom: 2px solid #f1f3f5;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .absen-header h4 { margin: 0; font-weight: 700; color: var(--navy); }

    .video-wrapper {
        position: relative;
        width: 100%;
        aspect-ratio: 4/3;
        background: #000;
        overflow: hidden;
    }

    .video-wrapper video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scaleX(-1); /* Efek cermin */
    }

    #overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        transform: scaleX(-1);
    }

    .absen-body {
        padding: 25px;
        text-align: center;
    }

    /* Tombol Aksi Maroon & Gold */
    .btn-absen {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        padding: .8rem 1.5rem;
        border: 0;
        border-radius: 8px;
        color: #fff;
        font-size: .95rem;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s;
        width: 48%;
    }

    .btn-in { background-color: var(--maroon); }
    .btn-in:hover:not(:disabled) { background-color: #6b0c11; transform: translateY(-2px); }

    .btn-out { background-color: var(--gold); }
    .btn-out:hover:not(:disabled) { background-color: #9c6e0f; transform: translateY(-2px); }

    .btn-absen:disabled {
        background-color: #e2e8f0;
        color: #94a3b8;
        cursor: not-allowed;
        transform: none;
    }

    /* Status Box */
    .status-box {
        border-radius: 8px;
        padding: 12px 15px;
        font-weight: 600;
        font-size: 14px;
        transition: 0.3s;
        margin-top: 20px;
    }

    .status-waiting { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .status-processing { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
    .status-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .status-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
</style>

<div class="absen-container">
    <!-- Header -->
    <div class="absen-header">
        <h4><i class="bi bi-camera-video-fill me-2" style="color: var(--maroon);"></i>Presensi Wajah</h4>
        <a href="<?php echo e(route('pegawai.dashboard')); ?>" class="btn btn-sm btn-light border shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <!-- Jika Hari Libur -->
    <?php if(now()->isWeekend()): ?>
        <div class="absen-body py-5">
            <i class="bi bi-calendar-x text-danger" style="font-size: 5rem;"></i>
            <h3 class="mt-3 fw-bold">Hari Ini Libur!</h3>
            <p class="text-muted">Anda tidak perlu melakukan presensi pada hari Sabtu & Minggu.</p>
            <a href="<?php echo e(route('pegawai.dashboard')); ?>" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>
        </div>
    <?php else: ?>
        <!-- Kamera -->
        <div class="video-wrapper">
            <video id="video" autoplay muted playsinline></video>
            <canvas id="overlay"></canvas>
        </div>
        <canvas id="canvas" style="display:none;"></canvas>

        <div class="absen-body">
            <!-- Tombol Aksi -->
            <div class="d-flex justify-content-between mb-3">
                <button id="checkInBtn" class="btn-absen btn-in" <?php echo e($isCheckedIn || $isCheckedOut ? 'disabled' : ''); ?>>
                    <i class="bi bi-box-arrow-in-right"></i> Check-In
                </button>
                <button id="checkOutBtn" class="btn-absen btn-out" <?php echo e(!$isCheckedIn || $isCheckedOut ? 'disabled' : ''); ?>>
                    <i class="bi bi-box-arrow-right"></i> Check-Out
                </button>
            </div>

            <!-- Status -->
            <div id="status" class="status-box status-waiting">
                ⏳ Menyiapkan kamera...
            </div>

            <!-- Lokasi -->
            <div class="text-muted small mt-3 bg-light py-2 rounded border">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i> 
                Lokasi: <span id="location">(menunggu)</span>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- JAVASCRIPT ABSENSI DENGAN GERAKAN KEPALA -->
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
    const video = document.getElementById('video');
    const overlay = document.getElementById('overlay');
    const canvas = document.getElementById('canvas');
    const statusDiv = document.getElementById('status');
    const locationDiv = document.getElementById('location');
    const checkInBtn = document.getElementById('checkInBtn');
    const checkOutBtn = document.getElementById('checkOutBtn');

    let currentLocation = null;
    let currentDescriptor = null;
    let isVerified = false;
    let isProcessing = false;

    let isCheckedIn = <?php echo e($isCheckedIn ? 'true' : 'false'); ?>;
    let isCheckedOut = <?php echo e($isCheckedOut ? 'true' : 'false'); ?>;

    const token = '<?php echo e(auth()->user()->createToken("web-token")->plainTextToken); ?>';

    // Pengaturan deteksi gerakan kepala
    const CALIBRATION_SAMPLES = 20;
    const MOVEMENT_THRESHOLD = 0.12;
    const CENTER_THRESHOLD = 0.055;
    const REQUIRED_FRAMES = 2;
    const FACE_LOST_TOLERANCE = 2500;

    let baselineSamples = [];
    let headBaseline = null;
    let smoothedHeadPosition = null;

    let movementDetected = false;
    let movementFrames = 0;
    let centerFrames = 0;
    let lastFaceDetectedAt = Date.now();

    let detectionBusy = false;
    let verificationBusy = false;

    // ==========================================
    // STATUS
    // ==========================================
    function updateStatus(text, type) {
        statusDiv.innerText = text;
        statusDiv.className = `status-box status-${type}`;
    }

    // ==========================================
    // RESET KALIBRASI
    // ==========================================
    function resetHeadCalibration() {
        baselineSamples = [];
        headBaseline = null;
        smoothedHeadPosition = null;
        movementDetected = false;
        movementFrames = 0;
        centerFrames = 0;
    }

    // ==========================================
    // MENGAMBIL POSISI KEPALA
    // ==========================================
    function getHeadPosition(landmarks) {
        const nose = landmarks.getNose();
        const leftEye = landmarks.getLeftEye();
        const rightEye = landmarks.getRightEye();

        if (!nose.length || !leftEye.length || !rightEye.length) return null;

        const noseCenter = nose[3];
        const leftEyeCenter = { x: leftEye.reduce((sum, p) => sum + p.x, 0) / leftEye.length, y: leftEye.reduce((sum, p) => sum + p.y, 0) / leftEye.length };
        const rightEyeCenter = { x: rightEye.reduce((sum, p) => sum + p.x, 0) / rightEye.length, y: rightEye.reduce((sum, p) => sum + p.y, 0) / rightEye.length };

        const eyeCenterX = (leftEyeCenter.x + rightEyeCenter.x) / 2;
        const eyeDistance = Math.abs(rightEyeCenter.x - leftEyeCenter.x);

        if (eyeDistance < 1) return null;
        return (noseCenter.x - eyeCenterX) / eyeDistance;
    }

    // ==========================================
    // DETEKSI GERAKAN KEPALA
    // ==========================================
    function updateHeadMovement(position) {
        if (headBaseline === null) {
            baselineSamples.push(position);
            updateStatus(`Kalibrasi wajah ${baselineSamples.length}/${CALIBRATION_SAMPLES}. Hadapkan wajah ke kamera.`, 'processing');

            if (baselineSamples.length >= CALIBRATION_SAMPLES) {
                const sorted = [...baselineSamples].sort((a, b) => a - b);
                headBaseline = sorted[Math.floor(sorted.length / 2)];
                smoothedHeadPosition = headBaseline;
                updateStatus('Posisi awal tersimpan. Gerakkan kepala sedikit ke kiri atau kanan.', 'waiting');
            }
            return false;
        }

        smoothedHeadPosition = (smoothedHeadPosition * 0.55) + (position * 0.45);
        const movement = smoothedHeadPosition - headBaseline;
        const absoluteMovement = Math.abs(movement);

        if (!movementDetected) {
            if (absoluteMovement >= MOVEMENT_THRESHOLD) {
                movementFrames++;
                if (movementFrames >= REQUIRED_FRAMES) {
                    movementDetected = true;
                    movementFrames = 0;
                    updateStatus('Gerakan terdeteksi. Kembalikan kepala ke posisi tengah.', 'processing');
                }
            } else {
                movementFrames = 0;
                updateStatus('Gerakkan kepala sedikit ke kiri atau kanan.', 'waiting');
            }
        } else {
            if (absoluteMovement <= CENTER_THRESHOLD) {
                centerFrames++;
                if (centerFrames >= REQUIRED_FRAMES) return true;
                updateStatus('Bagus! Pertahankan posisi kepala di tengah.', 'processing');
            } else {
                centerFrames = 0;
                updateStatus('Kembalikan kepala ke posisi tengah.', 'processing');
            }
        }
        return false;
    }

    // ==========================================
    // AKSES KAMERA & MODEL
    // ==========================================
    async function startCamera() {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } } });
            video.srcObject = stream;
            await video.play();
            updateStatus('Kamera aktif. Posisikan wajah di tengah.', 'waiting');
            return true;
        } catch (err) {
            updateStatus('Kamera tidak dapat diakses. Periksa izin kamera.', 'error');
            return false;
        }
    }

    async function loadModels() {
        const MODEL_URL = 'https://raw.githubusercontent.com/justadudewhohacks/face-api.js/master/weights/';
        try {
            await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
            await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
            await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
            return true;
        } catch (err) {
            updateStatus('Gagal memuat model deteksi wajah.', 'error');
            return false;
        }
    }

    // ==========================================
    // DETEKSI WAJAH REAL-TIME
    // ==========================================
    async function startRealTimeDetection() {
        const options = new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.4 });
        const displaySize = { width: video.clientWidth, height: video.clientHeight };
        faceapi.matchDimensions(overlay, displaySize);
        const ctx = overlay.getContext('2d');

        setInterval(async () => {
            if (detectionBusy || video.readyState !== 4 || isProcessing || isCheckedOut || isVerified) return;
            detectionBusy = true;

            try {
                const detection = await faceapi.detectSingleFace(video, options).withFaceLandmarks().withFaceDescriptor();
                ctx.clearRect(0, 0, overlay.width, overlay.height);

                if (!detection) {
                    currentDescriptor = null;
                    if (Date.now() - lastFaceDetectedAt > FACE_LOST_TOLERANCE) {
                        resetHeadCalibration();
                        updateStatus('Wajah tidak terdeteksi. Posisikan kembali wajah di kamera.', 'waiting');
                    } else {
                        updateStatus('Wajah sementara tidak terlihat. Posisikan kembali.', 'processing');
                    }
                    return;
                }

                lastFaceDetectedAt = Date.now();
                currentDescriptor = Array.from(detection.descriptor);

                const resized = faceapi.resizeResults(detection, displaySize);
                faceapi.draw.drawDetections(overlay, resized);

                const position = getHeadPosition(detection.landmarks);
                if (position === null) {
                    updateStatus('Posisikan wajah dengan jelas di depan kamera.', 'waiting');
                    return;
                }

                const completed = updateHeadMovement(position);
                if (completed && !verificationBusy) {
                    await autoVerify();
                }

            } catch (err) {
                console.error('Deteksi wajah gagal:', err);
            } finally {
                detectionBusy = false;
            }
        }, 150);
    }

    // ==========================================
    // VERIFIKASI WAJAH KE SERVER
    // ==========================================
    async function autoVerify() {
        if (verificationBusy || isVerified || !currentDescriptor) return;
        verificationBusy = true;
        updateStatus('Memverifikasi identitas wajah...', 'processing');

        try {
            const response = await fetch('/api/attendance/verify', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({ descriptor: currentDescriptor })
            });

            const text = await response.text();
            let data = {};
            try { data = JSON.parse(text); } catch (e) { throw new Error('Respons server tidak valid.'); }

            if (response.ok && data.valid) {
                isVerified = true;
                updateStatus('Wajah berhasil diverifikasi. Anda dapat melakukan absensi.', 'success');
                
                if (!isCheckedIn && !isCheckedOut) {
                    checkInBtn.disabled = false;
                    checkOutBtn.disabled = true;
                } else if (isCheckedIn && !isCheckedOut) {
                    checkInBtn.disabled = true;
                    checkOutBtn.disabled = false;
                }
            } else {
                resetHeadCalibration();
                updateStatus(data.message || 'Wajah tidak dikenali. Silakan ulangi verifikasi.', 'error');
            }
        } catch (err) {
            resetHeadCalibration();
            updateStatus('Verifikasi gagal. Silakan coba kembali.', 'error');
        } finally {
            verificationBusy = false;
        }
    }

    // ==========================================
    // PROSES CHECK-IN DAN CHECK-OUT
    // ==========================================
    async function sendAttendance(action) {
        if (isProcessing || !isVerified || !currentDescriptor || !currentLocation) return;
        if (action === 'in' && (isCheckedIn || isCheckedOut)) return;
        if (action === 'out' && (!isCheckedIn || isCheckedOut)) return;

        isProcessing = true;
        checkInBtn.disabled = true;
        checkOutBtn.disabled = true;

        if (!video.videoWidth || !video.videoHeight) {
            updateStatus('Kamera belum siap. Silakan coba kembali.', 'error');
            isProcessing = false;
            checkInBtn.disabled = !(isVerified && !isCheckedIn && !isCheckedOut);
            checkOutBtn.disabled = !(isVerified && isCheckedIn && !isCheckedOut);
            return;
        }

        // Mengambil foto dari kamera (JPEG)
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.translate(canvas.width, 0);
        ctx.scale(-1, 1);
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        const photoData = canvas.toDataURL('image/jpeg', 0.7);

        const url = action === 'in' ? '/api/attendance/check-in' : '/api/attendance/check-out';

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'Authorization': 'Bearer ' + token },
                body: JSON.stringify({
                    latitude: currentLocation.latitude,
                    longitude: currentLocation.longitude,
                    descriptor: currentDescriptor,
                    photo: photoData
                })
            });

            const text = await response.text();
            let data = {};
            try { data = JSON.parse(text); } catch (e) { throw new Error('Respons server tidak valid: ' + text.substring(0, 100)); }

            if (response.ok) {
                alert(data.message);
                if (action === 'in') {
                    isCheckedIn = true;
                    isVerified = false;
                    resetHeadCalibration();
                    updateStatus('Check-In berhasil. Lakukan verifikasi gerakan kepala untuk Check-Out.', 'success');
                    checkInBtn.disabled = true;
                    checkOutBtn.disabled = true;
                    isProcessing = false;
                } else {
                    isCheckedOut = true;
                    alert('Check-Out berhasil!');
                    window.location.href = '<?php echo e(route("pegawai.dashboard")); ?>';
                }
            } else {
                throw new Error(data.message || 'Gagal memproses absensi.');
            }
        } catch (error) {
            alert(error.message);
            isProcessing = false;
            checkInBtn.disabled = !(!isCheckedIn && !isCheckedOut);
            checkOutBtn.disabled = !(isCheckedIn && !isCheckedOut);
        }
    }

    // ==========================================
    // MENGAMBIL LOKASI GPS
    // ==========================================
    async function getCurrentLocation() {
        if (!navigator.geolocation) {
            updateStatus('Browser tidak mendukung lokasi.', 'error');
            return false;
        }

        return new Promise((resolve) => {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    currentLocation = { latitude: position.coords.latitude, longitude: position.coords.longitude };
                    locationDiv.innerText = 'Lokasi berhasil diperoleh.';
                    resolve(true);
                },
                (error) => {
                    currentLocation = null;
                    locationDiv.innerText = 'Lokasi tidak tersedia.';
                    updateStatus('Izinkan akses lokasi untuk melakukan absensi.', 'error');
                    resolve(false);
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        });
    }

    // ==========================================
    // EVENT TOMBOL & INISIALISASI
    // ==========================================
    if (checkInBtn) checkInBtn.addEventListener('click', () => sendAttendance('in'));
    if (checkOutBtn) checkOutBtn.addEventListener('click', () => sendAttendance('out'));

    async function initializeAttendance() {
        if (checkInBtn) checkInBtn.disabled = true;
        if (checkOutBtn) checkOutBtn.disabled = true;

        const locationReady = await getCurrentLocation();
        if (!locationReady) return;

        updateStatus('Memuat model deteksi wajah...', 'processing');
        const modelsLoaded = await loadModels();
        if (!modelsLoaded) return;

        const cameraReady = await startCamera();
        if (!cameraReady) return;

        startRealTimeDetection();
    }

    initializeAttendance();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.pegawai', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\absensi\resources\views/pegawai/absensi.blade.php ENDPATH**/ ?>