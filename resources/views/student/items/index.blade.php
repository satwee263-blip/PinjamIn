@extends('layouts.app')

@section('title', 'Katalog Barang')
@section('page_title', 'Katalog Barang')
@section('page_subtitle', 'Telusuri barang sekolah yang tersedia untuk dipinjam')

@section('content')
<section class="surface section-gap">
    <div class="surface-body">
        <form action="{{ route('student.items.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label for="search" class="form-label-custom">Cari barang</label>
                <div class="input-icon-wrap">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="text" name="search" id="search" value="{{ $search }}" class="form-control-custom" placeholder="Nama, kode, atau lokasi">
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="category" class="form-label-custom">Kategori</label>
                <select name="category" id="category" class="form-select-custom">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="availability" class="form-label-custom">Ketersediaan</label>
                <select name="availability" id="availability" class="form-select-custom">
                    <option value="">Semua status</option>
                    <option value="available" {{ $availability === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="out_of_stock" {{ $availability === 'out_of_stock' ? 'selected' : '' }}>Stok habis</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6 d-flex gap-2">
                <button type="submit" class="btn-primary-custom flex-grow-1">Terapkan</button>
                <a href="{{ route('student.items.index') }}" class="btn-outline-custom btn-icon" aria-label="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</section>

<div class="row g-4">
    @forelse ($items as $item)
        <div class="col-xl-3 col-lg-4 col-md-6">
            <article class="item-card">
                <div class="item-img-container">
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" class="item-img" loading="lazy" width="640" height="480">
                    @else
                        <div class="item-img-placeholder"><i class="bi bi-box-seam" aria-hidden="true"></i></div>
                    @endif
                    <span class="item-stock-tag {{ $item->stock > 0 ? 'stock-ok' : 'stock-empty' }}">
                        {{ $item->stock > 0 ? 'Stok ' . $item->stock : 'Stok habis' }}
                    </span>
                </div>
                <div class="item-body">
                    <div class="item-category">{{ $item->category->category_name ?? 'Umum' }}</div>
                    <h2 class="item-name">{{ $item->item_name }}</h2>
                    <p class="item-desc">{{ $item->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
                    <div class="item-meta">
                        <span><i class="bi bi-upc" aria-hidden="true"></i>{{ $item->item_code }}</span>
                        <span><i class="bi bi-geo-alt" aria-hidden="true"></i>{{ $item->location }}</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('student.items.show', $item->id) }}" class="btn-outline-custom w-100">Lihat detail</a>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="surface">
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-search"></i></div>
                    <h3>Barang tidak ditemukan</h3>
                    <p>Coba ubah kata kunci atau reset filter.</p>
                    <a href="{{ route('student.items.index') }}" class="btn-primary-custom">Reset filter</a>
                </div>
            </div>
        </div>
    @endforelse
</div>

@if ($items->hasPages())
    <div class="d-flex justify-content-center mt-4">{{ $items->links('pagination::bootstrap-5') }}</div>
@endif
@endsection