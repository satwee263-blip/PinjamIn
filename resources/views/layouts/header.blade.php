<header class="app-header">
    <div class="d-flex align-items-center gap-3">
        <button class="btn-outline-custom btn-sm-custom btn-icon d-lg-none" id="sidebarToggle" type="button" aria-label="Buka navigasi" aria-controls="appSidebar" aria-expanded="false">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h1 class="page-title">@yield('page_title', 'PinjamIn')</h1>
            <p class="page-subtitle">@yield('page_subtitle', 'Sistem Informasi Peminjaman Barang Sekolah')</p>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <div class="header-date d-none d-md-inline-flex">
            <i class="bi bi-calendar3"></i>
            <span>{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <div class="dropdown">
            <button class="btn btn-outline-custom btn-sm-custom dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="user-avatar" style="width:30px;height:30px;border-radius:8px;font-size:.78rem;">{{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}</span>
                <span class="d-none d-sm-inline">{{ Str::limit(Auth::user()->name, 16) }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius:12px; min-width:220px;">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                    <div class="text-secondary-custom small">{{ Auth::user()->email }}</div>
                </li>
                <li>
                    <a class="dropdown-item py-2 small" href="{{ Auth::user()->role === 'admin' ? route('admin.profile.edit') : route('student.profile.edit') }}">
                        <i class="bi bi-person-gear me-2"></i>Pengaturan Profil
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 small text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
