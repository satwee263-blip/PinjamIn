@extends('layouts.app')

@section('title', 'Laporan Peminjaman Barang')
@section('page_title', 'Laporan & Rekapitulasi')
@section('page_subtitle', 'Laporan transaksi peminjaman dan pengembalian barang inventaris sekolah')

@section('content')
<!-- Filter & Print Toolbar -->
<div class="card-custom p-3 p-md-4 mb-4 no-print">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Filter Data Laporan</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.loans.export', request()->query()) }}" class="btn btn-outline-custom">
                <i class="bi bi-file-earmark-excel text-success me-1"></i> Export Excel (.xlsx)
            </a>
            <button type="button" class="btn btn-primary-custom" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak / Ekspor PDF
            </button>
        </div>
    </div>

    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-3 align-items-end">
        <div class="col-lg-3 col-md-6">
            <label for="status" class="form-label-custom">Status Peminjaman</label>
            <select name="status" id="status" class="form-select form-select-custom">
                <option value="">-- Semua Status --</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                <option value="approved" {{ $status === 'approved' ? 'selected' : '' }}>Approved (Dipinjam)</option>
                <option value="returned" {{ $status === 'returned' ? 'selected' : '' }}>Returned (Dikembalikan)</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
            </select>
        </div>

        <div class="col-lg-3 col-md-6">
            <label for="start_date" class="form-label-custom">Dari Tanggal</label>
            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="form-control form-control-custom">
        </div>

        <div class="col-lg-3 col-md-6">
            <label for="end_date" class="form-label-custom">Sampai Tanggal</label>
            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="form-control form-control-custom">
        </div>

        <div class="col-lg-3 col-md-12 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-funnel"></i> Terapkan Filter</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-custom" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Summary Metric Cards -->
<div class="row g-3 mb-4 no-print">
    <div class="col-md-6">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Transaksi Sesuai Filter</div>
                <div class="stat-value">{{ $totalLoans }}</div>
                <div class="small text-secondary-custom mt-1">Data peminjaman terekam</div>
            </div>
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-file-earmark-bar-graph"></i>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Unit Barang Dipinjam</div>
                <div class="stat-value text-dark">{{ $totalItemsBorrowed }}</div>
                <div class="small text-secondary-custom mt-1">Akumulasi kuantitas unit</div>
            </div>
            <div class="stat-icon stat-icon-dark">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>
</div>

<!-- Report Table Card -->
<div class="card-custom">
    <div class="card-header-custom">
        <div>
            <h5 class="mb-0 fw-bold">Tabel Rekapitulasi Laporan</h5>
            <p class="mb-0 small text-secondary-custom">
                Periode:
                <strong>{{ $startDate ? \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') : 'Awal' }}</strong>
                s/d
                <strong>{{ $endDate ? \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') : 'Sekarang' }}</strong>
            </p>
        </div>
    </div>

    <div class="card-body-custom p-0">
        <div class="table-custom-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. ID</th>
                        <th>Peminjam (Siswa)</th>
                        <th>Barang & Jumlah</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status</th>
                        <th>Tgl Selesai / Kembali</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $index => $loan)
                        <tr>
                            <td>{{ $loans->firstItem() + $index }}</td>
                            <td class="font-monospace fw-bold">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $loan->user->name ?? '-' }}</div>
                                <small class="text-secondary-custom">NIS: {{ $loan->user->nis ?? '-' }}</small>
                            </td>
                            <td>
                                @foreach ($loan->loanDetails as $d)
                                    <div>{{ $d->item->item_name ?? 'Barang' }} (<strong>{{ $d->quantity }}</strong> unit)</div>
                                @endforeach
                            </td>
                            <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</td>
                            <td>
                                @if ($loan->status === 'pending')
                                    <span class="badge-custom badge-pending">Pending</span>
                                @elseif ($loan->status === 'approved')
                                    <span class="badge-custom badge-approved">Dipinjam</span>
                                @elseif ($loan->status === 'returned')
                                    <span class="badge-custom badge-returned">Kembali</span>
                                @elseif ($loan->status === 'rejected')
                                    <span class="badge-custom badge-rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if ($loan->return)
                                    <span class="fw-bold text-dark">{{ \Carbon\Carbon::parse($loan->return->return_date)->translatedFormat('d M Y') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-secondary-custom">{{ $loan->approver->name ?? '-' }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                Tidak ada data laporan yang sesuai dengan kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($loans->hasPages())
            <div class="p-3 d-flex justify-content-center no-print">
                {{ $loans->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

