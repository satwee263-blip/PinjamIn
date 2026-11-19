@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page_title', 'Dashboard Siswa')
@section('page_subtitle', 'Selamat datang di portal peminjaman barang PinjamIn')

@section('content')
<!-- Hero Welcome Banner -->
<div class="card-custom p-4 p-md-5 mb-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, var(--dark-green) 0%, var(--primary-green) 100%);">
    <div class="row align-items-center position-relative" style="z-index: 2;">
        <div class="col-lg-8">
            <span class="badge bg-white text-dark mb-2 px-3 py-2 fw-semibold" style="border-radius: 20px;">
                <i class="bi bi-mortarboard-fill text-success me-1"></i> Siswa Terdaftar: {{ $user->nis ?? '-' }}
            </span>
            <h2 class="h3 fw-bold text-white mb-2">Halo, {{ $user->name }}! 👋</h2>
            <p class="text-white-50 mb-4" style="max-width: 620px; font-size: 0.95rem; line-height: 1.6;">
                Perlu peralatan untuk praktikum, tugas kelompok, presentasi kelas, atau kegiatan ekstrakurikuler? Jelajahi katalog dan ajukan peminjaman sekarang dengan cepat dan praktis.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('student.items.index') }}" class="btn btn-light fw-bold px-4 py-2 text-dark" style="border-radius: 10px;">
                    <i class="bi bi-grid-3x3-gap-fill text-success me-1"></i> Buka Katalog Barang
                </a>
                <a href="{{ route('student.loans.create') }}" class="btn btn-outline-light fw-bold px-4 py-2" style="border-radius: 10px;">
                    <i class="bi bi-plus-circle me-1"></i> Ajukan Peminjaman
                </a>
            </div>
        </div>
        <div class="col-lg-4 text-center d-none d-lg-block">
            <i class="bi bi-box-seam" style="font-size: 8rem; opacity: 0.18; line-height: 1;"></i>
        </div>
    </div>
</div>

<!-- Statistik Peminjaman Siswa -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Pengajuan</div>
                <div class="stat-value">{{ $totalLoans }}</div>
                <div class="small text-secondary-custom mt-1">Keseluruhan transaksi</div>
            </div>
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-journal-text"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Menunggu Review</div>
                <div class="stat-value">{{ $pendingLoans }}</div>
                <div class="small text-secondary-custom mt-1">Menunggu persetujuan</div>
            </div>
            <div class="stat-icon stat-icon-warning">
                <i class="bi bi-hourglass-split"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Sedang Dipinjam</div>
                <div class="stat-value">{{ $approvedLoans }}</div>
                <div class="small text-secondary-custom mt-1">Barang sedang dibawa</div>
            </div>
            <div class="stat-icon stat-icon-dark">
                <i class="bi bi-box-arrow-up-right"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div>
                <div class="stat-label">Selesai Kembali</div>
                <div class="stat-value">{{ $returnedLoans }}</div>
                <div class="small text-secondary-custom mt-1">Telah dikembalikan</div>
            </div>
            <div class="stat-icon stat-icon-info">
                <i class="bi bi-check2-all"></i>
            </div>
        </div>
    </div>
</div>

