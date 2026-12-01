<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MauNikah') — Persiapan Administrasi & Layanan Digital Pernikahan</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Inter (Modern Official Standard) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --mn-primary: #063B32;
            --mn-primary-dark: #03251F;
            --mn-primary-light: #0B5D46;
            --mn-gold: #D6A441;
            --mn-gold-light: #F5E7C5;
            --mn-cream: #F7F8F5;
            --mn-cream-light: #FFFFFF;
            --mn-text-dark: #172B2A;
            --mn-text-muted: #718096;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--mn-cream);
            color: var(--mn-text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6, .font-serif {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .bg-mn-primary { background-color: var(--mn-primary) !important; color: #fff; }
        .bg-mn-cream { background-color: var(--mn-cream) !important; }
        .bg-mn-gold { background-color: var(--mn-gold) !important; color: #fff; }
        .text-mn-primary { color: var(--mn-primary) !important; }
        .text-mn-gold { color: var(--mn-gold) !important; }

        .btn-mn-primary {
            background-color: var(--mn-primary);
            color: #fff;
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-mn-primary:hover {
            background-color: var(--mn-primary-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(92, 64, 51, 0.25);
        }

        .btn-mn-gold {
            background-color: var(--mn-gold);
            color: #fff;
            border: none;
            padding: 0.6rem 1.4rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-mn-gold:hover {
            background-color: #B38E46;
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-mn-outline {
            border: 2px solid var(--mn-primary);
            color: var(--mn-primary);
            background: transparent;
            padding: 0.55rem 1.3rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-mn-outline:hover {
            background-color: var(--mn-primary);
            color: #fff;
        }

        .navbar-mn {
            background-color: rgba(253, 251, 247, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.2);
        }

        .navbar-brand-mn {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 1.55rem;
            font-weight: 800;
            color: var(--mn-primary) !important;
            letter-spacing: -0.03em;
        }
        .navbar-brand-mn span {
            color: var(--mn-gold);
        }

        .card-custom {
            background-color: #fff;
            border: 1px solid rgba(197, 160, 89, 0.15);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-custom:hover {
            box-shadow: 0 8px 25px rgba(92, 64, 51, 0.08);
        }

        .footer-mn {
            background-color: var(--mn-primary-dark);
            color: #E6D5B8;
            margin-top: auto;
            border-top: 3px solid var(--mn-gold);
        }
        .footer-mn a {
            color: #E6D5B8;
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .footer-mn a:hover {
            color: #fff;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-mn sticky-top py-3">
        <div class="container">
            <a class="navbar-brand navbar-brand-mn d-flex align-items-center" href="{{ route('home') }}">
                <i class="bi bi-heart-fill text-mn-gold me-2"></i> Mau<span>Nikah</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <i class="bi bi-list fs-2 text-mn-primary"></i>
            </button>
            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-medium {{ request()->routeIs('home') ? 'active text-mn-primary fw-bold' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-medium {{ request()->routeIs('public.guides*') ? 'active text-mn-primary fw-bold' : '' }}" href="{{ route('public.guides') }}">Panduan & Syarat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-medium {{ request()->routeIs('public.mass_weddings*') ? 'active text-mn-primary fw-bold' : '' }}" href="{{ route('public.mass_weddings') }}">
                            <span class="badge bg-warning text-dark me-1">Gratis</span> Nikah Massal
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3 fw-medium {{ request()->routeIs('public.themes') ? 'active text-mn-primary fw-bold' : '' }}" href="{{ route('public.themes') }}">Tema Undangan</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        @auth
                            <div class="dropdown">
                                <button class="btn btn-mn-primary dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle me-2"></i> {{ Str::limit(Auth::user()->name, 16) }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                    <li><h6 class="dropdown-header text-muted">Masuk sebagai: <strong>{{ Auth::user()->role_display_name }}</strong></h6></li>
                                    <li><a class="dropdown-item" href="{{ Auth::user()->hasRole('super_admin') ? route('superadmin.dashboard') : (Auth::user()->hasRole('admin') ? route('admin.dashboard') : (Auth::user()->hasRole('verifikator') ? route('verifikator.dashboard') : (Auth::user()->hasRole('penghulu') ? route('penghulu.dashboard') : route('pengantin.dashboard')))) }}"><i class="bi bi-speedometer2 me-2"></i> Buka Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <div class="d-flex gap-2">
                                <a href="{{ route('login') }}" class="btn btn-mn-outline">Masuk</a>
                                <a href="{{ route('register') }}" class="btn btn-mn-primary">Daftar Sekarang</a>
                            </div>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Alerts -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-mn pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="text-white mb-3"><i class="bi bi-heart-fill text-mn-gold me-2"></i> MauNikah</h4>
                    <p class="small text-light-50">Sistem Informasi Persiapan Administrasi dan Layanan Digital Pernikahan terpadu. Membantu calon pengantin mempersiapkan berkas, verifikasi dokumen KUA, jadwal akad, hingga pembuatan undangan online yang elegan.</p>
                    <div class="d-flex gap-3 fs-5 mt-3">
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-whatsapp"></i></a>
                        <a href="#"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6 class="text-white fw-bold mb-3">Layanan Kami</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('public.guides') }}">Checklist Administrasi</a></li>
                        <li><a href="{{ route('public.guides') }}">Panduan Alur KUA</a></li>
                        <li><a href="{{ route('public.mass_weddings') }}">Pendaftaran Nikah Massal</a></li>
                        <li><a href="{{ route('public.themes') }}">Undangan Online Digital</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="text-white fw-bold mb-3">Akses Portal</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('login') }}">Portal Calon Pengantin</a></li>
                        <li><a href="{{ route('login') }}">Portal Verifikator Berkas</a></li>
                        <li><a href="{{ route('login') }}">Portal Penghulu</a></li>
                        <li><a href="{{ route('login') }}">Portal Administrator KUA</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="text-white fw-bold mb-3">Kontak & Bantuan</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><i class="bi bi-geo-alt me-2 text-mn-gold"></i> Kantor Urusan Agama (KUA) Terpadu</li>
                        <li><i class="bi bi-telephone me-2 text-mn-gold"></i> (021) 555-NIKAH</li>
                        <li><i class="bi bi-envelope me-2 text-mn-gold"></i> layanan@maunikah.test</li>
                        <li><i class="bi bi-clock me-2 text-mn-gold"></i> Senin - Jumat: 08:00 - 16:00 WIB</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="text-center small text-light-50">
                &copy; {{ date('Y') }} <strong>MauNikah</strong> — Hak Cipta Dilindungi. Dikembangkan dengan Laravel 13, Bootstrap 5 & Laragon.
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
