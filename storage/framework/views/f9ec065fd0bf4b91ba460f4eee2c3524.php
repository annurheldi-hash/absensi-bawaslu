

<?php $__env->startSection('title', 'Profil Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="profil">
    <div class="card-profil">

        <header class="head">
            <span class="head-icon" aria-hidden="true"><i class="bi bi-person-circle"></i></span>
            <div>
                <h1>Profil Saya</h1>
                <p>Kelola Data Diri</p>
            </div>
        </header>

        <form id="profileForm" action="<?php echo e(route('pegawai.profile.update')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="body">

                
                <div class="avatar-block">
                    <div class="avatar">
                        <img id="previewAvatar"
                             src="<?php echo e($user->foto_profil ? asset('storage/' . $user->foto_profil) : 'data:image/gif;base64,R0lGODlhAQABAAAAACw='); ?>"
                             alt="Foto Profil" <?php echo e($user->foto_profil ? '' : 'hidden'); ?>>
                        <span id="avatarInitial" <?php echo e($user->foto_profil ? 'hidden' : ''); ?>><?php echo e(mb_strtoupper(mb_substr($user->name, 0, 1))); ?></span>
                    </div>

                    <button type="button" id="pickPhoto" class="btn-ghost">
                        <i class="bi bi-camera" aria-hidden="true"></i> Ganti foto
                    </button>
                    

                    <input type="file" id="imageInput" class="d-none" accept="image/*">
                    <input type="hidden" name="foto_profil_crop" id="foto_profil_crop">
                </div>

                
                <section class="section">
                    <h2>Data diri</h2>

                    <div class="mb-3">
                        <label for="nip" class="form-label">NIP</label>
                        <div class="input-group">
                            <input type="text" id="nip" class="form-control" value="<?php echo e($user->nip); ?>" disabled readonly>
                            <span class="input-group-text"><i class="bi bi-lock-fill" aria-hidden="true"></i></span>
                        </div>
                        <small class="hint">NIP tidak dapat diubah</small>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <div class="input-group has-validation">
                            <input type="text" id="name" name="name" class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('name', $user->name)); ?>" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group has-validation">
                            <input type="email" id="email" name="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   value="<?php echo e(old('email', $user->email)); ?>" required>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                </section>

                
                <section class="section">
                    <h2>Ubah password</h2>
                    <p class="hint mb-3">Kosongkan kedua kolom di bawah jika tidak ingin mengubah password.</p>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password Baru</label>
                        <div class="input-group has-validation">
                            <input type="password" id="password" name="password"
                                   class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   placeholder="Masukkan password baru" autocomplete="new-password">
                            <button type="button" class="btn btn-toggle" data-toggle-password="password"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye-fill" aria-hidden="true"></i>
                            </button>
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="mb-1">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" placeholder="Konfirmasi password baru" autocomplete="new-password">
                            <button type="button" class="btn btn-toggle" data-toggle-password="password_confirmation"
                                    aria-label="Tampilkan password" aria-pressed="false">
                                <i class="bi bi-eye-fill" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </section>

                
                <div class="actions">
                    <a href="<?php echo e(route('pegawai.dashboard')); ?>" class="btn-ghost">
                        <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali
                    </a>
                    <button type="submit" id="saveBtn" class="btn btn-primary btn-simpan">
                        <i class="bi bi-save" aria-hidden="true"></i> Simpan Perubahan
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


