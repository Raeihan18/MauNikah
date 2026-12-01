@extends('layouts.app')

@section('title', 'Katalog Tema Undangan Online — MauNikah')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h2 class="fw-bold font-serif mb-1">Pilihan Tema Undangan Digital</h2>
        <p class="text-muted mb-0">Pilih tema favorit Anda untuk undangan online pernikahan yang elegan dan siap dibagikan ke keluarga & sahabat.</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-4">
        @foreach($themes as $theme)
            <div class="col-lg-4 col-md-6">
                <div class="card card-custom h-100 overflow-hidden text-center">
                    <div class="p-5" style="background-color: {{ $theme->color_palette['bg'] ?? '#FAF6F0' }}; min-height: 220px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                        <i class="bi bi-heart-fill fs-1 mb-2" style="color: {{ $theme->color_palette['accent'] ?? '#C5A059' }}"></i>
                        <h4 class="fw-bold font-serif mb-1" style="color: {{ $theme->color_palette['primary'] ?? '#5C4033' }}">{{ $theme->name }}</h4>
                        <div class="d-flex gap-2 mt-2">
                            <span class="badge" style="background-color: {{ $theme->color_palette['primary'] ?? '#5C4033' }}; color: #fff;">Warna Utama</span>
                            <span class="badge" style="background-color: {{ $theme->color_palette['accent'] ?? '#C5A059' }}; color: #fff;">Aksen</span>
                        </div>
                    </div>
                    <div class="card-body p-4 d-flex flex-column">
                        <p class="text-muted small mb-4">Fitur lengkap: Hitung mundur, kisah cinta, waktu & tempat akad, integrasi Google Maps, pemutar musik, dan buku tamu RSVP.</p>
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ ($previewInv = \App\Models\WeddingInvitation::first()) ? route('invitation.show', $previewInv->slug) : '#' }}" target="_blank" class="btn btn-mn-outline w-50">
                                <i class="bi bi-eye me-1"></i> Preview
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-mn-primary w-50">
                                Gunakan Tema
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
