@extends('layouts.app')

@section('title', $event->title . ' — Detail Nikah Massal')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.mass_weddings') }}">Nikah Massal</a></li>
                <li class="breadcrumb-item active">{{ $event->title }}</li>
            </ol>
        </nav>
        <span class="badge bg-warning text-dark mb-2">Program Nikah Massal Gratis</span>
        <h2 class="fw-bold font-serif mb-0">{{ $event->title }}</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card card-custom p-4 p-md-5 mb-4">
                <h4 class="fw-bold font-serif mb-3">Deskripsi & Fasilitas Program</h4>
                <div class="article-content leading-relaxed text-muted mb-4" style="line-height: 1.8;">
                    {!! nl2br(e($event->description)) !!}
                </div>

                <h4 class="fw-bold font-serif mb-3">Persyaratan Khusus Peserta</h4>
                <div class="bg-light p-4 rounded-3 border mb-4">
                    <p class="mb-0 text-dark">{!! nl2br(e($event->special_conditions ?: '1. Memiliki KTP setempat\n2. Melengkapi berkas N1-N4 dari kelurahan\n3. Surat Keterangan Tidak Mampu (SKTM) bagi warga pra-sejahtera.')) !!}</p>
                </div>

                <div class="alert alert-info border-0">
                    <i class="bi bi-info-circle-fill me-2"></i> Pendaftaran diproses secara bertahap. Pastikan data calon pengantin pria dan wanita pada akun Anda telah diisi lengkap sebelum mendaftar.
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-custom p-4 mb-4">
                <h5 class="fw-bold font-serif mb-3 border-bottom pb-2">Informasi Pelaksanaan</h5>
                <ul class="list-unstyled d-flex flex-column gap-3 small text-muted mb-4">
                    <li>
                        <strong class="d-block text-dark"><i class="bi bi-calendar-event text-mn-gold me-2"></i> Tanggal Akad Massal:</strong>
                        {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }} (Pukul {{ $event->event_time }})
                    </li>
                    <li>
                        <strong class="d-block text-dark"><i class="bi bi-geo-alt text-mn-gold me-2"></i> Lokasi Acara:</strong>
                        {{ $event->location_name }}<br>
                        <span class="text-muted">{{ $event->location_address }}</span>
                    </li>
                    <li>
                        <strong class="d-block text-dark"><i class="bi bi-people text-mn-gold me-2"></i> Kuota Tersedia:</strong>
                        {{ $event->quota }} Pasangan
                    </li>
                    <li>
                        <strong class="d-block text-dark"><i class="bi bi-hourglass-split text-mn-gold me-2"></i> Periode Pendaftaran:</strong>
                        {{ \Carbon\Carbon::parse($event->registration_start)->format('d M') }} s.d {{ \Carbon\Carbon::parse($event->registration_end)->format('d M Y') }}
                    </li>
                </ul>

                @auth
                    @if(Auth::user()->hasRole('calon_pengantin'))
                        <form method="POST" action="{{ route('pengantin.mass_wedding.register') }}">
                            @csrf
                            <input type="hidden" name="mass_wedding_event_id" value="{{ $event->id }}">
                            <button type="submit" class="btn btn-mn-primary w-100 py-2">
                                <i class="bi bi-send-check me-1"></i> Daftar Nikah Massal Ini
                            </button>
                        </form>
                    @else
                        <div class="alert alert-warning small mb-0">
                            Anda masuk sebagai <strong>{{ Auth::user()->role_display_name }}</strong>. Pendaftaran hanya dapat dilakukan melalui akun Calon Pengantin.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-mn-primary w-100 py-2">
                        Masuk untuk Mendaftar
                    </a>
                    <small class="text-muted text-center d-block mt-2">Belum punya akun? <a href="{{ route('register') }}" class="text-mn-primary fw-bold">Daftar di sini</a></small>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
