@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')
@section('page_title', 'Ajukan Peminjaman')
@section('page_subtitle', 'Lengkapi data peminjaman barang dengan jelas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <section class="surface">
            <div class="surface-header">
                <div>
                    <h2 class="surface-title">Formulir peminjaman</h2>
                    <p class="surface-subtitle">Pastikan barang, tanggal, dan keperluan sudah sesuai.</p>
                </div>
                <a href="{{ route('student.items.index') }}" class="btn-outline-custom btn-sm-custom">Kembali</a>
            </div>
            <div class="surface-body">
                <form action="{{ route('student.loans.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-4">
                        <label for="item_id" class="form-label-custom">Barang yang dipinjam <span class="text-danger">*</span></label>
                        <select name="item_id" id="item_id" class="form-select-custom @error('item_id') is-invalid @enderror" required>
                            <option value="">Pilih barang tersedia</option>
                            @foreach ($availableItems as $item)
                                <option value="{{ $item->id }}"
                                    data-stock="{{ $item->stock }}"
                                    data-location="{{ $item->location }}"
                                    data-condition="{{ $item->condition }}"
                                    data-category="{{ $item->category->category_name ?? '-' }}"
                                    {{ (old('item_id', $selectedItemId) == $item->id) ? 'selected' : '' }}>
                                    {{ $item->item_name }} ({{ $item->item_code }}, stok {{ $item->stock }})
                                </option>
                            @endforeach
                        </select>
                        @error('item_id') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror

                        <div id="itemPreviewBox" class="mt-3 p-3" style="display:none; border:1px solid var(--border); border-radius:10px; background:var(--surface-alt);">
                            <div class="row g-3 small">
                                <div class="col-sm-3 col-6"><div class="detail-label">Kategori</div><div id="previewCategory" class="detail-value">-</div></div>
                                <div class="col-sm-3 col-6"><div class="detail-label">Stok</div><div id="previewStock" class="detail-value">-</div></div>
                                <div class="col-sm-3 col-6"><div class="detail-label">Kondisi</div><div id="previewCondition" class="detail-value">-</div></div>
                                <div class="col-sm-3 col-6"><div class="detail-label">Lokasi</div><div id="previewLocation" class="detail-value">-</div></div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="quantity" class="form-label-custom">Jumlah unit <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity" class="form-control-custom @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" min="1" required>
                            <div class="small text-secondary-custom mt-1" id="quantityHint">Minimal 1 unit.</div>
                            @error('quantity') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="loan_date" class="form-label-custom">Tanggal pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="loan_date" id="loan_date" class="form-control-custom @error('loan_date') is-invalid @enderror" value="{{ old('loan_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                            @error('loan_date') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="due_date" class="form-label-custom">Rencana kembali <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" id="due_date" class="form-control-custom @error('due_date') is-invalid @enderror" value="{{ old('due_date', date('Y-m-d', strtotime('+2 days'))) }}" min="{{ date('Y-m-d') }}" required>
                            @error('due_date') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="purpose" class="form-label-custom">Keperluan peminjaman <span class="text-danger">*</span></label>
                        <textarea name="purpose" id="purpose" rows="4" class="form-control-custom @error('purpose') is-invalid @enderror" required placeholder="Jelaskan kegiatan, kelas/ruang, dan kebutuhan penggunaan barang.">{{ old('purpose') }}</textarea>
                        @error('purpose') <div class="invalid-feedback-custom">{{ $message }}</div> @enderror
                    </div>

                    <div class="p-3 mb-4" style="border:1px solid var(--border); border-radius:10px; background:var(--surface-alt);">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="agreement" required>
                            <label class="form-check-label small" for="agreement">Saya bertanggung jawab atas kondisi barang selama dipinjam dan akan mengembalikannya sesuai tanggal yang diajukan.</label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('student.items.index') }}" class="btn-outline-custom">Batal</a>
                        <button type="submit" class="btn-primary-custom">Kirim pengajuan</button>
                    </div>
                </form>
            </div>
        </section>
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
            previewCategory.textContent = selected.getAttribute('data-category') || '-';
            previewStock.textContent = stock + ' unit';
            previewCondition.textContent = selected.getAttribute('data-condition') || '-';
            previewLocation.textContent = selected.getAttribute('data-location') || '-';
            previewBox.style.display = 'block';
            quantityInput.max = stock;
            quantityHint.textContent = 'Maksimal ' + stock + ' unit tersedia.';
        } else {
            previewBox.style.display = 'none';
            quantityInput.removeAttribute('max');
            quantityHint.textContent = 'Minimal 1 unit.';
        }
    }
    itemSelect.addEventListener('change', updateItemInfo);
    if (itemSelect.value) updateItemInfo();
    loanDateInput.addEventListener('change', function () {
        dueDateInput.min = this.value;
        if (dueDateInput.value < this.value) dueDateInput.value = this.value;
    });
});
</script>
@endpush
@endsection