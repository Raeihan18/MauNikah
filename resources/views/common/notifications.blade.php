@extends('layouts.dashboard')

@section('title', 'Pusat Notifikasi')
@section('page_title', 'Pusat Notifikasi & Pemberitahuan')
@section('page_subtitle', 'Riwayat pemberitahuan sistem terkait pengajuan, verifikasi dokumen, jadwal akad, dan penugasan.')

@section('content')
<div class="card card-custom p-3 p-md-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #064E3B;">
                <i data-lucide="bell" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Daftar Notifikasi Anda</h5>
                <small class="text-muted">
                    {{ $unreadCount > 0 ? $unreadCount . ' pemberitahuan belum dibaca' : 'Seluruh notifikasi telah dibaca' }}
                </small>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('notifications.index') }}" class="btn btn-sm {{ !request('filter') ? 'btn-mn-primary' : 'btn-outline-secondary' }}">Semua</a>
            <a href="{{ route('notifications.index', ['filter' => 'unread']) }}" class="btn btn-sm {{ request('filter') === 'unread' ? 'btn-mn-primary' : 'btn-outline-secondary' }}">
                Belum Dibaca ({{ $unreadCount }})
            </a>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark_read') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-success">
                        <i data-lucide="check-check" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        Tandai Semua Dibaca
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="d-flex flex-column gap-2">
        @forelse($notifications as $notif)
            @php
                $bgBorder = match($notif->type) {
                    'success' => 'border-left: 4px solid #16A34A; background: #F0FDF4;',
                    'warning' => 'border-left: 4px solid #D97706; background: #FFFBEB;',
                    'danger' => 'border-left: 4px solid #DC2626; background: #FEF2F2;',
                    default => 'border-left: 4px solid #064E3B; background: #F8FAF9;',
                };
            @endphp
            <div class="p-3 rounded-3 border {{ !$notif->is_read ? 'shadow-sm' : 'opacity-75 bg-white' }}" style="{{ !$notif->is_read ? $bgBorder : '' }}">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            @if(!$notif->is_read)
                                <span class="badge bg-success" style="font-size: 0.65rem;">Baru</span>
                            @endif
                            <h6 class="fw-bold mb-0 text-dark">{{ $notif->title }}</h6>
                        </div>
                        <p class="text-secondary small mb-1">{{ $notif->message }}</p>
                        <small class="text-muted" style="font-size: 0.72rem;">
                            <i data-lucide="clock" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                            {{ $notif->created_at->translatedFormat('d F Y, H:i') }} ({{ $notif->created_at->diffForHumans() }})
                        </small>
                    </div>
                    @if($notif->action_url)
                        <a href="{{ $notif->action_url }}" class="btn btn-sm btn-mn-primary text-nowrap align-self-start">
                            <span>Buka Tautan</span>
                            <i data-lucide="arrow-right" style="width: 13px; height: 13px; display: inline-block; vertical-align: -1px;" class="ms-1"></i>
                        </a>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-5 text-muted">
                <i data-lucide="bell-off" style="width: 40px; height: 40px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                <p class="mb-0">Belum ada notifikasi pemberitahuan untuk akun Anda.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush
