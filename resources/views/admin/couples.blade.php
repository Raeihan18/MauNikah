@extends('layouts.dashboard')

@section('title', 'Data Calon Pengantin')
@section('page_title', 'Data Calon Pengantin')
@section('page_subtitle', 'Pantau pendaftaran, verifikasi berkas, dan status permohonan calon pengantin KUA.')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                <i data-lucide="users" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Daftar Permohonan Calon Pengantin</h5>
                <small class="text-muted">Kelola data pemohon administrasi pernikahan resmi</small>
            </div>
        </div>
        <div>
            <form method="GET" action="{{ route('admin.couples') }}" class="d-flex gap-2">
                <div class="input-group" style="max-width: 320px;">
                    <span class="input-group-text bg-white border-end-0"><i data-lucide="search" style="width: 16px; height: 16px; color: #64748B;"></i></span>
                    <input type="text" name="q" class="form-control form-control-sm border-start-0" placeholder="Cari nama, NIK, atau No..." value="{{ request('q') }}">
                    <button class="btn btn-sm btn-mn-primary" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Filter Status Tabs & Table Container -->
    <div class="mn-folder-tabs-scroll">
        <div class="mn-folder-tabs-bar">
            <a href="{{ route('admin.couples', request()->only('q')) }}" class="mn-folder-tab {{ !request('status') ? 'active' : '' }}">
                Semua Status
            </a>
            <a href="{{ route('admin.couples', array_merge(request()->only('q'), ['status' => 'submitted'])) }}" class="mn-folder-tab {{ request('status') === 'submitted' ? 'active' : '' }}">
                Diajukan
            </a>
            <a href="{{ route('admin.couples', array_merge(request()->only('q'), ['status' => 'in_review'])) }}" class="mn-folder-tab {{ request('status') === 'in_review' ? 'active' : '' }}">
                Sedang Diverifikasi
            </a>
            <a href="{{ route('admin.couples', array_merge(request()->only('q'), ['status' => 'verified'])) }}" class="mn-folder-tab {{ request('status') === 'verified' ? 'active' : '' }}">
                Tervalidasi
            </a>
            <a href="{{ route('admin.couples', array_merge(request()->only('q'), ['status' => 'scheduled'])) }}" class="mn-folder-tab {{ request('status') === 'scheduled' ? 'active' : '' }}">
                Terjadwal
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">No. Registrasi</th>
                    <th style="min-width: 220px;">Calon Suami</th>
                    <th style="min-width: 220px;">Calon Istri</th>
                    <th>Rencana Tanggal</th>
                    <th>Lokasi</th>
                    <th>Penghulu</th>
                    <th class="pe-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                    @php
                        $cp = $app->coupleProfile;
                    @endphp
                    <tr>
                        <td class="ps-3 th-nowrap">
                            <span class="badge bg-light text-dark border font-monospace px-2 py-1">{{ $app->application_number }}</span>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1">
                                <i class="bi bi-person-fill text-mn-primary me-1"></i>
                                @if(!empty($cp?->groom_name))
                                    <span>{{ $cp->groom_name }}</span>
                                @else
                                    <span class="text-muted fst-italic fw-normal">Belum Diisi</span>
                                @endif
                            </div>
                            <div class="small text-muted"><span class="fw-semibold text-secondary">NIK:</span> {{ $cp?->groom_nik ?: 'Belum Diisi' }}</div>
                            <div class="small text-muted"><span class="fw-semibold text-secondary">TTL:</span> {{ $cp?->groom_ttl_formatted }}</div>
                            <div class="small text-muted my-1">
                                <span class="fw-semibold text-secondary">Status:</span> 
                                <span class="badge bg-light text-dark border py-0 px-2">{{ $cp?->groom_marital_status_label ?? 'Belum Diisi' }}</span>
                                @if(!empty($cp?->groom_job))
                                    <span class="ms-1 text-muted">({{ $cp->groom_job }})</span>
                                @endif
                            </div>
                            <div class="small text-muted text-truncate" style="max-width: 230px;" title="{{ $cp?->groom_address ?: 'Belum Diisi' }}">
                                <span class="fw-semibold text-secondary">Alamat:</span> {{ $cp?->groom_address ?: 'Belum Diisi' }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1">
                                <i class="bi bi-person-heart text-mn-gold me-1"></i>
                                @if(!empty($cp?->bride_name))
                                    <span>{{ $cp->bride_name }}</span>
                                @else
                                    <span class="text-muted fst-italic fw-normal">Belum Diisi</span>
                                @endif
                            </div>
                            <div class="small text-muted"><span class="fw-semibold text-secondary">NIK:</span> {{ $cp?->bride_nik ?: 'Belum Diisi' }}</div>
                            <div class="small text-muted"><span class="fw-semibold text-secondary">TTL:</span> {{ $cp?->bride_ttl_formatted }}</div>
                            <div class="small text-muted my-1">
                                <span class="fw-semibold text-secondary">Status:</span> 
                                <span class="badge bg-light text-dark border py-0 px-2">{{ $cp?->bride_marital_status_label ?? 'Belum Diisi' }}</span>
                                @if(!empty($cp?->bride_job))
                                    <span class="ms-1 text-muted">({{ $cp->bride_job }})</span>
                                @endif
                            </div>
                            <div class="small text-muted text-truncate" style="max-width: 230px;" title="{{ $cp?->bride_address ?: 'Belum Diisi' }}">
                                <span class="fw-semibold text-secondary">Alamat:</span> {{ $cp?->bride_address ?: 'Belum Diisi' }}
                            </div>
                        </td>
                        <td class="th-nowrap">
                            <strong>{{ \Carbon\Carbon::parse($app->proposed_date)->format('d F Y') }}</strong><br>
                            <small class="text-muted"><i data-lucide="clock" style="width: 11px; height: 11px; display: inline-block;"></i> {{ substr($app->proposed_time, 0, 5) }} WIB</small>
                        </td>
                        <td class="th-nowrap">
                            <span class="badge bg-light text-dark border">{{ $app->venue_type === 'di_kua' ? 'Di KUA' : 'Luar KUA' }}</span>
                        </td>
                        <td class="th-nowrap">
                            @if($app->schedule?->assignment?->officiant)
                                <span class="badge" style="background-color: #D1FAE5; color: #064E3B; border: 1px solid #10B981;">
                                    {{ $app->schedule->assignment->officiant->user->name }}
                                </span>
                            @else
                                <span class="badge bg-light text-muted border">Belum Ditugaskan</span>
                            @endif
                        </td>
                        <td class="pe-3 th-nowrap">{!! $app->status_badge !!}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i data-lucide="users" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Belum ada data calon pengantin.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $applications->withQueryString()->links() }}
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
