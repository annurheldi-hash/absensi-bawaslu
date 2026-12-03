@extends('layouts.admin')

@section('title', 'Edit Pegawai')

@section('content')
<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Edit Data Pegawai</h4>
        <p class="text-muted mb-0 small">Perbarui informasi profil dan hak akses pegawai.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <form action="{{ route('admin.pegawai.update', $pegawai->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-person-vcard me-2" style="color: #8b1118;"></i> Informasi Pribadi</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">NIP <span class="text-danger">*</span></label>
                            <input type="text" name="nip" class="form-control shadow-sm @error('nip') is-invalid @enderror" value="{{ old('nip', $pegawai->nip) }}" required>
                            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control shadow-sm @error('name') is-invalid @enderror" value="{{ old('name', $pegawai->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control shadow-sm @error('email') is-invalid @enderror" value="{{ old('email', $pegawai->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-select shadow-sm @error('role') is-invalid @enderror" required>
                                <option value="pegawai" {{ old('role', $pegawai->role) == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                                <option value="admin" {{ old('role', $pegawai->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-shield-lock me-2" style="color: #8b1118;"></i> Keamanan & Status</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Password Baru (Opsional)</label>
                            <div class="input-group has-validation shadow-sm">
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                                <button type="button" id="togglePassword" class="btn btn-light border text-muted" aria-label="Tampilkan password">
                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                </button>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold d-block">Status Akun</label>
                            <div class="form-check form-switch mt-2">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input cursor-pointer" value="1" {{ old('is_active', $pegawai->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label cursor-pointer ms-1 mt-1" for="is_active">Akun Aktif</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-3 mt-4">
                <a href="{{ route('admin.pegawai.index') }}" class="btn btn-light border shadow-sm px-4">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary px-4 shadow-sm" style="background-color: #8b1118; border-color: #8b1118;">
                    <i class="bi bi-save me-1"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Tampilkan / sembunyikan password
    (function () {
        const input = document.getElementById('password');
        const btn = document.getElementById('togglePassword');

        btn.addEventListener('click', function () {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.innerHTML = show
                ? '<i class="bi bi-eye-slash" aria-hidden="true"></i>'
                : '<i class="bi bi-eye" aria-hidden="true"></i>';
        });
    })();
</script>
@endsection