<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - PinjamIn</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/pinjamin.css') }}">
    @stack('styles')
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-panel-brand" aria-label="Informasi PinjamIn">
            <div>
                <div class="d-flex align-items-center gap-3 mb-5">
                    <div class="auth-brand-mark"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="auth-brand-name">PinjamIn</div>
                        <div class="auth-brand-sub">Sistem Peminjaman Barang Sekolah</div>
                    </div>
                </div>

                <p class="auth-kicker">Inventaris Sekolah</p>
                <h2 class="auth-headline">Peminjaman barang yang tertib, tercatat, dan mudah dipantau.</h2>
                <p class="auth-lead">PinjamIn membantu siswa mengajukan peminjaman dan membantu administrator mengelola persetujuan, pengembalian, serta laporan inventaris dalam satu sistem.</p>

                <ul class="auth-aside-list">
                    <li><i class="bi bi-check2-circle"></i><span>Pengajuan peminjaman tercatat dengan status yang jelas.</span></li>
                    <li><i class="bi bi-check2-circle"></i><span>Persetujuan dan pengembalian diproses oleh administrator.</span></li>
                    <li><i class="bi bi-check2-circle"></i><span>Riwayat transaksi dapat ditinjau kapan saja.</span></li>
                </ul>

                <div class="auth-brand-stats">
                    <div class="auth-brand-stat">
                        <div class="k">Terstruktur</div>
                        <div class="l">Alur pengajuan</div>
                    </div>
                    <div class="auth-brand-stat">
                        <div class="k">Transparan</div>
                        <div class="l">Status real-time</div>
                    </div>
                    <div class="auth-brand-stat">
                        <div class="k">Terpantau</div>
                        <div class="l">Riwayat lengkap</div>
                    </div>
                </div>
            </div>
            <div class="auth-brand-footer">
                &copy; {{ date('Y') }} PinjamIn. Sistem Informasi Peminjaman Barang Sekolah.
            </div>
        </aside>

        <main class="auth-panel-form">
            <div class="auth-form-wrap">
                <div class="auth-form-card">
                    <div class="auth-mobile-brand">
                        <div class="auth-brand-mark" style="width:38px;height:38px;font-size:1.1rem;"><i class="bi bi-box-seam"></i></div>
                        <div>
                            <div class="auth-brand-name" style="font-size:1.1rem;">PinjamIn</div>
                            <div class="auth-brand-sub">Sistem Peminjaman Barang Sekolah</div>
                        </div>
                    </div>
                    @include('layouts.alerts')
                    @yield('content')
                </div>
                <p class="auth-legal">&copy; {{ date('Y') }} PinjamIn &middot; Sistem Informasi Peminjaman Barang Sekolah</p>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
