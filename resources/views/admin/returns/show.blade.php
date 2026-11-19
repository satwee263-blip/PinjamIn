@extends('layouts.app')

@section('title', 'Bukti Pengembalian #' . str_pad($returnRecord->id, 4, '0', STR_PAD_LEFT))
@section('page_title', 'Bukti Tanda Terima Pengembalian')
@section('page_subtitle', 'Tanda terima resmi serah terima barang inventaris sekolah')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <a href="{{ route('admin.returns.index', ['tab' => 'history']) }}" class="btn btn-sm btn-outline-custom">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pengembalian
    </a>

    <button type="button" class="btn btn-sm btn-primary-custom" onclick="window.print()">
        <i class="bi bi-printer me-1"></i> Cetak Tanda Terima
    </button>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-custom p-4 p-md-5" style="border: 2px dashed var(--border-color);">
            <!-- Receipt Header -->
            <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="brand-icon-box m-0">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">PinjamIn</h4>
                        <small class="text-secondary-custom">Bukti Serah Terima Pengembalian Barang Inventaris</small>
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-bold text-success font-monospace fs-5">#RET-{{ str_pad($returnRecord->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <small class="text-secondary-custom">{{ \Carbon\Carbon::parse($returnRecord->return_date)->translatedFormat('d F Y') }}</small>
                </div>
            </div>

            <!-- Borrower and Admin Information -->
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <span class="text-secondary-custom small text-uppercase fw-bold d-block">Identitas Peminjam:</span>
                    <h5 class="fw-bold text-dark mb-1">{{ $returnRecord->loan->user->name ?? 'Siswa' }}</h5>
                    <div class="small text-secondary-custom">NIS: {{ $returnRecord->loan->user->nis ?? '-' }}</div>
                    <div class="small text-secondary-custom">Email: {{ $returnRecord->loan->user->email ?? '-' }}</div>
                </div>
                <div class="col-6 text-end">
                    <span class="text-secondary-custom small text-uppercase fw-bold d-block">Petugas Penerima:</span>
                    <h5 class="fw-bold text-dark mb-1">{{ $returnRecord->receiver->name ?? 'Admin Sekolah' }}</h5>
                    <div class="small text-secondary-custom">Role: Administrator Sistem</div>
                    <div class="small text-secondary-custom">No. Pinjam Asli: #{{ str_pad($returnRecord->loan_id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>

            <!-- Item Table -->
            <div class="table-custom-container mb-4">
                <table class="table-custom border">
                    <thead>
                        <tr>
                            <th>Barang</th>
                            <th>Kode Inventaris</th>
                            <th>Kondisi Saat Kembali</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($returnRecord->loan->loanDetails as $detail)
                            <tr>
                                <td class="fw-bold text-dark">{{ $detail->item->item_name ?? 'Item' }}</td>
                                <td class="font-monospace text-secondary-custom">{{ $detail->item->item_code ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success">{{ $returnRecord->condition }}</span>
                                </td>
                                <td class="text-end fw-bold">{{ $detail->quantity }} unit</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Notes -->
            <div class="p-3 rounded-3 mb-4 bg-light border">
                <span class="small text-secondary-custom fw-bold text-uppercase d-block mb-1">Catatan Serah Terima:</span>
                <p class="small text-dark mb-0">
                    {{ $returnRecord->notes ?? 'Barang telah diperiksa fisik dan dinyatakan lengkap serta kembali dalam inventaris sekolah.' }}
                </p>
            </div>

            <!-- Footer Signatures -->
            <div class="row pt-4 mt-4 border-top text-center">
                <div class="col-6">
                    <small class="text-secondary-custom d-block mb-4">Siswa Pengembali,</small>
                    <div class="fw-bold text-dark">({{ $returnRecord->loan->user->name ?? 'Siswa' }})</div>
                    <small class="text-secondary-custom">NIS: {{ $returnRecord->loan->user->nis ?? '-' }}</small>
                </div>
                <div class="col-6">
                    <small class="text-secondary-custom d-block mb-4">Petugas Inventaris Penerima,</small>
                    <div class="fw-bold text-dark">({{ $returnRecord->receiver->name ?? 'Admin Sekolah' }})</div>
                    <small class="text-secondary-custom">NIP/Petugas Resmi</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
