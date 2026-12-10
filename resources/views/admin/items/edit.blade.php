@extends('layouts.app')

@section('title', 'Edit Barang - ' . $item->item_name)
@section('page_title', 'Edit Data Barang')
@section('page_subtitle', 'Perbarui informasi dan spesifikasi barang inventaris')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Edit Barang: {{ $item->item_name }}</h5>
                    <p class="mb-0 small text-secondary-custom">Kode barang: <span class="font-monospace fw-bold">{{ $item->item_code }}</span></p>
                </div>
                <a href="{{ route('admin.items.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                </a>
            </div>

            <div class="card-body-custom">
                <form action="{{ route('admin.items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="item_name" class="form-label-custom">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" name="item_name" id="item_name"
                                   class="form-control form-control-custom @error('item_name') is-invalid @enderror"
                                   value="{{ old('item_name', $item->item_name) }}" required>
                            @error('item_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="category_id" class="form-label-custom">Kategori Barang <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select form-select-custom @error('category_id') is-invalid @enderror" required>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $item->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->category_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="item_code" class="form-label-custom">Kode Barang / Barcode <span class="text-danger">*</span></label>
                            <input type="text" name="item_code" id="item_code"
                                   class="form-control form-control-custom font-monospace @error('item_code') is-invalid @enderror"
                                   value="{{ old('item_code', $item->item_code) }}" required>
                            @error('item_code')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <div id="barcodePreviewBox" class="mt-2 p-2 bg-white border rounded text-center">
                                <svg id="barcodePreview"></svg>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="stock" class="form-label-custom">Jumlah Stok Saat Ini <span class="text-danger">*</span></label>
                            <input type="number" name="stock" id="stock"
                                   class="form-control form-control-custom @error('stock') is-invalid @enderror"
                                   value="{{ old('stock', $item->stock) }}" min="0" required>
                            @error('stock')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="condition" class="form-label-custom">Kondisi Fisik <span class="text-danger">*</span></label>
                            <select name="condition" id="condition" class="form-select form-select-custom @error('condition') is-invalid @enderror" required>
                                <option value="Baik" {{ old('condition', $item->condition) === 'Baik' ? 'selected' : '' }}>Baik / Sangat Layak</option>
                                <option value="Rusak Ringan" {{ old('condition', $item->condition) === 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan (Bisa Digunakan)</option>
                                <option value="Perlu Perbaikan" {{ old('condition', $item->condition) === 'Perlu Perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                            </select>
                            @error('condition')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label-custom">Lokasi Penyimpanan <span class="text-danger">*</span></label>
                        <input type="text" name="location" id="location"
                               class="form-control form-control-custom @error('location') is-invalid @enderror"
                               value="{{ old('location', $item->location) }}" required>
                        @error('location')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label-custom">Deskripsi Lengkap</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control form-control-custom @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>
                        @error('description')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label-custom">Ganti Foto Barang (Opsional)</label>
                        @if ($item->image)
                            <div class="mb-2 d-flex align-items-center gap-3 p-2 rounded-3 border bg-light" style="max-width: 320px;">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="Preview" style="width: 50px; height: 50px; object-fit: cover; border-radius: 6px;">
                                <small class="text-secondary-custom">Foto saat ini terpasang</small>
                            </div>
                        @endif
                        <input type="file" name="image" id="image" accept="image/*"
                               class="form-control form-control-custom @error('image') is-invalid @enderror">
                        <small class="text-secondary-custom">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                        @error('image')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.items.index') }}" class="btn btn-outline-custom">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const codeInput = document.getElementById('item_code');
        const previewBox = document.getElementById('barcodePreviewBox');

        function renderBarcode() {
            const val = codeInput.value.trim();
            if (val && typeof JsBarcode !== 'undefined') {
                previewBox.style.display = 'block';
                try {
                    JsBarcode('#barcodePreview', val, {
                        format: 'CODE128',
                        width: 1.5,
                        height: 36,
                        displayValue: true,
                        fontSize: 11,
                        margin: 2
                    });
                } catch (e) {
                    previewBox.style.display = 'none';
                }
            } else {
                previewBox.style.display = 'none';
            }
        }

        codeInput.addEventListener('input', renderBarcode);
        renderBarcode();
    });
</script>
@endpush
@endsection

