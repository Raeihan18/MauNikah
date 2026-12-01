@extends('layouts.dashboard')

@section('title', 'Laporan Kinerja Penghulu')
@section('page_title', 'Laporan Kinerja & Rekapitulasi Tugas')
@section('page_subtitle', 'Rekap pelaksanaan tugas memimpin akad nikah, rincian lokasi, dan berita acara lapangan.')

@section('content')
<!-- 1. Filter Periode & Tombol Cetak -->
<div class="card card-custom p-3 p-md-4 mb-4">
    <form method="GET" action="{{ route('penghulu.reports') }}" class="row g-3 align-items-end">
        <div class="col-12 col-sm-4 col-lg-3">
            <label class="form-label small fw-bold text-dark mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control">
        </div>
        <div class="col-12 col-sm-4 col-lg-3">
            <label class="form-label small fw-bold text-dark mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control">
        </div>
        <div class="col-12 col-sm-4 col-lg-6 d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-mn-primary d-inline-flex align-items-center gap-1 px-3 fw-bold">
                <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                <span>Tampilkan</span>
            </button>
            <a href="{{ route('penghulu.reports') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 px-3">
                <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                <span>Reset</span>
            </a>
            <button type="button" onclick="window.print()" class="btn btn-outline-success ms-auto d-inline-flex align-items-center gap-1 px-3">
                <i data-lucide="printer" style="width: 14px; height: 14px;"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </form>
</div>

<!-- 2. Ringkasan Kinerja Penghulu -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 border bg-white shadow-sm text-center h-100">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Total Penugasan</small>
            <h3 class="fw-bold text-dark mt-1 mb-0">{{ $stats['total'] }}</h3>
            <small class="text-secondary" style="font-size: 0.72rem;">Seluruh agenda</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 border bg-white shadow-sm text-center h-100" style="border-bottom: 3px solid #064E3B !important;">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Akad Terlaksana</small>
            <h3 class="fw-bold text-success mt-1 mb-0">{{ $stats['completed'] }}</h3>
            <small class="text-secondary" style="font-size: 0.72rem;">Sah selesai</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 border bg-white shadow-sm text-center h-100">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Lokasi Di KUA</small>
            <h3 class="fw-bold text-primary mt-1 mb-0">{{ $stats['di_kua'] }}</h3>
            <small class="text-secondary" style="font-size: 0.72rem;">Balai Nikah KUA</small>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-3 rounded-3 border bg-white shadow-sm text-center h-100">
            <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Lokasi Luar KUA</small>
            <h3 class="fw-bold text-warning mt-1 mb-0">{{ $stats['luar_kua'] }}</h3>
            <small class="text-secondary" style="font-size: 0.72rem;">Kediaman / Gedung</small>
        </div>
    </div>
</div>

<!-- 3. Tabel Rekapitulasi Tugas -->
<div class="card card-custom p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <div>
            <h5 class="fw-bold mb-0 text-dark">Rekapitulasi Tugas Memimpin Akad Nikah</h5>
            <small class="text-muted">Penghulu: {{ $officiant->user->name }} (NIP. {{ $officiant->nip }}) — {{ $officiant->assigned_kua }}</small>
        </div>
    </div>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="text-center" style="width: 48px;">No.</th>
                    <th>No. Registrasi &amp; Tanggal</th>
                    <th>Pasangan Mempelai</th>
                    <th>Lokasi Pelaksanaan</th>
                    <th>Status Penugasan</th>
                    <th>Catatan Berita Acara</th>
                    <th class="text-center pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($assignments as $assign)
                    @php
                        $sched = $assign->schedule;
                        $app = $sched?->application;
                        $couple = $app?->coupleProfile;
                    @endphp
                    <tr>
                        <td class="text-center fw-bold text-secondary">{{ $assignments->firstItem() + $loop->index }}</td>
                        <td>
                            <strong class="text-dark d-block">{{ $app?->application_number ?: '-' }}</strong>
                            <small class="text-muted">
                                {{ $sched?->scheduled_date ? \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d M Y') : '-' }}
                                &bull; {{ $sched?->scheduled_time ? substr($sched->scheduled_time, 0, 5) : '-' }} WIB
                            </small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $couple?->groom_name_display }}</strong> &amp;
                            <strong class="text-dark">{{ $couple?->bride_name_display }}</strong>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $sched?->location_name ?: '-' }}</div>
                            <small class="text-muted">{{ $app?->venue_type === 'di_kua' ? 'Di KUA' : 'Luar KUA' }}</small>
                        </td>
                        <td>{!! $assign->status_badge !!}</td>
                        <td><small class="text-muted">{{ $assign->field_notes ?: ($assign->decline_reason ?: '-') }}</small></td>
                        <td class="text-center pe-3">
                            <a href="{{ route('penghulu.schedules.show', $assign->id) }}" class="btn btn-sm btn-mn-primary py-1 px-2 text-nowrap">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data riwayat tugas pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $assignments->withQueryString()->links() }}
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
