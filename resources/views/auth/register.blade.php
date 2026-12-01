@extends('layouts.auth')

@section('title', 'Daftar Calon Pengantin')

@section('content')
<h4 class="fw-bold mb-1 text-center font-serif">Pendaftaran Akun</h4>
<p class="text-muted small text-center mb-4">Buat akun untuk memulai persiapan administrasi nikah</p>

<form method="POST" action="{{ route('register') }}">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label small fw-semibold">Nama Lengkap Pemohon</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Muhammad Ilham" required autofocus>
        </div>
        @error('name')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label small fw-semibold">Alamat Email Aktif</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required>
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="phone_number" class="form-label small fw-semibold">Nomor WhatsApp / Telepon</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-whatsapp"></i></span>
            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="081234567890" required>
        </div>
        @error('phone_number')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label small fw-semibold">Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Minimal 8 karakter" required>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label small fw-semibold">Ulangi Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-shield-check"></i></span>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password di atas" required>
        </div>
    </div>

    <button type="submit" class="btn btn-mn-primary mb-3">
        <i class="bi bi-check-circle me-1"></i> Daftarkan Akun Saya
    </button>
</form>

<div class="text-center mt-3">
    <p class="small text-muted mb-0">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-mn-primary fw-bold text-decoration-none">Masuk di Sini</a></p>
    <a href="{{ route('home') }}" class="small text-muted text-decoration-none mt-2 d-inline-block"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
</div>
@endsection
