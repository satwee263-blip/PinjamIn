<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') - PinjamIn</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- PinjamIn Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/pinjamin.css') }}">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #F0F8F5 0%, #E3F2EB 100%);
            padding: 40px 20px;
        }
        .auth-card-wrapper {
            max-width: 960px;
            width: 100%;
            background: #FFFFFF;
            border-radius: 24px;
            box-shadow: 0 16px 40px rgba(7, 59, 54, 0.08);
            border: 1px solid var(--border-color);
            overflow: hidden;
            display: flex;
        }
        .auth-banner-side {
            flex: 1;
            background: linear-gradient(145deg, #086052 0%, #159B68 100%);
            color: #FFFFFF;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .auth-form-side {
            flex: 1.1;
            padding: 48px 44px;
            background: #FFFFFF;
        }
        @media (max-width: 768px) {
            .auth-card-wrapper {
                flex-direction: column;
            }
            .auth-banner-side {
                display: none;
            }
            .auth-form-side {
                padding: 32px 24px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="auth-container">
        <div class="auth-card-wrapper">
            <!-- Left Info Banner -->
            <div class="auth-banner-side">
                <div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div style="width: 48px; height: 48px; border-radius: 12px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.6rem;">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <div>
                            <h2 class="h3 fw-bold text-white mb-0">PinjamIn</h2>
                            <p class="small text-white-50 mb-0">Sistem Peminjaman Sekolah</p>
                        </div>
                    </div>

                    <h3 class="fw-bold text-white mt-4" style="font-size: 1.65rem; line-height: 1.3;">
                        "Pinjam Mudah, Kelola Terarah."
                    </h3>
                    <p class="text-white-50 mt-3" style="font-size: 0.95rem; line-height: 1.6;">
                        Platform digital resmi sekolah untuk peminjaman peralatan laboratorium, multimedia, fasilitas kelas, dan sarana olahraga secara transparan dan akuntabel.
                    </p>
                </div>

                <div class="pt-4 border-top border-white-50 mt-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2 small text-white-50">
                            <i class="bi bi-shield-check text-white"></i> Terverifikasi Sistem
                        </div>
                        <div class="d-flex align-items-center gap-2 small text-white-50">
                            <i class="bi bi-lightning-charge text-white"></i> Proses Cepat
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Form Side -->
            <div class="auth-form-side">
                @include('layouts.alerts')
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
