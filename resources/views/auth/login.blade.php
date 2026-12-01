@extends('layouts.auth')

@section('title', 'Masuk ke Akun')

@section('content')
<h4 class="fw-bold mb-1 text-center font-serif">Selamat Datang</h4>
<p class="text-muted small text-center mb-4">Silakan masuk menggunakan kredensial akun Anda</p>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Alamat Email</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', 'pengantin@maunikah.test') }}" required autofocus>
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <div class="d-flex justify-content-between">
            <label for="password" class="form-label small fw-semibold">Password</label>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" value="password123" required>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3 form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label small text-muted" for="remember">Ingat Sesi Masuk Saya</label>
    </div>

    <button type="submit" class="btn btn-mn-primary mb-3">
        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
    </button>
</form>

<!-- Demo Login Quick Switcher -->
<div class="card bg-light border-0 p-3 mt-4">
    <div class="small fw-bold text-muted mb-2"><i class="bi bi-shield-lock me-1"></i> Quick Demo Akun (Password: <code>password123</code>):</div>
    <div class="d-flex flex-wrap gap-1">
        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="fillLogin('pengantin@maunikah.test')">Calon Pengantin</button>
        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="fillLogin('verifikator@maunikah.test')">Verifikator</button>
        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="fillLogin('penghulu@maunikah.test')">Penghulu</button>
        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="fillLogin('admin@maunikah.test')">Admin KUA</button>
        <button type="button" class="btn btn-xs btn-outline-secondary py-1 px-2 small" onclick="fillLogin('superadmin@maunikah.test')">Super Admin</button>
    </div>
</div>

<div class="text-center mt-4 pt-2">
    <p class="small text-muted mb-0">Belum punya akun Calon Pengantin? <a href="{{ route('register') }}" class="text-mn-primary fw-bold text-decoration-none">Daftar Akun Baru</a></p>
    <a href="{{ route('home') }}" class="small text-muted text-decoration-none mt-2 d-inline-block"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
</div>

<script>
    function fillLogin(email) {
        document.getElementById('email').value = email;
        document.getElementById('password').value = 'password123';
    }
</script>
@endsection
