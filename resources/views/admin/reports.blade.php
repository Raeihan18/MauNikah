@extends('layouts.dashboard')

@section('title', 'Laporan & Rekapitulasi Pelayanan')
@section('page_title', 'Laporan Pelayanan KUA')
@section('page_subtitle', 'Rekapitulasi permohonan pernikahan, PNBP, dan pelaksanaan akad per periode.')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                    <i data-lucide="filter" style="width: 18px; height: 18px;"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark">Filter Periode Pelayanan</h5>
            </div>

            <form method="GET" action="{{ route('admin.reports') }}" class="row g-3 align-items-end mb-4">
                <div class="col-sm-4">
                    <label class="form-label small fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                </div>
                <div class="col-sm-4">
                    <label class="form-label small fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                </div>
                <div class="col-sm-4 d-flex gap-2">
                    <button type="submit" class="btn btn-mn-primary btn-sm flex-grow-1">
                        <i data-lucide="check" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Terapkan</span>
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                        <i data-lucide="printer" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;"></i>
                        <span>Cetak</span>
                    </button>
                </div>
            </form>

            <!-- Stats Ringkasan Periode -->
            <div class="row g-3 mb-4 text-center">
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border h-100" style="background-color: #EFF6FF; border-color: #BFDBFE !important;">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Total Pemohon</small>
                        <h4 class="fw-bold text-primary mb-0">{{ $stats['total'] }}</h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border h-100" style="background-color: #ECFDF5; border-color: #A7F3D0 !important;">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Tervalidasi</small>
                        <h4 class="fw-bold text-success mb-0">{{ $stats['verified'] }}</h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border h-100" style="background-color: #F0FDF4; border-color: #BBF7D0 !important;">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Di KUA (Rp0)</small>
                        <h4 class="fw-bold mb-0" style="color: #064E3B;">{{ $stats['di_kua'] }}</h4>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-3 rounded-3 border h-100" style="background-color: #FFFBEB; border-color: #FDE68A !important;">
                        <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Luar KUA (PNBP)</small>
                        <h4 class="fw-bold text-warning mb-0">{{ $stats['luar_kua'] }}</h4>
                    </div>
                </div>
            </div>

            <!-- Detail Tabel Rekap -->
            <div class="mn-emerald-table-box table-responsive mb-3">
                <table class="table table-hover align-middle mb-0 small table-mn-emerald table-mn-responsive">
                    <thead>
                        <tr>
                            <th class="ps-3">No. Pengajuan</th>
                            <th>Nama Pasangan</th>
                            <th>Tanggal Akad</th>
                            <th>Lokasi</th>
                            <th>Tarif PNBP</th>
                            <th class="pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $app)
                            <tr>
                                <td class="ps-3"><strong>{{ $app->application_number }}</strong></td>
                                <td>{{ $app->coupleProfile?->groom_name_display }} &amp; {{ $app->coupleProfile?->bride_name_display }}</td>
                                <td>{{ \Carbon\Carbon::parse($app->proposed_date)->format('d/m/Y') }}</td>
                                <td>{{ $app->venue_type === 'di_kua' ? 'Di Kantor KUA' : 'Luar KUA' }}</td>
                                <td>
                                    <span class="badge {{ $app->venue_type === 'di_kua' ? 'bg-success' : 'bg-warning text-dark' }}">
                                        {{ $app->venue_type === 'di_kua' ? 'Rp 0' : 'Rp 600.000' }}
                                    </span>
                                </td>
                                <td class="pe-3">{!! $app->status_badge !!}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada data pelayanan pada rentang tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Panel Broadcast Notifikasi Pengumuman -->
    <div class="col-lg-4">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #D97706;">
                    <i data-lucide="send" style="width: 18px; height: 18px;"></i>
                </div>
                <h5 class="fw-bold mb-0 text-dark">Kirim Pengumuman</h5>
            </div>
            <p class="text-muted small mb-3">Kirim notifikasi broadcast resmi ke seluruh calon pengantin aktif.</p>

            <form method="POST" action="{{ route('admin.broadcast') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Target Penerima</label>
                    <select name="target_role" class="form-select form-select-sm">
                        <option value="calon_pengantin">Seluruh Calon Pengantin</option>
                        <option value="penghulu">Seluruh Penghulu</option>
                        <option value="all">Semua Pengguna</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul Pengumuman <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-sm" required placeholder="Contoh: Jadwal Bimbingan Perkawinan">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Isi Pesan Notifikasi <span class="text-danger">*</span></label>
                    <textarea name="message" class="form-control form-control-sm" rows="3" required placeholder="Tuliskan pesan pengumuman..."></textarea>
                </div>
                <button type="submit" class="btn btn-mn-primary btn-sm w-100">
                    <i data-lucide="send" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                    <span>Kirim Broadcast</span>
                </button>
            </form>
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
