@extends('layouts.app')

@section('title', 'Rincian Peminjaman #' . str_pad($loan->id, 4, '0', STR_PAD_LEFT))
@section('page_title', 'Rincian Peminjaman')
@section('page_subtitle', 'Informasi lengkap status dan rincian peminjaman barang')

@section('content')
<div class="mb-3">
    <a href="{{ route('student.loans.history') }}" class="btn btn-sm btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
    </a>
</div>

<div class="row g-4">
    <!-- Left Column: Status & Loan Info -->
    <div class="col-lg-8">
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-3">
                    <div class="brand-icon-box m-0" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Peminjaman #{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</h5>
                        <small class="text-secondary-custom">Diajukan pada {{ $loan->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                    </div>
                </div>

                <div>
                    @if ($loan->status === 'pending')
                        <span class="badge-custom badge-pending fs-6 px-3 py-2">
                            <i class="bi bi-hourglass-split"></i> Menunggu Persetujuan
                        </span>
                    @elseif ($loan->status === 'approved')
                        <span class="badge-custom badge-approved fs-6 px-3 py-2">
                            <i class="bi bi-check-circle-fill"></i> Disetujui & Aktif
                        </span>
                    @elseif ($loan->status === 'returned')
                        <span class="badge-custom badge-returned fs-6 px-3 py-2">
                            <i class="bi bi-arrow-counterclockwise"></i> Sudah Dikembalikan
                        </span>
                    @elseif ($loan->status === 'rejected')
                        <span class="badge-custom badge-rejected fs-6 px-3 py-2">
                            <i class="bi bi-x-circle-fill"></i> Ditolak Admin
                        </span>
                    @endif
                </div>
            </div>

            <div class="card-body-custom">
                <!-- Rincian Barang yang Dipinjam -->
                <h6 class="fw-bold small text-uppercase text-secondary-custom mb-3">Daftar Barang yang Dipinjam</h6>
                <div class="table-custom-container mb-4">
                    <table class="table-custom border">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Kondisi Saat Pinjam</th>
                                <th>Lokasi Pengambilan</th>
                                <th class="text-end">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loan->loanDetails as $detail)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width: 40px; height: 40px; border-radius: 8px; background: #EEF7F2; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden;">
                                                @if ($detail->item && $detail->item->image)
                                                    <img src="{{ asset('storage/' . $detail->item->image) }}" alt="{{ $detail->item->item_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                                @else
                                                    <i class="bi bi-box-seam text-success"></i>
                                                @endif
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $detail->item->item_name ?? 'Barang tidak ditemukan' }}</div>
                                                <small class="text-secondary-custom font-monospace">{{ $detail->item->item_code ?? '-' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $detail->item->category->category_name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $detail->item->condition ?? 'Baik' }}</span>
                                    </td>
                                    <td>
                                        <i class="bi bi-geo-alt text-success me-1"></i> {{ $detail->item->location ?? '-' }}
                                    </td>
                                    <td class="text-end fw-bold fs-6">
                                        {{ $detail->quantity }} unit
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Keperluan -->
                <div class="p-3 rounded-3 mb-4" style="background-color: var(--app-bg); border: 1px solid var(--border-color);">
                    <h6 class="fw-bold small text-uppercase text-secondary-custom mb-1">Keperluan Peminjaman:</h6>
                    <p class="mb-0 text-dark" style="line-height: 1.6;">{{ $loan->purpose }}</p>
                </div>

                <!-- Informasi Bukti Pengembalian jika sudah dikembalikan -->
                @if ($loan->status === 'returned' && $loan->return)
                    <div class="card-custom border-info mb-0" style="background-color: #F0F9FF;">
                        <div class="card-header-custom bg-transparent border-info-subtle">
                            <div class="d-flex align-items-center gap-2 text-info-emphasis fw-bold">
                                <i class="bi bi-shield-check text-info fs-5"></i>
                                <span>Bukti Pengembalian Barang Resmi</span>
                            </div>
                            <span class="badge bg-info text-white">Terverifikasi</span>
                        </div>
                        <div class="card-body-custom">
                            <div class="row g-3 small">
                                <div class="col-md-4">
                                    <div class="text-secondary-custom">Tanggal Dikembalikan:</div>
                                    <strong class="text-dark">{{ \Carbon\Carbon::parse($loan->return->return_date)->translatedFormat('d F Y') }}</strong>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-secondary-custom">Diterima Oleh Petugas:</div>
                                    <strong class="text-dark">{{ $loan->return->receiver->name ?? 'Admin Sekolah' }}</strong>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-secondary-custom">Kondisi Saat Kembali:</div>
                                    <strong class="text-success"><i class="bi bi-check2"></i> {{ $loan->return->condition }}</strong>
                                </div>
                                @if ($loan->return->notes)
                                    <div class="col-12 pt-2 border-top">
                                        <div class="text-secondary-custom">Catatan Petugas:</div>
                                        <div class="text-dark">{{ $loan->return->notes }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Timeline & Dates -->
    <div class="col-lg-4">
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Informasi Waktu Peminjaman</h6>
            <div class="d-flex flex-column gap-3 small">
                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                    <span class="text-secondary-custom"><i class="bi bi-calendar-plus text-success me-1"></i> Tanggal Pengajuan:</span>
                    <strong class="text-dark">{{ $loan->created_at->translatedFormat('d M Y') }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                    <span class="text-secondary-custom"><i class="bi bi-calendar-event text-primary me-1"></i> Tanggal Mulai Pinjam:</span>
                    <strong class="text-dark">{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center pb-2 border-bottom">
                    <span class="text-secondary-custom"><i class="bi bi-calendar-check text-warning me-1"></i> Rencana Pengembalian:</span>
                    <strong class="text-dark">{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="text-secondary-custom"><i class="bi bi-person-badge text-info me-1"></i> Petugas Verifikator:</span>
                    <strong class="text-dark">{{ $loan->approver->name ?? 'Menunggu Review' }}</strong>
                </div>
            </div>
        </div>

        <div class="card-custom p-4" style="background-color: var(--light-green-subtle); border-color: #C5E6D8;">
            <h6 class="fw-bold mb-2" style="color: var(--dark-green);">
                <i class="bi bi-chat-quote-fill me-1"></i> Petunjuk Siswa
            </h6>
            <p class="small text-secondary-custom mb-0" style="line-height: 1.5;">
                Jika status telah <strong>Disetujui</strong>, segera temui petugas sarpras di lokasi penyimpanan barang untuk pengambilan fisik. Ketika selesai menggunakan, kembalikan seluruh barang dan pastikan petugas memproses pengembalian di sistem.
            </p>
        </div>
    </div>
</div>
@endsection
