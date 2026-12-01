<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') — MauNikah</title>
    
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
            --mn-gold: #D6A441;
            --mn-gold-light: #F5E7C5;
            --mn-cream: #F7F8F5;
            --mn-cream-light: #FFFFFF;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--mn-cream);
            color: #172B2A;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            letter-spacing: -0.01em;
            -webkit-font-smoothing: antialiased;
            background-image: radial-gradient(circle at 10% 20%, rgba(214, 164, 65, 0.08) 0%, transparent 40%),
                              radial-gradient(circle at 90% 80%, rgba(6, 59, 50, 0.06) 0%, transparent 40%);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            letter-spacing: -0.025em;
        }

        .auth-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(92, 64, 51, 0.12);
            border: 1px solid rgba(197, 160, 89, 0.2);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
        }

        .auth-header {
            background-color: var(--mn-primary);
            color: #fff;
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            position: relative;
        }
        .auth-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--mn-gold), #F3E5AB, var(--mn-gold));
        }

        .auth-logo {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #fff;
            text-decoration: none;
        }
        .auth-logo span {
            color: var(--mn-gold);
        }

        .btn-mn-primary {
            background-color: var(--mn-primary);
            color: #fff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        .btn-mn-primary:hover {
            background-color: var(--mn-primary-dark);
            color: #fff;
            transform: translateY(-2px);
        }

        .form-control:focus {
            border-color: var(--mn-gold);
            box-shadow: 0 0 0 0.25rem rgba(197, 160, 89, 0.25);
        }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <a href="{{ route('home') }}" class="auth-logo d-inline-flex align-items-center mb-1">
                <i class="bi bi-heart-fill text-warning me-2"></i> Mau<span>Nikah</span>
            </a>
            <p class="small text-light-50 mb-0">Sistem Informasi Administrasi & Layanan Nikah</p>
        </div>
        <div class="p-4 p-md-5">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
