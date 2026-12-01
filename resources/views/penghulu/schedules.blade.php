@extends('layouts.dashboard')

@section('title', 'Jadwal Penugasan Akad Nikah')
@section('page_title', 'Jadwal Penugasan Akad Nikah')
@section('page_subtitle', 'Daftar agenda dan penugasan resmi sebagai penghulu.')

@push('styles')
<style>
    /* 1. Hero Banner Penghulu */
    .penghulu-hero-banner {
        position: relative;
        background: linear-gradient(135deg, #F0F7F4 0%, #FFFFFF 55%, #ECFDF5 100%);
        border: 1px solid #DCE8E2;
        border-radius: 14px;
        padding: 1.1rem 1.4rem;
        margin-bottom: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 16px rgba(6, 59, 50, 0.04);
    }

    .hero-mosque-decor {
        position: absolute;
        right: 16px;
        bottom: -6px;
        width: 200px;
        height: 112px;
        pointer-events: none;
        opacity: 0.25;
        z-index: 1;
    }

    .hero-profile-pill {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(8px);
        border: 1px solid #D5E3DC;
        border-radius: 12px;
        padding: 0.6rem 1rem;
        box-shadow: 0 4px 12px rgba(6, 59, 50, 0.05);
        display: flex;
        align-items: center;
        gap: 0.85rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 2;
    }

    .hero-avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #064E3B 0%, #0F766E 100%);
        color: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .hero-divider {
        width: 1px;
        height: 30px;
        background-color: #DCE8E2;
    }

    /* 2. Search Card */
    .search-filter-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 0.95rem 1.2rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(6, 59, 50, 0.03);
    }

    .filter-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #1E293B;
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.35rem;
    }

    /* 3. 4 Summary KPI Cards */
    .kpi-card-link {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.85rem 1rem;
        border-radius: 13px;
        text-decoration: none;
        transition: all 0.2s ease;
        height: 100%;
    }

    .kpi-card-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(6, 59, 50, 0.08);
    }

    .kpi-card-all {
        background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%);
        border: 1px solid #BBF7D0;
    }
    .kpi-card-pending {
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
        border: 1px solid #FDE68A;
    }
    .kpi-card-accepted {
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid #BFDBFE;
    }
    .kpi-card-completed {
        background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        border: 1px solid #A7F3D0;
    }

    .kpi-icon-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #FFFFFF;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .kpi-title {
        font-size: 0.78rem;
        font-weight: 700;
        color: #334155;
        margin-bottom: 0.1rem;
    }

    .kpi-number {
        font-size: 1.4rem;
        font-weight: 800;
        line-height: 1.1;
        color: #0F172A;
    }

    .kpi-sub {
        font-size: 0.7rem;
        font-weight: 600;
        margin-top: 0.1rem;
    }

    /* 4. Card Container Pembungkus Tab & Tabel (Sesuai Referensi) */
    .agenda-outer-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 0.9rem 1.1rem 1rem;
        box-shadow: 0 4px 16px rgba(6, 59, 50, 0.04);
    }

    .folder-tabs-scroll {
        display: flex;
        align-items: flex-end;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-bottom: 1px solid #E5EAE8;
        margin-bottom: 0.85rem;
        padding: 0;
    }

    .folder-tabs-bar {
        display: flex;
        flex-wrap: nowrap;
        align-items: flex-end;
        gap: 6px;
        min-width: max-content;
    }

    .folder-tab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.58rem 1.35rem;
        border-radius: 10px 10px 0 0;
        font-size: 0.84rem;
        font-weight: 600;
        text-decoration: none;
        background-color: #F4F6F8;
        color: #334155;
        border: 1px solid #EDF0F3;
        border-bottom: none;
        transition: all 0.18s ease;
        white-space: nowrap;
        cursor: pointer;
        line-height: 1.25;
    }

    .folder-tab-btn:hover {
        background-color: #EAF2EE;
        color: #064E3B;
    }

    .folder-tab-btn.active {
        background-color: #064E3B;
        color: #FFFFFF;
        border-color: #064E3B;
        font-weight: 600;
    }

    /* 5. Table Wrapper dengan Header Hijau Tua Sudut Melengkung */
    .agenda-table-card {
        background: #FFFFFF;
        border: 1px solid #E5EAE8;
        border-radius: 10px;
        overflow: hidden;
    }

    .table-penghulu-agenda {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0 !important;
    }

    .table-penghulu-agenda thead th {
        background-color: #064E3B !important;
        color: #FFFFFF !important;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.015em;
        padding: 0.85rem 0.65rem !important;
        border: none !important;
        vertical-align: middle;
        white-space: normal;
        line-height: 1.3;
    }

    .table-penghulu-agenda tbody td {
        padding: 0.85rem 0.65rem !important;
        vertical-align: middle;
        font-size: 0.83rem;
        border-bottom: 1px solid #EEF2F0;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }

    .table-penghulu-agenda tbody tr:hover {
        background-color: #F8FAF9;
    }

    .meta-subtext {
        font-size: 0.74rem;
        color: #64748B;
        line-height: 1.4;
    }

    .btn-detail-emerald {
        background-color: #064E3B;
        color: #FFFFFF;
        border: none;
        border-radius: 8px;
        padding: 0.42rem 0.75rem;
        font-size: 0.79rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        text-decoration: none;
        transition: all 0.2s ease;
        white-space: nowrap;
    }

    .btn-detail-emerald:hover {
        background-color: #04382A;
        color: #FFFFFF;
        transform: translateY(-1px);
    }

    .table-footer-bar {
        background-color: #FFFFFF;
        padding: 0.9rem 1.25rem;
        border-top: 1px solid #EEF2F0;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 0.75rem;
    }

    .table-footer-bar .pagination {
        margin-bottom: 0;
    }

    .table-footer-bar .page-item.active .page-link {
        background-color: #064E3B;
        border-color: #064E3B;
        color: #FFFFFF;
    }

    .table-footer-bar .page-link {
        color: #064E3B;
        border-radius: 6px;
        margin: 0 2px;
    }

    /* Mobile Agenda Card */
    .mobile-agenda-card {
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        background: #FFFFFF;
        padding: 1rem;
        margin-bottom: 0.9rem;
    }

    @media (max-width: 991.98px) {
        .table-penghulu-agenda {
            min-width: 780px;
        }
        .hero-divider {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<!-- 1. Hero Header Banner dengan Info Penghulu & KUA -->
<div class="penghulu-hero-banner">
    <!-- Decorative Mosque Silhouette (Inline SVG) -->
    <svg class="hero-mosque-decor" viewBox="0 0 240 130" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M20 130V88H35V70C35 58 45 48 58 45V30L62 22L66 30V45C79 48 89 58 89 70V88H105V64C105 46 118 32 135 28V14L140 5L145 14V28C162 32 175 46 175 64V88H195V74C195 65 202 58 212 56V46L215 40L218 46V56C228 58 235 65 235 74V130H20Z" fill="#B7D7C9"/>
        <path d="M0 112C35 100 72 108 110 116C150 124 190 105 240 114V130H0V112Z" fill="#9BC8B4"/>
    </svg>

    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 position-relative" style="z-index: 2;">
        <div>
            <span class="badge mb-2" style="background-color: #D1FAE5; color: #065F46; border: 1px solid #6EE7B7; font-size: 0.7rem; letter-spacing: 0.05em;">PORTAL PENGHULU RESMI</span>
            <h5 class="fw-bold mb-1" style="color: #063B32; letter-spacing: -0.02em;">Agenda Tugas &amp; Penjadwalan Akad</h5>
            <p class="text-muted mb-0 small">Kelola konfirmasi kesediaan, kesiapan hadir, dan berita acara ijab qabul.</p>
        </div>

        <div class="hero-profile-pill">
            <div class="d-flex align-items-center gap-2">
                <div class="hero-avatar-circle">
                    <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark small">{{ $officiant->user->name }}</div>
                    <div class="meta-subtext">NIP. {{ $officiant->nip }}</div>
                </div>
            </div>

            <div class="hero-divider"></div>

            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #064E3B;">
                    <i data-lucide="landmark" style="width: 17px; height: 17px;"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark small">{{ $officiant->assigned_kua }}</div>
                    <div class="meta-subtext">Wilayah Tugas</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Search & Filter Card -->
<div class="search-filter-card">
    <form method="GET" action="{{ route('penghulu.schedules') }}" id="penghuluSearchForm" class="row g-3 align-items-end">
        <div class="col-12 col-xl-6">
            <label for="search_q" class="filter-label">Cari Agenda</label>
            <div class="d-flex flex-wrap flex-sm-nowrap gap-2">
                <input type="text" id="search_q" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="Cari nomor registrasi, nama mempelai, atau NIK...">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-mn-primary d-inline-flex align-items-center gap-1 px-3 fw-bold text-nowrap">
                        <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('penghulu.schedules') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 px-3 text-nowrap" title="Reset Pencarian">
                        <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                        <span>Reset</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <label for="search_date" class="filter-label">
                <i data-lucide="calendar" style="width: 14px; height: 14px; color: #064E3B;"></i>
                <span>Tanggal Akad</span>
            </label>
            <input type="date" id="search_date" name="date" value="{{ request('date') }}" class="form-control" onchange="this.form.submit()">
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <label for="search_status" class="filter-label">
                <i data-lucide="sliders-horizontal" style="width: 14px; height: 14px; color: #064E3B;"></i>
                <span>Status Penugasan</span>
            </label>
            <select id="search_status" name="status" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Perlu Konfirmasi</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Siap Akad</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Terlaksana</option>
                <option value="declined" {{ request('status') === 'declined' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
    </form>
</div>

<!-- 3. 4 Summary Statistic Cards -->
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <a href="{{ route('penghulu.schedules') }}" class="kpi-card-link kpi-card-all">
            <div class="kpi-icon-circle" style="color: #064E3B;">
                <i data-lucide="calendar-days" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <div class="kpi-title">Semua Agenda</div>
                <div class="kpi-number">{{ $overallStats['all'] ?? 0 }}</div>
                <div class="kpi-sub" style="color: #15803D;">+{{ $overallStats['this_month'] ?? 0 }} bulan ini</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('penghulu.schedules', ['status' => 'assigned']) }}" class="kpi-card-link kpi-card-pending">
            <div class="kpi-icon-circle" style="color: #D97706;">
                <i data-lucide="alert-circle" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <div class="kpi-title">Perlu Konfirmasi</div>
                <div class="kpi-number">{{ $overallStats['assigned'] ?? 0 }}</div>
                <div class="kpi-sub" style="color: #B45309;">Perlu ditindaklanjuti</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('penghulu.schedules', ['status' => 'accepted']) }}" class="kpi-card-link kpi-card-accepted">
            <div class="kpi-icon-circle" style="color: #2563EB;">
                <i data-lucide="check-circle-2" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <div class="kpi-title">Diterima</div>
                <div class="kpi-number">{{ $overallStats['accepted'] ?? 0 }}</div>
                <div class="kpi-sub" style="color: #1D4ED8;">Siap dilaksanakan</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('penghulu.schedules', ['status' => 'completed']) }}" class="kpi-card-link kpi-card-completed">
            <div class="kpi-icon-circle" style="color: #059669;">
                <i data-lucide="flag" style="width: 22px; height: 22px;"></i>
            </div>
            <div>
                <div class="kpi-title">Terlaksana</div>
                <div class="kpi-number">{{ $overallStats['completed'] ?? 0 }}</div>
                <div class="kpi-sub" style="color: #047857;">Telah selesai</div>
            </div>
        </a>
    </div>
