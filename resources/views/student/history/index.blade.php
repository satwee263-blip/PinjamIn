@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')
@section('page_title', 'Riwayat Peminjaman')
@section('page_subtitle', 'Pantau status pengajuan dan riwayat transaksi Anda')

@section('content')
<section class="surface section-gap">
    <div class="surface-body">
        <form action="{{ route('student.loans.history') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-lg-3 col-md-6">
                <label for="search" class="form-label-custom">Cari</label>
                <input type="text" name="search" id="search" value="{{ $search }}" class="form-control-custom" placeholder="ID, barang, keperluan">
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="status" class="form-label-custom">Status</label>
                <select name="status" id="status" class="form-select-custom">
                    <option value="">Semua status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Dikembalikan</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-6"><label for="start_date" class="form-label-custom">Dari</label><input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="form-control-custom"></div>
            <div class="col-lg-2 col-md-6"><label for="end_date" class="form-label-custom">Sampai</label><input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="form-control-custom"></div>
            <div class="col-lg-2 col-md-12 d-flex gap-2">
                <button type="submit" class="btn-primary-custom flex-grow-1">Filter</button>
                <a href="{{ route('student.loans.history') }}" class="btn-outline-custom btn-icon" aria-label="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</section>

<section class="surface">
    <div class="surface-header">
        <div><h2 class="surface-title">Daftar transaksi</h2><p class="surface-subtitle">Total {{ $loans->total() }} catatan.</p></div>
        <a href="{{ route('student.loans.create') }}" class="btn-primary-custom btn-sm-custom">Ajukan peminjaman</a>
    </div>
    <div class="surface-body p-0">
        @if ($loans->count() > 0)
        <div class="table-custom-container">
            <table class="table-custom">
                <thead><tr><th>ID</th><th>Barang</th><th>Tanggal pinjam</th><th>Batas kembali</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($loans as $loan)
                    <tr>
                        <td class="font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>@foreach ($loan->loanDetails as $detail)<div class="row-title">{{ $detail->item->item_name ?? 'Barang' }}</div><div class="row-sub">{{ $detail->quantity }} unit</div>@endforeach</td>
                        <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                        <td>
                            {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}
                            @if ($loan->status === 'approved' && \Carbon\Carbon::parse($loan->due_date)->isPast() && !\Carbon\Carbon::parse($loan->due_date)->isToday())
                                <div class="small text-danger">Lewat batas</div>
                            @endif
                        </td>
                        <td>
                            @if ($loan->status === 'pending') <span class="badge-status badge-pending">Menunggu</span>
                            @elseif ($loan->status === 'approved') <span class="badge-status badge-approved">Disetujui</span>
                            @elseif ($loan->status === 'returned') <span class="badge-status badge-returned">Dikembalikan</span>
                            @elseif ($loan->status === 'rejected') <span class="badge-status badge-rejected">Ditolak</span>
                            @endif
                        </td>
                        <td><a href="{{ route('student.loans.show', $loan->id) }}" class="btn-outline-custom btn-sm-custom">Rincian</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-clock-history"></i></div>
            <h3>Belum ada riwayat</h3>
            <p>Pengajuan peminjaman Anda akan muncul di sini.</p>
            <a href="{{ route('student.loans.create') }}" class="btn-primary-custom">Ajukan peminjaman</a>
        </div>
        @endif
    </div>
</section>
@if ($loans->hasPages()) <div class="d-flex justify-content-center mt-4">{{ $loans->links('pagination::bootstrap-5') }}</div> @endif
@endsection