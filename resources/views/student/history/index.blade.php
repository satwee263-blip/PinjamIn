@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Siswa')
@section('page_title', 'Riwayat Peminjaman')
@section('page_subtitle', 'Pantau seluruh status dan riwayat pengajuan peminjaman barang Anda')

@section('content')
<!-- Filter & Search Toolbar -->
<div class="card-custom p-3 p-md-4 mb-4">
    <form action="{{ route('student.loans.history') }}" method="GET" class="row g-3 align-items-end">
        <!-- Search Keyword -->
        <div class="col-lg-3 col-md-6">
            <label for="search" class="form-label-custom">Cari Pengajuan</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" id="search" value="{{ $search }}"
                       class="form-control form-control-custom border-start-0 ps-0"
                       placeholder="ID, nama barang, atau keperluan...">
            </div>
        </div>

        <!-- Filter Status -->
        <div class="col-lg-3 col-md-6">
            <label for="status" class="form-label-custom">Status Pengajuan</label>
            <select name="status" id="status" class="form-select form-select-custom">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu Review (Pending)</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Disetujui / Sedang Dipinjam</option>
                <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <!-- Date Range -->
        <div class="col-lg-2 col-md-6">
            <label for="start_date" class="form-label-custom">Dari Tanggal</label>
            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="form-control form-control-custom">
        </div>

        <div class="col-lg-2 col-md-6">
            <label for="end_date" class="form-label-custom">Sampai Tanggal</label>
            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="form-control form-control-custom">
        </div>

        <!-- Submit & Reset -->
        <div class="col-lg-2 col-md-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-grow-1">
                <i class="bi bi-funnel"></i> Filter
            </button>
            <a href="{{ route('student.loans.history') }}" class="btn btn-outline-custom" title="Reset Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-custom">
    <div class="card-header-custom">
        <div>
            <h5 class="mb-0 fw-bold">Daftar Riwayat Transaksi</h5>
            <p class="mb-0 small text-secondary-custom">Total ditemukan: {{ $loans->total() }} catatan peminjaman</p>
        </div>
        <a href="{{ route('student.loans.create') }}" class="btn btn-sm btn-primary-custom">
            <i class="bi bi-plus-circle me-1"></i> Ajukan Pinjaman Baru
        </a>
    </div>

    <div class="card-body-custom p-0">
        @if ($loans->count() > 0)
            <div class="table-custom-container">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No. Peminjaman</th>
                            <th>Barang & Kategori</th>
                            <th>Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td class="fw-bold font-monospace">
                                    #{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}
                                </td>
                                <td>
                                    @foreach ($loan->loanDetails as $detail)
                                        <div class="fw-bold text-dark">{{ $detail->item->item_name ?? 'Barang' }}</div>
                                        <span class="badge bg-light text-secondary border small">
                                            {{ $detail->item->category->category_name ?? '-' }}
                                        </span>
                                    @endforeach
                                </td>
                                <td>
                                    @foreach ($loan->loanDetails as $detail)
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            {{ $detail->quantity }} unit
                                        </span>
                                    @endforeach
                                </td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    <div>{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</div>
                                    @if ($loan->status === 'approved' && \Carbon\Carbon::parse($loan->due_date)->isPast() && !\Carbon\Carbon::parse($loan->due_date)->isToday())
                                        <small class="text-danger fw-bold">Lewat Batas</small>
                                    @endif
                                </td>
                                <td>
                                    @if ($loan->status === 'pending')
                                        <span class="badge-custom badge-pending">
                                            <i class="bi bi-clock-history"></i> Menunggu
                                        </span>
                                    @elseif ($loan->status === 'approved')
                                        <span class="badge-custom badge-approved">
                                            <i class="bi bi-check-circle-fill"></i> Disetujui
                                        </span>
                                    @elseif ($loan->status === 'returned')
                                        <span class="badge-custom badge-returned">
                                            <i class="bi bi-arrow-counterclockwise"></i> Dikembalikan
                                        </span>
                                    @elseif ($loan->status === 'rejected')
                                        <span class="badge-custom badge-rejected">
                                            <i class="bi bi-x-circle-fill"></i> Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('student.loans.show', $loan->id) }}" class="btn btn-sm btn-outline-custom py-1 px-3 d-inline-flex align-items-center gap-1">
                                        <span>Rincian</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-clipboard2-x text-muted" style="font-size: 3.5rem;"></i>
                <h5 class="fw-bold mt-3 mb-1">Belum Ada Catatan Peminjaman</h5>
                <p class="text-secondary-custom mb-3">Tidak ada data peminjaman yang sesuai dengan filter yang Anda gunakan.</p>
                <a href="{{ route('student.loans.create') }}" class="btn btn-primary-custom">
                    Ajukan Peminjaman Sekarang
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Pagination -->
@if ($loans->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $loans->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
