@extends('layouts.app')

@section('title', 'Panduan & Persyaratan Pernikahan')

@section('content')
<div class="py-4 bg-white border-bottom">
    <div class="container">
        <h2 class="fw-bold font-serif mb-1">Panduan & Regulasi Pernikahan</h2>
        <p class="text-muted mb-0">Informasi resmi tahapan, persyaratan dokumen KUA, dan peraturan perundang-undangan.</p>
    </div>
</div>

<div class="container py-5">
    <!-- Filter & Search -->
    <div class="row mb-4 g-3 align-items-center">
        <div class="col-md-8">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('public.guides') }}" class="btn btn-sm {{ !request('category') ? 'btn-mn-primary' : 'btn-outline-secondary' }}">Semua Kategori</a>
                @foreach($categories as $cat)
                    <a href="{{ route('public.guides', ['category' => $cat]) }}" class="btn btn-sm {{ request('category') === $cat ? 'btn-mn-primary' : 'btn-outline-secondary' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="col-md-4">
            <form method="GET" action="{{ route('public.guides') }}">
                <div class="input-group">
                    <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari topik panduan..." value="{{ request('q') }}">
                    <button class="btn btn-mn-primary btn-sm" type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Articles Grid -->
    <div class="row g-4">
        @forelse($guides as $guide)
            <div class="col-md-4">
                <div class="card card-custom h-100 p-4 d-flex flex-column">
                    <div class="mb-3">
                        <span class="badge bg-light text-mn-primary border">{{ $guide->category }}</span>
                    </div>
                    <h5 class="fw-bold font-serif mb-2">
                        <a href="{{ route('public.guide_detail', $guide->slug) }}" class="text-decoration-none text-dark">
                            {{ $guide->title }}
                        </a>
                    </h5>
                    <p class="text-muted small mb-4">{{ Str::limit(strip_tags($guide->content), 120) }}</p>
                    <div class="mt-auto">
                        <a href="{{ route('public.guide_detail', $guide->slug) }}" class="text-mn-primary fw-bold text-decoration-none small">
                            Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-journal-x fs-1 text-muted"></i>
                <h5 class="mt-3 text-muted">Belum ada panduan pada kategori ini.</h5>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $guides->withQueryString()->links() }}
    </div>
</div>
@endsection
