@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan operasional inventaris dan peminjaman')

@section('content')
<div class="row g-3 section-gap">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total barang</div>
                <div class="stat-value">{{ $totalItems }}</div>
                <p class="stat-meta">Item inventaris</p>
            </div>
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Kategori</div>
                <div class="stat-value">{{ $totalCategories }}</div>
                <p class="stat-meta">Kelompok barang</p>
            </div>
            <div class="stat-icon"><i class="bi bi-tags"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Siswa terdaftar</div>
                <div class="stat-value">{{ $totalStudents }}</div>
                <p class="stat-meta">Akun siswa</p>
            </div>
            <div class="stat-icon"><i class="bi bi-people"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total peminjaman</div>
                <div class="stat-value">{{ $totalLoans }}</div>
                <p class="stat-meta">Seluruh transaksi</p>
            </div>
            <div class="stat-icon"><i class="bi bi-clipboard-check"></i></div>
        </div>
    </div>
</div>

<div class="row g-3 section-gap">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Menunggu persetujuan</div>
                <div class="stat-value">{{ $pendingLoansCount }}</div>
                <p class="stat-meta">Perlu verifikasi</p>
            </div>
            <div class="stat-icon stat-icon-warning"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Peminjaman aktif</div>
                <div class="stat-value">{{ $activeLoansCount }}</div>
                <p class="stat-meta">Sedang dipinjam</p>
            </div>
            <div class="stat-icon"><i class="bi bi-arrow-up-right-circle"></i></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Selesai dikembalikan</div>
                <div class="stat-value">{{ $returnedLoansCount }}</div>
                <p class="stat-meta">Transaksi selesai</p>
            </div>
            <div class="stat-icon stat-icon-info"><i class="bi bi-check2-all"></i></div>
        </div>
    </div>
</div>

<section class="surface section-gap">
    <div class="surface-body d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h2 class="surface-title">Aksi cepat</h2>
            <p class="surface-subtitle">Akses tugas administrasi yang sering digunakan.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.items.create') }}" class="btn-primary-custom btn-sm-custom">Tambah barang</a>
            <a href="{{ route('admin.loans.index', ['status' => 'pending']) }}" class="btn-outline-custom btn-sm-custom">Review pengajuan</a>
            <a href="{{ route('admin.returns.index') }}" class="btn-outline-custom btn-sm-custom">Catat pengembalian</a>
            <a href="{{ route('admin.reports.index') }}" class="btn-outline-custom btn-sm-custom">Laporan</a>
        </div>
    </div>
</section>

<div class="row g-4">
    <div class="col-lg-8">
        <section class="surface h-100">
            <div class="surface-header">
                <div><h2 class="surface-title">Pengajuan terbaru</h2><p class="surface-subtitle">Transaksi yang baru masuk.</p></div>
                <a href="{{ route('admin.loans.index') }}" class="btn-outline-custom btn-sm-custom">Semua pengajuan</a>
            </div>
            <div class="surface-body p-0">
                @if ($recentApplications->count() > 0)
                <div class="table-custom-container">
                    <table class="table-custom">
                        <thead><tr><th>ID</th><th>Peminjam</th><th>Barang</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                        @foreach ($recentApplications as $loan)
                            <tr>
                                <td class="font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td><div class="row-title">{{ $loan->user->name ?? 'User' }}</div><div class="row-sub">NIS: {{ $loan->user->nis ?? '-' }}</div></td>
                                <td>@foreach ($loan->loanDetails as $detail)<div class="row-title">{{ $detail->item->item_name ?? 'Barang' }}</div><div class="row-sub">{{ $detail->quantity }} unit</div>@endforeach</td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if ($loan->status === 'pending') <span class="badge-status badge-pending">Pending</span>
                                    @elseif ($loan->status === 'approved') <span class="badge-status badge-approved">Disetujui</span>
                                    @elseif ($loan->status === 'returned') <span class="badge-status badge-returned">Kembali</span>
                                    @elseif ($loan->status === 'rejected') <span class="badge-status badge-rejected">Ditolak</span>
                                    @endif
                                </td>
                                <td><a href="{{ route('admin.loans.show', $loan->id) }}" class="btn-outline-custom btn-sm-custom">Detail</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state"><div class="empty-state-icon"><i class="bi bi-inbox"></i></div><h3>Belum ada pengajuan</h3><p>Pengajuan peminjaman akan tampil di sini.</p></div>
                @endif
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="surface h-100">
            <div class="surface-header">
                <div><h2 class="surface-title">Stok menipis</h2><p class="surface-subtitle">Barang dengan stok 4 unit atau kurang.</p></div>
            </div>
            <div class="surface-body d-flex flex-column gap-2">
                @forelse ($lowStockItems as $lItem)
                    <div class="d-flex justify-content-between align-items-center gap-3 list-tile">
                        <div class="overflow-hidden">
                            <div class="fw-semibold text-truncate" style="font-size:.84rem;">{{ $lItem->item_name }}</div>
                            <div class="small text-secondary-custom text-truncate">{{ $lItem->category->category_name ?? '-' }} &middot; {{ $lItem->location }}</div>
                        </div>
                        <span class="badge-status {{ $lItem->stock == 0 ? 'badge-rejected' : 'badge-pending' }}">{{ $lItem->stock }} unit</span>
                    </div>
                @empty
                    <div class="text-secondary-custom small">Semua stok dalam kondisi aman.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