<div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Potong Gambar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="crop-wrap">
                    <img id="cropImage" src="" alt="Gambar yang akan dipotong">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="cropButton" class="btn btn-primary">Potong &amp; Upload</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    /* Warna mengikuti palet di layout (layouts/pegawai.blade.php).
       Angka setelah koma hanya cadangan jika variabel layout tidak ada. */
    .profil {
        --a-navy: var(--navy, #82651f);
        --a-action: var(--blue, #E62129);
        --a-paper: var(--paper, #fbf5f5);
        --a-ink: var(--ink, #34361c);
        --a-line: var(--line, #d9eaea);
        --a-gold: var(--gold, #d9b66a);
        max-width: 720px;
        margin: 0 auto;
        color: var(--a-ink);
    }

    .profil [hidden] {
        display: none !important;
    }

    .profil .card-profil {
        overflow: hidden;
        background: #fff;
        border: 1px solid var(--a-line);
        border-radius: 14px;
    }

    /* ---------- Judul ---------- */
    .profil .head {
        display: flex;
        align-items: center;
        gap: .9rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--a-line);
    }

    .profil .head-icon {
        display: grid;
        place-items: center;
        flex: none;
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: var(--a-navy);
        color: #fff;
        font-size: 1.5rem;
    }

    .profil .head h1 {
        margin: 0;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .profil .head p {
        margin: .15rem 0 0;
        font-size: .92rem;
        opacity: .75;
    }

    .profil .body {
        padding: 1.5rem;
    }

    /* ---------- Foto profil ---------- */
    .profil .avatar-block {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .8rem;
        padding-bottom: 1.5rem;
    }

    .profil .avatar {
        display: grid;
        place-items: center;
        width: 140px;
        height: 140px;
        overflow: hidden;
        border: 4px solid #fff;
        border-radius: 50%;
        background: var(--a-navy);
        box-shadow: 0 0 0 2px var(--a-gold);
        color: #fff;
        font-size: 3.2rem;
        font-weight: 700;
    }

    .profil .avatar img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ---------- Bagian formulir ---------- */
    .profil .section {
        padding-top: 1.5rem;
        margin-top: .25rem;
        border-top: 1px solid var(--a-line);
    }

    .profil .section + .section {
        margin-top: 1.5rem;
    }

    .profil .section h2 {
        margin: 0 0 1rem;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .profil .form-label {
        margin-bottom: .4rem;
        font-size: .9rem;
        font-weight: 600;
    }

    .profil .hint {
        display: block;
        margin-top: .35rem;
        font-size: .82rem;
        opacity: .75;
    }

    .profil .input-group {
        border-radius: .5rem;
    }

    .profil .input-group .input-group-text,
    .profil .input-group .form-control,
    .profil .input-group .btn-toggle {
        padding-top: .65rem;
        padding-bottom: .65rem;
        border-color: var(--a-line);
    }

    .profil .input-group .input-group-text {
        background: #fff;
        color: var(--a-ink);
    }

    .profil .input-group .form-control:disabled {
        background: var(--a-paper);
    }

    .profil .input-group .form-control.is-invalid {
        border-color: #dc3545;
    }

    .profil .btn-toggle,
    .btn.btn-toggle {
        background: #fff;
        color: var(--a-ink);
        border: 1px solid var(--a-line);
    }

    .profil .btn-toggle:hover,
    .profil .btn-toggle:focus-visible {
        background: var(--a-paper);
        color: var(--a-ink);
    }

    /* ---------- Tombol ---------- */
    .profil .btn-ghost {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .45rem;
        padding: .6rem 1.1rem;
        background: #fff;
        border: 1px solid var(--a-line);
        border-radius: .6rem;
        color: var(--a-ink);
        font-weight: 500;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .15s ease, border-color .15s ease;
    }

    .profil .btn-ghost:hover {
        background: var(--a-paper);
        border-color: var(--a-ink);
        color: var(--a-ink);
    }

    .profil .btn-ghost:focus-visible {
        outline: 2px solid var(--a-ink);
        outline-offset: 2px;
    }

    .profil .btn-simpan {
        padding: .65rem 1.4rem;
        border-radius: .6rem;
        font-weight: 600;
    }

    .profil .actions {
        display: flex;
        justify-content: flex-end;
        gap: .75rem;
        margin-top: 1.75rem;
        padding-top: 1.25rem;
        border-top: 1px solid var(--a-line);
    }

    @media (max-width: 575.98px) {
        .profil .body {
            padding: 1.1rem;
        }

        .profil .head {
            padding: 1rem 1.1rem;
        }

        .profil .actions {
            flex-direction: column-reverse;
        }

        .profil .actions .btn-ghost,
        .profil .actions .btn-simpan {
            width: 100%;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .profil * {
            transition: none !important;
        }
    }

    /* ---------- Modal potong gambar ---------- */
    #cropModal .modal-content {
        border: 1px solid var(--line, #d9eaea);
        border-radius: 14px;
    }

    #cropModal .modal-header,
    #cropModal .modal-footer {
        border-color: var(--line, #d9eaea);
    }

    #cropModal .modal-title {
        font-weight: 700;
    }

    /* Area potong dengan tinggi tetap. Cropper mengukur ukuran wadah ini,
       sehingga gambar besar tidak lagi meluber keluar dari modal. */
    #cropModal .crop-wrap {
        height: min(60vh, 500px);
    }

    #cropModal .crop-wrap img {
        display: block;
        max-width: 100%;
        max-height: 100%;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('imageInput');
        const pickPhoto = document.getElementById('pickPhoto');
        const cropModal = new bootstrap.Modal(document.getElementById('cropModal'));
        const cropImage = document.getElementById('cropImage');
        const cropButton = document.getElementById('cropButton');
        const fotoProfilCrop = document.getElementById('foto_profil_crop');
        const previewAvatar = document.getElementById('previewAvatar');
        const avatarInitial = document.getElementById('avatarInitial');
        const profileForm = document.getElementById('profileForm');
        const saveBtn = document.getElementById('saveBtn');
        const saveBtnHtml = saveBtn.innerHTML;

        let cropper = null;

        // Tombol "Ganti foto" membuka pemilih file
        pickPhoto.addEventListener('click', function () {
            imageInput.click();
        });

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (event) {
                cropImage.src = event.target.result;
                cropModal.show(); // Cropper dibuat setelah modal selesai terbuka (lihat di bawah)
            };
            reader.readAsDataURL(file);
        });

        // Inisialisasi Cropper setelah modal benar-benar terbuka,
        // agar ukuran area potong terbaca dengan benar
        document.getElementById('cropModal').addEventListener('shown.bs.modal', function () {
            if (cropper) cropper.destroy();
            cropper = new Cropper(cropImage, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                cropBoxResizable: true,
                cropBoxMovable: true,
                minCropBoxWidth: 100,
                minCropBoxHeight: 100,
            });
        });

        cropButton.addEventListener('click', function () {
            if (!cropper) return;

            // Dapatkan hasil crop sebagai canvas
            const canvas = cropper.getCroppedCanvas({
                width: 300,
                height: 300,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            // Ubah ke base64
            const croppedImage = canvas.toDataURL('image/png');
            fotoProfilCrop.value = croppedImage; // simpan ke hidden input

            // Tampilkan preview (gambar menggantikan huruf inisial jika ada)
            previewAvatar.src = croppedImage;
            previewAvatar.hidden = false;
            avatarInitial.hidden = true;

            cropModal.hide();
            imageInput.value = ''; // reset input file
        });

        // Reset cropper saat modal ditutup
        document.getElementById('cropModal').addEventListener('hidden.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });

        // Tampilkan / sembunyikan password
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.togglePassword);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', String(show));
                btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
                btn.innerHTML = show
                    ? '<i class="bi bi-eye-slash-fill" aria-hidden="true"></i>'
                    : '<i class="bi bi-eye-fill" aria-hidden="true"></i>';
            });
        });

        // Cegah klik ganda saat form sedang dikirim
        profileForm.addEventListener('submit', function () {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Menyimpan...';
        });

        // Kembalikan tombol jika pengguna menekan "Back" di browser
        window.addEventListener('pageshow', function () {
            saveBtn.disabled = false;
            saveBtn.innerHTML = saveBtnHtml;
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.pegawai', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\absensi\resources\views/pegawai/profile.blade.php ENDPATH**/ ?>