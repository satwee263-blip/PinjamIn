@extends('layouts.auth')

@section('title', 'Masuk ke Akun')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1" style="color: var(--main-text);">Selamat Datang</h3>
    <p class="text-secondary-custom small mb-0">Silakan masuk menggunakan akun siswa atau administrator.</p>
</div>

<form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label-custom">Alamat Email</label>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                <i class="bi bi-envelope"></i>
            </span>
            <input type="email" class="form-control form-control-custom border-start-0 ps-0 @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="contoh: ahmad@pinjamin.sch.id">
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <label for="password" class="form-label-custom">Password</label>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                <i class="bi bi-lock"></i>
            </span>
            <input type="password" class="form-control form-control-custom border-start-0 ps-0 @error('password') is-invalid @enderror"
                   id="password" name="password" required placeholder="Masukkan password Anda">
            <button class="btn btn-outline-secondary border border-start-0 bg-white" type="button" id="togglePassword" style="border-color: var(--border-color) !important;">
                <i class="bi bi-eye text-muted" id="eyeIcon"></i>
            </button>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" style="cursor: pointer;">
            <label class="form-check-label small text-secondary-custom" for="remember" style="cursor: pointer;">
                Ingat saya di perangkat ini
            </label>
        </div>
    </div>

    <button type="submit" class="btn btn-primary-custom w-100 py-2 fs-6 mb-3">
        <i class="bi bi-box-arrow-in-right me-2"></i> Masuk Sekarang
    </button>
</form>

<div class="text-center pt-2">
    <p class="small text-secondary-custom mb-0">
        Belum memiliki akun siswa?
        <a href="{{ route('register') }}" class="fw-bold text-success text-decoration-none">Daftar Akun Siswa</a>
    </p>
</div>

<!-- Akun Bawaan (Seeder Demo Hint) -->
<div class="mt-4 p-3 rounded-3" style="background-color: var(--light-green-subtle); border: 1px dashed var(--border-color);">
    <div class="small fw-bold mb-2" style="color: var(--dark-green);">
        <i class="bi bi-info-circle me-1"></i> Akun Demo Seeder:
    </div>
    <div class="row g-2 small">
        <div class="col-6">
            <button type="button" class="btn btn-sm btn-outline-success w-100 text-start py-1 px-2 text-truncate" onclick="fillLogin('admin@pinjamin.sch.id', 'password123')">
                <i class="bi bi-shield-lock me-1"></i> Admin
            </button>
        </div>
        <div class="col-6">
            <button type="button" class="btn btn-sm btn-outline-success w-100 text-start py-1 px-2 text-truncate" onclick="fillLogin('ahmad@pinjamin.sch.id', 'password123')">
                <i class="bi bi-person me-1"></i> Siswa (Ahmad)
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function fillLogin(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }

    const toggleBtn = document.getElementById('togglePassword');
    const passInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                passInput.type = 'password';
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    }
</script>
@endpush
@endsection
