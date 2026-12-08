@extends('layouts.app')

@section('title', 'Rincian Peminjaman')
@section('page_title', 'Rincian Peminjaman')
@section('page_subtitle', 'Detail status dan informasi peminjaman barang')

@section('content')
<a href="{{ route('student.loans.history') }}" class="back-link"><i class="bi bi-arrow-left"></i> Kembali ke riwayat</a>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="surface section-gap">
            <div class="surface-header">
                <div>
                    <h2 class="surface-title">Peminjaman #{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</h2>
                    <p class="surface-subtitle">Diajukan {{ $loan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
                <div>
                    @if ($loan->status === 'pending') <span class="badge-status badge-pending">Menunggu persetujuan</span>
                    @elseif ($loan->status === 'approved') <span class="badge-status badge-approved">Disetujui</span>
                    @elseif ($loan->status === 'returned') <span class="badge-status badge-returned">Dikembalikan</span>
                    @elseif ($loan->status === 'rejected') <span class="badge-status badge-rejected">Ditolak</span>
                    @endif
                </div>
            </div>
            <div class="surface-body p-0">
                <div class="table-custom-container">
                    <table class="table-custom">
                        <thead><tr><th>Barang</th><th>Kondisi</th><th>Lokasi</th><th class="text-end">Jumlah</th></tr></thead>
                        <tbody>
                        @foreach ($loan->loanDetails as $detail)
                            <tr>
                                <td>
                                    <div class="row-title">{{ $detail->item->item_name ?? 'Barang' }}</div>
                                    <div class="row-sub">{{ $detail->item->item_code ?? '-' }} | {{ $detail->item->category->category_name ?? '-' }}</div>
                                </td>
                                <td>{{ $detail->item->condition ?? '-' }}</td>
                                <td>{{ $detail->item->location ?? '-' }}</td>
                                <td class="text-end fw-semibold">{{ $detail->quantity }} unit</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="surface-body border-top">
                <div class="detail-label">Keperluan peminjaman</div>
                <p class="mb-0 text-secondary-custom">{{ $loan->purpose }}</p>
            </div>
        </section>

        @if ($loan->status === 'returned' && $loan->return)
        <section class="surface">
            <div class="surface-header">
                <div><h2 class="surface-title">Bukti pengembalian</h2><p class="surface-subtitle">Diterima oleh petugas.</p></div>
                <span class="badge-status badge-returned">Terverifikasi</span>
            </div>
            <div class="surface-body">
                <div class="row g-3">
                    <div class="col-sm-4"><div class="detail-label">Tanggal kembali</div><div class="detail-value">{{ \Carbon\Carbon::parse($loan->return->return_date)->translatedFormat('d F Y') }}</div></div>
                    <div class="col-sm-4"><div class="detail-label">Petugas penerima</div><div class="detail-value">{{ $loan->return->receiver->name ?? 'Admin Sekolah' }}</div></div>
                    <div class="col-sm-4"><div class="detail-label">Kondisi saat kembali</div><div class="detail-value">{{ $loan->return->condition }}</div></div>
                    @if ($loan->return->notes)
                    <div class="col-12"><div class="detail-label">Catatan petugas</div><div class="detail-value">{{ $loan->return->notes }}</div></div>
                    @endif
                </div>
            </div>
        </section>
        @endif
    </div>

    <div class="col-lg-4">
        <section class="surface section-gap">
            <div class="surface-header"><h2 class="surface-title">Waktu peminjaman</h2></div>
            <div class="surface-body d-flex flex-column gap-3">
                <div><div class="detail-label">Tanggal pinjam</div><div class="detail-value">{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</div></div>
                <div><div class="detail-label">Rencana kembali</div><div class="detail-value">{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</div></div>
                <div><div class="detail-label">Verifikator</div><div class="detail-value">{{ $loan->approver->name ?? 'Menunggu review' }}</div></div>
            </div>
        </section>
        <section class="surface">
            <div class="surface-body">
                <div class="detail-label mb-2">Catatan</div>
                <p class="small text-secondary-custom mb-0">Jika status disetujui, ambil barang di lokasi penyimpanan sesuai informasi barang. Saat mengembalikan, pastikan petugas mencatat penerimaan di sistem.</p>
            </div>
        </section>
    </div>
</div>
@endsection