<!-- Notifikasi Barang Yang Harus Segera Dikembalikan -->
@if ($dueSoonLoans->count() > 0)
    <div class="card-custom mb-4 border-warning" style="background-color: #FFFDF5;">
        <div class="card-header-custom bg-transparent border-warning-subtle">
            <div class="d-flex align-items-center gap-2 text-warning-emphasis fw-bold">
                <i class="bi bi-bell-fill text-warning fs-5"></i>
                <span>Pengingat: Barang Yang Sedang Anda Pinjam ({{ $dueSoonLoans->count() }} Peminjaman)</span>
            </div>
            <span class="badge bg-warning text-dark px-3 py-1">Harap Dikembalikan Tepat Waktu</span>
        </div>
        <div class="card-body-custom pt-0">
            <div class="table-custom-container">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>ID Pinjam</th>
                            <th>Barang & Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status Batas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dueSoonLoans as $loan)
                            @php
                                $isOverdue = \Carbon\Carbon::parse($loan->due_date)->isPast() && !\Carbon\Carbon::parse($loan->due_date)->isToday();
                            @endphp
                            <tr>
                                <td class="fw-bold">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    @foreach ($loan->loanDetails as $d)
                                        <div><strong>{{ $d->item->item_name ?? 'Item' }}</strong> ({{ $d->quantity }} unit)</div>
                                    @endforeach
                                </td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    <span class="fw-bold {{ $isOverdue ? 'text-danger' : 'text-dark' }}">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}
                                    </span>
                                </td>
                                <td>
                                    @if ($isOverdue)
                                        <span class="badge bg-danger text-white">Melewati Batas!</span>
                                    @else
                                        <span class="badge bg-success text-white">Aktif (Tepat Waktu)</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('student.loans.show', $loan->id) }}" class="btn btn-sm btn-outline-custom py-1 px-3">
                                        Rincian
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    <!-- Tabel Peminjaman Terbaru Siswa -->
    <div class="col-lg-8">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Riwayat Pengajuan Terbaru</h5>
                    <p class="mb-0 small text-secondary-custom">5 pengajuan peminjaman terakhir Anda</p>
                </div>
                <a href="{{ route('student.loans.history') }}" class="btn btn-sm btn-outline-custom">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body-custom p-0">
                @if ($recentLoans->count() > 0)
                    <div class="table-custom-container">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Barang</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentLoans as $loan)
                                    <tr>
                                        <td class="fw-bold text-secondary">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                        <td>
                                            @foreach ($loan->loanDetails as $detail)
                                                <div class="fw-semibold">{{ $detail->item->item_name ?? 'Barang' }}</div>
                                                <small class="text-secondary-custom">{{ $detail->quantity }} unit</small>
                                            @endforeach
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                                        <td>
                                            @if ($loan->status === 'pending')
                                                <span class="badge-custom badge-pending"><i class="bi bi-clock"></i> Menunggu</span>
                                            @elseif ($loan->status === 'approved')
                                                <span class="badge-custom badge-approved"><i class="bi bi-check-circle"></i> Disetujui</span>
                                            @elseif ($loan->status === 'returned')
                                                <span class="badge-custom badge-returned"><i class="bi bi-arrow-counterclockwise"></i> Dikembalikan</span>
                                            @elseif ($loan->status === 'rejected')
                                                <span class="badge-custom badge-rejected"><i class="bi bi-x-circle"></i> Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('student.loans.show', $loan->id) }}" class="btn btn-sm btn-outline-custom py-1 px-2" title="Detail">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                        <p class="text-secondary-custom mt-2 mb-3">Belum ada riwayat pengajuan peminjaman.</p>
                        <a href="{{ route('student.items.index') }}" class="btn btn-primary-custom btn-sm">Mulai Pinjam Sekarang</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Rekomendasi Barang Siap Pinjam -->
    <div class="col-lg-4">
        <div class="card-custom h-100">
            <div class="card-header-custom">
                <div>
                    <h5 class="mb-0 fw-bold">Katalog Cepat</h5>
                    <p class="mb-0 small text-secondary-custom">Barang tersedia di sekolah</p>
                </div>
                <a href="{{ route('student.items.index') }}" class="small fw-bold text-success text-decoration-none">
                    Katalog <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="card-body-custom">
                <div class="d-flex flex-column gap-3">
                    @forelse ($featuredItems as $item)
                        <div class="d-flex align-items-center gap-3 p-2 rounded-3 border" style="background-color: #FAFDFC;">
                            <div style="width: 50px; height: 50px; border-radius: 8px; background: #EAF4F0; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">
                                @if ($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->item_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="bi bi-box-seam text-success fs-4"></i>
                                @endif
                            </div>
                            <div class="overflow-hidden flex-grow-1">
                                <h6 class="mb-0 fw-bold small text-truncate">{{ $item->item_name }}</h6>
                                <div class="d-flex align-items-center gap-2 small text-secondary-custom">
                                    <span>{{ $item->category->category_name ?? '-' }}</span>
                                    <span>•</span>
                                    <span class="text-success fw-bold">Stok: {{ $item->stock }}</span>
                                </div>
                            </div>
                            <a href="{{ route('student.items.show', $item->id) }}" class="btn btn-sm btn-outline-custom py-1 px-2 flex-shrink-0" title="Lihat">
                                <i class="bi bi-eye"></i>
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-3">Tidak ada barang tersedia.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
