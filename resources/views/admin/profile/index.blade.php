@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
@php($user = auth()->user())

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
    /* Custom CSS minimalis khusus untuk Cropper & Avatar */
    .adm-profil [hidden] { display: none !important; }
    
    /* Palet Tema Admin */
    :root {
        --adm-maroon: #8b1118;
        --adm-maroon-soft: rgba(139, 17, 24, 0.1);
    }

    /* Avatar Style */
    .avatar-img {
        width: 120px;
        height: 120px;
        border: 3px solid #fff;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        object-fit: cover;
    }
    .avatar-initial {
        width: 120px;
        height: 120px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--adm-maroon); /* Warna Maroon */
        color: #fff;
        font-size: 3rem;
        font-weight: 700;
        border: 3px solid #fff;
        border-radius: 50%;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* Cropper Area */
    #cropModal .crop-wrap {
        height: min(60vh, 500px);
        background-color: #f8f9fa;
        border: 1px dashed #dee2e6;
        border-radius: 8px;
        overflow: hidden;
    }
    #cropModal .crop-wrap img {
        display: block;
        max-width: 100%;
        max-height: 100%;
    }
</style>

<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Profil Saya</h4>
        <p class="text-muted mb-0 small">Perbarui informasi akun dan foto profil Anda.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mx-auto adm-profil">
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <form id="profileForm" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Foto profil --}}
                    <div class="d-flex justify-content-center mb-4">
                        <div class="position-relative">
                            <img id="previewAvatar" class="avatar-img"
                                 src="{{ $user->foto_profil ? asset('storage/' . $user->foto_profil) : 'data:image/gif;base64,R0lGODlhAQABAAAAACw=' }}"
                                 alt="Foto Profil" {{ $user->foto_profil ? '' : 'hidden' }}>
                            <div id="avatarInitial" class="avatar-initial" aria-hidden="true" {{ $user->foto_profil ? 'hidden' : '' }}>
                                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                        </div>
                    </div>

                    <!-- Seksi Informasi Dasar -->
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-person me-2" style="color: var(--adm-maroon);"></i> Informasi Dasar</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label text-muted small fw-semibold">Nama Lengkap</label>
                            <input type="text" id="name" name="name"
                                   class="form-control shadow-sm @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label text-muted small fw-semibold">Alamat Email</label>
                            <input type="email" id="email" name="email"
                                   class="form-control shadow-sm @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Seksi Foto Profil -->
                    <h6 class="fw-bold text-dark mb-3 mt-4"><i class="bi bi-image me-2" style="color: var(--adm-maroon);"></i> Foto Profil</h6>
                    <div class="bg-light rounded-3 p-3 border mb-4">
                        <label for="imageInput" class="form-label text-muted small fw-semibold">Pilih Gambar Baru</label>
                        {{-- Tanpa atribut name: file asli tidak ikut dikirim, yang dikirim hasil potongan lewat foto_profil_crop --}}
                        <input type="file" id="imageInput"
                               class="form-control shadow-sm @error('foto_profil_crop') is-invalid @enderror"
                               accept="image/*">
                        <input type="hidden" name="foto_profil_crop" id="foto_profil_crop">
                        @error('foto_profil_crop')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text small mt-2">Pilih gambar sesuai keinginan.</div>
                        
                        <div id="cropInfo" class="alert alert-success py-2 px-3 mt-3 mb-0 small border-0" hidden>
                            <i class="bi bi-check-circle-fill me-1"></i> Foto baru siap. Klik "Simpan Perubahan" untuk menyimpannya.
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <!-- Seksi Keamanan -->
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-shield-lock me-2" style="color: var(--adm-maroon);"></i> Ganti Password</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label text-muted small fw-semibold">Password Baru</label>
                            <input type="password" id="password" name="password"
                                   class="form-control shadow-sm @error('password') is-invalid @enderror"
                                   placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label text-muted small fw-semibold">Konfirmasi Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control shadow-sm" placeholder="Ulangi password baru" autocomplete="new-password">
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-3 mt-5 border-top pt-4">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border shadow-sm px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" id="saveBtn" class="btn btn-primary px-4 shadow-sm" style="background-color: var(--adm-maroon); border-color: var(--adm-maroon);">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- ===== MODAL CROP ===== --}}
<div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Potong Gambar (Crop)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="crop-wrap">
                    <img id="cropImage" src="" alt="Gambar yang akan dipotong">
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="cropButton" class="btn btn-primary px-4" style="background-color: var(--adm-maroon); border-color: var(--adm-maroon);">Potong &amp; Gunakan</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('imageInput');
        const cropModalEl = document.getElementById('cropModal');
        const cropModal = new bootstrap.Modal(cropModalEl);
        const cropImage = document.getElementById('cropImage');
        const cropButton = document.getElementById('cropButton');
        const fotoProfilCrop = document.getElementById('foto_profil_crop');
        const previewAvatar = document.getElementById('previewAvatar');
        const avatarInitial = document.getElementById('avatarInitial');
        const cropInfo = document.getElementById('cropInfo');
        const profileForm = document.getElementById('profileForm');
        const saveBtn = document.getElementById('saveBtn');
        const saveBtnHtml = saveBtn.innerHTML;

        let cropper = null;

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar.');
                imageInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                cropImage.src = event.target.result;
                cropModal.show(); 
            };
            reader.readAsDataURL(file);
        });

        cropModalEl.addEventListener('shown.bs.modal', function () {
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

            const canvas = cropper.getCroppedCanvas({
                width: 300,
                height: 300,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            const croppedImage = canvas.toDataURL('image/png');
            fotoProfilCrop.value = croppedImage; 

            previewAvatar.src = croppedImage;
            previewAvatar.hidden = false;
            avatarInitial.hidden = true;
            cropInfo.hidden = false;

            cropModal.hide();
        });

        cropModalEl.addEventListener('hidden.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            imageInput.value = '';
        });

        profileForm.addEventListener('submit', function () {
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Menyimpan...';
        });

        window.addEventListener('pageshow', function () {
            saveBtn.disabled = false;
            saveBtn.innerHTML = saveBtnHtml;
        });
    });
</script>
@endsection