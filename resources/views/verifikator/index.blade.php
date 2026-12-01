@extends('layouts.dashboard')

@section('title', 'Daftar Pengajuan Calon Pengantin')
@section('page_title', 'Daftar Pengajuan Administrasi')
@section('page_subtitle', 'Daftar permohonan calon pengantin yang siap diverifikasi keabsahan dokumennya.')

@section('content')
    <div class="card card-custom p-3 p-md-4">
        <!-- Search Bar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Antrean Berkas Administrasi</h5>
                <small class="text-muted">Periksa keabsahan dokumen pengajuan calon pengantin secara terpadu</small>
            </div>
            <form method="GET" action="{{ route('verifikator.applications') }}" class="d-flex gap-2"
                style="max-width: 380px; width: 100%;">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input type="text" name="q" class="form-control form-control-sm"
                    placeholder="Cari NIK, Nama, atau No. Registrasi..." value="{{ request('q') }}">
                <button class="btn btn-mn-primary btn-sm d-inline-flex align-items-center gap-1 px-3 text-nowrap"
                    type="submit">
                    <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                    <span>Cari</span>
                </button>
                @if(request()->hasAny(['q', 'status']))
                    <a href="{{ route('verifikator.applications') }}"
                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center" title="Reset">
                        <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                    </a>
                @endif
            </form>
        </div>

        <!-- Folder Status Tabs -->
        <div class="mn-folder-tabs-scroll">
            <div class="mn-folder-tabs-bar">
                <a href="{{ route('verifikator.applications', request()->only('q')) }}"
                    class="mn-folder-tab {{ !request('status') ? 'active' : '' }}">Semua Status</a>
                <a href="{{ route('verifikator.applications', array_merge(request()->only('q'), ['status' => 'submitted'])) }}"
                    class="mn-folder-tab {{ request('status') === 'submitted' ? 'active' : '' }}">Baru Diajukan</a>
                <a href="{{ route('verifikator.applications', array_merge(request()->only('q'), ['status' => 'in_review'])) }}"
                    class="mn-folder-tab {{ request('status') === 'in_review' ? 'active' : '' }}">Sedang Diperiksa</a>
                <a href="{{ route('verifikator.applications', array_merge(request()->only('q'), ['status' => 'revision_needed'])) }}"
                    class="mn-folder-tab {{ request('status') === 'revision_needed' ? 'active' : '' }}">Perlu Revisi</a>
                <a href="{{ route('verifikator.applications', array_merge(request()->only('q'), ['status' => 'verified'])) }}"
                    class="mn-folder-tab {{ request('status') === 'verified' ? 'active' : '' }}">Tervalidasi</a>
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
                        <th>Lokasi Akad</th>
                        <th>Status</th>
                        <th class="text-center pe-3" style="width: 115px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($applications as $app)
                        @php
                            $cp = $app->coupleProfile;
                        @endphp
                        <tr>
                            <td class="ps-3 th-nowrap">
                                <strong class="text-mn-primary">{{ $app->application_number }}</strong>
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
                                <div class="small text-muted"><span class="fw-semibold text-secondary">NIK:</span>
                                    {{ $cp?->groom_nik ?: 'Belum Diisi' }}</div>
                                <div class="small text-muted"><span class="fw-semibold text-secondary">TTL:</span>
                                    {{ $cp?->groom_ttl_formatted }}</div>
                                <div class="small text-muted my-1">
                                    <span class="fw-semibold text-secondary">Status:</span>
                                    <span
                                        class="badge bg-light text-dark border py-0 px-2">{{ $cp?->groom_marital_status_label ?? 'Belum Diisi' }}</span>
                                    @if(!empty($cp?->groom_job))
                                        <span class="ms-1 text-muted">({{ $cp->groom_job }})</span>
                                    @endif
                                </div>
                                <div class="small text-muted text-truncate" style="max-width: 250px;"
                                    title="{{ $cp?->groom_address ?: 'Belum Diisi' }}">
                                    <span class="fw-semibold text-secondary">Alamat:</span>
                                    {{ $cp?->groom_address ?: 'Belum Diisi' }}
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
                                <div class="small text-muted"><span class="fw-semibold text-secondary">NIK:</span>
                                    {{ $cp?->bride_nik ?: 'Belum Diisi' }}</div>
                                <div class="small text-muted"><span class="fw-semibold text-secondary">TTL:</span>
                                    {{ $cp?->bride_ttl_formatted }}</div>
                                <div class="small text-muted my-1">
                                    <span class="fw-semibold text-secondary">Status:</span>
                                    <span
                                        class="badge bg-light text-dark border py-0 px-2">{{ $cp?->bride_marital_status_label ?? 'Belum Diisi' }}</span>
                                    @if(!empty($cp?->bride_job))
                                        <span class="ms-1 text-muted">({{ $cp->bride_job }})</span>
                                    @endif
                                </div>
                                <div class="small text-muted text-truncate" style="max-width: 250px;"
                                    title="{{ $cp?->bride_address ?: 'Belum Diisi' }}">
                                    <span class="fw-semibold text-secondary">Alamat:</span>
                                    {{ $cp?->bride_address ?: 'Belum Diisi' }}
                                </div>
                            </td>
                            <td class="th-nowrap">
                                <strong>{{ \Carbon\Carbon::parse($app->proposed_date)->format('d F Y') }}</strong><br>
                                <small class="text-muted"><i
                                        class="bi bi-clock me-1"></i>{{ substr($app->proposed_time, 0, 5) }} WIB</small>
                            </td>
                            <td class="th-nowrap">
                                <span
                                    class="badge bg-light text-dark border">{{ $app->venue_type === 'di_kua' ? 'Di KUA' : 'Luar KUA' }}</span>
                            </td>
                            <td class="th-nowrap">{!! $app->status_badge !!}</td>
                            <td class="text-center pe-3 th-nowrap">
                                <a href="{{ route('verifikator.applications.show', $app->id) }}"
                                    class="btn btn-sm btn-mn-primary text-nowrap">
                                    <i class="bi bi-pencil-square me-1"></i> Periksa
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ditemukan data pengajuan yang sesuai.</td>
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