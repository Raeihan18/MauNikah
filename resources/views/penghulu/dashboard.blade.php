@extends('layouts.dashboard')

@section('title', 'Dashboard Penghulu')
@section('page_title', 'Dashboard Tugas Penghulu')
@section('page_subtitle', 'Pantau jadwal penugasan akad nikah, konfirmasi kehadiran, dan pembaruan status pelaksanaan.')

@push('styles')
<style>
    .role-welcome-banner {
        background: linear-gradient(135deg, #063B32 0%, #0B5D46 100%);
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        color: #FFFFFF;
        box-shadow: 0 10px 30px rgba(6, 59, 50, 0.18);
        border: 1px solid rgba(214, 164, 65, 0.25);
        padding: 2.25rem 2rem;
        margin-bottom: 1.5rem;
    }
    .role-welcome-banner::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 45%; height: 100%;
        background-image: radial-gradient(circle at 70% 30%, rgba(214, 164, 65, 0.15) 0%, transparent 60%);
        pointer-events: none;
    }
    .role-badge-tag {
        display: inline-flex;
        align-items: center;
        background: rgba(214, 164, 65, 0.18);
        border: 1px solid rgba(214, 164, 65, 0.45);
        color: #F5E7C5;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        padding: 0.35rem 0.9rem;
        border-radius: 50px;
        margin-bottom: 0.75rem;
    }
    .stat-card {
        border-radius: 16px;
        padding: 1.35rem 1.25rem;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(6, 59, 50, 0.08);
    }
    .stat-card-gold {
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
        border: 1px solid rgba(217, 119, 6, 0.25);
    }
    .stat-card-blue {
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid rgba(37, 99, 235, 0.25);
    }
    .stat-card-mint {
        background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        border: 1px solid rgba(21, 149, 104, 0.25);
    }
    .stat-card-purple {
        background: linear-gradient(135deg, #FAF5FF 0%, #EDE9FE 100%);
        border: 1px solid rgba(124, 58, 237, 0.25);
    }
    .stat-icon-wrapper {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.85rem;
    }
    .stat-number {
        font-size: 1.85rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.03em;
        margin-bottom: 0.35rem;
    }
    .stat-desc {
        font-size: 0.8rem;
        color: var(--mn-text-secondary);
        font-weight: 600;
        margin-bottom: 0.85rem;
    }
    .stat-link {
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: gap 0.2s ease;
    }
    .stat-link:hover {
        gap: 0.55rem;
    }
</style>
@endpush

@section('content')
<!-- Welcome Banner Penghulu -->
<div class="role-welcome-banner">
    <div class="position-relative" style="z-index: 2;">
        <div class="role-badge-tag">
            <i data-lucide="award" style="width: 14px; height: 14px; margin-right: 6px;"></i>
            PORTAL PENGHULU KUA RESMI
        </div>
        <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.03em;">
            Melayani Ijab Qabul dengan Khidmat &amp; Penuh Berkah
        </h2>
        <p class="mb-3" style="color: #F5E7C5; max-width: 720px; font-size: 0.95rem;">
            “Penghulu memegang amanah mulia memimpin ijab qabul pernikahan yang sah secara syar'i dan tercatat resmi pada administrasi negara.”
        </p>
        <a href="{{ route('penghulu.schedules') }}" class="btn text-dark fw-bold px-4 py-2 rounded-pill shadow-sm" style="background-color: var(--mn-gold); font-size: 0.88rem;">
            <span>Lihat Agenda Tugas Saya</span>
            <i data-lucide="arrow-right" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="ms-1"></i>
        </a>
    </div>
</div>

<!-- 4 Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Menunggu Konfirmasi -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-gold">
            <div class="stat-icon-wrapper">
                <i data-lucide="clock" style="width: 22px; height: 22px; color: #D97706;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #92400E;">{{ $stats['pending_confirm'] }}</div>
                <div class="stat-desc">Menunggu Konfirmasi Anda</div>
            </div>
            <div>
                <a href="{{ route('penghulu.schedules') }}" class="stat-link" style="color: #D97706;">
                    <span>Konfirmasi Tugas</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Total Penugasan -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-icon-wrapper">
                <i data-lucide="calendar-check" style="width: 22px; height: 22px; color: #2563EB;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #1E40AF;">{{ $stats['total_assigned'] }}</div>
                <div class="stat-desc">Total Agenda Ditugaskan</div>
            </div>
            <div>
                <a href="{{ route('penghulu.schedules') }}" class="stat-link" style="color: #2563EB;">
                    <span>Lihat Jadwal</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Akad Terlaksana -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-mint">
            <div class="stat-icon-wrapper">
                <i data-lucide="check-check" style="width: 22px; height: 22px; color: #159568;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: var(--mn-primary);">{{ $stats['completed'] }}</div>
                <div class="stat-desc">Akad Sukses Terlaksana</div>
            </div>
            <div>
                <a href="{{ route('penghulu.schedules') }}" class="stat-link" style="color: #159568;">
                    <span>Riwayat Akad</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Wilayah KUA -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-purple">
            <div class="stat-icon-wrapper">
                <i data-lucide="map-pin" style="width: 22px; height: 22px; color: #7C3AED;"></i>
            </div>
            <div>
                <div class="stat-number text-truncate" style="color: #5B21B6; font-size: 1.45rem;">
                    {{ $officiant ? Str::words($officiant->assigned_kua, 2, '') : 'KUA Menteng' }}
                </div>
                <div class="stat-desc">NIP: {{ $officiant->nip ?? '-' }}</div>
            </div>
            <div>
                <span class="stat-link" style="color: #7C3AED;">
                    <span>Petugas Aktif</span>
                    <i data-lucide="shield-check" style="width: 14px; height: 14px;"></i>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Agenda Tugas Terdekat Card -->
<div class="card card-custom p-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #D97706;">
                <i data-lucide="calendar" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Agenda Tugas Akad Nikah Terdekat</h5>
                <small class="text-muted">Jadwal tugas akad yang ditugaskan kepada Anda</small>
            </div>
        </div>
        <a href="{{ route('penghulu.schedules') }}" class="btn btn-mn-outline btn-sm">
            <span>Lihat Semua Jadwal</span>
            <i data-lucide="arrow-right" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="ms-1"></i>
        </a>
    </div>

    <div class="d-none d-md-block mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald" style="width: 100%;">
            <thead>
                <tr>
                    <th class="ps-3" style="width: 170px;">No. Registrasi &amp; Tanggal</th>
                    <th style="width: 22%;">Nama Calon Pengantin</th>
                    <th style="width: 24%;">Lokasi &amp; Alamat Akad</th>
                    <th style="width: 18%;">Bahasa &amp; Mahar</th>
                    <th style="width: 140px;">Status Tugas</th>
                    <th class="text-center pe-3" style="width: 105px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingAssignments as $assign)
                    @php $sched = $assign->schedule; @endphp
                    <tr>
                        <td class="ps-3">
                            <span class="badge" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #10B981; font-weight: 700;">
                                {{ $sched->application?->application_number ?: '-' }}
                            </span>
                            <div class="mt-1 fw-bold text-dark">
                                {{ \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d F Y') }}
                            </div>
                            <small class="text-muted">
                                <i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;"></i>
                                Pukul {{ substr($sched->scheduled_time, 0, 5) }} WIB
                            </small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $sched->application?->coupleProfile?->groom_name_display }}</strong><br>
                            <small class="text-muted">&amp; {{ $sched->application?->coupleProfile?->bride_name_display }}</small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $sched->location_name }}</strong><br>
                            <small class="text-muted">{{ $sched->location_address }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border mb-1">Bahasa {{ $sched->application?->contract_language ?: 'Indonesia' }}</span><br>
                            <small class="text-muted">{{ $sched->application?->dowry_description }}</small>
                        </td>
                        <td>
                            {!! $assign->status_badge !!}
                            @if($sched->status === 'rescheduled')
                                <div class="mt-1">{!! $sched->status_badge !!}</div>
                            @endif
                        </td>
                        <td class="text-center pe-3">
                            <a href="{{ route('penghulu.schedules.show', $assign->id) }}" class="btn btn-sm btn-mn-primary py-1 px-3 text-nowrap">
                                <i data-lucide="eye" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i data-lucide="calendar-x" style="width: 38px; height: 38px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Belum ada agenda tugas akad nikah dalam waktu dekat.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile View Cards -->
    <div class="d-block d-md-none">
        @forelse($upcomingAssignments as $assign)
            @php $sched = $assign->schedule; @endphp
            <div class="border rounded-3 p-3 mb-3 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <span class="badge" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #10B981; font-weight: 700;">
                        {{ $sched->application?->application_number ?: '-' }}
                    </span>
                    <div>{!! $assign->status_badge !!}</div>
                </div>
                <div class="fw-bold text-dark small mb-1">
                    {{ \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d F Y') }} &bull; Pukul {{ substr($sched->scheduled_time, 0, 5) }} WIB
                </div>
                <div class="small text-dark mb-1">
                    <strong>{{ $sched->application?->coupleProfile?->groom_name_display }}</strong> &amp; <strong>{{ $sched->application?->coupleProfile?->bride_name_display }}</strong>
                </div>
                <div class="small text-muted mb-3">{{ $sched->location_name }} — {{ $sched->location_address }}</div>
                <a href="{{ route('penghulu.schedules.show', $assign->id) }}" class="btn btn-sm btn-mn-primary w-100">
                    <i data-lucide="eye" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                    <span>Detail</span>
                </a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <p class="mb-0 small">Belum ada agenda tugas akad nikah dalam waktu dekat.</p>
            </div>
        @endforelse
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
