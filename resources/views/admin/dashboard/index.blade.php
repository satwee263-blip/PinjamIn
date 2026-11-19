@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan operasional dan statistik inventaris peminjaman PinjamIn')

@section('content')
<!-- Metric Cards Row 1: Data Master -->
<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Barang</div>
                <div class="stat-value">{{ $totalItems }}</div>
                <div class="small text-secondary-custom mt-1">Item inventaris aktif</div>
            </div>
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Kategori</div>
                <div class="stat-value">{{ $totalCategories }}</div>
                <div class="small text-secondary-custom mt-1">Kategori barang</div>
            </div>
            <div class="stat-icon stat-icon-dark">
                <i class="bi bi-tags"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Siswa</div>
                <div class="stat-value">{{ $totalStudents }}</div>
                <div class="small text-secondary-custom mt-1">Akun siswa terdaftar</div>
            </div>
            <div class="stat-icon stat-icon-info">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Peminjaman</div>
                <div class="stat-value">{{ $totalLoans }}</div>
                <div class="small text-secondary-custom mt-1">Seluruh riwayat transaksi</div>
            </div>
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-journal-check"></i>
            </div>
        </div>
    </div>
</div>

<!-- Metric Cards Row 2: Status Transaksi -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="stat-card border-warning-subtle" style="background-color: #FFFDF8;">
            <div>
                <div class="stat-label text-warning-emphasis">Menunggu Persetujuan</div>
                <div class="stat-value text-warning-emphasis">{{ $pendingLoansCount }}</div>
                <div class="small text-secondary-custom mt-1">Butuh verifikasi admin</div>
            </div>
            <div class="stat-icon stat-icon-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="stat-card border-success-subtle" style="background-color: #F8FCFA;">
            <div>
                <div class="stat-label text-success-emphasis">Peminjaman Aktif</div>
                <div class="stat-value text-success-emphasis">{{ $activeLoansCount }}</div>
                <div class="small text-secondary-custom mt-1">Sedang berada di siswa</div>
            </div>
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-box-arrow-up-right"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="stat-card border-info-subtle" style="background-color: #F8FBFE;">
            <div>
                <div class="stat-label text-info-emphasis">Pengembalian Selesai</div>
                <div class="stat-value text-info-emphasis">{{ $returnedLoansCount }}</div>
                <div class="small text-secondary-custom mt-1">Telah dikembalikan aman</div>
            </div>
            <div class="stat-icon stat-icon-info">
                <i class="bi bi-arrow-return-left"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Action Strip -->
<div class="card-custom p-3 mb-4" style="background-color: var(--light-green-subtle); border-color: #C5E6D8;">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-lightning-charge-fill text-success fs-5"></i>
            <span class="fw-bold" style="color: var(--dark-green);">Aksi Cepat Admin:</span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.items.create') }}" class="btn btn-sm btn-primary-custom">
                <i class="bi bi-plus-circle me-1"></i> Tambah Barang Baru
            </a>
            <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-custom">
                <i class="bi bi-clipboard2-check me-1"></i> Review Pengajuan ({{ $pendingLoansCount }})
            </a>
            <a href="{{ route('admin.returns.index') }}" class="btn btn-sm btn-outline-custom">
                <i class="bi bi-arrow-return-left me-1"></i> Catat Pengembalian Barang
            </a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-custom">
                <i class="bi bi-printer me-1"></i> Buka Laporan
            </a>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Tabel Pengajuan Peminjaman Terbaru -->
    <div class="col-lg-8">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Pengajuan Peminjaman Terbaru</h5>
                    <p class="mb-0 small text-secondary-custom">Daftar transaksi masuk yang perlu diperhatikan</p>
                </div>
                <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-outline-custom">
                    Semua Pengajuan
                </a>
            </div>
            <div class="card-body-custom p-0">
                @if ($recentApplications->count() > 0)
                    <div class="table-custom-container">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Peminjam</th>
                                    <th>Barang Dipinjam</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentApplications as $loan)
                                    <tr>
                                        <td class="fw-bold font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $loan->user->name ?? 'User' }}</div>
                                            <small class="text-secondary-custom">NIS: {{ $loan->user->nis ?? '-' }}</small>
                                        </td>
                                        <td>
                                            @foreach ($loan->loanDetails as $detail)
                                                <div class="text-dark small">
                                                    <strong>{{ $detail->item->item_name ?? 'Barang' }}</strong> ({{ $detail->quantity }} unit)
                                                </div>
                                            @endforeach
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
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
                                        <td>
                                            <a href="{{ route('admin.loans.show', $loan->id) }}" class="btn btn-sm btn-outline-custom py-1 px-2" title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted fs-1"></i>
                        <p class="text-secondary-custom mt-2">Belum ada pengajuan peminjaman.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Peringatan Stok Menipis -->
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Peringatan Stok</h5>
                    <p class="mb-0 small text-secondary-custom">Barang dengan stok menipis (≤ 4)</p>
                </div>
                <span class="badge bg-danger-subtle text-danger px-2 py-1 small fw-bold">Perlu Dicek</span>
            </div>
            <div class="card-body-custom">
                @if ($lowStockItems->count() > 0)
                    <div class="d-flex flex-column gap-3">
                        @foreach ($lowStockItems as $lItem)
                            <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between" style="background-color: #FFFDFD; border-color: #FED7D7 !important;">
                                <div class="overflow-hidden">
                                    <div class="fw-bold small text-truncate text-dark">{{ $lItem->item_name }}</div>
                                    <div class="small text-secondary-custom">{{ $lItem->category->category_name ?? '-' }} • Lokasi: {{ $lItem->location }}</div>
                                </div>
                                <div class="text-end flex-shrink-0 ms-2">
                                    <span class="badge {{ $lItem->stock == 0 ? 'bg-danger text-white' : 'bg-warning text-dark' }} px-2 py-1 fs-6">
                                        {{ $lItem->stock }} unit
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-check-circle-fill text-success fs-2"></i>
                        <p class="small mt-2 mb-0">Semua barang memiliki stok yang mencukupi.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
