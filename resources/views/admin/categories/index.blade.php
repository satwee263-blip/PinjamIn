@extends('layouts.app')

@section('title', 'Manajemen Kategori Barang')
@section('page_title', 'Kategori Barang')
@section('page_subtitle', 'Kelola kelompok dan klasifikasi inventaris sekolah')

@section('content')
<div class="row g-4">
    <!-- Form Tambah Kategori Baru -->
    <div class="col-lg-4">
        <div class="card-custom">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Tambah Kategori</h5>
                    <p class="mb-0 small text-secondary-custom">Buat klasifikasi barang baru</p>
                </div>
            </div>
            <div class="card-body-custom">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="category_name" class="form-label-custom">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="category_name" id="category_name"
                               class="form-control form-control-custom @error('category_name') is-invalid @enderror"
                               value="{{ old('category_name') }}" required placeholder="Contoh: Alat Laboratorium IPA">
                        @error('category_name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label-custom">Deskripsi / Keterangan</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control form-control-custom @error('description') is-invalid @enderror"
                                  placeholder="Keterangan singkat jenis barang dalam kategori ini...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 py-2">
                        <i class="bi bi-plus-circle me-1"></i> Simpan Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Kategori -->
    <div class="col-lg-8">
        <div class="card-custom">
            <div class="card-header-custom flex-wrap gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">Daftar Kategori Barang</h5>
                    <p class="mb-0 small text-secondary-custom">Total: {{ $categories->total() }} kategori terdaftar</p>
                </div>

                <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" value="{{ $search }}" class="form-control form-control-custom form-control-sm" placeholder="Cari kategori...">
                    <button type="submit" class="btn btn-sm btn-outline-custom">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>

            <div class="card-body-custom p-0">
                <div class="table-custom-container">
                    <table class="table-custom">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th>Jumlah Barang</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categories as $index => $cat)
                                <tr>
                                    <td>{{ $categories->firstItem() + $index }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $cat->category_name }}</div>
                                    </td>
                                    <td>
                                        <small class="text-secondary-custom" style="max-width: 250px; display: inline-block;">
                                            {{ $cat->description ?? '-' }}
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-success border px-2 py-1 fw-bold">
                                            {{ $cat->items_count }} item
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <!-- Tombol Edit Modal -->
                                            <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $cat->id }}" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <!-- Tombol Hapus Form -->
                                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $cat->category_name }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger ms-1" style="border-radius: 8px;" title="Hapus" {{ $cat->items_count > 0 ? 'disabled' : '' }}>
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Modal Edit Kategori -->
                                        <div class="modal fade" id="editCatModal{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered text-start">
                                                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                                    <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold">Edit Kategori</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <div class="mb-3">
                                                                <label class="form-label-custom">Nama Kategori</label>
                                                                <input type="text" name="category_name" class="form-control form-control-custom" value="{{ $cat->category_name }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label-custom">Deskripsi</label>
                                                                <textarea name="description" rows="3" class="form-control form-control-custom">{{ $cat->description }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                                                            <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada kategori barang yang ditambahkan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($categories->hasPages())
                    <div class="p-3 d-flex justify-content-center">
                        {{ $categories->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
