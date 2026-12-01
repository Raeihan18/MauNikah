@extends('layouts.dashboard')

@section('title', 'Notifikasi Saya')
@section('page_title', 'Notifikasi & Pemberitahuan')
@section('page_subtitle', 'Pusat pemberitahuan resmi dan riwayat status dokumen pernikahan Anda.')

@section('content')
<div class="card card-custom p-4 p-md-5">
    <h4 class="fw-bold font-serif mb-3">Pusat Pemberitahuan Sistem</h4>
    
    <div class="d-flex flex-column gap-3">
        @forelse($notifications as $notif)
            <div class="p-3 bg-light rounded-3 border d-flex justify-content-between align-items-center">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-{{ $notif->type === 'success' ? 'success' : ($notif->type === 'danger' ? 'danger' : ($notif->type === 'warning' ? 'warning text-dark' : 'info text-dark')) }} small">
                            {{ $notif->title }}
                        </span>
                        <small class="text-muted" style="font-size: 0.72rem;">{{ $notif->created_at->format('d M Y, H:i') }} ({{ $notif->created_at->diffForHumans() }})</small>
                    </div>
                    <p class="mb-0 text-dark small">{{ $notif->message }}</p>
                </div>
                @if($notif->action_url)
                    <a href="{{ $notif->action_url }}" class="btn btn-sm btn-mn-outline ms-3">Lihat</a>
                @endif
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-bell-slash fs-1 text-muted"></i>
                <h6 class="mt-3 text-muted">Belum ada riwayat notifikasi.</h6>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
