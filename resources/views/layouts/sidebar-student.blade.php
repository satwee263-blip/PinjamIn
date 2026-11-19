<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="brand-icon-box">
            <i class="bi bi-box-seam"></i>
        </div>
        <div>
            <h1 class="brand-title">PinjamIn</h1>
            <p class="brand-tagline">Pinjam Mudah, Kelola Terarah</p>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-heading">Menu Siswa</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('student.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('student.items.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.items.*') ? 'active' : '' }}">
                    <i class="bi bi-collection-fill"></i>
                    <span>Katalog Barang</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('student.loans.create') }}" class="sidebar-nav-link {{ request()->routeIs('student.loans.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Ajukan Pinjaman</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('student.loans.history') }}" class="sidebar-nav-link {{ request()->routeIs('student.loans.history') || request()->routeIs('student.loans.show') ? 'active' : '' }}">
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Peminjaman</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading mt-3">Akun</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('student.profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('student.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Pengaturan Profil</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-user-card">
        <div class="user-avatar">
            {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}
        </div>
        <div class="overflow-hidden flex-grow-1">
            <div class="fw-bold small text-truncate text-dark">{{ Auth::user()->name }}</div>
            <div class="small text-secondary-custom text-truncate">NIS: {{ Auth::user()->nis ?? '-' }}</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-custom p-1 px-2 border-0 text-danger" title="Keluar">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </button>
        </form>
    </div>
</aside>
