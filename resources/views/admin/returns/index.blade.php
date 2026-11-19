@extends('layouts.app')

@section('title', 'Manajemen Pengembalian Barang')
@section('page_title', 'Pengembalian Barang')
@section('page_subtitle', 'Pantau peminjaman aktif dan kelola proses pengembalian inventaris')

@section('content')
<!-- Tabs Navigation -->
<ul class="nav nav-pills mb-4 gap-2" id="returnTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab !== 'history' ? 'active' : 'bg-white border' }}"
           style="{{ $tab !== 'history' ? 'background-color: var(--primary-green); color: #fff;' : 'color: var(--main-text);' }}"
           href="{{ route('admin.returns.index', ['tab' => 'active']) }}">
            <i class="bi bi-clock-history me-1"></i> Perlu Dikembalikan (Peminjaman Aktif)
            <span class="badge {{ $tab !== 'history' ? 'bg-white text-success' : 'bg-success text-white' }} ms-1">
                {{ $activeLoans->total() }}
            </span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link {{ $tab === 'history' ? 'active' : 'bg-white border' }}"
           style="{{ $tab === 'history' ? 'background-color: var(--primary-green); color: #fff;' : 'color: var(--main-text);' }}"
           href="{{ route('admin.returns.index', ['tab' => 'history']) }}">
            <i class="bi bi-check2-all me-1"></i> Riwayat Pengembalian Selesai
            <span class="badge {{ $tab === 'history' ? 'bg-white text-success' : 'bg-secondary text-white' }} ms-1">
                {{ $returnedRecords->total() }}
            </span>
        </a>
    </li>
</ul>

<!-- Search Bar -->
<div class="card-custom p-3 p-md-4 mb-4">
    <form action="{{ route('admin.returns.index') }}" method="GET" class="row g-2 align-items-center">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="col-md-9">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}"
                       class="form-control form-control-custom border-start-0 ps-0"
                       placeholder="Cari ID transaksi, nama siswa peminjam, atau nama barang...">
            </div>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-search"></i> Cari</button>
            <a href="{{ route('admin.returns.index', ['tab' => $tab]) }}" class="btn btn-outline-custom" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>

<!-- Tab Content -->
@if ($tab !== 'history')
    <!-- TAB 1: Peminjaman Aktif Yang Harus Dikembalikan -->
    <div class="card-custom">
        <div class="card-header-custom">
            <div>
                <h5 class="mb-0 fw-bold">Peminjaman Aktif Sedang Berlangsung</h5>
                <p class="mb-0 small text-secondary-custom">Barang-barang yang saat ini berada di siswa dan harus dikembalikan</p>
            </div>
        </div>

        <div class="card-body-custom p-0">
            <div class="table-custom-container">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No. Pinjam</th>
                            <th>Nama Siswa (Peminjam)</th>
                            <th>Barang & Jumlah</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Rencana Kembali</th>
                            <th>Status Batas</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($activeLoans as $loan)
                            @php
                                $isOverdue = \Carbon\Carbon::parse($loan->due_date)->isPast() && !\Carbon\Carbon::parse($loan->due_date)->isToday();
                            @endphp
                            <tr>
                                <td class="fw-bold font-monospace">#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $loan->user->name ?? 'User' }}</div>
                                    <small class="text-secondary-custom">NIS: {{ $loan->user->nis ?? '-' }}</small>
                                </td>
                                <td>
                                    @foreach ($loan->loanDetails as $d)
                                        <div class="text-dark"><strong>{{ $d->item->item_name ?? 'Barang' }}</strong> ({{ $d->quantity }} unit)</div>
                                    @endforeach
                                </td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    <strong class="{{ $isOverdue ? 'text-danger' : 'text-dark' }}">
                                        {{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}
                                    </strong>
                                </td>
                                <td>
                                    @if ($isOverdue)
                                        <span class="badge bg-danger text-white">Melewati Batas!</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success">Aktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.returns.create', $loan->id) }}" class="btn btn-sm btn-primary-custom py-1 px-3">
                                        <i class="bi bi-arrow-return-left me-1"></i> Catat Kembali
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle fs-2 text-success"></i>
                                    <p class="mt-2 mb-0">Tidak ada peminjaman aktif yang perlu dikembalikan saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($activeLoans->hasPages())
                <div class="p-3 d-flex justify-content-center">
                    {{ $activeLoans->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@else
    <!-- TAB 2: Riwayat Pengembalian Selesai -->
    <div class="card-custom">
        <div class="card-header-custom">
            <div>
                <h5 class="mb-0 fw-bold">Riwayat Pengembalian Selesai</h5>
                <p class="mb-0 small text-secondary-custom">Catatan inventaris yang telah aman diterima kembali oleh admin</p>
            </div>
        </div>

        <div class="card-body-custom p-0">
            <div class="table-custom-container">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>No. Kembali</th>
                            <th>No. Pinjam</th>
                            <th>Siswa Peminjam</th>
                            <th>Barang</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Kondisi Saat Kembali</th>
                            <th>Petugas Penerima</th>
                            <th class="text-end">Bukti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($returnedRecords as $record)
                            <tr>
                                <td class="fw-bold font-monospace">#RET-{{ str_pad($record->id, 4, '0', STR_PAD_LEFT) }}</td>
                                <td class="font-monospace">
                                    <a href="{{ route('admin.loans.show', $record->loan_id) }}" class="text-success text-decoration-none fw-bold">
                                        #{{ str_pad($record->loan_id, 4, '0', STR_PAD_LEFT) }}
                                    </a>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $record->loan->user->name ?? 'User' }}</div>
                                    <small class="text-secondary-custom">NIS: {{ $record->loan->user->nis ?? '-' }}</small>
                                </td>
                                <td>
                                    @foreach ($record->loan->loanDetails as $detail)
                                        <div>{{ $detail->item->item_name ?? 'Barang' }} ({{ $detail->quantity }} unit)</div>
                                    @endforeach
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($record->return_date)->translatedFormat('d M Y') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-shield-check text-success me-1"></i> {{ $record->condition }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-secondary-custom">{{ $record->receiver->name ?? 'Admin' }}</small>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.returns.show', $record->id) }}" class="btn btn-sm btn-outline-custom py-1 px-2" title="Lihat Bukti Tanda Terima">
                                        <i class="bi bi-receipt"></i> Bukti
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2"></i>
                                    <p class="mt-2 mb-0">Belum ada catatan pengembalian barang.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($returnedRecords->hasPages())
                <div class="p-3 d-flex justify-content-center">
                    {{ $returnedRecords->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
@endif
@endsection
