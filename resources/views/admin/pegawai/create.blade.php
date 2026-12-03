@extends('layouts.admin')

@section('title', 'Tambah Pegawai')

@section('content')
<!-- Header Halaman -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h4 class="fw-bold mb-1 text-dark">Tambah Pegawai Baru</h4>
        <p class="text-muted mb-0 small">Masukkan data profil dan pengaturan akun pegawai.</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-10 mx-auto">
        <form action="{{ route('admin.pegawai.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-person-vcard me-2" style="color: #8b1118;"></i> Informasi Pribadi</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">NIP <span class="text-danger">*</span></label>
                            <input type="text" name="nip" class="form-control shadow-sm @error('nip') is-invalid @enderror" value="{{ old('nip') }}" required>
                            @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control shadow-sm @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control shadow-sm @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Foto Profil</label>
                            <input type="file" name="foto_profil" class="form-control shadow-sm @error('foto_profil') is-invalid @enderror">
                            @error('foto_profil')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-3 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-shield-lock me-2" style="color: #8b1118;"></i> Pengaturan Akun</h6>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control shadow-sm @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Role <span class="text-danger">*</span></label>
                            <select name="role" class="form-select shadow-sm @error('role') is-invalid @enderror" required>
                                <option value="pegawai" {{ old('role') == 'pegawai' ? 'selected' : '' }}>Pegawai</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
                    <i class="bi bi-save me-1"></i> Simpan Pegawai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection