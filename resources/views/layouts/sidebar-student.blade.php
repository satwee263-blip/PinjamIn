<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-brand">
        <div class="brand-mark"><i class="bi bi-box-seam"></i></div>
        <div>
            <div class="brand-title">PinjamIn</div>
            <p class="brand-tagline">Portal Peminjaman Siswa</p>
        </div>
    </div>

    <nav class="sidebar-menu" aria-label="Navigasi siswa">
        <div class="sidebar-heading">Menu Siswa</div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('student.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}" @if(request()->routeIs('student.dashboard')) aria-current="page" @endif><i class="bi bi-grid-1x2"></i><span>Dashboard</span></a></li>
            <li><a href="{{ route('student.items.index') }}" class="sidebar-nav-link {{ request()->routeIs('student.items.*') ? 'active' : '' }}" @if(request()->routeIs('student.items.*')) aria-current="page" @endif><i class="bi bi-collection"></i><span>Katalog Barang</span></a></li>
            <li><a href="{{ route('student.loans.create') }}" class="sidebar-nav-link {{ request()->routeIs('student.loans.create') ? 'active' : '' }}" @if(request()->routeIs('student.loans.create')) aria-current="page" @endif><i class="bi bi-plus-circle"></i><span>Ajukan Peminjaman</span></a></li>
            <li><a href="{{ route('student.loans.history') }}" class="sidebar-nav-link {{ request()->routeIs('student.loans.history') || request()->routeIs('student.loans.show') ? 'active' : '' }}" @if(request()->routeIs('student.loans.history') || request()->routeIs('student.loans.show')) aria-current="page" @endif><i class="bi bi-clock-history"></i><span>Riwayat Peminjaman</span></a></li>
        </ul>

        <div class="sidebar-heading">Akun</div>
        <ul class="sidebar-nav">
            <li><a href="{{ route('student.profile.edit') }}" class="sidebar-nav-link {{ request()->routeIs('student.profile.*') ? 'active' : '' }}" @if(request()->routeIs('student.profile.*')) aria-current="page" @endif><i class="bi bi-person-gear"></i><span>Pengaturan Profil</span></a></li>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <div class="user-block">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 1)) }}</div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="user-name text-truncate">{{ Auth::user()->name }}</div>
                <div class="user-meta text-truncate">NIS: {{ Auth::user()->nis ?? '-' }}</div>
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
