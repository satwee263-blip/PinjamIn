@extends('layouts.app')

@section('title', $item->item_name)
@section('page_title', 'Detail Barang')
@section('page_subtitle', 'Informasi barang dan ketersediaan peminjaman')

@section('content')
<a href="{{ route('student.items.index') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke katalog</a>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="surface">
            <div class="row g-0">
                <div class="col-md-5" style="min-height:320px; background:var(--surface-alt); border-right:1px solid var(--border);">
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" style="width:100%; height:100%; min-height:320px; object-fit:cover;">
                    @else
                        <div class="h-100 d-flex align-items-center justify-content-center flex-column text-secondary-custom p-4" style="min-height:320px;">
                            <i class="bi bi-box-seam fs-1 mb-2" aria-hidden="true"></i>
                            <span class="small">Foto belum tersedia</span>
                        </div>
                    @endif
                </div>
                <div class="col-md-7">
                    <div class="surface-body">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            <span class="badge-status badge-neutral">{{ $item->category->category_name ?? 'Umum' }}</span>
                            <span class="badge-status {{ $item->stock > 0 ? 'badge-approved' : 'badge-rejected' }}">{{ $item->stock > 0 ? 'Tersedia: '.$item->stock.' unit' : 'Stok habis' }}</span>
                        </div>
                        <h2 class="mb-2" style="font-size:1.9rem;">{{ $item->item_name }}</h2>
                        <p class="text-secondary-custom mb-4">Kode: <span class="font-monospace">{{ $item->item_code }}</span></p>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6"><div class="p-3" style="border:1px solid var(--border); border-radius:10px; background:var(--surface-alt);"><div class="detail-label">Kondisi</div><div class="detail-value">{{ $item->condition }}</div></div></div>
                            <div class="col-sm-6"><div class="p-3" style="border:1px solid var(--border); border-radius:10px; background:var(--surface-alt);"><div class="detail-label">Lokasi penyimpanan</div><div class="detail-value">{{ $item->location }}</div></div></div>
                        </div>

                        <div class="mb-4">
                            <div class="detail-label">Deskripsi</div>
                        <div class="mb-4">
                            <p class="text-secondary-custom mb-3">{{ $item->description ?: 'Tidak ada deskripsi detail untuk barang ini.' }}</p>
                            <div class="p-2 px-3 bg-white border rounded d-inline-block text-center">
                                <svg id="studentItemBarcode"></svg>
                            </div>
                        </div>

                        @if ($item->stock > 0)
                            <a href="{{ route('student.loans.create', ['item_id' => $item->id]) }}" class="btn-primary-custom">Ajukan peminjaman barang ini</a>
                        @else
                            <button type="button" class="btn-outline-custom" disabled aria-disabled="true">Stok tidak tersedia</button>
                        @endif
                    </div>
                </div>
            </div>
        </article>
    </div>

    <div class="col-lg-4">
        <section class="surface section-gap">
            <div class="surface-header"><div><h2 class="surface-title">Ketentuan peminjaman</h2></div></div>
            <div class="surface-body">
                <ul class="mb-0 ps-3 text-secondary-custom" style="line-height:1.8;">
                    <li>Pengajuan akan diperiksa oleh administrator sebelum disetujui.</li>
                    <li>Ambil barang sesuai lokasi setelah status disetujui.</li>
                    <li>Jaga kondisi barang selama masa peminjaman.</li>
                    <li>Kembalikan barang tepat waktu sesuai tanggal yang diajukan.</li>
                </ul>
            </div>
        </section>

        @if ($relatedItems->count() > 0)
        <section class="surface">
            <div class="surface-header"><h2 class="surface-title">Barang terkait</h2></div>
            <div class="surface-body d-flex flex-column gap-3">
                @foreach ($relatedItems as $rel)
                    <div class="d-flex align-items-center gap-3">
                        <div style="width:48px;height:48px;border-radius:10px;background:var(--surface-alt);border:1px solid var(--border);overflow:hidden;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            @if ($rel->image)<img src="{{ asset('storage/' . $rel->image) }}" alt="" style="width:100%;height:100%;object-fit:cover;">@else<i class="bi bi-box-seam text-secondary-custom"></i>@endif
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <a href="{{ route('student.items.show', $rel->id) }}" class="fw-semibold text-truncate d-block">{{ $rel->item_name }}</a>
                            <div class="small text-secondary-custom">Stok {{ $rel->stock }} unit</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
        @endif
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof JsBarcode !== 'undefined') {
            JsBarcode('#studentItemBarcode', @json($item->item_code), {
                format: 'CODE128',
                width: 1.6,
                height: 40,
                displayValue: true,
                fontSize: 11,
                margin: 2
            });
        }
    });
</script>
@endpush
@endsection