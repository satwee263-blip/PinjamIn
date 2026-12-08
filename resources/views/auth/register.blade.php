@extends('layouts.auth')

@section('title', 'Daftar Akun Siswa')

@section('content')
<div class="auth-form-header">
    <p class="auth-kicker" style="margin-bottom:10px;">Registrasi siswa</p>
    <h1>Buat akun siswa</h1>
    <p>Lengkapi data diri untuk mengajukan peminjaman barang sekolah.</p>
</div>

<form action="{{ route('register') }}" method="POST" novalidate>
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label-custom">Nama lengkap</label>
        <div class="input-icon-wrap">
            <i class="bi bi-person" aria-hidden="true"></i>
            <input type="text" class="form-control-custom @error('name') is-invalid @enderror"
                   id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Nama sesuai data sekolah">
        </div>
        @error('name') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="nis" class="form-label-custom">Nomor Induk Siswa (NIS)</label>
        <div class="input-icon-wrap">
            <i class="bi bi-card-text" aria-hidden="true"></i>
            <input type="text" class="form-control-custom @error('nis') is-invalid @enderror"
                   id="nis" name="nis" value="{{ old('nis') }}" required inputmode="numeric"
                   placeholder="Contoh: 20241010">
        </div>
        @error('nis') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label-custom">Alamat email</label>
        <div class="input-icon-wrap">
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <input type="email" class="form-control-custom @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   placeholder="nama@email.com">
        </div>
        @error('email') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6">
            <label for="password" class="form-label-custom">Kata sandi</label>
            <div class="input-icon-wrap">
                <i class="bi bi-lock" aria-hidden="true"></i>
                <input type="password" class="form-control-custom @error('password') is-invalid @enderror"
                       id="password" name="password" required autocomplete="new-password" placeholder="Minimal 6 karakter">
            </div>
            @error('password') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
        </div>
        <div class="col-sm-6">
            <label for="password_confirmation" class="form-label-custom">Konfirmasi kata sandi</label>
            <div class="input-icon-wrap">
                <i class="bi bi-shield-check" aria-hidden="true"></i>
                <input type="password" class="form-control-custom"
                       id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
            </div>
        </div>
    </div>

    <button type="submit" class="btn-primary-custom w-100 mb-0">Buat akun siswa</button>
</form>

<div class="auth-divider">Sudah terdaftar</div>

<p class="small text-secondary-custom mb-0 text-center">
    Sudah memiliki akun?
    <a href="{{ route('login') }}" class="fw-semibold" style="color:var(--text);">Masuk di sini</a>
</p>
@endsection
