@extends('layouts.dashboard')

@section('title', 'Detail Penugasan Akad')
@section('page_title', 'Detail Penugasan Akad Nikah')
@section('page_subtitle', 'Rincian informasi pengajuan, biodata kedua mempelai, jadwal resmi, riwayat perubahan, serta konfirmasi tugas penghulu.')

@section('content')
@php
    $sched = $assignment->schedule;
    $app = $sched->application;
    $couple = $app->coupleProfile;
    $officiant = $assignment->officiant;
@endphp

<!-- Top Bar Action & Status -->
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <a href="{{ route('penghulu.schedules') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 align-self-start">
        <i data-lucide="arrow-left" style="width: 15px; height: 15px;"></i>
        <span>Kembali ke Daftar Jadwal</span>
    </a>
    <div class="d-flex flex-wrap align-items-center gap-2">
        {!! $assignment->status_badge !!}
        {!! $sched->status_badge !!}
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: A, B, C, D, E -->
    <div class="col-lg-7">
        <!-- A. Informasi Pengajuan -->
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #064E3B;">
                    <i data-lucide="file-text" style="width: 18px; height: 18px;"></i>
                </div>
                <h6 class="fw-bold mb-0 text-dark">A. Informasi Pengajuan</h6>
            </div>
            <div class="row g-3 small">
                <div class="col-sm-4">
                    <span class="text-muted d-block">Nomor Registrasi</span>
                    <span class="badge mt-1" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #10B981; font-size: 0.8rem;">
                        {{ $app->application_number ?: '-' }}
                    </span>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted d-block">Tanggal Pengajuan</span>
                    <strong class="text-dark d-block mt-1">
                        {{ $app->submitted_at ? \Carbon\Carbon::parse($app->submitted_at)->translatedFormat('d F Y, H:i') : ($app->created_at ? $app->created_at->translatedFormat('d F Y') : '-') }}
                    </strong>
                </div>
                <div class="col-sm-4">
                    <span class="text-muted d-block">Status Validasi Administrasi</span>
                    <div class="mt-1">{!! $app->status_badge !!}</div>
                </div>
            </div>
        </div>

        <!-- B & C. Data Calon Suami dan Calon Istri -->
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #92400E;">
                    <i data-lucide="users" style="width: 18px; height: 18px;"></i>
                </div>
                <h6 class="fw-bold mb-0 text-dark">B &amp; C. Identitas Lengkap Kedua Mempelai</h6>
            </div>

            <div class="row g-4">
                <!-- B. Data Calon Suami -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background-color: #F8FAF9; border: 1px solid #E2E8F0;">
                        <span class="badge mb-2" style="background-color: #064E3B; color: #FFFFFF;">B. Data Calon Suami</span>
                        <h6 class="fw-bold text-dark mb-2">{{ $couple->groom_name_display }}</h6>
                        <div class="small text-secondary d-flex flex-column gap-1">
                            <div><strong class="text-dark">NIK:</strong> {{ $couple->groom_nik_display }}</div>
                            <div><strong class="text-dark">TTL:</strong> {{ $couple->groom_ttl_formatted }}</div>
                            <div><strong class="text-dark">Status:</strong> {{ $couple->groom_marital_status_label }}</div>
                            <div><strong class="text-dark">Pekerjaan:</strong> {{ $couple->groom_job_display }}</div>
                            <div><strong class="text-dark">Pendidikan:</strong> {{ $couple->groom_education_display }}</div>
                            <div><strong class="text-dark">No. Telepon:</strong> {{ $couple->groom_phone ?: '-' }}</div>
                            <div><strong class="text-dark">Alamat:</strong> {{ $couple->groom_address_display }}</div>
                        </div>
                    </div>
                </div>

                <!-- C. Data Calon Istri -->
                <div class="col-md-6">
                    <div class="p-3 rounded-3 h-100" style="background-color: #F8FAF9; border: 1px solid #E2E8F0;">
                        <span class="badge mb-2" style="background-color: #D6A441; color: #063B32;">C. Data Calon Istri</span>
                        <h6 class="fw-bold text-dark mb-2">{{ $couple->bride_name_display }}</h6>
                        <div class="small text-secondary d-flex flex-column gap-1">
                            <div><strong class="text-dark">NIK:</strong> {{ $couple->bride_nik_display }}</div>
                            <div><strong class="text-dark">TTL:</strong> {{ $couple->bride_ttl_formatted }}</div>
                            <div><strong class="text-dark">Status:</strong> {{ $couple->bride_marital_status_label }}</div>
                            <div><strong class="text-dark">Pekerjaan:</strong> {{ $couple->bride_job_display }}</div>
                            <div><strong class="text-dark">Pendidikan:</strong> {{ $couple->bride_education_display }}</div>
                            <div><strong class="text-dark">No. Telepon:</strong> {{ $couple->bride_phone ?: '-' }}</div>
                            <div><strong class="text-dark">Alamat:</strong> {{ $couple->bride_address_display }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- D. Informasi Akad -->
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #064E3B;">
                    <i data-lucide="calendar-heart" style="width: 18px; height: 18px;"></i>
                </div>
                <h6 class="fw-bold mb-0 text-dark">D. Informasi Pelaksanaan Akad Nikah</h6>
            </div>

            <div class="p-3 rounded-3 mb-3" style="background-color: #FFFBEB; border: 1px solid #FDE68A;">
                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Tanggal Akad</span>
                        <strong class="text-dark fs-6">{{ \Carbon\Carbon::parse($sched->scheduled_date)->translatedFormat('d F Y') }}</strong>
                    </div>
                    <div class="col-sm-6">
                        <span class="text-muted d-block">Jam Pelaksanaan Akad</span>
                        <strong class="text-dark fs-6">Pukul {{ substr($sched->scheduled_time, 0, 5) }} WIB</strong>
                    </div>
                    <div class="col-12 border-top pt-2">
                        <span class="text-muted d-block">Lokasi &amp; Alamat Lengkap Akad</span>
                        <strong class="text-dark">{{ $sched->location_name }}</strong>
                        <p class="mb-0 text-secondary mt-1">{{ $sched->location_address }}</p>
                    </div>
                </div>
            </div>

            <div class="row g-3 small">
                <div class="col-sm-6">
                    <span class="text-muted d-block">Wali Nikah</span>
                    <strong class="text-dark">{{ $couple->guardian_name_display }}</strong>
                    <span class="text-secondary d-block">({{ $couple->guardian_relation ?: ucfirst($couple->guardian_type) }})</span>
                </div>
                <div class="col-sm-6">
                    <span class="text-muted d-block">Bahasa Ijab Kabul</span>
                    <strong class="text-dark">Bahasa {{ $app->contract_language ?: 'Indonesia' }}</strong>
                </div>
                <div class="col-12">
                    <span class="text-muted d-block">Mahar Pernikahan</span>
                    <strong class="text-dark">{{ $app->dowry_description ?: 'Sesuai kesepakatan' }}</strong>
                    @if($app->dowry_nominal)
                        <span class="text-secondary">(Estimasi Nominal: Rp {{ number_format($app->dowry_nominal, 0, ',', '.') }})</span>
                    @endif
                </div>
                @if($app->notes)
                    <div class="col-12 border-top pt-2">
                        <span class="text-muted d-block">Catatan Khusus Pengajuan</span>
                        <div class="p-2 rounded bg-light text-dark mt-1 border">{{ $app->notes }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: E. Informasi Penugasan, Tindakan Penghulu, & Riwayat -->
    <div class="col-lg-5">
        <!-- E. Informasi Penugasan -->
        <div class="card card-custom p-4 mb-4">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #EFF6FF; color: #1D4ED8;">
                    <i data-lucide="award" style="width: 18px; height: 18px;"></i>
                </div>
                <h6 class="fw-bold mb-0 text-dark">E. Informasi Penugasan Penghulu</h6>
            </div>
            <div class="small d-flex flex-column gap-2">
                <div class="d-flex justify-content-between border-bottom pb-1">
                    <span class="text-muted">Nama Penghulu</span>
                    <strong class="text-dark text-end">{{ $officiant?->user?->name ?: Auth::user()->name }}</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1">
                    <span class="text-muted">NIP</span>
                    <strong class="text-dark">{{ $officiant?->nip ?: '-' }}</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1">
                    <span class="text-muted">KUA Terkait</span>
                    <strong class="text-dark text-end">{{ $officiant?->assigned_kua ?: 'KUA Kecamatan' }}</strong>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1">
                    <span class="text-muted">Status Penugasan</span>
                    <div>{!! $assignment->status_badge !!}</div>
                </div>
                <div class="d-flex justify-content-between border-bottom pb-1">
                    <span class="text-muted">Waktu Penugasan</span>
                    <span class="text-dark fw-semibold">{{ $assignment->assigned_at ? $assignment->assigned_at->translatedFormat('d M Y, H:i') : '-' }}</span>
                </div>
                @if($assignment->responded_at)
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Waktu Respon Penghulu</span>
                        <span class="text-dark fw-semibold">{{ $assignment->responded_at->translatedFormat('d M Y, H:i') }}</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Tindakan Penghulu Berdasarkan Status (Section 6) -->
        @if($assignment->status === 'assigned')
            <!-- Status: Perlu Konfirmasi -> Terima atau Tolak -->
            <div class="card card-custom p-4 mb-4" style="border-left: 4px solid #F59E0B;">
                <h6 class="fw-bold mb-2 text-dark d-flex align-items-center gap-2">
                    <i data-lucide="bell-ring" style="width: 18px; height: 18px; color: #D97706;"></i>
                    <span>Konfirmasi Penugasan Tugas</span>
                </h6>
                <p class="small text-muted mb-3">
                    Admin KUA menugaskan Anda untuk memimpin akad nikah ini. Silakan pilih terima atau tolak penugasan.
                </p>
                <form method="POST" action="{{ route('penghulu.schedules.confirm', $assignment->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="confirmStatus" class="form-label small fw-semibold">Keputusan Penghulu <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-select-sm" required id="confirmStatus" onchange="toggleDeclineReason()">
                            <option value="accepted" selected>Terima Penugasan</option>
                            <option value="declined">Tolak Penugasan (Berhalangan)</option>
                        </select>
                    </div>
                    <div class="mb-3" id="declineReasonGroup" style="display: none;">
                        <label for="declineReasonInput" class="form-label small fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea id="declineReasonInput" name="decline_reason" class="form-control form-control-sm" rows="2" placeholder="Wajib diisi jika menolak tugas (misal: bentrok tugas lain / izin)...">{{ old('decline_reason', $assignment->decline_reason) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-mn-primary w-100 fw-bold py-2">
                        <i data-lucide="send" style="width: 15px; height: 15px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Simpan &amp; Kirim Konfirmasi ke Admin KUA</span>
                    </button>
                </form>
            </div>
        @elseif(in_array($assignment->status, ['accepted', 'ready']))
            <!-- Status: Diterima -> Konfirmasi Kesiapan Akad & Pelaporan Terlaksana -->
            @if($assignment->status === 'accepted')
                <div class="card card-custom p-4 mb-4" style="border-left: 4px solid #10B981;">
                    <h6 class="fw-bold mb-2 text-dark d-flex align-items-center gap-2">
                        <i data-lucide="shield-check" style="width: 18px; height: 18px; color: #059669;"></i>
                        <span>Konfirmasi Kesiapan Pelaksanaan Akad</span>
                    </h6>
                    <p class="small text-muted mb-3">
                        Penugasan telah diterima. Klik tombol di bawah ini saat Anda siap berangkat/melaksanakan akad nikah pada Hari-H.
                    </p>
                    <form method="POST" action="{{ route('penghulu.schedules.confirm', $assignment->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="ready">
                        <button type="submit" class="btn btn-sm btn-success w-100 fw-bold py-2">
                            <i data-lucide="check-circle" style="width: 15px; height: 15px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                            <span>Konfirmasi Siap Melaksanakan Akad</span>
                        </button>
                    </form>
                </div>
            @endif

            <!-- Berita Acara & Penyelesaian Akad -->
            <div class="card card-custom p-4 mb-4">
                <h6 class="fw-bold mb-2 text-dark border-bottom pb-2 d-flex align-items-center gap-2">
                    <i data-lucide="clipboard-check" style="width: 18px; height: 18px; color: #D6A441;"></i>
                    <span>Berita Acara &amp; Penyelesaian Akad</span>
                </h6>
                <p class="small text-muted mb-3">
                    Perbarui status ini <strong>hanya setelah</strong> prosesi ijab qabul selesai dilaksanakan di lapangan.
                </p>
                <form method="POST" action="{{ route('penghulu.schedules.execution', $assignment->id) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Pelaksanaan <span class="text-danger">*</span></label>
                        <select name="execution_status" class="form-select form-select-sm" required>
                            <option value="completed">Terlaksana — Akad Nikah Sah Selesai</option>
                            <option value="cancelled">Dibatalkan / Tertunda di Lapangan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Lapangan / Berita Acara <span class="text-danger">*</span></label>
                        <textarea name="field_notes" class="form-control form-control-sm" rows="3" placeholder="Tuliskan catatan pelaksanaan akad nikah, nama saksi-saksi, dan keterangan resmi lainnya..." required>{{ old('field_notes', $assignment->field_notes) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-sm w-100 fw-bold py-2 text-dark" style="background-color: var(--mn-gold);">
                        <i data-lucide="save" style="width: 15px; height: 15px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Simpan Laporan Pelaksanaan Akad</span>
                    </button>
                </form>
            </div>
        @elseif($assignment->status === 'completed')
            <!-- Status: Terlaksana (Read-Only Summary) -->
            <div class="card card-custom p-4 mb-4" style="border-left: 4px solid #064E3B; background-color: #F0FDF4;">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i data-lucide="check-circle-2" style="width: 20px; height: 20px; color: #064E3B;"></i>
                    <h6 class="fw-bold mb-0 text-dark">Akad Nikah Telah Terlaksana</h6>
                </div>
                <p class="small text-secondary mb-2">
                    Prosesi akad nikah untuk pengajuan ini telah diselesaikan dan tercatat resmi di sistem KUA.
                </p>
                <div class="p-3 bg-white rounded-3 border small">
                    <div class="fw-bold text-dark mb-1">Berita Acara / Catatan Lapangan:</div>
                    <div class="text-secondary">{{ $assignment->field_notes ?: 'Tidak ada catatan tambahan.' }}</div>
                </div>
            </div>
        @elseif($assignment->status === 'declined')
            <!-- Status: Ditolak -->
            <div class="card card-custom p-4 mb-4" style="border-left: 4px solid #DC2626; background-color: #FEF2F2;">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i data-lucide="x-circle" style="width: 20px; height: 20px; color: #DC2626;"></i>
                    <h6 class="fw-bold mb-0 text-danger">Penugasan Ditolak</h6>
                </div>
                <p class="small text-secondary mb-2">
                    Notifikasi penolakan telah dikirimkan kepada Admin KUA untuk proses penugasan ulang kepada penghulu lain.
                </p>
                <div class="p-3 bg-white rounded-3 border small">
                    <div class="fw-bold text-dark mb-1">Alasan Penolakan:</div>
                    <div class="text-danger">{{ $assignment->decline_reason ?: '-' }}</div>
                </div>
            </div>
        @endif

        <!-- Riwayat Perubahan Jadwal & Aktivitas Penugasan -->
        <div class="card card-custom p-4">
            <h6 class="fw-bold mb-3 border-bottom pb-2 text-dark d-flex align-items-center gap-2">
                <i data-lucide="history" style="width: 17px; height: 17px; color: #064E3B;"></i>
                <span>Riwayat Jadwal &amp; Aktivitas</span>
            </h6>
            @if(isset($scheduleHistory) && $scheduleHistory->count() > 0)
                <div class="d-flex flex-column gap-2 small">
                    @foreach($scheduleHistory as $hist)
                        <div class="p-2 rounded bg-light border">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-dark">{{ $hist->user?->name ?: 'Sistem' }}</span>
                                <span class="text-muted" style="font-size: 0.72rem;">{{ $hist->created_at->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                            <div class="text-secondary" style="font-size: 0.78rem;">{{ $hist->description }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="small text-muted mb-0">Belum ada riwayat perubahan jadwal tercatat.</p>
            @endif
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (window.lucide) {
            lucide.createIcons();
        }
    });

    function toggleDeclineReason() {
        const statusEl = document.getElementById('confirmStatus');
        const groupEl = document.getElementById('declineReasonGroup');
        const inputEl = document.getElementById('declineReasonInput');
        if (!statusEl || !groupEl) return;

        const isDeclined = statusEl.value === 'declined';
        groupEl.style.display = isDeclined ? 'block' : 'none';
        if (inputEl) {
            inputEl.required = isDeclined;
        }
    }
</script>
@endpush
@endsection
