@extends('layouts.app')

@section('title', 'Detail Pengajuan #' . str_pad($loan->id, 4, '0', STR_PAD_LEFT))
@section('page_title', 'Rincian Pengajuan Peminjaman')
@section('page_subtitle', 'Verifikasi data pemohon, barang, dan tentukan persetujuan peminjaman')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.loans.index') }}" class="btn btn-sm btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengajuan
    </a>

    <!-- Action Buttons for Status -->
    <div class="d-flex gap-2">
        @if ($loan->status === 'pending')
            <form action="{{ route('admin.loans.approve', $loan->id) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Apakah Anda yakin ingin menyetujui peminjaman ini? Stok barang akan dikurangi secara otomatis.');">
                @csrf
                <button type="submit" class="btn btn-sm btn-primary-custom">
                    <i class="bi bi-check-lg me-1"></i> Setujui Peminjaman
                </button>
            </form>

            <button type="button" class="btn btn-sm btn-danger-custom" data-bs-toggle="modal" data-bs-target="#rejectModal">
                <i class="bi bi-x-lg me-1"></i> Tolak Pengajuan
            </button>
        @elseif ($loan->status === 'approved')
            <a href="{{ route('admin.returns.create', $loan->id) }}" class="btn btn-sm btn-primary-custom">
                <i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian Barang
            </a>
        @endif
    </div>
</div>

<!-- Modal Tolak -->
@if ($loan->status === 'pending')
    <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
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
                            Apakah Anda yakin ingin menolak pengajuan <strong>#{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</strong> oleh <strong>{{ $loan->user->name ?? 'Siswa' }}</strong>?
                        </p>
                        <div class="mb-3">
                            <label class="form-label-custom">Alasan Penolakan</label>
                            <textarea name="reason" rows="3" class="form-control form-control-custom" placeholder="Tuliskan catatan alasan penolakan..."></textarea>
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
@endif

