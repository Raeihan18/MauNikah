@extends('layouts.dashboard')

@section('title', 'Dashboard Calon Pengantin')
@section('page_title', 'Dashboard Calon Pengantin')
@section('page_subtitle', 'Kelola semua persiapan pernikahan Anda dengan mudah dan terstruktur.')

@push('styles')
<style>
    /* Welcome Banner Styling */
    .welcome-banner {
        background: linear-gradient(135deg, #063B32 0%, #0B5D46 100%);
        border-radius: 18px;
        position: relative;
        overflow: hidden;
        color: #FFFFFF;
        box-shadow: 0 10px 30px rgba(6, 59, 50, 0.18);
        border: 1px solid rgba(214, 164, 65, 0.25);
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 50%;
        height: 100%;
        background-image: url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=900&q=80');
        background-size: cover;
        background-position: center;
        mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.35) 30%, rgba(0, 0, 0, 0.95) 100%);
        -webkit-mask-image: linear-gradient(to right, transparent 0%, rgba(0, 0, 0, 0.35) 30%, rgba(0, 0, 0, 0.95) 100%);
        opacity: 0.65;
        pointer-events: none;
    }
    .welcome-banner-content {
        position: relative;
        z-index: 2;
        padding: 2.25rem 2rem;
    }
    .welcome-badge {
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
    .welcome-headline {
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.25;
        color: #FFFFFF;
        margin-bottom: 0.4rem;
    }
    .welcome-subquote {
        font-size: 0.92rem;
        color: #F5E7C5;
        opacity: 0.95;
        margin-bottom: 1.25rem;
        font-weight: 400;
    }
    .btn-welcome-action {
        background-color: var(--mn-gold);
        color: #063B32;
        font-weight: 700;
        font-size: 0.88rem;
        padding: 0.55rem 1.4rem;
        border-radius: 50px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.25s ease;
        box-shadow: 0 4px 15px rgba(214, 164, 65, 0.35);
    }
    .btn-welcome-action:hover {
        background-color: #EBD9B0;
        color: #063B32;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(214, 164, 65, 0.45);
    }

    /* Progress Tracker Card */
    .progress-card {
        background: #FFFFFF;
        border: 1px solid var(--mn-border);
        border-radius: 18px;
        padding: 1.75rem;
        box-shadow: 0 4px 20px rgba(6, 59, 50, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }
    .progress-number-display {
        font-size: 2.85rem;
        font-weight: 800;
        color: var(--mn-primary);
        line-height: 1;
        letter-spacing: -0.03em;
    }
    .progress-check-circle {
        width: 44px;
        height: 44px;
        background: var(--mn-primary);
        color: #FFFFFF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 14px rgba(6, 59, 50, 0.25);
    }
    .progress-track-bar {
        height: 10px;
        background-color: #E2E8F0;
        border-radius: 50px;
        overflow: hidden;
        margin: 1.25rem 0 1rem;
    }
    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #159568 0%, #0B5D46 100%);
        border-radius: 50px;
        transition: width 0.6s ease;
    }
    .progress-status-box {
        background: #ECFDF5;
        border: 1px solid #A7F3D0;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 0.82rem;
        color: #065F46;
        font-weight: 600;
    }

    /* Stepper Component */
    .stepper-wrapper {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 0.5rem;
    }
    .stepper-container {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0.5rem 0;
        min-width: 500px;
    }
    .stepper-track-line {
        position: absolute;
        top: 20px;
        left: 5%;
        right: 5%;
        height: 3px;
        background-color: #E2E8F0;
        z-index: 1;
    }
    .stepper-track-progress {
        position: absolute;
        top: 20px;
        left: 5%;
        height: 3px;
        background-color: var(--mn-success);
        z-index: 2;
        transition: width 0.4s ease;
    }
    .stepper-step {
        position: relative;
        z-index: 3;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 18%;
        text-align: center;
    }
    .stepper-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #FFFFFF;
        border: 2px solid #CBD5E1;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.88rem;
        color: #64748B;
        transition: all 0.25s ease;
        margin-bottom: 0.65rem;
    }
    .stepper-step.completed .stepper-circle {
        background: var(--mn-primary);
        border-color: var(--mn-primary);
        color: #FFFFFF;
        box-shadow: 0 4px 12px rgba(6, 59, 50, 0.25);
    }
    .stepper-step.active .stepper-circle {
        background: var(--mn-secondary);
        border-color: var(--mn-gold);
        color: #FFFFFF;
        box-shadow: 0 4px 14px rgba(11, 93, 70, 0.3);
    }
    .stepper-label {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--mn-text-secondary);
        line-height: 1.3;
    }
    .stepper-step.completed .stepper-label,
    .stepper-step.active .stepper-label {
        color: var(--mn-text-primary);
        font-weight: 700;
    }

    /* 4 Statistics Cards */
    .stat-card {
        border-radius: 16px;
        padding: 1.25rem 1.15rem;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        position: relative;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(6, 59, 50, 0.08);
    }
    .stat-card-mint {
        background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        border: 1px solid rgba(21, 149, 104, 0.22);
    }
    .stat-card-blue {
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid rgba(37, 99, 235, 0.22);
    }
    .stat-card-purple {
        background: linear-gradient(135deg, #FAF5FF 0%, #EDE9FE 100%);
        border: 1px solid rgba(124, 58, 237, 0.22);
    }
    .stat-card-gold {
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
        border: 1px solid rgba(217, 119, 6, 0.22);
    }
    .stat-icon-wrapper {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.85rem;
    }
    .stat-number {
        font-size: 2.1rem;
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

    /* Process Timeline in Status Pengajuan Card */
    .timeline-node {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
        width: 25%;
    }
    .timeline-node-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        z-index: 2;
    }
    .timeline-node-circle.done {
        background: #159568;
        color: #FFFFFF;
        box-shadow: 0 4px 10px rgba(21, 149, 104, 0.3);
    }
    .timeline-node-circle.current {
        background: #2563EB;
        color: #FFFFFF;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3);
    }
    .timeline-node-circle.upcoming {
        background: #E2E8F0;
        color: #64748B;
    }

    /* Schedule Announcement Banner */
    .schedule-banner-box {
        background: #FEF9C3;
        border: 1px solid #FDE047;
        border-radius: 14px;
        padding: 1.15rem 1.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    /* Digital Invitation Card Visual */
    .invitation-visual-card {
        background: radial-gradient(circle at 50% 50%, #FFFDF9 0%, #F5EFE6 100%);
        border: 1px solid rgba(214, 164, 65, 0.3);
        border-radius: 16px;
        padding: 1.75rem 1.25rem;
        text-align: center;
        position: relative;
        overflow: hidden;
        margin: 1rem 0;
    }
    .invitation-visual-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(circle at 10% 20%, rgba(214, 164, 65, 0.08) 0%, transparent 40%),
                          radial-gradient(circle at 90% 80%, rgba(6, 59, 50, 0.05) 0%, transparent 40%);
        pointer-events: none;
    }

    /* Notification Items */
    .notif-list-item {
        display: flex;
        align-items: center;
        padding: 0.85rem 0.5rem;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none;
        color: var(--mn-text-primary);
        border-radius: 10px;
        transition: all 0.2s ease;
    }
    .notif-list-item:last-child {
        border-bottom: none;
    }
    .notif-list-item:hover {
        background-color: #F8FAF9;
        transform: translateX(3px);
    }
    .notif-item-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.85rem;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<!-- Top Section: Welcome Banner (8 Cols) & Progres Persiapan (4 Cols) -->
<div class="row g-4 mb-4">
    <!-- Welcome Banner (Col 8) -->
    <div class="col-lg-8">
        <div class="welcome-banner h-100">
            <div class="welcome-banner-content">
                <div class="welcome-badge">
                    <i data-lucide="sparkles" style="width: 14px; height: 14px; margin-right: 6px;"></i>
                    SELAMAT DATANG DI MAUNIKAH
                </div>
                <h1 class="welcome-headline">
                    Langkah awal menuju<br>keluarga sakinah
                </h1>
                <p class="welcome-subquote">
                    “Bersama MauNikah, wujudkan pernikahan impian Anda.”
                </p>
                <div>
                    <a href="{{ route('public.guides') }}" class="btn-welcome-action">
                        <span>Pelajari Lebih Lanjut</span>
                        <i data-lucide="arrow-right" style="width: 16px; height: 16px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Progres Persiapan Card (Col 4) -->
    <div class="col-lg-4">
        <div class="progress-card">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">Progres Persiapan</h6>
                    <div class="d-flex align-items-baseline">
                        <span class="progress-number-display">{{ $progress }}%</span>
                        <span class="text-muted fw-semibold ms-2">Selesai</span>
                    </div>
                </div>
                <div class="progress-check-circle">
                    <i data-lucide="{{ $progress >= 100 ? 'check' : 'hourglass' }}" style="width: 22px; height: 22px; stroke-width: 2.8;"></i>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="progress-track-bar">
                <div class="progress-bar-fill" style="width: {{ $progress }}%;"></div>
            </div>

            <!-- Status Alert Box -->
            <div class="progress-status-box">
                <div class="d-flex align-items-center">
                    <i data-lucide="check-circle" style="width: 18px; height: 18px; margin-right: 8px; flex-shrink: 0;" class="text-success"></i>
                    <span class="small">
                        @if($progress >= 100)
                            Selamat! Semua tahap persiapan sudah selesai.
                        @elseif($isVerified)
                            Dokumen terverifikasi! Menunggu jadwal resmi KUA.
                        @elseif($isDocsComplete)
                            Berkas lengkap! Sedang ditinjau verifikator.
                        @elseif($hasApplication)
                            Lengkapi upload berkas persyaratan nikah.
                        @else
                            Isi biodata kedua mempelai untuk memulai.
                        @endif
                    </span>
                </div>
                <span class="fs-5 ms-1">🎉</span>
            </div>
        </div>
    </div>
</div>

<!-- Main Section: Tahapan, Statistik, & Status (Full Width) -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <!-- 1. Tahapan Persiapan Pernikahan Stepper Card -->
        <div class="card card-custom p-4 mb-4" id="tahapan">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #E8F5E9; color: var(--mn-primary);">
                        <i data-lucide="clipboard-check" style="width: 20px; height: 20px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Tahapan Persiapan Pernikahan</h5>
                </div>
                <a href="{{ route('pengantin.documents') }}" class="text-decoration-none small fw-bold" style="color: var(--mn-secondary);">
                    Lihat Detail <i data-lucide="arrow-right" style="width: 14px; height: 14px;" class="ms-1"></i>
                </a>
            </div>

            <!-- Horizontal Stepper -->
            @php
                // Calculate progress line percentage for stepper
                $stepCount = 0;
                if($hasFilledProfile) $stepCount++;
                if($hasApplication) $stepCount++;
                if($isDocsComplete) $stepCount++;
                if($isVerified) $stepCount++;
                if($hasSchedule) $stepCount++;
                $stepperWidth = max(5, min(100, ($stepCount - 1) * 25));
            @endphp
            <div class="stepper-wrapper">
                <div class="stepper-container">
                    <div class="stepper-track-line"></div>
                    <div class="stepper-track-progress" style="width: {{ $stepperWidth }}%;"></div>

                <!-- Step 1: Data Mempelai -->
                <div class="stepper-step {{ $hasFilledProfile ? 'completed' : 'active' }}">
                    <div class="stepper-circle">
                        @if($hasFilledProfile)
                            <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                        @else
                            1
                        @endif
                    </div>
                    <span class="stepper-label">Data Mempelai</span>
                </div>

                <!-- Step 2: Rencana Akad -->
                <div class="stepper-step {{ $hasApplication ? 'completed' : ($hasFilledProfile ? 'active' : '') }}">
                    <div class="stepper-circle">
                        @if($hasApplication)
                            <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                        @else
                            2
                        @endif
                    </div>
                    <span class="stepper-label">Rencana Akad</span>
                </div>

                <!-- Step 3: Upload Berkas -->
                <div class="stepper-step {{ $isDocsComplete ? 'completed' : ($hasApplication ? 'active' : '') }}">
                    <div class="stepper-circle">
                        @if($isDocsComplete)
                            <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                        @else
                            3
                        @endif
                    </div>
                    <span class="stepper-label">Upload Berkas</span>
                </div>

                <!-- Step 4: Verifikasi KUA -->
                <div class="stepper-step {{ $isVerified ? 'completed' : ($isDocsComplete ? 'active' : '') }}">
                    <div class="stepper-circle">
                        @if($isVerified)
                            <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                        @else
                            4
                        @endif
                    </div>
                    <span class="stepper-label">Verifikasi KUA</span>
                </div>

                <!-- Step 5: Jadwal & Penghulu -->
                <div class="stepper-step {{ $hasSchedule ? 'completed' : ($isVerified ? 'active' : '') }}">
                    <div class="stepper-circle">
                        @if($hasSchedule)
                            <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                        @else
                            5
                        @endif
                    </div>
                    <span class="stepper-label">Jadwal & Penghulu</span>
                </div>
            </div>
        </div>
        </div>

        <!-- 2. Four Statistics Cards -->
        <div class="row g-3 mb-4">
            <!-- Stat 1: Syarat Wajib -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-mint">
                    <div class="stat-icon-wrapper">
                        <i data-lucide="file-text" style="width: 22px; height: 22px; color: #159568;"></i>
                    </div>
                    <div>
                        <div class="stat-number" style="color: var(--mn-primary);">{{ $totalRequirements }}</div>
                        <div class="stat-desc">Dokumen Persyaratan</div>
                    </div>
                    <div>
                        <a href="{{ route('pengantin.documents') }}" class="stat-link" style="color: #159568;">
                            <span>Lihat Detail</span>
                            <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stat 2: Berkas Terunggah -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-blue">
                    <div class="stat-icon-wrapper">
                        <i data-lucide="check" style="width: 22px; height: 22px; color: #2563EB; stroke-width: 3;"></i>
                    </div>
                    <div>
                        <div class="stat-number" style="color: #1E40AF;">{{ $uploadedDocsCount }}</div>
                        <div class="stat-desc">Dari {{ $totalRequirements }} Dokumen</div>
                    </div>
                    <div>
                        <a href="{{ route('pengantin.documents') }}" class="stat-link" style="color: #2563EB;">
                            <span>Upload Berkas</span>
                            <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stat 3: Tervalidasi -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-purple">
                    <div class="stat-icon-wrapper">
                        <i data-lucide="clock" style="width: 22px; height: 22px; color: #7C3AED;"></i>
                    </div>
                    <div>
                        <div class="stat-number" style="color: #5B21B6;">{{ $approvedDocsCount }}</div>
                        <div class="stat-desc">Disetujui Petugas</div>
                    </div>
                    <div>
                        <a href="{{ route('pengantin.documents') }}" class="stat-link" style="color: #7C3AED;">
                            <span>Lihat Status</span>
                            <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stat 4: Jadwal Akad -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="stat-card stat-card-gold">
                    <div class="stat-icon-wrapper">
                        <i data-lucide="calendar" style="width: 22px; height: 22px; color: #D97706;"></i>
                    </div>
                    <div>
                        <div class="stat-number" style="color: #92400E;">{{ $hasSchedule ? '1' : ($hasApplication ? '1' : '0') }}</div>
                        <div class="stat-desc">Jadwal Akad</div>
                    </div>
                    <div>
                        <a href="{{ route('pengantin.application') }}" class="stat-link" style="color: #D97706;">
                            <span>Lihat Jadwal</span>
                            <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Status Pengajuan Nikah Card with 4-Step Timeline & Schedule Announcement -->
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #D97706;">
                        <i data-lucide="file-check-2" style="width: 20px; height: 20px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Status Pengajuan Nikah</h5>
                </div>
                <div>
                    @if($application)
                        @if($isVerified || $hasSchedule)
                            <span class="badge" style="background-color: #D1FAE5; color: #065F46; border: 1px solid #10B981; border-radius: 50px; font-weight: 700; padding: 0.45rem 1rem;">
                                <i data-lucide="check-circle-2" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i> Terverifikasi KUA
                            </span>
                        @elseif($application->status === 'in_review')
                            <span class="badge" style="background-color: #FEF3C7; color: #92400E; border: 1px solid #F59E0B; border-radius: 50px; font-weight: 700; padding: 0.45rem 1rem;">
                                <i data-lucide="clock" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i> Sedang Diverifikasi
                            </span>
                        @else
                            {!! $application->status_badge !!}
                        @endif
                    @else
                        <span class="badge bg-secondary rounded-pill px-3 py-2">Belum Mengajukan</span>
                    @endif
                </div>
            </div>

            <!-- 4-Stage Horizontal Process Timeline -->
            <div class="position-relative py-3 mb-4">
                <div style="position: absolute; top: 38px; left: 10%; right: 10%; height: 3px; background-color: #E2E8F0; z-index: 1;"></div>
                <div style="position: absolute; top: 38px; left: 10%; width: {{ $isVerified ? '66%' : ($isDocsComplete ? '40%' : '15%') }}; height: 3px; background-color: var(--mn-success); z-index: 2;"></div>

                <div class="d-flex justify-content-between position-relative" style="z-index: 3;">
                    <!-- Timeline Node 1: Pengajuan -->
                    <div class="timeline-node">
                        <div class="timeline-node-circle {{ $application ? 'done' : 'upcoming' }}">
                            @if($application)
                                <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                            @else
                                1
                            @endif
                        </div>
                        <h6 class="fw-bold mb-0 text-dark small">Pengajuan</h6>
                        <small class="text-muted" style="font-size: 0.72rem;">{{ $application ? '(' . $application->application_number . ')' : '(Belum Ada)' }}</small>
                        <small class="text-secondary" style="font-size: 0.7rem;">{{ $application ? \Carbon\Carbon::parse($application->submitted_at ?? $application->created_at)->format('d M Y') : 'Belum Diajukan' }}</small>
                    </div>

                    <!-- Timeline Node 2: Verifikasi Dokumen -->
                    <div class="timeline-node">
                        <div class="timeline-node-circle {{ $isDocsComplete || $isVerified ? 'done' : ($application ? 'current' : 'upcoming') }}">
                            @if($isDocsComplete || $isVerified)
                                <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                            @elseif($application)
                                <i data-lucide="clock" style="width: 18px; height: 18px;"></i>
                            @else
                                2
                            @endif
                        </div>
                        <h6 class="fw-bold mb-0 text-dark small">Verifikasi Dokumen</h6>
                        <small class="text-secondary" style="font-size: 0.7rem;">
                            {{ $application && $application->verified_at ? \Carbon\Carbon::parse($application->verified_at)->format('d M Y') : '-' }}
                        </small>
                    </div>

                    <!-- Timeline Node 3: Proses di KUA -->
                    <div class="timeline-node">
                        <div class="timeline-node-circle {{ $isVerified ? 'done' : ($application ? 'current' : 'upcoming') }}">
                            @if($isVerified)
                                <i data-lucide="check" style="width: 18px; height: 18px;"></i>
                            @elseif($application)
                                <i data-lucide="clock" style="width: 18px; height: 18px;"></i>
                            @else
                                3
                            @endif
                        </div>
                        <h6 class="fw-bold mb-0 text-dark small">Proses di KUA</h6>
                        <small class="{{ $isVerified ? 'text-success fw-bold' : ($application ? 'text-primary fw-semibold' : 'text-muted') }}" style="font-size: 0.7rem;">
                            {{ $isVerified ? 'Selesai' : ($application ? 'Dalam Proses' : 'Menunggu') }}
                        </small>
                    </div>

                    <!-- Timeline Node 4: Akad Nikah -->
                    <div class="timeline-node">
                        <div class="timeline-node-circle {{ $hasSchedule ? 'done' : 'upcoming' }}">
                            @if($hasSchedule)
                                <i data-lucide="check" style="width: 18px; height: 18px; stroke-width: 3;"></i>
                            @else
                                4
                            @endif
                        </div>
                        <h6 class="fw-bold mb-0 text-dark small">Akad Nikah</h6>
                        <small class="text-secondary" style="font-size: 0.7rem;">
                            {{ $hasSchedule ? 'Jadwal Siap' : 'Menunggu Jadwal' }}
                        </small>
                    </div>
                </div>
            </div>

            <!-- Notification Announcement Banner -->
            <div class="schedule-banner-box">
                <div class="d-flex align-items-center gap-3">
                    <div class="p-2 rounded-circle" style="background-color: {{ $hasSchedule ? '#FEF08A' : ($hasApplication ? '#DBEAFE' : '#ECFDF5') }}; color: {{ $hasSchedule ? '#854D0E' : ($hasApplication ? '#1E40AF' : '#065F46') }}; flex-shrink: 0;">
                        <i data-lucide="{{ $hasSchedule ? 'volume-2' : ($hasApplication ? 'clock' : 'sparkles') }}" style="width: 22px; height: 22px;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1 text-dark" style="font-size: 0.95rem;">
                            @if($application && $application->schedule)
                                Jadwal Resmi & Penghulu Telah Ditetapkan!
                            @elseif($application)
                                Rencana Akad Telah Disimpan (Menunggu Verifikasi KUA)
                            @else
                                Mulai Persiapan Pernikahan Anda
                            @endif
                        </h6>
                        <p class="mb-0 text-muted small">
                            @if($application && $application->schedule)
                                Akad akan dilaksanakan pada <strong>{{ \Carbon\Carbon::parse($application->schedule->scheduled_date)->translatedFormat('d F Y') }}</strong> pukul <strong>{{ substr($application->schedule->scheduled_time, 0, 5) }} WIB</strong> di <strong>{{ $application->schedule->location_name }}</strong>.
                                @if($application->schedule->assignment && $application->schedule->assignment->officiant)
                                    <span class="d-block mt-1 text-dark">Penghulu Bertugas: <strong>{{ $application->schedule->assignment->officiant->user->name }}</strong> (NIP: {{ $application->schedule->assignment->officiant->nip }})</span>
                                @endif
                            @elseif($application)
                                Akad direncanakan pada <strong>{{ \Carbon\Carbon::parse($application->proposed_date)->translatedFormat('d F Y') }}</strong> pukul <strong>{{ substr($application->proposed_time, 0, 5) }} WIB</strong> di <strong>{{ $application->venue_address ?: 'KUA' }}</strong>.
                            @else
                                Silakan lengkapi <strong>Data Kedua Mempelai</strong> dan tentukan <strong>Rencana Akad & Lokasi</strong> untuk memulai pendaftaran nikah resmi.
                            @endif
                        </p>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    @if($application)
                        <a href="{{ route('pengantin.application') }}" class="btn text-white px-3 py-2 fw-bold small" style="background-color: var(--mn-primary); border-radius: 8px;">
                            Lihat Detail <i data-lucide="arrow-right" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;"></i>
                        </a>
                    @else
                        <a href="{{ route('pengantin.profile') }}" class="btn text-white px-3 py-2 fw-bold small" style="background-color: var(--mn-primary); border-radius: 8px;">
                            Isi Biodata <i data-lucide="arrow-right" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Section (Side-by-Side): Undangan Digital Saya & Notifikasi Terbaru -->
<div class="row g-4">
    <!-- Left Column (6 Cols): Undangan Digital Saya Card -->
    <div class="col-md-6">
        <div class="card card-custom p-4 h-100 d-flex flex-column justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #159568;">
                        <i data-lucide="mail" style="width: 20px; height: 20px;"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Undangan Digital Saya</h5>
                    </div>
                </div>
                <p class="text-muted small mb-2">Bagikan undangan pernikahan Anda secara online dengan mudah.</p>

                <!-- Elegant Wedding Visual Frame with Floral & Mosque Silhouette -->
                <div class="invitation-visual-card">
                    <div class="d-flex justify-content-center mb-2">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#D6A441" stroke-width="1.5">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                        </svg>
                    </div>
                    <h5 class="fw-bold text-dark mb-1" style="font-family: 'Plus Jakarta Sans', sans-serif;">
                        @if(!empty($profile->groom_name) || !empty($profile->bride_name))
                            {{ $profile->groom_nickname ?: ($profile->groom_name ? Str::words($profile->groom_name, 1, '') : 'Mempelai Pria') }} & {{ $profile->bride_nickname ?: ($profile->bride_name ? Str::words($profile->bride_name, 1, '') : 'Mempelai Wanita') }}
                        @else
                            <span class="text-muted fw-normal" style="font-size: 0.9rem;">Belum Diisi</span>
                        @endif
                    </h5>
                    <small class="text-muted d-block mb-2">The Wedding Celebration</small>
                    
                    @if($invitation && $invitation->is_published)
                        <div class="bg-white p-2 rounded-pill border small text-truncate mx-auto mb-2" style="max-width: 340px; font-size: 0.76rem;">
                            <i data-lucide="link" style="width: 12px; height: 12px; display: inline-block; vertical-align: -1px; color: var(--mn-gold);"></i>
                            <a href="{{ route('invitation.show', $invitation->slug) }}" target="_blank" class="text-dark fw-bold text-decoration-none">
                                {{ url('/undangan/' . $invitation->slug) }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Manage / Create Button -->
            <div class="mt-3">
                <a href="{{ route('pengantin.invitation') }}" class="btn w-100 text-white fw-bold py-2 shadow-sm" style="background-color: var(--mn-primary); border-radius: 50px; font-size: 0.9rem;">
                    Kelola Undangan <i data-lucide="arrow-right" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Right Column (6 Cols): Notifikasi Terbaru Card -->
    <div class="col-md-6">
        <div class="card card-custom p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #FFFBEB; color: #D97706;">
                        <i data-lucide="bell" style="width: 18px; height: 18px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.05rem;">Notifikasi Terbaru</h5>
                </div>
                <a href="{{ route('pengantin.notifications') }}" class="text-decoration-none small fw-bold" style="color: var(--mn-secondary);">
                    Lihat Semua <i data-lucide="arrow-right" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;"></i>
                </a>
            </div>

            <!-- Notification Items List -->
            <div class="d-flex flex-column">
                @forelse($notifications as $notif)
                    <a href="{{ route('pengantin.notifications') }}" class="notif-list-item">
                        <div class="notif-item-icon" style="background-color: {{ $notif->type === 'success' ? '#D1FAE5' : ($notif->type === 'info' ? '#DBEAFE' : '#FEF3C7') }}; color: {{ $notif->type === 'success' ? '#159568' : ($notif->type === 'info' ? '#2563EB' : '#D97706') }};">
                            @if($notif->type === 'success')
                                <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                            @elseif($notif->type === 'info')
                                <i data-lucide="info" style="width: 18px; height: 18px;"></i>
                            @else
                                <i data-lucide="bell" style="width: 18px; height: 18px;"></i>
                            @endif
                        </div>
                        <div class="flex-grow-1 overflow-hidden me-2">
                            <h6 class="fw-bold mb-0 text-dark small text-truncate">{{ $notif->title }}</h6>
                            <small class="text-muted d-block text-truncate" style="font-size: 0.74rem;">{{ $notif->created_at->format('d F Y • H:i') }}</small>
                        </div>
                        <i data-lucide="chevron-right" style="width: 16px; height: 16px; color: #CBD5E1;" class="flex-shrink-0"></i>
                    </a>
                @empty
                    <div class="text-center py-4 text-muted small">
                        <i data-lucide="bell-off" style="width: 32px; height: 32px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                        <p class="mb-0">Belum ada notifikasi baru.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Refresh Lucide Icons after template render
    document.addEventListener("DOMContentLoaded", function() {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush
