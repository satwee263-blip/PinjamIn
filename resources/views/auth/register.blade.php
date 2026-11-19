@extends('layouts.auth')

@section('title', 'Registrasi Akun Siswa')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color: var(--main-text);">Daftar Akun Siswa</h3>
    <p class="text-secondary-custom small mb-0">Lengkapi data diri Anda untuk mulai meminjam fasilitas sekolah.</p>
</div>

<form action="{{ route('register') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label-custom">Nama Lengkap Siswa</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                <i class="bi bi-person"></i>
            </span>
            <input type="text" class="form-control form-control-custom border-start-0 ps-0 @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap sesuai absen">
        </div>
        @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="nis" class="form-label-custom">Nomor Induk Siswa (NIS)</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                <i class="bi bi-card-text"></i>
            </span>
            <input type="text" class="form-control form-control-custom border-start-0 ps-0 @error('nis') is-invalid @enderror"
                   id="nis" name="nis" value="{{ old('nis') }}" required placeholder="contoh: 20241010">
        </div>
        @error('nis')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label-custom">Alamat Email Aktif</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                <i class="bi bi-envelope"></i>
            </span>
            <input type="email" class="form-control form-control-custom border-start-0 ps-0 @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required placeholder="email.anda@gmail.com / sch.id">
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="row g-2 mb-4">
        <div class="col-md-6">
            <label for="password" class="form-label-custom">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" class="form-control form-control-custom border-start-0 ps-0 @error('password') is-invalid @enderror"
                       id="password" name="password" required placeholder="Min. 6 karakter">
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="password_confirmation" class="form-label-custom">Ulangi Password</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                    <i class="bi bi-shield-check"></i>
                </span>
                <input type="password" class="form-control form-control-custom border-start-0 ps-0"
                       id="password_confirmation" name="password_confirmation" required placeholder="Konfirmasi password">
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary-custom w-100 py-2 fs-6 mb-3">
        <i class="bi bi-person-plus me-2"></i> Buat Akun Siswa
    </button>
</form>

<div class="text-center pt-2">
    <p class="small text-secondary-custom mb-0">
        Sudah memiliki akun terdaftar?
        <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">Masuk ke Sini</a>
    </p>
</div>
@endsection
