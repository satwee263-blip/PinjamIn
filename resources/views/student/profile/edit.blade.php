@extends('layouts.app')

@section('title', 'Profil')
@section('page_title', 'Pengaturan Profil')
@section('page_subtitle', 'Kelola identitas akun dan keamanan kata sandi')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <section class="surface">
            <div class="surface-header">
                <div><h2 class="surface-title">Informasi akun</h2><p class="surface-subtitle">Perbarui data profil Anda.</p></div>
                <div class="user-avatar" style="width:42px;height:42px;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            </div>
            <div class="surface-body">
                <form action="{{ $user->role === 'admin' ? route('admin.profile.update') : route('student.profile.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label-custom">Nama lengkap</label>
                        <input type="text" name="name" id="name" class="form-control-custom @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                    </div>
                    @if ($user->role === 'siswa')
                    <div class="mb-3">
                        <label for="nis" class="form-label-custom">Nomor Induk Siswa (NIS)</label>
                        <input type="text" name="nis" id="nis" class="form-control-custom @error('nis') is-invalid @enderror" value="{{ old('nis', $user->nis) }}" required>
                        @error('nis') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                    </div>
                    @endif
                    <div class="mb-3">
                        <label for="email" class="form-label-custom">Alamat email</label>
                        <input type="email" name="email" id="email" class="form-control-custom @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label-custom">Peran akun</label>
                        <input type="text" class="form-control-custom" value="{{ $user->role === 'admin' ? 'Administrator' : 'Siswa' }}" readonly>
                    </div>
                    <div class="d-flex justify-content-end"><button type="submit" class="btn-primary-custom">Simpan perubahan</button></div>
                </form>
            </div>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="surface">
            <div class="surface-header">
                <div><h2 class="surface-title">Kata sandi</h2><p class="surface-subtitle">Perbarui kata sandi akun.</p></div>
            </div>
            <div class="surface-body">
                <form action="{{ $user->role === 'admin' ? route('admin.profile.password') : route('student.profile.password') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label-custom">Kata sandi saat ini</label>
                        <input type="password" name="current_password" id="current_password" class="form-control-custom @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                        @error('current_password') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label-custom">Kata sandi baru</label>
                        <input type="password" name="password" id="password" class="form-control-custom @error('password') is-invalid @enderror" required autocomplete="new-password">
                        @error('password') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label-custom">Konfirmasi kata sandi baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control-custom" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn-outline-custom w-100">Perbarui kata sandi</button>
                </form>
            </div>
        </section>
    </div>
</div>
@endsection