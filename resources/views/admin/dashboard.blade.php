@extends('layouts.dashboard')

@section('title', 'Dashboard Administrator KUA')
@section('page_title', 'Dashboard Operasional Pelayanan KUA')
@section('page_subtitle', 'Pusat komando penetapan jadwal akad nikah, penugasan penghulu, dan tata kelola nikah massal.')

@push('styles')
<style>
    /* Welcome Alert */
    .welcome-alert-kua {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        border-radius: 14px;
        padding: 0.85rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(6, 78, 59, 0.04);
    }

    /* Hero Section Admin KUA */
    .hero-kua-banner {
        background: linear-gradient(135deg, #064E3B 0%, #033B30 100%);
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        color: #FFFFFF;
        box-shadow: 0 10px 30px rgba(6, 78, 59, 0.18);
        border: 1px solid rgba(214, 164, 65, 0.25);
        margin-bottom: 1.75rem;
    }
    .hero-kua-banner::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 55%;
        height: 100%;
        background-image: url('https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?auto=format&fit=crop&w=1200&q=80');
        background-size: cover;
        background-position: center;
        mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.4) 30%, rgba(0, 0, 0, 0.95) 100%);
        -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.4) 30%, rgba(0, 0, 0, 0.95) 100%);
        opacity: 0.75;
        pointer-events: none;
    }
    .hero-kua-content {
        position: relative;
        z-index: 2;
        padding: 2.25rem 2rem;
    }
    .hero-kua-tag {
        display: inline-flex;
        align-items: center;
        background: rgba(214, 164, 65, 0.18);
        border: 1px solid rgba(214, 164, 65, 0.45);
        color: #FFF4D6;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        padding: 0.35rem 0.95rem;
        border-radius: 50px;
        margin-bottom: 0.75rem;
    }
    .hero-kua-headline {
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.25;
        color: #FFFFFF;
        margin-bottom: 0.45rem;
    }
    .hero-kua-subquote {
        font-size: 0.92rem;
        color: #FFF4D6;
        opacity: 0.95;
        margin-bottom: 1.35rem;
        max-width: 620px;
        line-height: 1.45;
    }
    .btn-hero-action {
        background-color: var(--mn-gold);
        color: #172B2A;
        font-weight: 700;
        font-size: 0.88rem;
        padding: 0.6rem 1.45rem;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.25s ease;
        box-shadow: 0 4px 15px rgba(214, 164, 65, 0.35);
    }
    .btn-hero-action:hover {
        background-color: #EBD9B0;
        color: #172B2A;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(214, 164, 65, 0.45);
    }

    /* 4 Statistics Cards */
    .stat-kua-card {
        border-radius: 16px;
        padding: 1.35rem 1.25rem;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .stat-kua-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(6, 78, 59, 0.08);
    }
    .stat-kua-mint {
        background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        border: 1px solid rgba(22, 163, 74, 0.25);
    }
    .stat-kua-gold {
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
        border: 1px solid rgba(217, 119, 6, 0.25);
    }
    .stat-kua-green {
        background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%);
        border: 1px solid rgba(22, 163, 74, 0.25);
    }
    .stat-kua-purple {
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
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        z-index: 2;
    }
    .stat-number {
        font-size: 2.1rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.03em;
        margin-bottom: 0.35rem;
        z-index: 2;
        position: relative;
    }
    .stat-desc {
        font-size: 0.8rem;
        color: var(--mn-text-secondary);
        font-weight: 600;
        margin-bottom: 0.85rem;
        z-index: 2;
        position: relative;
    }
    .stat-link {
        font-size: 0.78rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: gap 0.2s ease;
        z-index: 2;
        position: relative;
    }
    .stat-link:hover {
        gap: 0.55rem;
    }
    .stat-watermark {
        position: absolute;
        right: -10px;
        bottom: -10px;
        width: 78px;
        height: 78px;
        opacity: 0.12;
        z-index: 1;
        pointer-events: none;
    }

    /* Section Cards */
    .section-kua-card {
        background: #FFFFFF;
        border: 1px solid var(--mn-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(6, 78, 59, 0.04);
        padding: 1.5rem;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .btn-outline-pill {
        border: 1.5px solid #064E3B;
        color: #064E3B;
        background: transparent;
        padding: 0.4rem 1.15rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.82rem;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-outline-pill:hover {
        background: #064E3B;
        color: #FFFFFF;
    }
    .couple-avatar-thumb {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #F0FDF4;
        border: 1.5px solid var(--mn-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        color: #064E3B;
        flex-shrink: 0;
    }
    .btn-detail-emerald {
        background-color: #064E3B;
        color: #FFFFFF;
        font-weight: 600;
        font-size: 0.8rem;
        padding: 0.45rem 1rem;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.2s ease;
    }
    .btn-detail-emerald:hover {
        background-color: #033B30;
        color: #FFFFFF;
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
<!-- 1. Welcome Alert -->
<div class="welcome-alert-kua alert alert-dismissible fade show" role="alert">
    <div class="d-flex align-items-center">
        <i data-lucide="check-circle-2" style="width: 20px; height: 20px; color: #16A34A; margin-right: 10px; flex-shrink: 0;"></i>
        <span class="fw-semibold text-dark small" style="font-size: 0.88rem;">
            Selamat datang kembali, <strong>{{ Auth::user()->name }}</strong>!
        </span>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" style="padding: 1rem;"></button>
</div>

<!-- 2. Hero Section -->
<div class="hero-kua-banner">
    <div class="hero-kua-content">
        <div class="hero-kua-tag">
            <i data-lucide="shield-check" style="width: 14px; height: 14px; margin-right: 6px;"></i>
            PORTAL OPERASIONAL ADMINISTRASI KUA
        </div>
        <h1 class="hero-kua-headline">
            Pusat Operasional Pelayanan<br>Administrasi KUA
        </h1>
        <p class="hero-kua-subquote">
            “Kelola seluruh permohonan pernikahan, penetapan jadwal akad, penugasan penghulu bertugas, hingga nikah massal secara terpadu dan efisien.”
        </p>
        <div>
            <a href="{{ route('admin.schedules') }}" class="btn-hero-action">
                <span>Kelola Jadwal &amp; Penugasan</span>
                <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
            </a>
        </div>
    </div>
</div>

<!-- 3. Statistics Dashboard (4 Cards) -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Pasangan Pendaftar -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-kua-card stat-kua-mint">
            <div class="stat-icon-wrapper">
                <i data-lucide="users" style="width: 22px; height: 22px; color: #16A34A;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #064E3B;">{{ $stats['total_applicants'] }}</div>
                <div class="stat-desc">Total Pasangan Pendaftar</div>
            </div>
            <div>
                <a href="{{ route('admin.couples') }}" class="stat-link" style="color: #16A34A;">
                    <span>Lihat Detail</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
            <i data-lucide="users" class="stat-watermark" style="color: #16A34A;"></i>
        </div>
    </div>

    <!-- Card 2: Berkas Valid Mengantre Jadwal -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-kua-card stat-kua-gold">
            <div class="stat-icon-wrapper">
                <i data-lucide="check-circle" style="width: 22px; height: 22px; color: #D97706;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #92400E;">{{ $stats['waiting_schedule'] }}</div>
                <div class="stat-desc">Berkas Valid Mengantre Jadwal</div>
            </div>
            <div>
                <a href="{{ route('admin.schedules') }}" class="stat-link" style="color: #D97706;">
                    <span>Lihat Antrian</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
            <i data-lucide="file-text" class="stat-watermark" style="color: #D97706;"></i>
        </div>
    </div>

    <!-- Card 3: Jadwal Akad Bulan Ini -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-kua-card stat-kua-green">
            <div class="stat-icon-wrapper">
                <i data-lucide="calendar" style="width: 22px; height: 22px; color: #16A34A;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #064E3B;">{{ $stats['scheduled_this_month'] }}</div>
                <div class="stat-desc">Jadwal Akad Bulan Ini</div>
            </div>
            <div>
                <a href="{{ route('admin.schedules') }}" class="stat-link" style="color: #16A34A;">
                    <span>Lihat Jadwal</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
            <i data-lucide="calendar" class="stat-watermark" style="color: #16A34A;"></i>
        </div>
    </div>

    <!-- Card 4: Penghulu KUA Bertugas -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-kua-card stat-kua-purple">
            <div class="stat-icon-wrapper">
                <i data-lucide="landmark" style="width: 22px; height: 22px; color: #7C3AED;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #5B21B6;">{{ $stats['total_officiants'] }}</div>
                <div class="stat-desc">Penghulu KUA Bertugas</div>
            </div>
            <div>
                <a href="{{ route('admin.officials') }}" class="stat-link" style="color: #7C3AED;">
                    <span>Lihat Petugas</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
            <i data-lucide="user" class="stat-watermark" style="color: #7C3AED;"></i>
        </div>
    </div>
</div>

<!-- 4. Two-Column Operational Grid -->
<div class="row g-4">
    <!-- Left Column: Siap Ditetapkan Jadwal & Penghulu -->
    <div class="col-lg-6">
        <div class="section-kua-card">
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #FFFBEB; color: #D97706;">
                        <i data-lucide="calendar" style="width: 20px; height: 20px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Siap Ditetapkan Jadwal &amp; Penghulu</h5>
                </div>
                <a href="{{ route('admin.schedules') }}" class="btn-outline-pill">
                    <span>Kelola</span>
                </a>
            </div>
            <p class="text-muted small mb-3">Pasangan berikut berkasnya telah 100% diverifikasi dan menunggu penetapan jadwal resmi.</p>

            <div class="mn-emerald-table-box table-responsive flex-grow-1">
                <table class="table align-middle border-0 mb-0 table-mn-emerald" style="min-width: 380px;">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Pasangan</th>
                            <th>Rencana Akad</th>
                            <th class="text-center pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($verifiedNeedingSchedule as $app)
                            <tr class="border-bottom">
                                <td class="ps-3 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="couple-avatar-thumb">
                                            {{ strtoupper(substr($app->coupleProfile->groom_name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block" style="font-size: 0.88rem;">{{ $app->coupleProfile->groom_name }}</strong>
                                            <small class="text-muted">&amp; {{ $app->coupleProfile->bride_name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-1 text-dark" style="font-size: 0.85rem;">
                                        <i data-lucide="calendar" style="width: 14px; height: 14px; color: #16A34A;" class="me-1"></i>
                                        <span>{{ \Carbon\Carbon::parse($app->proposed_date)->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <small class="text-muted">({{ \Carbon\Carbon::parse($app->proposed_date)->translatedFormat('l') }})</small>
                                </td>
                                <td class="text-center pe-3 py-3">
                                    <a href="{{ route('admin.schedules') }}" class="btn-detail-emerald">
                                        <span>Lihat Detail</span>
                                        <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i data-lucide="check-circle" style="width: 36px; height: 36px; color: #16A34A; margin-bottom: 0.5rem;"></i>
                                    <p class="mb-0 small">Tidak ada pengajuan yang mengantre jadwal saat ini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Card Footer Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top small text-muted">
                <span>Menampilkan {{ $verifiedNeedingSchedule->count() }} data</span>
                <div class="d-flex gap-1 align-items-center">
                    <button class="btn btn-sm btn-light border py-1 px-2" disabled>&lt;</button>
                    <span class="badge" style="background-color: #064E3B; color: #fff; padding: 0.45rem 0.65rem;">1</span>
                    <button class="btn btn-sm btn-light border py-1 px-2" disabled>&gt;</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Agenda Akad Terjadwal Terkini -->
    <div class="col-lg-6">
        <div class="section-kua-card">
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                        <i data-lucide="clipboard-check" style="width: 20px; height: 20px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Agenda Akad Terjadwal Terkini</h5>
                </div>
                <a href="{{ route('admin.schedules') }}" class="btn-outline-pill">
                    <i data-lucide="calendar" style="width: 14px; height: 14px;"></i>
                    <span>Lihat Kalender</span>
                </a>
            </div>
            <p class="text-muted small mb-3">Akad nikah yang telah dijadwalkan dan ditugaskan penghulu.</p>

            <div class="mn-emerald-table-box table-responsive flex-grow-1">
                <table class="table align-middle border-0 mb-0 table-mn-emerald" style="min-width: 380px;">
                    <thead>
                        <tr>
                            <th class="ps-3">Jadwal &amp; Lokasi</th>
                            <th>Pasangan</th>
                            <th class="pe-3">Penghulu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSchedules as $sched)
                            <tr class="border-bottom">
                                <td class="ps-3 py-3">
                                    <div class="d-flex align-items-start gap-2">
                                        <div class="p-2 rounded-3 mt-1" style="background-color: #F0FDF4; color: #16A34A;">
                                            <i data-lucide="calendar" style="width: 16px; height: 16px;"></i>
                                        </div>
                                        <div>
                                            <strong class="text-dark d-block" style="font-size: 0.88rem;">{{ \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d M Y') }}</strong>
                                            <small class="text-muted d-block">
                                                <i data-lucide="clock" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px;"></i>
                                                {{ substr($sched->scheduled_time, 0, 5) }} WIB
                                            </small>
                                            <small class="text-muted d-block">
                                                <i data-lucide="map-pin" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px;"></i>
                                                {{ Str::limit($sched->location_name, 22) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <strong class="text-dark d-block" style="font-size: 0.88rem;">{{ $sched->application->coupleProfile->groom_name }}</strong>
                                    <small class="text-muted">&amp; {{ $sched->application->coupleProfile->bride_name }}</small>
                                </td>
                                <td class="pe-3 py-3">
                                    @if($sched->assignment && $sched->assignment->officiant)
                                        <span class="badge d-inline-flex align-items-center gap-1" style="background-color: #D1FAE5; color: #064E3B; border: 1px solid #10B981; border-radius: 8px; font-weight: 600; font-size: 0.74rem; padding: 0.4rem 0.65rem;">
                                            <i data-lucide="calendar" style="width: 12px; height: 12px;"></i>
                                            <span>{{ Str::words($sched->assignment->officiant->user->name, 3, '') }}</span>
                                        </span>
                                    @else
                                        <span class="badge" style="background-color: #F1F5F9; color: #64748B; border: 1px solid #E2E8F0; border-radius: 8px; font-weight: 600; font-size: 0.74rem; padding: 0.4rem 0.65rem;">
                                            Menunggu Penugasan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i data-lucide="calendar-x" style="width: 36px; height: 36px; color: #94A3B8; margin-bottom: 0.5rem;"></i>
                                    <p class="mb-0 small">Belum ada agenda akad nikah yang dijadwalkan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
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
