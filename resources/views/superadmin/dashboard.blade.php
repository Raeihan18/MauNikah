@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin')
@section('page_title', 'Dashboard Master Pengawasan & Tata Kelola Sistem')
@section('page_subtitle', 'Pusat pengawasan komprehensif administrasi pernikahan, monitoring jadwal akad terpusat lintas KUA, dan kinerja penghulu.')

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
        padding: 1.25rem 1.15rem;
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
    .stat-card-gold {
        background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%);
        border: 1px solid rgba(217, 119, 6, 0.25);
    }
    .stat-icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #FFFFFF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
    }
    .stat-number {
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.03em;
        margin-bottom: 0.35rem;
    }
    .stat-desc {
        font-size: 0.78rem;
        color: var(--mn-text-secondary);
        font-weight: 600;
        margin-bottom: 0.75rem;
    }
</style>
@endpush

@section('content')
<!-- Welcome Banner Super Admin -->
<div class="role-welcome-banner">
    <div class="position-relative" style="z-index: 2;">
        <div class="role-badge-tag">
            <i data-lucide="shield-check" style="width: 14px; height: 14px; margin-right: 6px;"></i>
            PORTAL MASTER SUPER ADMINISTRATOR
        </div>
        <h2 class="fw-bold text-white mb-2" style="letter-spacing: -0.03em;">
            Pusat Pengawasan Terpadu &amp; Sinkronisasi Seluruh Peran
        </h2>
        <p class="mb-3" style="color: #F5E7C5; max-width: 780px; font-size: 0.95rem;">
            Memantau integrasi data pernikahan end-to-end: mulai dari pendaftaran calon pengantin, validasi dokumen verifikator, penetapan jadwal Admin KUA, hingga pelaksanaan ijab qabul oleh penghulu.
        </p>
    </div>
</div>