<div class="row g-4">
    <!-- Left Column: Details & Items -->
    <div class="col-lg-8">
        <div class="card-custom mb-4">
            <div class="card-header-custom">
                <div class="d-flex align-items-center gap-3">
                    <div class="brand-icon-box m-0" style="width: 44px; height: 44px; font-size: 1.25rem;">
                        <i class="bi bi-clipboard2-check"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Pengajuan #{{ str_pad($loan->id, 4, '0', STR_PAD_LEFT) }}</h5>
                        <small class="text-secondary-custom">Terekam pada {{ $loan->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                    </div>
                </div>

                <div>
                    @if ($loan->status === 'pending')
                        <span class="badge-custom badge-pending fs-6 px-3 py-2"><i class="bi bi-clock"></i> Pending (Menunggu)</span>
                    @elseif ($loan->status === 'approved')
                        <span class="badge-custom badge-approved fs-6 px-3 py-2"><i class="bi bi-check2"></i> Disetujui (Aktif)</span>
                    @elseif ($loan->status === 'returned')
                        <span class="badge-custom badge-returned fs-6 px-3 py-2"><i class="bi bi-arrow-counterclockwise"></i> Sudah Dikembalikan</span>
                    @elseif ($loan->status === 'rejected')
                        <span class="badge-custom badge-rejected fs-6 px-3 py-2"><i class="bi bi-x"></i> Ditolak</span>
                    @endif
                </div>
            </div>

            <div class="card-body-custom">
                <!-- Rincian Barang Diminta -->
                <h6 class="fw-bold small text-uppercase text-secondary-custom mb-3">Daftar Barang yang Diajukan:</h6>
                <div class="table-custom-container mb-4">
                    <table class="table-custom border">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th>Kategori</th>
                                <th>Lokasi Simpan</th>
                                <th>Stok Fisik Saat Ini</th>
                                <th class="text-end">Jumlah Diminta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($loan->loanDetails as $detail)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $detail->item->item_name ?? 'Barang' }}</div>
                                        <small class="text-secondary-custom font-monospace">{{ $detail->item->item_code ?? '-' }}</small>
                                    </td>
                                    <td>{{ $detail->item->category->category_name ?? '-' }}</td>
                                    <td><i class="bi bi-geo-alt text-secondary-custom me-1"></i> {{ $detail->item->location ?? '-' }}</td>
                                    <td>
                                        <span class="badge-status {{ ($detail->item->stock ?? 0) >= $detail->quantity ? 'badge-approved' : 'badge-rejected' }}">
                                            {{ $detail->item->stock ?? 0 }} unit
                                        </span>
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
                <div class="p-3 rounded-3 mb-3" style="background-color: var(--surface-alt); border: 1px solid var(--border-color);">
                    <h6 class="fw-bold small text-uppercase text-secondary-custom mb-1">Keperluan & Alasan Siswa:</h6>
                    <p class="mb-0 text-dark" style="line-height: 1.6;">{{ $loan->purpose }}</p>
                </div>

                <!-- Jika sudah returned -->
                @if ($loan->status === 'returned' && $loan->return)
                    <div class="card-custom border-info mb-0" style="background-color: var(--info-soft);">
                        <div class="card-header-custom bg-transparent border-info-subtle">
                            <div class="fw-bold text-info-emphasis">
                                <i class="bi bi-check2-circle me-1"></i> Catatan Pengembalian Barang
                            </div>
                            <span class="badge bg-info text-white">Selesai</span>
                        </div>
                        <div class="card-body-custom small">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <span class="text-secondary-custom d-block">Tgl Kembali:</span>
                                    <strong>{{ \Carbon\Carbon::parse($loan->return->return_date)->translatedFormat('d F Y') }}</strong>
                                </div>
                                <div class="col-md-4">
                                    <span class="text-secondary-custom d-block">Diterima Oleh:</span>
                                    <strong>{{ $loan->return->receiver->name ?? '-' }}</strong>
                                </div>
                                <div class="col-md-4">
                                    <span class="text-secondary-custom d-block">Kondisi Barang:</span>
                                    <strong class="text-dark">{{ $loan->return->condition }}</strong>
                                </div>
                                @if ($loan->return->notes)
                                    <div class="col-12 pt-2 border-top">
                                        <span class="text-secondary-custom d-block">Catatan:</span>
                                        <div>{{ $loan->return->notes }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Column: Identitas Pemohon & Verifikasi -->
    <div class="col-lg-4">
        <!-- Kartu Identitas Siswa -->
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Identitas Siswa Pemohon</h6>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="user-avatar" style="width: 48px; height: 48px; font-size: 1.3rem;">
                    {{ strtoupper(substr($loan->user->name ?? 'S', 0, 1)) }}
                </div>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">{{ $loan->user->name ?? 'User' }}</h6>
                    <small class="text-secondary-custom">NIS: {{ $loan->user->nis ?? '-' }}</small>
                </div>
            </div>

            <div class="small d-flex flex-column gap-2 text-secondary-custom">
                <div><i class="bi bi-envelope text-secondary-custom me-2"></i> {{ $loan->user->email ?? '-' }}</div>
                <div><i class="bi bi-clock-history text-secondary-custom me-2"></i> Total pinjaman siswa ini: {{ $loan->user->loans()->count() }} kali</div>
            </div>
        </div>

        <!-- Kartu Waktu & Verifikator -->
        <div class="card-custom p-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2">Jadwal & Verifikasi</h6>
            <div class="small d-flex flex-column gap-3">
                <div>
                    <span class="text-secondary-custom d-block">Tanggal Pengajuan:</span>
                    <strong class="" style="color:var(--text);">{{ $loan->created_at->translatedFormat('d M Y, H:i') }} WIB</strong>
                </div>
                <div>
                    <span class="text-secondary-custom d-block">Tanggal Mulai Pinjam:</span>
                    <strong class="" style="color:var(--text);">{{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}</strong>
                </div>
                <div>
                    <span class="text-secondary-custom d-block">Batas Rencana Kembali:</span>
                    <strong class="" style="color:var(--text);">{{ \Carbon\Carbon::parse($loan->due_date)->translatedFormat('d M Y') }}</strong>
                </div>
                @if ($loan->approver)
                    <div class="pt-2 border-top">
                        <span class="text-secondary-custom d-block">Diverifikasi Oleh:</span>
                        <strong class="" style="color:var(--text);">{{ $loan->approver->name }}</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

