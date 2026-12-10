@extends('layouts.app')

@section('title', 'Detail Inventaris - ' . $item->item_name)
@section('page_title', 'Detail Inventaris Barang')
@section('page_subtitle', 'Informasi spesifikasi dan riwayat peminjaman barang')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.items.index') }}" class="btn btn-sm btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
    </a>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.items.edit', $item->id) }}" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-pencil-square me-1"></i> Edit Data
        </a>
        <form action="{{ route('admin.items.destroy', $item->id) }}" method="POST" class="d-inline"
              onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger-custom" {{ $loanHistory->count() > 0 ? 'disabled' : '' }}>
                <i class="bi bi-trash me-1"></i> Hapus
            </button>
        </form>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="card-custom h-100">
            <div style="height: 280px; background-color: var(--surface-alt); display: flex; align-items: center; justify-content: center; position: relative;">
                @if ($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <i class="bi bi-box-seam" style="font-size: 6rem; color: var(--text-dim);"></i>
                @endif
                <span class="position-absolute top-0 start-0 m-3 badge  shadow-sm border">
                    {{ $item->category->category_name ?? '-' }}
                </span>
            </div>

            <div class="card-body-custom">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h4 class="fw-bold mb-0 text-dark">{{ $item->item_name }}</h4>
                    <span class="badge badge-status badge-neutral font-monospace">{{ $item->item_code }}</span>
                </div>

                <div class="my-3 p-3 rounded-3" style="background-color: var(--surface-alt); border: 1px solid var(--border-color);">
                    <div class="row g-3 small">
                        <div class="col-6">
                            <span class="text-secondary-custom d-block">Stok Tersedia:</span>
                            <strong class="fs-6 {{ $item->stock > 0 ? 'text-dark' : 'text-danger' }}">
                                {{ $item->stock }} Unit
                            </strong>
                        </div>
                        <div class="col-6">
                            <span class="text-secondary-custom d-block">Kondisi:</span>
                            <strong class="" style="color:var(--text);"><i class="bi bi-shield-check text-secondary-custom me-1"></i> {{ $item->condition }}</strong>
                        </div>
                        <div class="col-12 pt-2 border-top">
                            <span class="text-secondary-custom d-block">Lokasi Penyimpanan:</span>
                            <strong class="" style="color:var(--text);"><i class="bi bi-geo-alt text-secondary-custom me-1"></i> {{ $item->location }}</strong>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold small text-uppercase text-secondary-custom">Deskripsi:</h6>
                    <p class="small text-secondary-custom mb-0" style="line-height: 1.6;">
                        {{ $item->description ?? 'Tidak ada keterangan tambahan.' }}
                    </p>
                </div>

                <!-- Barcode Inventaris -->
                <div class="p-3 rounded-3 border bg-white text-center">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-uppercase" style="color: #073B36;">Barcode Inventaris</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 no-print" onclick="printBarcodeLabel()">
                            <i class="bi bi-printer me-1"></i> Cetak Label
                        </button>
                    </div>
                    <div id="barcodePrintArea" class="py-1">
                        <svg id="detailBarcode"></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Peminjaman Barang Ini -->
    <div class="col-lg-7">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Riwayat Peminjaman Barang Ini</h5>
                    <p class="mb-0 small text-secondary-custom">Catatan peminjaman oleh siswa</p>
                </div>
            </div>

            <div class="card-body-custom p-0">
                @if ($loanHistory->count() > 0)
                    <div class="table-custom-container">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Siswa</th>
                                    <th>Qty</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($loanHistory as $history)
                                    <tr>
                                        <td class="fw-bold font-monospace">#{{ str_pad($history->loan_id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $history->loan->user->name ?? '-' }}</div>
                                            <small class="text-secondary-custom">NIS: {{ $history->loan->user->nis ?? '-' }}</small>
                                        </td>
                                        <td>{{ $history->quantity }} unit</td>
                                        <td>{{ \Carbon\Carbon::parse($history->loan->loan_date)->translatedFormat('d M Y') }}</td>
                                        <td>
                                            @if ($history->loan->status === 'pending')
                                                <span class="badge-custom badge-pending">Pending</span>
                                            @elseif ($history->loan->status === 'approved')
                                                <span class="badge-custom badge-approved">Dipinjam</span>
                                            @elseif ($history->loan->status === 'returned')
                                                <span class="badge-custom badge-returned">Kembali</span>
                                            @elseif ($history->loan->status === 'rejected')
                                                <span class="badge-custom badge-rejected">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.loans.show', $history->loan_id) }}" class="btn btn-sm btn-outline-custom py-1 px-2" title="Lihat Peminjaman">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-clock-history fs-2"></i>
                        <p class="mt-2 mb-0 small">Belum ada transaksi peminjaman untuk barang ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof JsBarcode !== 'undefined') {
            JsBarcode('#detailBarcode', @json($item->item_code), {
                format: 'CODE128',
                width: 2,
                height: 55,
                displayValue: true,
                fontSize: 13,
                margin: 4
            });
        }
    });

    function printBarcodeLabel() {
        const svgContent = document.getElementById('barcodePrintArea').innerHTML;
        const win = window.open('', '_blank', 'width=420,height=320');
        win.document.write('<!DOCTYPE html><html><head><title>Label Barcode - {{ $item->item_code }}</title>');
        win.document.write('<style>body{font-family:sans-serif;display:flex;align-items:center;justify-content:center;min-height:90vh;margin:0;} .label{border:1px dashed #333;padding:16px 24px;text-align:center;border-radius:8px;} h4{margin:0 0 8px 0;font-size:14px;} p{margin:6px 0 0 0;font-size:11px;color:#555;}</style>');
        win.document.write('</head><body><div class="label"><h4>{{ addslashes($item->item_name) }}</h4>' + svgContent + '<p>PinjamIn &bull; {{ addslashes($item->location) }}</p></div></body></html>');
        win.document.close();
        win.focus();
        setTimeout(() => { win.print(); }, 250);
    }
</script>
@endpush
@endsection

