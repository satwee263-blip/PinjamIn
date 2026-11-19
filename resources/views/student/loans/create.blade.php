@extends('layouts.app')

@section('title', 'Form Pengajuan Peminjaman')
@section('page_title', 'Ajukan Peminjaman')
@section('page_subtitle', 'Isi formulir pengajuan peminjaman barang inventaris sekolah')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card-custom">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Formulir Peminjaman Barang</h5>
                    <p class="mb-0 small text-secondary-custom">Pastikan data barang, tanggal, dan keperluan sudah sesuai</p>
                </div>
                <a href="{{ route('student.items.index') }}" class="btn btn-sm btn-outline-custom">
                    <i class="bi bi-arrow-left me-1"></i> Batal & Kembali
                </a>
            </div>

            <div class="card-body-custom">
                <form action="{{ route('student.loans.store') }}" method="POST" id="loanForm">
                    @csrf

                    <!-- Pilih Barang -->
                    <div class="mb-4">
                        <label for="item_id" class="form-label-custom">Pilih Barang yang Ingin Dipinjam <span class="text-danger">*</span></label>
                        <select name="item_id" id="item_id" class="form-select form-select-custom @error('item_id') is-invalid @enderror" required>
                            <option value="">-- Pilih salah satu barang yang tersedia --</option>
                            @foreach ($availableItems as $item)
                                <option value="{{ $item->id }}"
                                        data-stock="{{ $item->stock }}"
                                        data-code="{{ $item->item_code }}"
                                        data-location="{{ $item->location }}"
                                        data-condition="{{ $item->condition }}"
                                        data-category="{{ $item->category->category_name ?? '-' }}"
                                        {{ (old('item_id', $selectedItemId) == $item->id) ? 'selected' : '' }}>
                                    {{ $item->item_name }} (Kode: {{ $item->item_code }} | Stok: {{ $item->stock }} unit)
                                </option>
                            @endforeach
                        </select>
                        @error('item_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror

                        <!-- Preview Info Box Barang Terpilih -->
                        <div id="itemPreviewBox" class="mt-3 p-3 rounded-3" style="background-color: var(--light-green-subtle); border: 1px solid var(--border-color); display: none;">
                            <div class="row g-2 small">
                                <div class="col-md-3 col-6">
                                    <span class="text-secondary-custom d-block">Kategori:</span>
                                    <strong id="previewCategory">-</strong>
                                </div>
                                <div class="col-md-3 col-6">
                                    <span class="text-secondary-custom d-block">Stok Tersedia:</span>
                                    <strong id="previewStock" class="text-success">-</strong>
                                </div>
                                <div class="col-md-3 col-6">
                                    <span class="text-secondary-custom d-block">Kondisi:</span>
                                    <strong id="previewCondition">-</strong>
                                </div>
                                <div class="col-md-3 col-6">
                                    <span class="text-secondary-custom d-block">Lokasi Simpan:</span>
                                    <strong id="previewLocation">-</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Jumlah Barang & Tanggal -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="quantity" class="form-label-custom">Jumlah Pinjam (Unit) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                                    <i class="bi bi-123"></i>
                                </span>
                                <input type="number" name="quantity" id="quantity"
                                       class="form-control form-control-custom border-start-0 ps-0 @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', 1) }}" min="1" required placeholder="Contoh: 1">
                            </div>
                            <small class="text-secondary-custom" id="quantityHint">Minimal 1 unit</small>
                            @error('quantity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="loan_date" class="form-label-custom">Tanggal Peminjaman <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                                    <i class="bi bi-calendar-event"></i>
                                </span>
                                <input type="date" name="loan_date" id="loan_date"
                                       class="form-control form-control-custom border-start-0 ps-0 @error('loan_date') is-invalid @enderror"
                                       value="{{ old('loan_date', date('Y-m-d')) }}"
                                       min="{{ date('Y-m-d') }}" required>
                            </div>
                            @error('loan_date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="due_date" class="form-label-custom">Rencana Pengembalian <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                                    <i class="bi bi-calendar-check"></i>
                                </span>
                                <input type="date" name="due_date" id="due_date"
                                       class="form-control form-control-custom border-start-0 ps-0 @error('due_date') is-invalid @enderror"
                                       value="{{ old('due_date', date('Y-m-d', strtotime('+2 days'))) }}"
                                       min="{{ date('Y-m-d') }}" required>
                            </div>
                            @error('due_date')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Keperluan Peminjaman -->
                    <div class="mb-4">
                        <label for="purpose" class="form-label-custom">Keperluan / Alasan Peminjaman <span class="text-danger">*</span></label>
                        <textarea name="purpose" id="purpose" rows="4"
                                  class="form-control form-control-custom @error('purpose') is-invalid @enderror"
                                  placeholder="Tuliskan secara jelas keperluan peminjaman (contoh: Praktikum Biologi bab mikroskop di Lab 2, atau presentasi kelompok mata pelajaran Bahasa Indonesia di kelas X-1)..."
                                  required>{{ old('purpose') }}</textarea>
                        <small class="text-secondary-custom">Jelaskan kegiatan, kelas, atau ruang penggunaan barang secara spesifik.</small>
                        @error('purpose')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Syarat & Ketentuan Checkbox -->
                    <div class="p-3 rounded-3 mb-4 bg-light border">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agreement" required style="cursor: pointer;">
                            <label class="form-check-label small text-secondary-custom" for="agreement" style="cursor: pointer;">
                                Saya menyatakan bertanggung jawab penuh atas keutuhan dan keselamatan barang yang saya pinjam, serta bersedia mengembalikannya tepat waktu sesuai tanggal rencana pengembalian.
                            </label>
                        </div>
                    </div>

                    <!-- Submit Actions -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('student.items.index') }}" class="btn btn-outline-custom">Batal</a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pengajuan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const itemSelect = document.getElementById('item_id');
        const previewBox = document.getElementById('itemPreviewBox');
        const previewCategory = document.getElementById('previewCategory');
        const previewStock = document.getElementById('previewStock');
        const previewCondition = document.getElementById('previewCondition');
        const previewLocation = document.getElementById('previewLocation');
        const quantityInput = document.getElementById('quantity');
        const quantityHint = document.getElementById('quantityHint');
        const loanDateInput = document.getElementById('loan_date');
        const dueDateInput = document.getElementById('due_date');

        function updateItemInfo() {
            const selected = itemSelect.options[itemSelect.selectedIndex];
            if (selected && selected.value) {
                const stock = parseInt(selected.getAttribute('data-stock')) || 0;
                previewCategory.textContent = selected.getAttribute('data-category');
                previewStock.textContent = stock + ' unit';
                previewCondition.textContent = selected.getAttribute('data-condition');
                previewLocation.textContent = selected.getAttribute('data-location');
                previewBox.style.display = 'block';

                quantityInput.max = stock;
                quantityHint.textContent = 'Maksimal ' + stock + ' unit tersedia';
            } else {
                previewBox.style.display = 'none';
                quantityInput.removeAttribute('max');
                quantityHint.textContent = 'Minimal 1 unit';
            }
        }

        itemSelect.addEventListener('change', updateItemInfo);
        // Trigger on load if pre-selected
        if (itemSelect.value) {
            updateItemInfo();
        }

        loanDateInput.addEventListener('change', function () {
            dueDateInput.min = this.value;
            if (dueDateInput.value < this.value) {
                dueDateInput.value = this.value;
            }
        });
    });
</script>
@endpush
@endsection
