@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="auth-form-header">
    <h1>Masuk ke akun</h1>
    <p>Gunakan akun siswa atau administrator untuk mengakses PinjamIn.</p>
</div>

<form action="{{ route('login') }}" method="POST" novalidate>
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label-custom">Alamat email</label>
        <div class="input-icon-wrap">
            <i class="bi bi-envelope" aria-hidden="true"></i>
            <input type="email" class="form-control-custom @error('email') is-invalid @enderror"
                   id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                   placeholder="nama@sekolah.sch.id">
        </div>
        @error('email')
            <div class="invalid-feedback-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label-custom">Kata sandi</label>
        <div class="input-icon-wrap">
            <i class="bi bi-lock" aria-hidden="true"></i>
            <input type="password" class="form-control-custom @error('password') is-invalid @enderror"
                   id="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan kata sandi" style="padding-right:44px;">
            <button class="btn-ghost-custom btn-icon position-absolute top-50 end-0 translate-middle-y me-1" type="button" id="togglePassword" aria-label="Tampilkan kata sandi">
                <i class="bi bi-eye" id="eyeIcon" aria-hidden="true"></i>
            </button>
        </div>
        @error('password')
            <div class="invalid-feedback-custom">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
            <label class="form-check-label small text-secondary-custom" for="remember">Ingat saya</label>
        </div>
    </div>

    <button type="submit" class="btn-primary-custom w-100 mb-0">Masuk ke dashboard</button>
</form>

<div class="auth-divider">Akses baru</div>

<p class="small text-secondary-custom mb-0 text-center">
    Belum memiliki akun siswa?
    <a href="{{ route('register') }}" class="fw-semibold" style="color:var(--text);">Daftar akun siswa</a>
</p>

<details class="auth-demo">
    <summary>Akun demo untuk pengujian</summary>
    <div class="auth-demo-body">
        <p class="small text-secondary-custom mb-2 mt-2">Gunakan akun seeder jika tersedia di lingkungan lokal.</p>
        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn-outline-custom btn-sm-custom" onclick="fillLogin('admin@pinjamin.sch.id','password123')">Isi akun admin</button>
            <button type="button" class="btn-outline-custom btn-sm-custom" onclick="fillLogin('ahmad@pinjamin.sch.id','password123')">Isi akun siswa</button>
        </div>
    </div>
</details>

@push('scripts')
<script>
    function fillLogin(email, pass) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = pass;
    }
    (function () {
        const toggleBtn = document.getElementById('togglePassword');
        const passInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        if (!toggleBtn || !passInput) return;
        toggleBtn.addEventListener('click', function () {
            const hidden = passInput.type === 'password';
            passInput.type = hidden ? 'text' : 'password';
            eyeIcon.classList.toggle('bi-eye', !hidden);
            eyeIcon.classList.toggle('bi-eye-slash', hidden);
            toggleBtn.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    })();
</script>
@endpush
@endsection
