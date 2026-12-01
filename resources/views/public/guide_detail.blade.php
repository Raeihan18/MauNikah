@extends('layouts.app')

@section('title', $guide->title . ' — Panduan MauNikah')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('public.guides') }}">Panduan</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $guide->title }}</li>
            </ol>
        </nav>
        <span class="badge bg-mn-gold text-white mb-2">{{ $guide->category }}</span>
        <h2 class="fw-bold font-serif mb-0">{{ $guide->title }}</h2>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-lg-8">
            <div class="card card-custom p-4 p-md-5">
                <div class="article-content leading-relaxed" style="font-size: 1.05rem; line-height: 1.8;">
                    {!! nl2br(e($guide->content)) !!}
                </div>
                
                <hr class="my-5">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('public.guides') }}" class="btn btn-mn-outline btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Panduan
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-mn-primary btn-sm">
                        Mulai Urus Berkas Nikah <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-custom p-4 mb-4">
                <h6 class="fw-bold font-serif mb-3 border-bottom pb-2">Panduan Terkait Lainnya</h6>
                <div class="d-flex flex-column gap-3">
                    @foreach($recentGuides as $item)
                        <div>
                            <span class="badge bg-light text-muted border small">{{ $item->category }}</span>
                            <h6 class="mb-1 mt-1 font-serif">
                                <a href="{{ route('public.guide_detail', $item->slug) }}" class="text-decoration-none text-dark small fw-semibold">
                                    {{ $item->title }}
                                </a>
                            </h6>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card bg-mn-primary text-white p-4 text-center rounded-3">
                <i class="bi bi-telephone-inbound fs-2 text-warning mb-2"></i>
                <h6 class="fw-bold text-white mb-2">Punya Pertanyaan Khusus?</h6>
                <p class="small text-light-50 mb-3">Konsultasikan kebutuhan administrasi pernikahan Anda langsung dengan petugas KUA terpadu.</p>
                <a href="{{ route('login') }}" class="btn btn-mn-gold btn-sm">Hubungi via Portal</a>
            </div>
        </div>
    </div>
</div>
@endsection
