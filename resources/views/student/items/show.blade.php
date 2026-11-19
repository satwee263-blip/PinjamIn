@extends('layouts.app')

@section('title', 'Detail Barang - ' . $item->item_name)
@section('page_title', 'Detail Barang')
@section('page_subtitle', 'Informasi spesifikasi barang dan ketersediaan stok')

@section('content')
<div class="mb-3">
    <a href="{{ route('student.items.index') }}" class="btn btn-sm btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
    </a>
</div>

<div class="row g-4">
    <!-- Main Detail Card -->
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="row g-0">
                <!-- Image Side -->
                <div class="col-md-5">
                    <div style="height: 100%; min-height: 320px; background-color: #F0F6F3; display: flex; align-items: center; justify-content: center; position: relative;">
                        @if ($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div class="text-center text-muted p-4">
                                <i class="bi bi-box-seam" style="font-size: 5rem; color: #9ECBB7;"></i>
                                <div class="small mt-2 text-secondary-custom">Foto belum tersedia</div>
                            </div>
                        @endif

                        <span class="position-absolute top-0 start-0 m-3 badge bg-white text-dark shadow-sm border">
                            {{ $item->category->category_name ?? 'Umum' }}
                        </span>
                    </div>
                </div>

                <!-- Info Side -->
                <div class="col-md-7 p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-light text-secondary border font-monospace">{{ $item->item_code }}</span>
                            @if ($item->stock > 0)
                                <span class="badge bg-success-subtle text-success px-3 py-1 rounded-pill fw-bold">
                                    <i class="bi bi-check-circle-fill me-1"></i> Tersedia ({{ $item->stock }} Unit)
                                </span>
                            @else
                                <span class="badge bg-danger-subtle text-danger px-3 py-1 rounded-pill fw-bold">
                                    <i class="bi bi-x-circle-fill me-1"></i> Stok Habis (0 Unit)
                                </span>
                            @endif
                        </div>

                        <h3 class="fw-bold mb-3" style="color: var(--main-text);">{{ $item->item_name }}</h3>

                        <div class="p-3 rounded-3 mb-3" style="background-color: var(--app-bg); border: 1px solid var(--border-color);">
                            <div class="row g-2 small">
                                <div class="col-6">
                                    <div class="text-secondary-custom">Kondisi Fisik:</div>
                                    <div class="fw-bold text-dark"><i class="bi bi-shield-check text-success me-1"></i> {{ $item->condition }}</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-secondary-custom">Lokasi Simpan:</div>
                                    <div class="fw-bold text-dark"><i class="bi bi-geo-alt text-success me-1"></i> {{ $item->location }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold small text-uppercase text-secondary-custom">Deskripsi & Catatan Barang:</h6>
                            <p class="small text-secondary-custom mb-0" style="line-height: 1.6;">
                                {{ $item->description ?? 'Tidak ada deskripsi detail untuk barang ini. Silakan hubungi petugas laboratorium atau sarpras untuk informasi lebih lanjut.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Action Loan Button -->
                    <div class="pt-3 border-top">
                        @if ($item->stock > 0)
                            <a href="{{ route('student.loans.create', ['item_id' => $item->id]) }}" class="btn btn-primary-custom w-100 py-2 fs-6">
                                <i class="bi bi-plus-circle me-2"></i> Ajukan Peminjaman Barang Ini
                            </a>
                        @else
                            <button type="button" class="btn btn-secondary w-100 py-2 fs-6" disabled>
                                <i class="bi bi-slash-circle me-2"></i> Stok Habis - Tidak Dapat Dipinjam
                            </button>
                            <small class="text-danger d-block text-center mt-2">
                                <i class="bi bi-exclamation-triangle me-1"></i> Barang ini sedang seluruhnya dipinjam oleh siswa lain.
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Side Info & Rules -->
    <div class="col-lg-4">
        <div class="card-custom p-4 mb-4" style="background-color: var(--light-green-subtle); border-color: #C5E6D8;">
            <h5 class="fw-bold mb-3" style="color: var(--dark-green);">
                <i class="bi bi-info-circle-fill me-2"></i> Ketentuan Peminjaman
            </h5>
            <ul class="small mb-0 ps-3 text-secondary-custom d-flex flex-column gap-2" style="line-height: 1.6;">
                <li>Pengajuan peminjaman akan diperiksa dan diverifikasi terlebih dahulu oleh petugas administrator sekolah.</li>
                <li>Setelah pengajuan disetujui, siswa dapat mengambil barang fisik di lokasi penyimpanan yang tertera.</li>
                <li>Jaga kebersihan, kelengkapan kabel, aksesoris, serta kondisi barang selama masa peminjaman.</li>
                <li>Wajib mengembalikan barang sebelum atau tepat pada tanggal rencana pengembalian.</li>
            </ul>
        </div>

        @if ($relatedItems->count() > 0)
            <div class="card-custom p-4">
                <h6 class="fw-bold mb-3">Barang Serupa Tersedia</h6>
                <div class="d-flex flex-column gap-3">
                    @foreach ($relatedItems as $rel)
                        <div class="d-flex align-items-center gap-3">
                            <div style="width: 44px; height: 44px; border-radius: 8px; background: #EAF4F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">
                                @if ($rel->image)
                                    <img src="{{ asset('storage/' . $rel->image) }}" alt="{{ $rel->item_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="bi bi-box-seam text-success"></i>
                                @endif
                            </div>
                            <div class="overflow-hidden flex-grow-1">
                                <a href="{{ route('student.items.show', $rel->id) }}" class="fw-bold small text-dark text-truncate d-block text-decoration-none">
                                    {{ $rel->item_name }}
                                </a>
                                <div class="small text-secondary-custom">Stok: {{ $rel->stock }} unit</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
