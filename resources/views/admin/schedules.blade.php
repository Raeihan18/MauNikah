@extends('layouts.dashboard')

@section('title', 'Kelola Jadwal & Penugasan')
@section('page_title', 'Kelola Jadwal Akad & Penugasan Penghulu')
@section('page_subtitle', 'Pusat penetapan jadwal resmi akad nikah, penugasan penghulu KUA, validasi benturan jadwal, dan pemantauan pelaksanaan akad.')

@section('content')
    <!-- 1. Antrean Pengajuan Lolos Verifikasi Menunggu Jadwal -->
    @if($verifiedApplications->count() > 0)
        <div class="card card-custom p-4 mb-4" style="border-left: 4px solid var(--mn-gold); background: #FFFDF8;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #92400E;">
                        <i data-lucide="clock" style="width: 22px; height: 22px;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Pengajuan Tervalidasi Menunggu Penetapan Jadwal ({{ $verifiedApplications->count() }})</h6>
                        <small class="text-muted">Berkas administrasi calon pengantin di bawah ini telah disetujui Verifikator dan siap ditetapkan jadwal resmi serta penghulunya.</small>
                    </div>
                </div>
            </div>

            <div class="mn-emerald-table-box table-responsive">
                <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
                    <thead>
                        <tr>
                            <th class="ps-3">No. Registrasi</th>
                            <th>Mempelai Pria</th>
                            <th>Mempelai Wanita</th>
                            <th>Rencana Akad Diajukan</th>
                            <th>Lokasi Rencana</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($verifiedApplications as $vApp)
                            <tr>
                                <td class="ps-3">
                                    <span class="badge" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #10B981; font-weight: 700;">
                                        {{ $vApp->application_number }}
                                    </span><br>
                                    <small class="text-muted">{{ $vApp->submitted_at ? \Carbon\Carbon::parse($vApp->submitted_at)->format('d M Y') : '-' }}</small>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $vApp->coupleProfile?->groom_name_display }}</strong><br>
                                    <small class="text-muted">NIK: {{ $vApp->coupleProfile?->groom_nik ?: '-' }}</small><br>
                                    <small class="text-muted"><i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block;"></i> {{ $vApp->coupleProfile?->groom_phone ?: '-' }}</small>
                                </td>
                                <td>
                                    <strong class="text-dark">{{ $vApp->coupleProfile?->bride_name_display }}</strong><br>
                                    <small class="text-muted">NIK: {{ $vApp->coupleProfile?->bride_nik ?: '-' }}</small><br>
                                    <small class="text-muted"><i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block;"></i> {{ $vApp->coupleProfile?->bride_phone ?: '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $vApp->proposed_date ? \Carbon\Carbon::parse($vApp->proposed_date)->format('d F Y') : 'Belum Ditentukan' }}</div>
                                    <small class="text-muted"><i data-lucide="clock" style="width: 11px; height: 11px; display: inline-block;"></i> {{ $vApp->proposed_time ? substr($vApp->proposed_time, 0, 5) . ' WIB' : '-' }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $vApp->venue_type === 'di_kua' ? 'Di Balai Nikah KUA' : 'Di Luar KUA' }}</div>
                                    <small class="text-muted">{{ Str::limit($vApp->venue_address ?: 'KUA Setempat', 40) }}</small>
                                </td>
                                <td class="text-end pe-3">
                                    <button type="button" class="btn btn-sm btn-mn-primary px-3 py-1 text-nowrap"
                                        onclick="prefillScheduleModal('{{ $vApp->id }}', '{{ addslashes($vApp->application_number) }}', '{{ $vApp->proposed_date ? \Carbon\Carbon::parse($vApp->proposed_date)->format('Y-m-d') : date('Y-m-d') }}', '{{ $vApp->proposed_time ? substr($vApp->proposed_time, 0, 5) : '09:00' }}', '{{ addslashes($vApp->venue_type === 'di_kua' ? 'Balai Nikah KUA' : 'Luar KUA') }}', '{{ addslashes($vApp->venue_address ?: 'KUA Setempat') }}')">
                                        <i data-lucide="calendar-plus" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                                        <span>Tetapkan Jadwal</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- 2. Filter & Pencarian Jadwal -->
    <div class="card card-custom p-3 p-md-4 mb-3">
        <form method="GET" action="{{ route('admin.schedules') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-bold text-dark mb-1">Cari Agenda / Pasangan</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="No. Registrasi, Nama Mempelai, NIK...">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Tanggal Akad</label>
                <input type="date" name="date" value="{{ request('date') }}" class="form-control" onchange="this.form.submit()">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-bold text-dark mb-1">Status Pelaksanaan</label>
                <select name="status" class="form-select" onchange="this.form.submit()">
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
                <a href="{{ route('admin.schedules') }}" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center" title="Reset Pencarian">
                    <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- 3. Daftar Utama Jadwal Resmi & Penugasan -->
    <div class="card card-custom p-3 p-md-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3 pb-2 border-bottom">
            <div class="d-flex align-items-center gap-2">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                    <i data-lucide="calendar-check" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Daftar Jadwal Pernikahan Resmi &amp; Penugasan Penghulu</h5>
                    <small class="text-muted">Pengelolaan jadwal tunggal terintegrasi yang disinkronisasi ke seluruh role.</small>
                </div>
            </div>
            <div>
                <button type="button" class="btn btn-mn-primary btn-sm px-3 py-2 text-nowrap" data-bs-toggle="modal" data-bs-target="#newScheduleModal">
                    <i data-lucide="plus-circle" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                    <span>Tetapkan Jadwal Baru</span>
                </button>
            </div>
        </div>

        <div class="mn-emerald-table-box table-responsive mb-3">
            <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
                <thead>
                    <tr>
                        <th class="ps-3">No. Registrasi &amp; Akad</th>
                        <th>Calon Suami</th>
                        <th>Calon Istri</th>
                        <th>Lokasi &amp; Alamat</th>
                        <th>Penghulu Bertugas</th>
                        <th>Respon Tugas</th>
                        <th>Status Akad</th>
                        <th class="pe-3 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($schedules as $sched)
                        <tr>
                            <td class="ps-3">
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
                                <small class="text-muted">NIK: {{ $sched->application?->coupleProfile?->groom_nik ?: '-' }}</small><br>
                                <small class="text-muted"><i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block;"></i> {{ $sched->application?->coupleProfile?->groom_phone ?: '-' }}</small>
                            </td>
                            <td>
                                <strong class="text-dark">{{ $sched->application?->coupleProfile?->bride_name_display }}</strong><br>
                                <small class="text-muted">NIK: {{ $sched->application?->coupleProfile?->bride_nik ?: '-' }}</small><br>
                                <small class="text-muted"><i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block;"></i> {{ $sched->application?->coupleProfile?->bride_phone ?: '-' }}</small>
                            </td>
                            <td>
                                <strong class="text-dark">{{ $sched->location_name }}</strong><br>
                                <small class="text-muted" title="{{ $sched->location_address }}">{{ Str::limit($sched->location_address, 45) }}</small>
                            </td>
                            <td>
                                @if($sched->assignment && $sched->assignment->officiant)
                                    <strong class="text-dark">{{ $sched->assignment->officiant->user->name }}</strong><br>
                                    <small class="text-muted">NIP: {{ $sched->assignment->officiant->nip }}</small><br>
                                    <small class="text-secondary" style="font-size: 0.75rem;">{{ $sched->assignment->officiant->assigned_kua }}</small>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Ditugaskan</span>
                                @endif
                            </td>
                            <td>
                                @if($sched->assignment)
                                    {!! $sched->assignment->status_badge !!}
                                    @if($sched->assignment->status === 'declined' && $sched->assignment->decline_reason)
                                        <div class="text-danger small mt-1" style="font-size: 0.75rem;">Alasan: {{ Str::limit($sched->assignment->decline_reason, 30) }}</div>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                {!! $sched->status_badge !!}
                            </td>
                            <td class="pe-3 text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-success px-2 py-1"
                                    onclick="openEditScheduleModal(
                                        '{{ $sched->id }}',
                                        '{{ addslashes($sched->application?->application_number) }}',
                                        '{{ addslashes($sched->application?->coupleProfile?->groom_name_display) }}',
                                        '{{ addslashes($sched->application?->coupleProfile?->bride_name_display) }}',
                                        '{{ \Carbon\Carbon::parse($sched->scheduled_date)->format('Y-m-d') }}',
                                        '{{ substr($sched->scheduled_time, 0, 5) }}',
                                        '{{ addslashes($sched->location_name) }}',
                                        '{{ addslashes($sched->location_address) }}',
                                        '{{ $sched->assignment?->officiant_id }}',
                                        '{{ $sched->status }}'
                                    )">
                                    <i data-lucide="edit-3" style="width: 14px; height: 14px; display: inline-block; vertical-align: -1px;" class="me-1"></i>
                                    <span>Ubah Jadwal</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i data-lucide="calendar-x" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                                <p class="mb-0">Belum ada data jadwal pernikahan yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $schedules->links() }}
        </div>
    </div>

    <!-- Modal Tetapkan Jadwal Baru -->
    <div class="modal fade" id="newScheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid var(--mn-border);">
                <form method="POST" action="{{ route('admin.schedules.store') }}">
                    @csrf
                    <div class="modal-header" style="background-color: #F8FAF9; border-bottom: 1px solid var(--mn-border);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                                <i data-lucide="calendar-plus" style="width: 18px; height: 18px;"></i>
                            </div>
                            <h5 class="modal-title fw-bold text-dark">Tetapkan Jadwal Akad &amp; Penghulu</h5>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pilih Pengajuan Pasangan (Berkas Tervalidasi) <span class="text-danger">*</span></label>
                            <select name="marriage_application_id" id="modal_application_id" class="form-select" required onchange="onApplicationSelect(this)">
                                <option value="">-- Pilih Calon Pengantin --</option>
                                @foreach($verifiedApplications as $app)
                                    <option value="{{ $app->id }}"
                                        data-date="{{ $app->proposed_date ? \Carbon\Carbon::parse($app->proposed_date)->format('Y-m-d') : date('Y-m-d') }}"
                                        data-time="{{ $app->proposed_time ? substr($app->proposed_time, 0, 5) : '09:00' }}"
                                        data-location="{{ $app->venue_type === 'di_kua' ? 'Balai Nikah KUA' : 'Luar KUA' }}"
                                        data-address="{{ $app->venue_address ?: 'KUA Setempat' }}">
                                        {{ $app->application_number }} — {{ $app->coupleProfile?->groom_name }} &amp;
                                        {{ $app->coupleProfile?->bride_name }} (Rencana: {{ $app->proposed_date ? \Carbon\Carbon::parse($app->proposed_date)->format('d M Y') : '-' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Akad Resmi <span class="text-danger">*</span></label>
                                <input type="date" name="scheduled_date" id="modal_scheduled_date" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jam Pelaksanaan Akad <span class="text-danger">*</span></label>
                                <input type="time" name="scheduled_time" id="modal_scheduled_time" class="form-control" required value="09:00">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lokasi / Tempat Akad <span class="text-danger">*</span></label>
                            <input type="text" name="location_name" id="modal_location_name" class="form-control" placeholder="Contoh: Balai Nikah KUA Menteng / Masjid Al-Barkah" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Lengkap Tempat Akad <span class="text-danger">*</span></label>
                            <textarea name="location_address" id="modal_location_address" class="form-control" rows="2" placeholder="Alamat jalan, kelurahan, dan kecamatan lokasi akad" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tugaskan Penghulu KUA <span class="text-danger">*</span></label>
                            <select name="officiant_id" id="modal_officiant_id" class="form-select" required>
                                <option value="">-- Pilih Penghulu Bertugas --</option>
                                @foreach($officiants as $off)
                                    <option value="{{ $off->id }}">
                                        {{ $off->user->name }} — NIP: {{ $off->nip }} ({{ $off->assigned_kua }})
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-1">
                                <i data-lucide="shield-alert" style="width: 12px; height: 12px; display: inline-block;"></i>
                                Sistem secara otomatis memvalidasi jadwal penghulu agar tidak terjadi benturan waktu (minimal jeda 90 menit).
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: #F8FAF9; border-top: 1px solid var(--mn-border);">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-mn-primary">
                            <i data-lucide="check" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                            <span>Simpan &amp; Tugaskan Penghulu</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Ubah Jadwal & Penghulu (Edit Modal) -->
    <div class="modal fade" id="editScheduleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 16px; border: 1px solid var(--mn-border);">
                <form id="editScheduleForm" method="POST" action="">
                    @csrf
                    <div class="modal-header" style="background-color: #F8FAF9; border-bottom: 1px solid var(--mn-border);">
                        <div class="d-flex align-items-center gap-2">
                            <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #92400E;">
                                <i data-lucide="calendar-sync" style="width: 18px; height: 18px;"></i>
                            </div>
                            <div>
                                <h5 class="modal-title fw-bold text-dark mb-0">Ubah Jadwal &amp; Penugasan Penghulu</h5>
                                <small class="text-muted" id="edit_modal_subtitle">No. Registrasi: -</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="p-3 mb-3 rounded-3" style="background-color: #ECFDF5; border: 1px solid #10B981;">
                            <div class="small fw-bold text-success mb-1"><i data-lucide="users" style="width: 14px; height: 14px; display: inline-block;"></i> Pasangan Pengantin:</div>
                            <div class="fw-bold text-dark" id="edit_modal_couple_name">-</div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Tanggal Akad Resmi <span class="text-danger">*</span></label>
                                <input type="date" name="scheduled_date" id="edit_scheduled_date" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Jam Pelaksanaan Akad <span class="text-danger">*</span></label>
                                <input type="time" name="scheduled_time" id="edit_scheduled_time" class="form-control" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lokasi / Tempat Akad <span class="text-danger">*</span></label>
                            <input type="text" name="location_name" id="edit_location_name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Lengkap Tempat Akad <span class="text-danger">*</span></label>
                            <textarea name="location_address" id="edit_location_address" class="form-control" rows="2" required></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Penghulu Bertugas <span class="text-danger">*</span></label>
                                <select name="officiant_id" id="edit_officiant_id" class="form-select" required>
                                    @foreach($officiants as $off)
                                        <option value="{{ $off->id }}">
                                            {{ $off->user->name }} — NIP: {{ $off->nip }} ({{ $off->assigned_kua }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Status Jadwal Akad <span class="text-danger">*</span></label>
                                <select name="status" id="edit_status" class="form-select" required>
                                    <option value="scheduled">Terjadwal</option>
                                    <option value="rescheduled">Dijadwalkan Ulang</option>
                                    <option value="ready">Siap Akad</option>
                                    <option value="in_progress">Sedang Berlangsung</option>
                                    <option value="completed">Selesai</option>
                                    <option value="cancelled">Dibatalkan</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan Perubahan / Alasan Reschedule (Opsional)</label>
                            <textarea name="reschedule_notes" class="form-control" rows="2" placeholder="Catatan instruksi atau alasan perubahan jadwal yang akan dikirimkan ke Penghulu dan Calon Pengantin..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer" style="background-color: #F8FAF9; border-top: 1px solid var(--mn-border);">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-mn-primary">
                            <i data-lucide="check" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                            <span>Simpan Perubahan &amp; Sinkronisasi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        function onApplicationSelect(sel) {
            const opt = sel.options[sel.selectedIndex];
            if (opt && opt.value) {
                document.getElementById('modal_scheduled_date').value = opt.getAttribute('data-date') || '';
                document.getElementById('modal_scheduled_time').value = opt.getAttribute('data-time') || '09:00';
                document.getElementById('modal_location_name').value = opt.getAttribute('data-location') || '';
                document.getElementById('modal_location_address').value = opt.getAttribute('data-address') || '';
            }
        }

        function prefillScheduleModal(id, regNum, date, time, locName, locAddress) {
            const sel = document.getElementById('modal_application_id');
            if (sel) {
                sel.value = id;
            }
            document.getElementById('modal_scheduled_date').value = date;
            document.getElementById('modal_scheduled_time').value = time;
            document.getElementById('modal_location_name').value = locName;
            document.getElementById('modal_location_address').value = locAddress;

            const modal = new bootstrap.Modal(document.getElementById('newScheduleModal'));
            modal.show();
        }

        function openEditScheduleModal(id, regNum, groom, bride, date, time, locName, locAddress, officiantId, status) {
            document.getElementById('editScheduleForm').action = '/admin/jadwal/' + id + '/update';
            document.getElementById('edit_modal_subtitle').innerText = 'No. Registrasi: ' + regNum;
            document.getElementById('edit_modal_couple_name').innerText = groom + ' & ' + bride;
            document.getElementById('edit_scheduled_date').value = date;
            document.getElementById('edit_scheduled_time').value = time;
            document.getElementById('edit_location_name').value = locName;
            document.getElementById('edit_location_address').value = locAddress;
            document.getElementById('edit_officiant_id').value = officiantId;
            document.getElementById('edit_status').value = status;

            const modal = new bootstrap.Modal(document.getElementById('editScheduleModal'));
            modal.show();
        }
    </script>
@endpush
