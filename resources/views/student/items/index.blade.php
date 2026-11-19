@extends('layouts.app')

@section('title', 'Katalog Barang')
@section('page_title', 'Katalog Barang')
@section('page_subtitle', 'Cari dan pilih peralatan sekolah yang ingin Anda pinjam')

@section('content')
<!-- Filter & Search Toolbar -->
<div class="card-custom p-3 p-md-4 mb-4">
    <form action="{{ route('student.items.index') }}" method="GET" class="row g-3 align-items-end">
        <!-- Search Keyword -->
        <div class="col-lg-4 col-md-6">
            <label for="search" class="form-label-custom">Cari Barang</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" id="search" value="{{ $search }}"
                       class="form-control form-control-custom border-start-0 ps-0"
                       placeholder="Nama, kode barang, atau lokasi...">
            </div>
        </div>

        <!-- Filter Category -->
        <div class="col-lg-3 col-md-6">
            <label for="category" class="form-label-custom">Kategori</label>
            <select name="category" id="category" class="form-select form-select-custom">
                <option value="">-- Semua Kategori --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                        {{ $cat->category_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Availability -->
        <div class="col-lg-3 col-md-6">
            <label for="availability" class="form-label-custom">Ketersediaan Stok</label>
            <select name="availability" id="availability" class="form-select form-select-custom">
                <option value="">Semua Status</option>
                <option value="available" {{ $availability === 'available' ? 'selected' : '' }}>Hanya Stok Tersedia (> 0)</option>
                <option value="out_of_stock" {{ $availability === 'out_of_stock' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>
        </div>

        <!-- Action Buttons -->
        <div class="col-lg-2 col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-grow-1">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <a href="{{ route('student.items.index') }}" class="btn btn-outline-custom" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>
</div>

<!-- Grid Katalog Barang -->
<div class="row g-4 mb-4">
    @forelse ($items as $item)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="item-card">
                <!-- Image Container -->
                <div class="item-img-container">
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" class="item-img">
                    @else
                        <div class="item-img-placeholder">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    @endif

                    <!-- Stock Tag -->
                    @if ($item->stock > 0)
                        <span class="item-stock-tag bg-success text-white">
                            <i class="bi bi-check2"></i> Stok: {{ $item->stock }}
                        </span>
                    @else
                        <span class="item-stock-tag bg-danger text-white">
                            <i class="bi bi-x-circle"></i> Stok Habis
                        </span>
                    @endif
                </div>

                <!-- Card Body -->
                <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="badge bg-light text-secondary border small">{{ $item->category->category_name ?? 'Umum' }}</span>
                        <small class="text-secondary-custom fw-semibold font-monospace">{{ $item->item_code }}</small>
                    </div>

                    <h5 class="fw-bold fs-6 mb-2 text-dark text-truncate" title="{{ $item->item_name }}">
                        {{ $item->item_name }}
                    </h5>

                    <p class="small text-secondary-custom mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">
                        {{ $item->description ?? 'Tidak ada keterangan tambahan.' }}
                    </p>

                    <div class="pt-2 border-top mb-3 small text-secondary-custom">
                        <div class="d-flex align-items-center gap-1 mb-1 text-truncate">
                            <i class="bi bi-geo-alt text-success"></i>
                            <span class="text-truncate">{{ $item->location }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 text-truncate">
                            <i class="bi bi-shield-check text-success"></i>
                            <span>Kondisi: <strong>{{ $item->condition }}</strong></span>
                        </div>
                    </div>

                    <div class="mt-auto">
                        <a href="{{ route('student.items.show', $item->id) }}" class="btn btn-outline-custom w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                            <span>Lihat Detail</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card-custom p-5 text-center">
                <i class="bi bi-search text-muted" style="font-size: 3.5rem;"></i>
                <h5 class="fw-bold mt-3 mb-1">Tidak Ditemukan Barang</h5>
                <p class="text-secondary-custom mb-3">Tidak ada barang yang cocok dengan kriteria pencarian atau filter Anda.</p>
                <div>
                    <a href="{{ route('student.items.index') }}" class="btn btn-primary-custom">
                        Reset Semua Filter
                    </a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
@if ($items->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $items->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
