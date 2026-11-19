<header class="app-header">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-outline-custom d-lg-none p-2 py-1" id="sidebarToggle" aria-label="Toggle Sidebar">
            <i class="bi bi-list fs-5"></i>
        </button>
        <div>
            <h4 class="mb-0 fw-bold fs-5 text-dark">@yield('page_title', 'PinjamIn')</h4>
            <p class="mb-0 small text-secondary-custom">@yield('page_subtitle', 'Sistem Informasi Peminjaman Barang Sekolah')</p>
        </div>
    </div>

    <div class="header-user-badge">
        <div class="d-none d-md-flex align-items-center gap-2 px-3 py-1 bg-light rounded-pill border">
            <i class="bi bi-calendar3 text-success"></i>
            <span class="small fw-semibold text-secondary-custom">{{ now()->translatedFormat('l, d F Y') }}</span>
        </div>

        <div class="dropdown">
            <button class="btn d-flex align-items-center gap-2 p-1 px-2 border-0 bg-transparent dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <div class="user-avatar" style="width: 36px; height: 36px; font-size: 0.95rem;">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <div class="text-start d-none d-sm-block">
                    <div class="fw-bold small lh-1 text-dark">{{ Str::limit(Auth::user()->name, 18) }}</div>
                    <span class="badge {{ Auth::user()->role === 'admin' ? 'badge-role-admin' : 'badge-role-student' }} mt-1" style="font-size: 0.68rem; padding: 2px 8px;">
                        {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Siswa (' . (Auth::user()->nis ?? '-') . ')' }}
                    </span>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2" style="min-width: 200px;">
                <li class="px-3 py-2 border-bottom">
                    <p class="mb-0 small fw-bold text-dark">{{ Auth::user()->name }}</p>
                    <p class="mb-0 small text-muted">{{ Auth::user()->email }}</p>
                </li>
                <li>
                    <a class="dropdown-item py-2 small" href="{{ Auth::user()->role === 'admin' ? route('admin.profile.edit') : route('student.profile.edit') }}">
                        <i class="bi bi-person me-2 text-success"></i> Pengaturan Profil
                    </a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item py-2 small text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Keluar (Logout)
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
