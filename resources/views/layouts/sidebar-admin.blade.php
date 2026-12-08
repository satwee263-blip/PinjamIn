<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="brand-mark"><i class="bi bi-shield-check"></i></div>
        <div>
            <div class="brand-title">PinjamIn</div>
            <p class="brand-tagline">Panel Administrator</p>
        </div>
    </div>

    <nav class="sidebar-menu" aria-label="Navigasi admin">
        <div class="sidebar-heading">Ringkasan</div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a></li>
        </ul>

        <div class="sidebar-heading">Data Master</div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('admin.items.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}" @if(request()->routeIs('admin.items.*')) aria-current="page" @endif><i class="bi bi-box-seam"></i><span>Data Barang</span></a></li>
            <li><a href="{{ route('admin.categories.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" @if(request()->routeIs('admin.categories.*')) aria-current="page" @endif><i class="bi bi-tags"></i><span>Kategori</span></a></li>
            <li><a href="{{ route('admin.users.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" @if(request()->routeIs('admin.users.*')) aria-current="page" @endif><i class="bi bi-people"></i><span>Pengguna</span></a></li>
        </ul>

        <div class="sidebar-heading">Transaksi</div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('admin.loans.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.loans.*') ? 'active' : '' }}" @if(request()->routeIs('admin.loans.*')) aria-current="page" @endif><i class="bi bi-clipboard-check"></i><span>Peminjaman</span></a></li>
            <li><a href="{{ route('admin.returns.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}" @if(request()->routeIs('admin.returns.*')) aria-current="page" @endif><i class="bi bi-arrow-return-left"></i><span>Pengembalian</span></a></li>
            <li><a href="{{ route('admin.reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" @if(request()->routeIs('admin.reports.*')) aria-current="page" @endif><i class="bi bi-file-earmark-bar-graph"></i><span>Laporan</span></a></li>
        </ul>

        <div class="sidebar-heading">Akun</div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('admin.profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" @if(request()->routeIs('admin.profile.*')) aria-current="page" @endif><i class="bi bi-person-gear"></i><span>Profil</span></a></li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-block">
            <div class="user-avatar admin"><i class="bi bi-person-fill"></i></div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="user-name text-truncate">{{ Auth::user()->name }}</div>
                <div class="user-meta text-truncate">Administrator</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-ghost-custom btn-icon" title="Keluar" aria-label="Keluar">
                    <i class="bi bi-box-arrow-right fs-5"></i>
                </button>
            </form>
        </div>
    </div>
</aside>
