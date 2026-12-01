@extends('layouts.dashboard')

@section('title', 'Seleksi Peserta Nikah Massal')
@section('page_title', 'Peserta Nikah Massal: ' . $event->title)
@section('page_subtitle', 'Daftar dan seleksi berkas calon pasangan peserta nikah massal KUA.')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.mass_weddings') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kegiatan
    </a>
    <span class="badge bg-light text-dark border fs-6">
        Total Pendaftar: {{ $registrations->total() }} / Kuota {{ $event->quota }}
    </span>
</div>

<div class="card card-custom p-4">
    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">No. Registrasi</th>
                    <th>Nama Calon Suami</th>
                    <th>Nama Calon Istri</th>
                    <th>Wali Nikah</th>
                    <th>Status Seleksi</th>
                    <th>Catatan Admin</th>
                    <th class="text-center pe-3" style="width: 140px;">Aksi Seleksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $reg)
                    <tr>
                        <td><strong>{{ $reg->registration_number }}</strong></td>
                        <td>
                            <strong>{{ $reg->coupleProfile->groom_name }}</strong><br>
                            <small class="text-muted">NIK: {{ $reg->coupleProfile->groom_nik }}</small>
                        </td>
                        <td>
                            <strong>{{ $reg->coupleProfile->bride_name }}</strong><br>
                            <small class="text-muted">NIK: {{ $reg->coupleProfile->bride_nik }}</small>
                        </td>
                        <td>
                            <small>{{ $reg->coupleProfile->guardian_name }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $reg->status === 'approved' ? 'bg-success' : ($reg->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ $reg->status === 'approved' ? 'Lolos Seleksi' : ($reg->status === 'rejected' ? 'Ditolak' : 'Menunggu Seleksi') }}
                            </span>
                        </td>
                        <td><small class="text-muted">{{ $reg->admin_notes ?: '-' }}</small></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-mn-primary" data-bs-toggle="modal" data-bs-target="#statusModal{{ $reg->id }}">
                                <i class="bi bi-pencil-square me-1"></i> Ubah Status
                            </button>
                        </td>
                    </tr>

                    <!-- Status Modal -->
                    <div class="modal fade" id="statusModal{{ $reg->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('admin.mass_weddings.participant.status', $reg->id) }}">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title font-serif fw-bold">Seleksi Peserta Nikah Massal</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <p class="mb-1"><strong>Pasangan:</strong> {{ $reg->coupleProfile->groom_name }} &amp; {{ $reg->coupleProfile->bride_name }}</p>
                                            <p class="small text-muted mb-0">No. Registrasi: {{ $reg->registration_number }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Keputusan Seleksi <span class="text-danger">*</span></label>
                                            <select name="status" class="form-select" required>
                                                <option value="approved" {{ $reg->status === 'approved' ? 'selected' : '' }}> Lolos Seleksi (Diterima)</option>
                                                <option value="rejected" {{ $reg->status === 'rejected' ? 'selected' : '' }}>❌ Ditolak (Tidak Memenuhi Syarat)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Catatan untuk Peserta</label>
                                            <textarea name="admin_notes" class="form-control" rows="2" placeholder="Alasan penerimaan / penolakan...">{{ $reg->admin_notes }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-mn-primary">Simpan Keputusan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada peserta yang mendaftar pada kegiatan ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $registrations->links() }}
    </div>
</div>
@endsection
