@extends('layouts.app')

@section('title', 'Proses Pengembalian Barang - #' . str_pad($loan->id, 4, '0', STR_PAD_LEFT))
@section('page_title', 'Catat Pengembalian Barang')
@section('page_subtitle', 'Verifikasi kondisi fisik barang yang dikembalikan siswa dan pulihkan stok inventaris')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Pencatatan Pengembalian #{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</h5>
                    <p class="mb-0 small text-secondary-custom">Peminjam: <strong>{{ $loan->user->name ?? 'Siswa' }}</strong> (NIS: {{ $loan->user->nis ?? '-' }})</p>
                </div>
                <a href="{{ route('admin.returns.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                </a>
            </div>

            <div class="card-body-custom">
                <!-- Info Peminjaman Singkat -->
                <div class="p-3 rounded-3 mb-4" style="background-color: var(--light-green-subtle); border: 1px solid var(--border-color);">
                    <h6 class="fw-bold small text-uppercase" style="color: var(--dark-green);">Rincian Peminjaman Asli:</h6>
                    <div class="row g-2 small mt-1">
                        <div class="col-md-3">
                            <span class="text-secondary-custom d-block">Tanggal Pinjam:</span>
                            <strong>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</strong>
                        </div>
                        <div class="col-md-3">
                            <span class="text-secondary-custom d-block">Batas Rencana Kembali:</span>
                            <strong>{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</strong>
                        </div>
                        <div class="col-md-6">
                            <span class="text-secondary-custom d-block">Barang yang Dipinjam:</span>
                            @foreach ($loan->loanDetails as $d)
                                <span class="badge bg-white text-dark border me-1">
                                    {{ $d->item->item_name ?? 'Barang' }} ({{ $d->quantity }} unit)
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <form action="{{ route('admin.returns.store', $loan->id) }}" method="POST">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="return_date" class="form-label-custom">Tanggal Pengembalian Diterima <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                                    <i class="bi bi-calendar-check"></i>
                                </span>
                                <input type="date" name="return_date" id="return_date"
                                       class="form-control form-control-custom border-start-0 ps-0 @error('return_date') is-invalid @enderror"
                                       value="{{ old('return_date', date('Y-m-d')) }}" required>
                            </div>
                            @error('return_date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="condition" class="form-label-custom">Kondisi Fisik Barang Saat Kembali <span class="text-danger">*</span></label>
                            <select name="condition" id="condition" class="form-select form-select-custom @error('condition') is-invalid @enderror" required>
                                <option value="Baik" {{ old('condition') === 'Baik' ? 'selected' : '' }}>Baik & Lengkap (Tanpa Kerusakan)</option>
                                <option value="Rusak Ringan" {{ old('condition') === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan / Baret Pemakaian Normal</option>
                                <option value="Perlu Servis" {{ old('condition') === 'Perlu Servis' ? 'selected' : '' }}>Perlu Servis / Komponen Hilang Sebagian</option>
                            </select>
                            @error('condition')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="form-label-custom">Catatan Pemeriksaan Barang (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="form-control form-control-custom @error('notes') is-invalid @enderror"
                                  placeholder="Catatan hasil inspeksi admin (contoh: Barang dikembalikan lengkap beserta charger, kabel HDMI, dan tas bawaan dalam kondisi bersih)...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info border-0 d-flex align-items-center mb-4" style="background-color: #E0F2FE; color: #0369A1; border-radius: 12px;">
                        <i class="bi bi-info-circle-fill fs-5 me-3"></i>
                        <div class="small">
                            <strong>Penting:</strong> Menekan tombol konfirmasi akan memperbarui status peminjaman menjadi <strong>Dikembalikan (Returned)</strong> dan secara otomatis menambah kembali kuantitas stok barang ke gudang inventaris sekolah.
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-custom">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi & Selesaikan Pengembalian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