</div>

<!-- 4. Folder-Style Tabs + Tabel Agenda dalam 1 Outer White Card -->
<div class="agenda-outer-card">
    <div class="folder-tabs-scroll">
        <div class="folder-tabs-bar" role="tablist" aria-label="Filter Status Penugasan">
            <a href="{{ route('penghulu.schedules', request()->only(['q', 'date'])) }}"
               class="folder-tab-btn {{ !request('status') ? 'active' : '' }}"
               id="tab-semua">
                Semua ({{ $counts['all'] ?? 0 }})
            </a>

            <a href="{{ route('penghulu.schedules', array_merge(request()->only(['q', 'date']), ['status' => 'assigned'])) }}"
               class="folder-tab-btn {{ request('status') === 'assigned' ? 'active' : '' }}"
               id="tab-perlu-konfirmasi">
                Perlu Konfirmasi ({{ $counts['assigned'] ?? 0 }})
            </a>

            <a href="{{ route('penghulu.schedules', array_merge(request()->only(['q', 'date']), ['status' => 'accepted'])) }}"
               class="folder-tab-btn {{ in_array(request('status'), ['accepted', 'ready']) ? 'active' : '' }}"
               id="tab-diterima">
                Diterima ({{ $counts['accepted'] ?? 0 }})
            </a>

            <a href="{{ route('penghulu.schedules', array_merge(request()->only(['q', 'date']), ['status' => 'completed'])) }}"
               class="folder-tab-btn {{ request('status') === 'completed' ? 'active' : '' }}"
               id="tab-terlaksana">
                Terlaksana ({{ $counts['completed'] ?? 0 }})
            </a>
        </div>
    </div>

    <div class="agenda-table-card">
    <!-- Desktop & Tablet View: Tabel Agenda 8 Kolom -->
    <div class="d-none d-md-block table-responsive">
        <table class="table table-hover table-penghulu-agenda">
            <thead>
                <tr>
                    <th class="text-center" style="width: 44px;">No.</th>
                    <th style="width: 17%;">Nomor Registrasi &amp; Tanggal Akad</th>
                    <th style="width: 15%;">Calon Suami</th>
                    <th style="width: 15%;">Calon Istri</th>
                    <th style="width: 15%;">Lokasi Pelaksanaan</th>
                    <th style="width: 13%;">Mahar &amp; Bahasa</th>
                    <th style="min-width: 128px;">Status Penugasan</th>
                    <th class="text-center" style="width: 82px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assign)
                    @php
                        $sched = $assign->schedule;
                        $app = $sched?->application;
                        $couple = $app?->coupleProfile;
                        $rowNumber = $assignments->firstItem() + $loop->index;
                    @endphp
                    <tr>
                        <td class="text-center fw-bold text-dark">
                            {{ $rowNumber }}
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1" style="font-size: 0.85rem;">
                                {{ $app?->application_number ?: '-' }}
                            </div>
                            <div class="meta-subtext">
                                <i data-lucide="calendar" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                                {{ $sched?->scheduled_date ? \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d M Y') : '-' }}
                            </div>
                            <div class="meta-subtext">
                                <i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                                {{ $sched?->scheduled_time ? substr($sched->scheduled_time, 0, 5) : '-' }} WIB
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $couple?->groom_name_display ?: '-' }}</div>
                            <div class="meta-subtext mt-1">NIK: {{ $couple?->groom_nik ?: '-' }}</div>
                            <div class="meta-subtext">
                                <i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                                {{ $couple?->groom_phone ?: '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $couple?->bride_name_display ?: '-' }}</div>
                            <div class="meta-subtext mt-1">NIK: {{ $couple?->bride_nik ?: '-' }}</div>
                            <div class="meta-subtext">
                                <i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                                {{ $couple?->bride_phone ?: '-' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark d-flex align-items-start gap-1">
                                <i data-lucide="map-pin" style="width: 13px; height: 13px; color: #064E3B; flex-shrink: 0; margin-top: 3px;"></i>
                                <span>{{ $sched?->location_name ?: '-' }}</span>
                            </div>
                            <div class="meta-subtext mt-1 ps-3">{{ $sched?->location_address ?: '-' }}</div>
                        </td>
                        <td>
                            <div class="text-dark fw-semibold" style="font-size: 0.82rem;">{{ $app?->dowry_description ?: '-' }}</div>
                            <div class="meta-subtext mt-1">Bahasa {{ $app?->contract_language ?: 'Indonesia' }}</div>
                        </td>
                        <td>
                            <div>{!! $assign->status_badge !!}</div>
                            @if($sched?->status === 'rescheduled')
                                <div class="mt-1">{!! $sched->status_badge !!}</div>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('penghulu.schedules.show', $assign->id) }}" class="btn-detail-emerald">
                                <i data-lucide="eye" style="width: 13px; height: 13px;"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i data-lucide="calendar-x" style="width: 40px; height: 40px; color: #CBD5E1; margin-bottom: 0.65rem;"></i>
                            <h6 class="fw-bold text-dark mb-1">Tidak Ada Agenda Penugasan</h6>
                            <p class="mb-2 small">Belum ada agenda penugasan yang sesuai dengan kategori atau kriteria pencarian Anda.</p>
                            @if(request()->hasAny(['q', 'date', 'status']))
                                <a href="{{ route('penghulu.schedules') }}" class="btn btn-sm btn-outline-success">
                                    <i data-lucide="rotate-ccw" style="width: 13px; height: 13px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                                    Tampilkan Semua Agenda
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Mobile View: Tampilan Kartu Agenda Responsif -->
    <div class="d-block d-md-none p-3">
        @forelse($assignments as $assign)
            @php
                $sched = $assign->schedule;
                $app = $sched?->application;
                $couple = $app?->coupleProfile;
                $rowNumber = $assignments->firstItem() + $loop->index;
            @endphp
            <div class="mobile-agenda-card">
                <div class="d-flex justify-content-between align-items-start gap-2 pb-2 mb-2 border-bottom">
                    <div>
                        <span class="text-muted small fw-bold me-1">#{{ $rowNumber }}</span>
                        <span class="fw-bold text-dark">{{ $app?->application_number ?: '-' }}</span>
                    </div>
                    <div>{!! $assign->status_badge !!}</div>
                </div>

                <div class="p-2 rounded-3 mb-2" style="background-color: #F8FAF9; border: 1px solid #E2E8F0;">
                    <div class="fw-bold text-dark small">
                        <i data-lucide="calendar" style="width: 13px; height: 13px; display: inline-block; vertical-align: -1px;" class="text-success me-1"></i>
                        {{ $sched?->scheduled_date ? \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d M Y') : '-' }}
                    </div>
                    <div class="meta-subtext mt-1">
                        <i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                        {{ $sched?->scheduled_time ? substr($sched->scheduled_time, 0, 5) : '-' }} WIB
                    </div>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <div class="meta-subtext fw-bold text-success">Calon Suami</div>
                        <div class="fw-bold text-dark small">{{ $couple?->groom_name_display ?: '-' }}</div>
                        <div class="meta-subtext">NIK: {{ $couple?->groom_nik ?: '-' }}</div>
                        <div class="meta-subtext">{{ $couple?->groom_phone ?: '-' }}</div>
                    </div>
                    <div class="col-6">
                        <div class="meta-subtext fw-bold text-success">Calon Istri</div>
                        <div class="fw-bold text-dark small">{{ $couple?->bride_name_display ?: '-' }}</div>
                        <div class="meta-subtext">NIK: {{ $couple?->bride_nik ?: '-' }}</div>
                        <div class="meta-subtext">{{ $couple?->bride_phone ?: '-' }}</div>
                    </div>
                </div>

                <div class="border-top pt-2 mb-3">
                    <div class="small fw-bold text-dark">{{ $sched?->location_name ?: '-' }}</div>
                    <div class="meta-subtext">{{ $sched?->location_address ?: '-' }}</div>
                    <div class="mt-2 small text-dark">
                        <strong>Mahar:</strong> {{ $app?->dowry_description ?: '-' }} &bull; Bahasa {{ $app?->contract_language ?: 'Indonesia' }}
                    </div>
                </div>

                <a href="{{ route('penghulu.schedules.show', $assign->id) }}" class="btn-detail-emerald w-100 py-2">
                    <i data-lucide="eye" style="width: 15px; height: 15px;"></i>
                    <span>Detail</span>
                </a>
            </div>
        @empty
            <div class="text-center py-4 text-muted">
                <i data-lucide="calendar-x" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                <p class="mb-2 small fw-semibold">Tidak Ada Agenda Penugasan</p>
                @if(request()->hasAny(['q', 'date', 'status']))
                    <a href="{{ route('penghulu.schedules') }}" class="btn btn-sm btn-outline-success">Tampilkan Semua</a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Footer Pagination -->
    <div class="table-footer-bar">
        <small class="text-muted">
            @if($assignments->total() > 0)
                Menampilkan {{ $assignments->firstItem() }}–{{ $assignments->lastItem() }} dari {{ $assignments->total() }} agenda
            @else
                Menampilkan 0 agenda
            @endif
        </small>
        @if($assignments->hasPages())
            <div>
                {{ $assignments->withQueryString()->links() }}
            </div>
        @endif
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
