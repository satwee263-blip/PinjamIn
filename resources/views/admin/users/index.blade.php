@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun siswa dan administrator sistem PinjamIn')

@section('content')
<!-- Header Stats & Action -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Siswa Terdaftar</div>
                <div class="stat-value">{{ $studentCount }}</div>
                <div class="small text-secondary-custom mt-1">Akun siswa peminjam</div>
            </div>
            <div class="stat-icon stat-icon-green">
                <i class="bi bi-mortarboard"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Administrator</div>
                <div class="stat-value">{{ $adminCount }}</div>
                <div class="small text-secondary-custom mt-1">Pengelola sistem</div>
            </div>
            <div class="stat-icon stat-icon-dark">
                <i class="bi bi-shield-lock"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <div>
                <div class="stat-label">Total Pengguna</div>
                <div class="stat-value">{{ $users->total() }}</div>
                <div class="small text-secondary-custom mt-1">Akun aktif terdata</div>
            </div>
            <div class="stat-icon stat-icon-info">
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
</div>

<!-- Toolbar Filter & Tambah Pengguna -->
<div class="card-custom p-3 p-md-4 mb-4">
    <div class="row g-3 align-items-center justify-content-between">
        <div class="col-lg-8">
            <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0" style="border-color: var(--border-color); color: var(--secondary-text);">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="search" value="{{ $search }}"
                               class="form-control form-control-custom border-start-0 ps-0"
                               placeholder="Cari nama, email, atau NIS...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="role" class="form-select form-select-custom" onchange="this.form.submit()">
                        <option value="">-- Semua Peran (Role) --</option>
                        <option value="siswa" {{ $role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary-custom flex-grow-1"><i class="bi bi-funnel"></i></button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-custom" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                </div>
            </form>
        </div>

        <div class="col-lg-4 text-lg-end">
            <button type="button" class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Pengguna Baru
            </button>
        </div>
    </div>
</div>

<!-- Modal Tambah Pengguna -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Pengguna Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-custom">Peran Akun (Role) <span class="text-danger">*</span></label>
                        <select name="role" id="newRole" class="form-select form-select-custom" required onchange="toggleNisField(this, 'newNisGroup')">
                            <option value="siswa">Siswa</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-custom" required placeholder="Nama lengkap">
                    </div>

                    <div class="mb-3" id="newNisGroup">
                        <label class="form-label-custom">Nomor Induk Siswa (NIS) <span class="text-danger">*</span></label>
                        <input type="text" name="nis" id="newNisInput" class="form-control form-control-custom" placeholder="Contoh: 20241020">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-custom" required placeholder="user@pinjamin.sch.id">
                    </div>

                    <div class="mb-3">
                        <label class="form-label-custom">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control form-control-custom" required placeholder="Minimal 6 karakter">
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Pengguna</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="card-custom">
    <div class="card-header-custom">
        <div>
            <h5 class="mb-0 fw-bold">Daftar Seluruh Pengguna</h5>
            <p class="mb-0 small text-secondary-custom">Total ditampilkan: {{ $users->total() }} akun</p>
        </div>
    </div>

    <div class="card-body-custom p-0">
        <div class="table-custom-container">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Peran (Role)</th>
                        <th>NIS</th>
                        <th>Email</th>
                        <th>Riwayat Transaksi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="user-avatar" style="{{ $u->role === 'admin' ? 'background-color: #EDE9FE; color: #6D28D9;' : '' }}">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $u->name }}</div>
                                        @if ($u->id === Auth::id())
                                            <span class="badge bg-secondary-subtle text-secondary small">(Akun Anda)</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($u->role === 'admin')
                                    <span class="badge-custom badge-role-admin">
                                        <i class="bi bi-shield-fill"></i> Admin
                                    </span>
                                @else
                                    <span class="badge-custom badge-role-student">
                                        <i class="bi bi-mortarboard-fill"></i> Siswa
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="font-monospace text-secondary-custom">{{ $u->nis ?? '-' }}</span>
                            </td>
                            <td>
                                <small class="text-dark">{{ $u->email }}</small>
                            </td>
                            <td>
                                @if ($u->role === 'siswa')
                                    <span class="badge bg-light text-secondary border">
                                        {{ $u->loans_count }} Peminjaman
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border">
                                        {{ $u->approved_loans_count }} Approval / {{ $u->received_returns_count }} Return
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <!-- Edit Button (Modal) -->
                                    <button type="button" class="btn btn-outline-custom" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $u->id }}" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <!-- Delete Button Form -->
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna {{ $u->name }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger ms-1" style="border-radius: 8px;" title="Hapus"
                                                {{ ($u->id === Auth::id() || $u->loans_count > 0 || $u->approved_loans_count > 0 || $u->received_returns_count > 0) ? 'disabled' : '' }}>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Modal Edit User -->
                                <div class="modal fade" id="editUserModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered text-start">
                                        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                                            <form action="{{ route('admin.users.update', $u->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Pengguna</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4">
                                                    <div class="mb-3">
                                                        <label class="form-label-custom">Peran Akun (Role)</label>
                                                        <select name="role" class="form-select form-select-custom" required onchange="toggleNisField(this, 'editNisGroup{{ $u->id }}')">
                                                            <option value="siswa" {{ $u->role === 'siswa' ? 'selected' : '' }}>Siswa</option>
                                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Administrator</option>
                                                        </select>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label-custom">Nama Lengkap</label>
                                                        <input type="text" name="name" class="form-control form-control-custom" value="{{ $u->name }}" required>
                                                    </div>

                                                    <div class="mb-3" id="editNisGroup{{ $u->id }}" style="{{ $u->role === 'admin' ? 'display: none;' : '' }}">
                                                        <label class="form-label-custom">Nomor Induk Siswa (NIS)</label>
                                                        <input type="text" name="nis" class="form-control form-control-custom" value="{{ $u->nis }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label-custom">Alamat Email</label>
                                                        <input type="email" name="email" class="form-control form-control-custom" value="{{ $u->email }}" required>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label-custom">Password Baru (Opsional)</label>
                                                        <input type="password" name="password" class="form-control form-control-custom" placeholder="Kosongkan jika tidak ingin mengganti password">
                                                    </div>
                                                </div>
                                                <div class="modal-footer bg-light" style="border-bottom-left-radius: 16px; border-bottom-right-radius: 16px;">
                                                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary-custom">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada pengguna yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="p-3 d-flex justify-content-center">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function toggleNisField(selectElem, targetGroupId) {
        const group = document.getElementById(targetGroupId);
        if (group) {
            group.style.display = (selectElem.value === 'admin') ? 'none' : 'block';
        }
    }
</script>
@endpush
@endsection