<!-- 1. STATISTIK PENGAJUAN PERNIKAHAN (Section F.1) -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
            <i data-lucide="bar-chart-3" style="width: 20px; height: 20px;"></i>
        </div>
        <div>
            <h5 class="fw-bold mb-0 text-dark">Statistik Alur Pengajuan Administrasi Pernikahan</h5>
            <small class="text-muted">Status perkembangan seluruh berkas pengajuan pernikahan di sistem MauNikah</small>
        </div>
    </div>

    <div class="row g-3">
        <!-- Total -->
        <div class="col-6 col-md-3">
            <div class="stat-card stat-card-blue">
                <div class="stat-icon-wrapper">
                    <i data-lucide="folder" style="width: 20px; height: 20px; color: #2563EB;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #1E40AF;">{{ $appStats['total'] }}</div>
                    <div class="stat-desc">Total Pengajuan</div>
                </div>
            </div>
        </div>
        <!-- Baru Diajukan -->
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #F0FDF4 0%, #DCFCE7 100%); border: 1px solid rgba(34, 197, 94, 0.3);">
                <div class="stat-icon-wrapper">
                    <i data-lucide="inbox" style="width: 20px; height: 20px; color: #16A34A;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #15803D;">{{ $appStats['new'] }}</div>
                    <div class="stat-desc">Pengajuan Baru Masuk</div>
                </div>
            </div>
        </div>
        <!-- Sedang Diverifikasi -->
        <div class="col-6 col-md-3">
            <div class="stat-card stat-card-gold">
                <div class="stat-icon-wrapper">
                    <i data-lucide="file-search" style="width: 20px; height: 20px; color: #D97706;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #92400E;">{{ $appStats['in_review'] }}</div>
                    <div class="stat-desc">Sedang Diverifikasi</div>
                </div>
            </div>
        </div>
        <!-- Perlu Revisi -->
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #FEF2F2 0%, #FEE2E2 100%); border: 1px solid rgba(239, 68, 68, 0.3);">
                <div class="stat-icon-wrapper">
                    <i data-lucide="alert-circle" style="width: 20px; height: 20px; color: #DC2626;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #B91C1C;">{{ $appStats['revision_needed'] }}</div>
                    <div class="stat-desc">Perlu Revisi Calon Pengantin</div>
                </div>
            </div>
        </div>
        <!-- Tervalidasi Lengkap -->
        <div class="col-6 col-md-3">
            <div class="stat-card stat-card-mint">
                <div class="stat-icon-wrapper">
                    <i data-lucide="check-circle" style="width: 20px; height: 20px; color: #059669;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #047857;">{{ $appStats['verified'] }}</div>
                    <div class="stat-desc">Dokumen Tervalidasi</div>
                </div>
            </div>
        </div>
        <!-- Menunggu Penjadwalan -->
        <div class="col-6 col-md-3">
            <div class="stat-card stat-card-purple">
                <div class="stat-icon-wrapper">
                    <i data-lucide="calendar-clock" style="width: 20px; height: 20px; color: #7C3AED;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #5B21B6;">{{ $appStats['waiting_schedule'] }}</div>
                    <div class="stat-desc">Menunggu Penjadwalan KUA</div>
                </div>
            </div>
        </div>
        <!-- Sudah Terjadwal -->
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #ECFEFF 0%, #CFFAFE 100%); border: 1px solid rgba(6, 182, 212, 0.3);">
                <div class="stat-icon-wrapper">
                    <i data-lucide="calendar-check" style="width: 20px; height: 20px; color: #0891B2;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #0E7490;">{{ $appStats['scheduled'] }}</div>
                    <div class="stat-desc">Akad Sudah Terjadwal</div>
                </div>
            </div>
        </div>
        <!-- Selesai Akad -->
        <div class="col-6 col-md-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #ECFDF5 0%, #A7F3D0 100%); border: 1px solid rgba(16, 185, 129, 0.35);">
                <div class="stat-icon-wrapper">
                    <i data-lucide="award" style="width: 20px; height: 20px; color: #047857;"></i>
                </div>
                <div>
                    <div class="stat-number" style="color: #064E3B;">{{ $appStats['completed'] }}</div>
                    <div class="stat-desc">Akad Selesai Terlaksana</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. MONITORING JADWAL AKAD NIKAH (Section F.2) -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                <i data-lucide="calendar" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Monitoring Jadwal Akad Terpusat</h5>
                <small class="text-muted">Pantau sinkronisasi jadwal nikah, lokasi, penghulu yang bertugas, dan status eksekusi akad</small>
            </div>
        </div>
    </div>

    <!-- Filter Jadwal Super Admin -->
    <form method="GET" action="{{ route('superadmin.dashboard') }}" class="row g-3 align-items-end mb-4 p-3 rounded-3" style="background: #F8FAF9; border: 1px solid var(--mn-border);">
        <div class="col-12 col-md-4">
            <label class="form-label small fw-bold text-dark mb-1">Cari Jadwal / Pengajuan</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i data-lucide="search" style="width: 15px; height: 15px; color: #94A3B8;"></i></span>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control border-start-0" placeholder="No. Registrasi, Mempelai, NIK...">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-bold text-dark mb-1">Tanggal Akad</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label small fw-bold text-dark mb-1">Status Akad</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                <option value="ready" {{ request('status') === 'ready' ? 'selected' : '' }}>Siap Akad</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Berlangsung</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="rescheduled" {{ request('status') === 'rescheduled' ? 'selected' : '' }}>Dijadwalkan Ulang</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div class="col-12 col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-mn-primary flex-fill d-inline-flex align-items-center justify-content-center gap-1 fw-bold">
                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                <span>Cari</span>
            </button>
            <a href="{{ route('superadmin.dashboard') }}" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center" title="Reset">
                <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
            </a>
        </div>
    </form>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">No. Registrasi &amp; Tanggal</th>
                    <th>Calon Suami</th>
                    <th>Calon Istri</th>
                    <th>Lokasi &amp; Alamat</th>
                    <th>KUA Terkait</th>
                    <th>Penghulu Bertugas</th>
                    <th>Status Penugasan</th>
                    <th class="pe-3">Status Akad</th>
                </tr>
            </thead>
            <tbody>
                @forelse($monitoredSchedules as $sched)
                    <tr>
                        <td class="ps-3 th-nowrap">
                            <span class="badge" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #10B981; font-weight: 700;">
                                {{ $sched->application?->application_number ?: '-' }}
                            </span>
                            <div class="mt-1 fw-bold text-dark">
                                {{ \Carbon\Carbon::parse($sched->scheduled_date)->format('d F Y') }}
                            </div>
                            <small class="text-muted">
                                <i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block;"></i>
                                Pukul {{ substr($sched->scheduled_time, 0, 5) }} WIB
                            </small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $sched->application?->coupleProfile?->groom_name_display }}</strong><br>
                            <small class="text-muted">NIK: {{ $sched->application?->coupleProfile?->groom_nik ?: '-' }}</small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $sched->application?->coupleProfile?->bride_name_display }}</strong><br>
                            <small class="text-muted">NIK: {{ $sched->application?->coupleProfile?->bride_nik ?: '-' }}</small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $sched->location_name }}</strong><br>
                            <small class="text-muted" title="{{ $sched->location_address }}">{{ Str::limit($sched->location_address, 35) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ $sched->assignment?->officiant?->assigned_kua ?: 'KUA Kecamatan' }}
                            </span>
                        </td>
                        <td>
                            @if($sched->assignment && $sched->assignment->officiant)
                                <strong class="text-dark">{{ $sched->assignment->officiant->user->name }}</strong><br>
                                <small class="text-muted">NIP: {{ $sched->assignment->officiant->nip }}</small>
                            @else
                                <span class="badge bg-warning text-dark">Belum Ditugaskan</span>
                            @endif
                        </td>
                        <td>
                            @if($sched->assignment)
                                {!! $sched->assignment->status_badge !!}
                            @else
                                -
                            @endif
                        </td>
                        <td class="pe-3">
                            {!! $sched->status_badge !!}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i data-lucide="calendar-x" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Tidak ada jadwal pernikahan yang ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $monitoredSchedules->links() }}
    </div>
</div>

