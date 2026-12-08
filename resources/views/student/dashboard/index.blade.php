@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page_title', 'Dashboard Siswa')
@section('page_subtitle', 'Ringkasan peminjaman dan akses cepat ke katalog')

@section('content')
<section class="surface hero-card section-gap">
    <div class="surface-body" style="padding:28px;">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="hero-kicker">Portal Siswa</span>
                <h2 class="hero-title">Selamat datang, {{ $user->name }}.</h2>
                <p class="hero-lead">Ajukan peminjaman barang sekolah untuk keperluan belajar, praktikum, atau kegiatan yang sudah mendapat izin. Setiap pengajuan akan ditinjau oleh administrator.</p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('student.items.index') }}" class="btn-primary-custom">Lihat katalog barang</a>
                    <a href="{{ route('student.loans.create') }}" class="btn-outline-custom">Ajukan peminjaman</a>
                </div>
            </div>
            <div class="col-lg-4 d-none d-lg-block">
                <div class="profile-mini-card">
                    <div class="profile-mini-row">
                        <span class="k">Akun siswa</span>
                        <span class="v">{{ $user->name }}</span>
                    </div>
                    <div class="profile-mini-row">
                        <span class="k">Nomor induk</span>
                        <span class="v font-monospace">{{ $user->nis ?? '-' }}</span>
                    </div>
                    <div class="profile-mini-row">
                        <span class="k">Status akun</span>
                        <span class="badge-status badge-approved">Aktif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="row g-3 section-gap">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total pengajuan</div>
                <div class="stat-value">{{ $totalLoans }}</div>
                <p class="stat-meta">Seluruh transaksi</p>
            </div>
            <div class="stat-icon"><i class="bi bi-collection"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Menunggu review</div>
                <div class="stat-value">{{ $pendingLoans }}</div>
                <p class="stat-meta">Menunggu persetujuan</p>
            </div>
            <div class="stat-icon stat-icon-warning"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Sedang dipinjam</div>
                <div class="stat-value">{{ $approvedLoans }}</div>
                <p class="stat-meta">Barang belum dikembalikan</p>
            </div>
            <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Selesai dikembalikan</div>
                <div class="stat-value">{{ $returnedLoans }}</div>
                <p class="stat-meta">Telah diselesaikan</p>
            </div>
            <div class="stat-icon"><i class="bi bi-check2-circle"></i></div>
        </div>
    </div>
</div>

@if ($dueSoonLoans->count() > 0)
<section class="surface section-gap surface-alert">
    <div class="surface-header">
        <div>
            <h2 class="surface-title">Pengingat pengembalian</h2>
            <p class="surface-subtitle">Peminjaman yang perlu diperhatikan.</p>
        </div>
        <span class="badge-status badge-pending">{{ $dueSoonLoans->count() }} aktif</span>
    </div>
    <div class="surface-body p-0">
        <div class="table-custom-container">
            <table class="table-custom">
                <thead><tr><th>ID</th><th>Barang</th><th>Tanggal pinjam</th><th>Batas kembali</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($dueSoonLoans as $loan)
                    @php $isOverdue = \Carbon\Carbon::parse($loan->due_date)->isPast() && !\Carbon\Carbon::parse($loan->due_date)->isToday(); @endphp
                    <tr>
                        <td class="font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>@foreach ($loan->loanDetails as $d)<div><span class="row-title">{{ $d->item->item_name ?? 'Barang' }}</span> <span class="row-sub">{{ $d->quantity }} unit</span></div>@endforeach</td>
                        <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</td>
                        <td>@if ($isOverdue)<span class="badge-status badge-rejected">Melewati batas</span>@else<span class="badge-status badge-approved">Dalam batas waktu</span>@endif</td>
                        <td><a href="{{ route('student.loans.show', $loan->id) }}" class="btn-outline-custom btn-sm-custom">Detail</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <section class="surface h-100">
            <div class="surface-header">
                <div><h2 class="surface-title">Pengajuan terbaru</h2><p class="surface-subtitle">Lima transaksi terakhir.</p></div>
                <a href="{{ route('student.loans.history') }}" class="btn-outline-custom btn-sm-custom">Lihat semua</a>
            </div>
            <div class="surface-body p-0">
                @if ($recentLoans->count() > 0)
                <div class="table-custom-container">
                    <table class="table-custom">
                        <thead><tr><th>ID</th><th>Barang</th><th>Tanggal pinjam</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                        @foreach ($recentLoans as $loan)
                            <tr>
                                <td class="font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>@foreach ($loan->loanDetails as $detail)<div class="row-title">{{ $detail->item->item_name ?? 'Barang' }}</div><div class="row-sub">{{ $detail->quantity }} unit</div>@endforeach</td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if ($loan->status === 'pending')<span class="badge-status badge-pending">Menunggu</span>
                                    @elseif ($loan->status === 'approved')<span class="badge-status badge-approved">Disetujui</span>
                                    @elseif ($loan->status === 'returned')<span class="badge-status badge-returned">Dikembalikan</span>
                                    @elseif ($loan->status === 'rejected')<span class="badge-status badge-rejected">Ditolak</span>@endif
                                </td>
                                <td><a href="{{ route('student.loans.show', $loan->id) }}" class="btn-outline-custom btn-icon" aria-label="Lihat detail pengajuan #{{ $loan->id }}"><i class="bi bi-arrow-right"></i></a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                    <h3>Belum ada pengajuan</h3>
                    <p>Ajukan peminjaman pertama Anda melalui katalog barang.</p>
                    <a href="{{ route('student.items.index') }}" class="btn-primary-custom">Buka katalog</a>
                </div>
                @endif
            </div>
        </section>
    </div>
    <div class="col-lg-4">
        <section class="surface h-100">
            <div class="surface-header">
                <div><h2 class="surface-title">Barang tersedia</h2><p class="surface-subtitle">Pilihan singkat dari katalog.</p></div>
                <a href="{{ route('student.items.index') }}" class="small fw-semibold" style="color:var(--text);">Katalog</a>
            </div>
            <div class="surface-body">
                <div class="d-flex flex-column gap-2">
                    @forelse ($featuredItems as $item)
                    <div class="list-tile">
                        <div class="list-tile-img">
                            @if ($item->image)<img src="{{ asset('storage/' . $item->image) }}" alt="" style="width:100%; height:100%; object-fit:cover;">@else<i class="bi bi-box-seam"></i>@endif
                        </div>
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="fw-semibold text-truncate" style="font-size:.84rem;">{{ $item->item_name }}</div>
                            <div class="small text-secondary-custom">{{ $item->category->category_name ?? '-' }} &middot; Stok {{ $item->stock }}</div>
                        </div>
                        <a href="{{ route('student.items.show', $item->id) }}" class="btn-outline-custom btn-icon" aria-label="Lihat {{ $item->item_name }}"><i class="bi bi-arrow-right"></i></a>
                    </div>
                    @empty
                    <div class="text-secondary-custom small">Tidak ada barang tersedia saat ini.</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
