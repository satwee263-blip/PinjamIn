@extends('layouts.app')

@section('title', 'Manajemen Pengajuan Peminjaman')
@section('page_title', 'Pengajuan Peminjaman')
@section('page_subtitle', 'Verifikasi, setujui, atau tolak permohonan peminjaman inventaris')

@section('content')
<!-- Filter Status Badges Navigation -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('admin.loans.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary-custom' : 'btn-outline-custom ' }}">
        Semua Pengajuan <span class="badge bg-secondary ms-1">{{ $counts['all'] }}</span>
    </a>
    <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}" class="btn btn-sm {{ $status === 'pending' ? 'btn-primary-custom' : 'btn-outline-custom ' }}">
        <i class="bi bi-hourglass-split me-1 text-warning"></i> Menunggu Persetujuan <span class="badge bg-warning ms-1">{{ $counts['pending'] }}</span>
    </a>
    <a href="{{ route('admin.loans.index', ['status' => 'approved']) }}" class="btn btn-sm {{ $status === 'approved' ? 'btn-primary-custom' : 'btn-outline-custom ' }}">
        <i class="bi bi-check2-circle me-1 text-secondary-custom"></i> Disetujui (Aktif) <span class="badge bg-secondary ms-1">{{ $counts['approved'] }}</span>
    </a>
    <a href="{{ route('admin.loans.index', ['status' => 'returned']) }}" class="btn btn-sm {{ $status === 'returned' ? 'btn-primary-custom' : 'btn-outline-custom ' }}">
        <i class="bi bi-arrow-return-left me-1 text-info"></i> Dikembalikan <span class="badge bg-info ms-1">{{ $counts['returned'] }}</span>
    </a>
    <a href="{{ route('admin.loans.index', ['status' => 'rejected']) }}" class="btn btn-sm {{ $status === 'rejected' ? 'btn-primary-custom' : 'btn-outline-custom ' }}">
        <i class="bi bi-x-circle me-1 text-danger"></i> Ditolak <span class="badge bg-danger ms-1">{{ $counts['rejected'] }}</span>
    </a>
</div>

<!-- Search & Date Filter Card -->
<div class="card-custom p-3 p-md-4 mb-4">
    <form action="{{ route('admin.loans.index') }}" method="GET" class="row g-3 align-items-end">
        <input type="hidden" name="status" value="{{ $status }}">

        <div class="col-lg-4 col-md-6">
            <label for="search" class="form-label-custom">Cari Transaksi</label>
            <div class="input-group">
                <span class="input-group-text  border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" id="search" value="{{ $search }}"
                       class="form-control form-control-custom border-start-0 ps-0"
                       placeholder="ID, nama siswa, NIS, atau barang...">
            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <label for="start_date" class="form-label-custom">Dari Tanggal Pinjam</label>
            <input type="date" name="start_date" id="start_date" value="{{ $startDate }}" class="form-control form-control-custom">
        </div>

        <div class="col-lg-3 col-md-6">
            <label for="end_date" class="form-label-custom">Sampai Tanggal</label>
            <input type="date" name="end_date" id="end_date" value="{{ $endDate }}" class="form-control form-control-custom">
        </div>

        <div class="col-lg-2 col-md-6 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-funnel"></i> Filter</button>
            <a href="{{ route('admin.loans.index') }}" class="btn btn-outline-custom" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Table Card -->
<div class="card-custom">
    <div class="card-header-custom flex-wrap gap-2">
        <div>
            <h5 class="mb-0 fw-bold">Daftar Pengajuan Peminjaman</h5>
            <p class="mb-0 small text-secondary-custom">Total ditemukan: {{ $loans->total() }} catatan</p>
        </div>
        <a href="{{ route('admin.loans.export', request()->query()) }}" class="btn btn-sm btn-outline-custom">
            <i class="bi bi-file-earmark-excel text-success me-1"></i> Export Excel (.xlsx)
        </a>
    </div>

    <div class="card-body-custom p-0">
        <div class="table-custom-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Siswa Peminjam</th>
                        <th>Barang & Kategori</th>
                        <th>Jumlah</th>
                        <th>Tgl Pinjam & Rencana Kembali</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="fw-bold font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $loan->user->name ?? 'User' }}</div>
                                <small class="text-secondary-custom">NIS: {{ $loan->user->nis ?? '-' }}</small>
                            </td>
                            <td>
                                @foreach ($loan->loanDetails as $detail)
                                    <div class="fw-semibold text-dark">{{ $detail->item->item_name ?? 'Barang' }}</div>
                                    <small class="text-secondary-custom">{{ $detail->item->category->category_name ?? '-' }} (Sisa Stok: {{ $detail->item->stock ?? 0 }})</small>
                                @endforeach
                            </td>
                            <td>
                                @foreach ($loan->loanDetails as $detail)
                                  <span class="badge bg-white text-black border px-2 py-1">
                                    {{ $detail->quantity }} unit
                                   </span>
                                @endforeach
                            </td>
                            <td>
                                <div class="small">Pinjam: <strong>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</strong></div>
                                <div class="small text-secondary-custom">Kembali: {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</div>
                            </td>
                            <td>
                                @if ($loan->status === 'pending')
                                    <span class="badge-custom badge-pending"><i class="bi bi-clock"></i> Pending</span>
                                @elseif ($loan->status === 'approved')
                                    <span class="badge-custom badge-approved"><i class="bi bi-check2"></i> Disetujui</span>
                                @elseif ($loan->status === 'returned')
                                    <span class="badge-custom badge-returned"><i class="bi bi-arrow-counterclockwise"></i> Kembali</span>
                                @elseif ($loan->status === 'rejected')
                                    <span class="badge-custom badge-rejected"><i class="bi bi-x"></i> Ditolak</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.loans.show', $loan->id) }}" class="btn btn-outline-custom" title="Detail Pengajuan">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>

                                    @if ($loan->status === 'pending')
                                        <!-- Quick Approve Form -->
                                        <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Setujui peminjaman ini? Stok barang akan otomatis dikurangi.');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success ms-1" title="Setujui (Approve)">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>

                                        <!-- Quick Reject Modal Trigger -->
                                        <button type="button" class="btn btn-sm btn-outline-danger ms-1" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $loan->id }}" title="Tolak">
                                            <i class="bi bi-x-lg"></i>
                                        </button>

                                        <!-- Reject Modal -->
                                        <div class="modal fade" id="rejectModal{{ $loan->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered text-start">
                                                <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                                    <form action="{{ route('admin.loans.reject', $loan->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title fw-bold text-danger">Tolak Pengajuan Peminjaman</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body p-4">
                                                            <p class="small text-secondary-custom mb-3">
                                                                Anda akan menolak pengajuan <strong>#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</strong> oleh <strong>{{ $loan->user->name ?? 'Siswa' }}</strong>.
                                                            </p>
                                                            <div class="mb-3">
                                                                <label class="form-label-custom">Alasan Penolakan (Opsional)</label>
                                                                <textarea name="reason" rows="3" class="form-control form-control-custom" placeholder="Contoh: Barang sedang dalam perbaikan / jadwal penggunaan bertabrakan..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                                                            <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger-custom">Tolak Pengajuan</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @elseif ($loan->status === 'approved')
                                        <a href="{{ route('admin.returns.create', $loan->id) }}" class="btn btn-sm btn-primary-custom ms-1" title="Catat Pengembalian">
                                            <i class="bi bi-arrow-return-left"></i> Kembali
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2"></i>
                                <p class="mt-2 mb-0">Tidak ada pengajuan peminjaman yang ditemukan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($loans->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $loans->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

