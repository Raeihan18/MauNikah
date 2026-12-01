@extends('layouts.dashboard')

@section('title', 'Dashboard Verifikator')
@section('page_title', 'Dashboard Pemeriksaan Berkas')
@section('page_subtitle', 'Kelola validasi dokumen persyaratan nikah secara teliti, cepat, dan transparan.')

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
    .stat-card-danger {
        background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%);
        border: 1px solid rgba(220, 82, 82, 0.25);
    }
    .stat-card-mint {
        background: linear-gradient(135deg, #ECFDF5 0%, #D1FAE5 100%);
        border: 1px solid rgba(21, 149, 104, 0.25);
    }
    .stat-card-blue {
        background: linear-gradient(135deg, #EFF6FF 0%, #DBEAFE 100%);
        border: 1px solid rgba(37, 99, 235, 0.25);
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
</style>
@endpush

@section('content')
<!-- Welcome Banner Verifikator -->
<div class="role-welcome-banner">
    <div class="position-relative" style="z-index: 2;">
        <div class="role-badge-tag">
            <i data-lucide="shield-check" style="width: 14px; height: 14px; margin-right: 6px;"></i>
            PORTAL VERIFIKATOR KUA
        </div>
        <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.03em;">
            Pemeriksaan Dokumen &amp; Keabsahan Syarat Nikah
        </h2>
        <p class="mb-3" style="color: #F5E7C5; max-width: 720px; font-size: 0.95rem;">
            “Pastikan seluruh dokumen calon pengantin lengkap dan valid sesuai regulasi hukum pernikahan untuk menjamin kelancaran hari akad.”
        </p>
        <a href="{{ route('verifikator.applications') }}" class="btn text-dark fw-bold px-4 py-2 rounded-pill shadow-sm" style="background-color: var(--mn-gold); font-size: 0.88rem;">
            <span>Buka Antrean Pemeriksaan</span>
            <i data-lucide="arrow-right" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="ms-1"></i>
        </a>
    </div>
</div>

<!-- 4 Statistics Cards -->
<div class="row g-3 mb-4">
    <!-- Stat 1: Menunggu Pemeriksaan -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-gold">
            <div class="stat-icon-wrapper">
                <i data-lucide="clock" style="width: 22px; height: 22px; color: #D97706;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #92400E;">{{ $pendingApps }}</div>
                <div class="stat-desc">Menunggu Pemeriksaan</div>
            </div>
            <div>
                <a href="{{ route('verifikator.applications') }}" class="stat-link" style="color: #D97706;">
                    <span>Periksa Antrean</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 2: Perlu Perbaikan -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-danger">
            <div class="stat-icon-wrapper">
                <i data-lucide="alert-circle" style="width: 22px; height: 22px; color: #DC5252;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #991B1B;">{{ $revisionApps }}</div>
                <div class="stat-desc">Perlu Perbaikan Pengantin</div>
            </div>
            <div>
                <a href="{{ route('verifikator.history') }}" class="stat-link" style="color: #DC5252;">
                    <span>Lihat Catatan</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 3: Tervalidasi Lengkap -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-mint">
            <div class="stat-icon-wrapper">
                <i data-lucide="check-circle-2" style="width: 22px; height: 22px; color: #159568;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: var(--mn-primary);">{{ $verifiedApps }}</div>
                <div class="stat-desc">Tervalidasi &amp; Siap Jadwal</div>
            </div>
            <div>
                <a href="{{ route('verifikator.history') }}" class="stat-link" style="color: #159568;">
                    <span>Daftar Valid</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Stat 4: Total Riwayat -->
    <div class="col-sm-6 col-lg-3">
        <div class="stat-card stat-card-blue">
            <div class="stat-icon-wrapper">
                <i data-lucide="file-check" style="width: 22px; height: 22px; color: #2563EB;"></i>
            </div>
            <div>
                <div class="stat-number" style="color: #1E40AF;">{{ $totalDocsChecked }}</div>
                <div class="stat-desc">Total Riwayat Diperiksa</div>
            </div>
            <div>
                <a href="{{ route('verifikator.history') }}" class="stat-link" style="color: #2563EB;">
                    <span>Lihat Riwayat</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Antrean Masuk Card -->
<div class="card card-custom p-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #159568;">
                <i data-lucide="folder-check" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Antrean Berkas Pengajuan Terbaru</h5>
                <small class="text-muted">Periksa keabsahan berkas pernikahan calon pengantin</small>
            </div>
        </div>
        <a href="{{ route('verifikator.applications') }}" class="btn btn-mn-outline btn-sm">
            <span>Lihat Semua Antrean</span>
            <i data-lucide="arrow-right" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="ms-1"></i>
        </a>
    </div>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">No. Pengajuan</th>
                    <th>Nama Calon Pengantin</th>
                    <th>Rencana Tanggal</th>
                    <th>Lokasi</th>
                    <th>Kelengkapan Berkas</th>
                    <th>Status</th>
                    <th class="text-center pe-3" style="width: 115px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentApplications as $app)
                    <tr>
                        <td class="ps-3">
                            <span class="badge bg-light text-dark border px-2 py-1 fw-bold font-monospace">{{ $app->application_number }}</span>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $app->coupleProfile->groom_name }}</strong><br>
                            <small class="text-muted">&amp; {{ $app->coupleProfile->bride_name }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($app->proposed_date)->format('d M Y') }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $app->venue_type === 'di_kua' ? 'Di KUA' : 'Luar KUA' }}</span>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #EFF6FF; color: #1E40AF; border: 1px solid #BFDBFE;">
                                {{ $app->documents->count() }} Dokumen Terunggah
                            </span>
                        </td>
                        <td>{!! $app->status_badge !!}</td>
                        <td class="text-center pe-3">
                            <a href="{{ route('verifikator.applications.show', $app->id) }}" class="btn btn-sm btn-mn-primary py-1 px-3">
                                <i data-lucide="clipboard-check" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                                <span>Periksa</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i data-lucide="inbox" style="width: 38px; height: 38px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Belum ada antrean berkas pengajuan baru saat ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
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
