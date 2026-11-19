<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="brand-icon-box">
            <i class="bi bi-shield-check"></i>
        </div>
        <div>
            <h1 class="brand-title">PinjamIn</h1>
            <p class="brand-tagline">Panel Administrator</p>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-heading">Ringkasan</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard Admin</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading mt-3">Data Master</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.items.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i>
                    <span>Data Barang</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    <span>Kategori Barang</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.users.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>Manajemen Pengguna</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading mt-3">Transaksi</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.loans.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}">
                    <i class="bi bi-clipboard2-check"></i>
                    <span>Persetujuan Pinjaman</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.returns.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-return-left"></i>
                    <span>Pengembalian Barang</span>
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Laporan Peminjaman</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-heading mt-3">Akun</div>
        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('admin.profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i>
                    <span>Profil Admin</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-user-card">
        <div class="user-avatar" style="background-color: #EDE9FE; color: #6D28D9;">
            <i class="bi bi-shield-lock-fill"></i>
        </div>
        <div class="overflow-hidden flex-grow-1">
            <div class="fw-bold small text-truncate text-dark">{{ Auth::user()->name }}</div>
            <div class="small text-secondary-custom text-truncate">Administrator</div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-custom p-1 px-2 border-0 text-danger" title="Keluar">
                <i class="bi bi-box-arrow-right fs-5"></i>
            </button>
        </form>
    </div>
</aside>
