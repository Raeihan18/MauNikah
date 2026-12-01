@extends('layouts.dashboard')

@section('title', 'Kelola Nikah Massal')
@section('page_title', 'Kelola Nikah Massal')
@section('page_subtitle', 'Kelola event nikah massal gratis, kuota peserta, persyaratan, dan tanggal pelaksanaan.')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #D97706;">
                <i data-lucide="award" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Daftar Agenda Kegiatan Nikah Massal</h5>
                <small class="text-muted">Kelola kegiatan nikah massal terpadu KUA</small>
            </div>
        </div>
        <div>
            <button type="button" class="btn btn-mn-primary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#newMassWeddingModal">
                <i data-lucide="plus-circle" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                <span>Buat Kegiatan Baru</span>
            </button>
        </div>
    </div>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">Judul Kegiatan</th>
                    <th>Tanggal Akad</th>
                    <th>Lokasi</th>
                    <th>Kuota / Pendaftar</th>
                    <th>Status</th>
                    <th class="text-center pe-3" style="width: 120px;">Peserta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                    <tr>
                        <td class="ps-3">
                            <strong class="text-dark">{{ $event->title }}</strong><br>
                            <small class="text-muted">Batas Pendaftaran: {{ \Carbon\Carbon::parse($event->registration_end)->format('d M Y') }}</small>
                        </td>
                        <td>
                            <strong>{{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}</strong><br>
                            <small class="text-muted"><i data-lucide="clock" style="width: 12px; height: 12px; display: inline-block;"></i> {{ substr($event->event_time, 0, 5) }} WIB</small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $event->location_name }}</strong><br>
                            <small class="text-muted">{{ Str::limit($event->location_address, 35) }}</small>
                        </td>
                        <td>
                            <strong class="text-dark">{{ $event->registrations_count }}</strong> / {{ $event->quota }} Pasangan
                        </td>
                        <td>
                            <span class="badge" style="background-color: {{ $event->status === 'open' ? '#D1FAE5' : '#F1F5F9' }}; color: {{ $event->status === 'open' ? '#064E3B' : '#64748B' }}; border: 1px solid {{ $event->status === 'open' ? '#10B981' : '#CBD5E1' }};">
                                {{ $event->status === 'open' ? 'Pendaftaran Buka' : 'Ditutup' }}
                            </span>
                        </td>
                        <td class="text-center pe-3">
                            <a href="{{ route('admin.mass_weddings.participants', $event->id) }}" class="btn btn-sm btn-mn-outline py-1 px-3">
                                <i data-lucide="users" style="width: 14px; height: 14px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                                <span>Lihat Peserta ({{ $event->registrations_count }})</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i data-lucide="award" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Belum ada agenda kegiatan nikah massal.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $events->links() }}
    </div>
</div>

<!-- Modal Kegiatan Baru -->
<div class="modal fade" id="newMassWeddingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 16px; border: 1px solid var(--mn-border);">
            <form method="POST" action="{{ route('admin.mass_weddings.store') }}">
                @csrf
                <div class="modal-header" style="background-color: #F8FAF9; border-bottom: 1px solid var(--mn-border);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #D97706;">
                            <i data-lucide="plus-circle" style="width: 18px; height: 18px;"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark">Buat Kegiatan Nikah Massal Baru</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama / Judul Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Nikah Massal Berkah Nusantara 2026" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Akad Nikah <span class="text-danger">*</span></label>
                            <input type="date" name="event_date" class="form-control" required min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jam Pelaksanaan <span class="text-danger">*</span></label>
                            <input type="time" name="event_time" class="form-control" required value="08:00">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kuota Pasangan <span class="text-danger">*</span></label>
                            <input type="number" name="quota" class="form-control" value="50" min="1" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Mulai Pendaftaran <span class="text-danger">*</span></label>
                            <input type="date" name="registration_start" class="form-control" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Batas Akhir Pendaftaran <span class="text-danger">*</span></label>
                            <input type="date" name="registration_end" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lokasi Acara <span class="text-danger">*</span></label>
                        <input type="text" name="location_name" class="form-control" placeholder="Contoh: Balai Kota / Masjid Raya" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat Lengkap Lokasi <span class="text-danger">*</span></label>
                        <textarea name="location_address" class="form-control" rows="2" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi &amp; Fasilitas Kegiatan <span class="text-danger">*</span></label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Fasilitas rias, cinderamata mahar, buku nikah resmi gratis..." required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Syarat Khusus Peserta</label>
                        <textarea name="special_conditions" class="form-control" rows="2" placeholder="KTP domisili, SKTM dari kelurahan, dsb."></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #F8FAF9; border-top: 1px solid var(--mn-border);">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mn-primary">
                        <i data-lucide="check" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Terbitkan Kegiatan</span>
                    </button>
                </div>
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
