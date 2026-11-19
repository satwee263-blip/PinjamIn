@extends('layouts.app')

@section('title', 'Manajemen Data Barang')
@section('page_title', 'Data Barang Inventaris')
@section('page_subtitle', 'Kelola seluruh peralatan dan aset sekolah yang dapat dipinjam')

@section('content')
<!-- Filter & Action Header -->
<div class="card-custom p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-center justify-content-between">
        <div class="col-lg-8">
            <form action="{{ route('admin.items.index') }}" method="GET" class="row g-2">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ $search }}"
                               class="form-control form-control-custom border-start-0 ps-0"
                               placeholder="Cari nama, kode, lokasi barang...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select form-select-custom" onchange="this.form.submit()">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-funnel"></i></button>
                    <a href="{{ route('admin.items.index') }}" class="btn btn-outline-custom" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>

        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('admin.items.create') }}" class="btn btn-primary-custom">
                <i class="bi bi-plus-circle me-1"></i> Tambah Barang Baru
            </a>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card-custom">
    <div class="card-header-custom">
        <div>
            <h5 class="mb-0 fw-bold">Daftar Inventaris Barang</h5>
            <p class="mb-0 small text-secondary-custom">Total terdata: {{ $items->total() }} barang</p>
        </div>
    </div>

    <div class="card-body-custom p-0">
        <div class="table-custom-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Barang & Kode</th>
                        <th>Kategori</th>
                        <th>Stok Tersedia</th>
                        <th>Kondisi</th>
                        <th>Lokasi Simpan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 46px; height: 46px; border-radius: 10px; background: #EEF7F2; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">
                                        @if ($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                        @else
                                            <i class="bi bi-box-seam text-success fs-5"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->item_name }}</div>
                                        <small class="text-secondary-custom font-monospace">{{ $item->item_code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border">
                                    {{ $item->category->category_name ?? '-' }}
                                </span>
                            </td>
                            <td>
                                @if ($item->stock > 4)
                                    <span class="badge bg-success-subtle text-success px-2 py-1 fw-bold fs-6">
                                        {{ $item->stock }} unit
                                    </span>
                                @elseif ($item->stock > 0)
                                    <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1 fw-bold fs-6">
                                        {{ $item->stock }} unit (Menipis)
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger px-2 py-1 fw-bold fs-6">
                                        0 unit (Habis)
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    <i class="bi bi-shield-check text-success me-1"></i> {{ $item->condition }}
                                </span>
                            </td>
                            <td>
                                <small class="text-secondary-custom"><i class="bi bi-geo-alt text-success me-1"></i> {{ $item->location }}</small>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.items.show', $item->id) }}" class="btn btn-outline-custom" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-outline-custom" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $item->item_name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger ms-1" style="border-radius: 8px;" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2"></i>
                                <p class="mt-2 mb-0">Tidak ada data barang yang sesuai.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
