@extends('layouts.app')

@section('title', 'Pengaturan Profil')
@section('page_title', 'Profil Pengguna')
@section('page_subtitle', 'Kelola informasi identitas akun dan keamanan kata sandi Anda')

@section('content')
<div class="row g-4">
    <!-- Profil Info Card -->
    <div class="col-lg-7">
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Informasi Data Diri</h5>
                    <p class="mb-0 small text-secondary-custom">Perbarui nama dan alamat email akun Anda</p>
                </div>
                <div class="user-avatar" style="width: 44px; height: 44px; font-size: 1.2rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            </div>

            <div class="card-body-custom">
                <form action="{{ $user->role === 'admin' ? route('admin.profile.update') : route('student.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label-custom">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control form-control-custom @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    @if ($user->role === 'siswa')
                        <div class="mb-3">
                            <label for="nis" class="form-label-custom">Nomor Induk Siswa (NIS)</label>
                            <input type="text" name="nis" id="nis" class="form-control form-control-custom @error('nis') is-invalid @enderror"
                                   value="{{ old('nis', $user->nis) }}" required>
                            @error('nis')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="email" class="form-label-custom">Alamat Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-custom @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label-custom">Peran Akun (Role)</label>
                        <input type="text" class="form-control form-control-custom bg-light"
                               value="{{ $user->role === 'admin' ? 'Administrator Sistem' : 'Siswa Terdaftar' }}" readonly>
                        <small class="text-secondary-custom">Peran akun ditentukan oleh sistem sekolah.</small>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Ganti Password Card -->
    <div class="col-lg-5">
        <div class="card-custom">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Ganti Password</h5>
                    <p class="mb-0 small text-secondary-custom">Tingkatkan keamanan dengan sandi kuat</p>
                </div>
                <div class="stat-icon stat-icon-green" style="width: 44px; height: 44px; font-size: 1.25rem;">
                    <i class="bi bi-key-fill"></i>
                </div>
            </div>

            <div class="card-body-custom">
                <form action="{{ $user->role === 'admin' ? route('admin.profile.password') : route('student.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="current_password" class="form-label-custom">Password Saat Ini</label>
                        <input type="password" name="current_password" id="current_password"
                               class="form-control form-control-custom @error('current_password') is-invalid @enderror"
                               required placeholder="Masukkan password lama">
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label-custom">Password Baru</label>
                        <input type="password" name="password" id="password"
                               class="form-control form-control-custom @error('password') is-invalid @enderror"
                               required placeholder="Minimal 6 karakter">
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label-custom">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control form-control-custom"
                               required placeholder="Ulangi password baru">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-outline-custom w-100">
                            <i class="bi bi-shield-lock me-1"></i> Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