<!-- 3. MONITORING BEBAN KERJA PENGHULU (Section F.3) -->
<div class="card card-custom p-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
        <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #92400E;">
            <i data-lucide="award" style="width: 20px; height: 20px;"></i>
        </div>
        <div>
            <h5 class="fw-bold mb-0 text-dark">Monitoring Beban Kerja &amp; Kesiapan Penghulu</h5>
            <small class="text-muted">Pantau penugasan, kesiapan memimpin akad, dan riwayat tugas penghulu lintas KUA</small>
        </div>
    </div>

    <div class="mn-emerald-table-box table-responsive">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">Nama Penghulu &amp; NIP</th>
                    <th>KUA Penugasan</th>
                    <th class="text-center">Total Ditugaskan</th>
                    <th class="text-center">Jadwal Mendatang</th>
                    <th class="text-center">Menunggu Respon</th>
                    <th class="text-center">Siap / Dikonfirmasi</th>
                    <th class="text-center">Selesai Memandu</th>
                    <th class="pe-3 text-center">Ketersediaan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($officiantMonitoring as $offMon)
                    <tr>
                        <td class="ps-3">
                            <strong class="text-dark">{{ $offMon->name }}</strong><br>
                            <small class="text-muted">NIP: {{ $offMon->nip }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $offMon->assigned_kua }}</span>
                        </td>
                        <td class="text-center">
                            <span class="fw-bold text-dark">{{ $offMon->total_assigned }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge" style="background-color: #DBEAFE; color: #1E40AF; font-weight: 700;">{{ $offMon->upcoming_count }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge" style="background-color: #FEF3C7; color: #92400E; font-weight: 700;">{{ $offMon->pending_confirm }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge" style="background-color: #D1FAE5; color: #065F46; font-weight: 700;">{{ $offMon->ready_count }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge" style="background-color: #ECFDF5; color: #047857; font-weight: 700;">{{ $offMon->completed_count }}</span>
                        </td>
                        <td class="pe-3 text-center">
                            @if($offMon->is_available)
                                <span class="badge bg-success">Tersedia</span>
                            @else
                                <span class="badge bg-secondary">Cuti / Nonaktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data penghulu terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- 4. RINGKASAN LOG AUDIT SISTEM -->
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-custom p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #159568;">
                        <i data-lucide="activity" style="width: 18px; height: 18px;"></i>
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">Audit Log Aktivitas Terkini</h5>
                </div>
                <a href="{{ route('superadmin.logs') }}" class="btn btn-mn-outline btn-sm">Lihat Seluruh Log</a>
            </div>

            <div class="mn-emerald-table-box table-responsive">
                <table class="table table-hover align-middle mb-0 small table-mn-emerald">
                    <thead>
                        <tr>
                            <th class="ps-3">Waktu</th>
                            <th>Pengguna</th>
                            <th>Aksi &amp; Modul</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['recent_logs'] as $log)
                            <tr>
                                <td class="ps-3 th-nowrap text-muted" style="font-size: 0.75rem;">
                                    {{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}
                                </td>
                                <td class="th-nowrap">
                                    <strong class="text-dark">{{ $log->user?->name ?: 'System' }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $log->module }}</span>
                                </td>
                                <td>
                                    <small class="text-secondary">{{ Str::limit($log->description, 50) }}</small>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Quick Shortcuts Super Admin -->
    <div class="col-lg-4">
        <div class="card card-custom p-4 h-100">
            <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark">
                <i data-lucide="sliders" style="width: 18px; height: 18px; display: inline-block; vertical-align: -2px;" class="me-1 text-mn-gold"></i>
                Kelola Parameter Master
            </h6>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('superadmin.users') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="users" style="width: 16px; height: 16px; color: #2563EB;"></i>
                        <span class="small fw-semibold">Kelola Akun Pengguna</span>
                    </div>
                    <i data-lucide="chevron-right" style="width: 16px; height: 16px; color: #94A3B8;"></i>
                </a>
                <a href="{{ route('superadmin.roles') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="shield" style="width: 16px; height: 16px; color: #7C3AED;"></i>
                        <span class="small fw-semibold">Otorisasi &amp; Role RBAC</span>
                    </div>
                    <i data-lucide="chevron-right" style="width: 16px; height: 16px; color: #94A3B8;"></i>
                </a>
                <a href="{{ route('superadmin.themes') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="palette" style="width: 16px; height: 16px; color: #D97706;"></i>
                        <span class="small fw-semibold">Tema Undangan Online</span>
                    </div>
                    <i data-lucide="chevron-right" style="width: 16px; height: 16px; color: #94A3B8;"></i>
                </a>
                <a href="{{ route('superadmin.logs') }}" class="btn btn-light border text-start d-flex justify-content-between align-items-center py-2">
                    <div class="d-flex align-items-center gap-2">
                        <i data-lucide="file-text" style="width: 16px; height: 16px; color: #059669;"></i>
                        <span class="small fw-semibold">Audit Trail &amp; Log Keamanan</span>
                    </div>
                    <i data-lucide="chevron-right" style="width: 16px; height: 16px; color: #94A3B8;"></i>
                </a>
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
