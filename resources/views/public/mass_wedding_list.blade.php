@extends('layouts.app')

@section('title', 'Kegiatan Nikah Massal — MauNikah')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h2 class="fw-bold font-serif mb-1">Kegiatan Nikah Massal Gratis</h2>
        <p class="text-muted mb-0">Informasi program nikah massal resmi KUA dan Pemerintah Daerah.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @forelse($events as $event)
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom h-100 overflow-hidden d-flex flex-column">
                    <div class="bg-mn-primary p-4 text-white text-center">
                        <span class="badge bg-warning text-dark mb-2">Pendaftaran Terbuka</span>
                        <h5 class="fw-bold font-serif text-white mb-1">{{ $event->title }}</h5>
                        <p class="small text-light-50 mb-0"><i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}</p>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <p class="text-muted small mb-3">{{ Str::limit($event->description, 140) }}</p>
                        
                        <div class="bg-light p-3 rounded-3 mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted"><i class="bi bi-geo-alt text-mn-gold me-1"></i> Lokasi:</span>
                                <span class="fw-semibold">{{ $event->location_name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted"><i class="bi bi-people text-mn-gold me-1"></i> Kuota:</span>
                                <span class="fw-semibold">{{ $event->quota }} Pasangan</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted"><i class="bi bi-clock text-mn-gold me-1"></i> Batas:</span>
                                <span class="fw-semibold text-danger">{{ \Carbon\Carbon::parse($event->registration_end)->format('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('public.mass_wedding_detail', $event->slug) }}" class="btn btn-mn-primary w-100">
                                Detail Syarat & Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-calendar-x fs-1 text-muted"></i>
                <h5 class="mt-3 text-muted">Belum ada kegiatan nikah massal yang dibuka saat ini.</h5>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $events->links() }}
    </div>
</div>
@endsection
