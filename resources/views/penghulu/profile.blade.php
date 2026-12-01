@extends('layouts.dashboard')

@section('title', 'Profil Penghulu')
@section('page_title', 'Profil & Ketersediaan Tugas Penghulu')
@section('page_subtitle', 'Kelola data kontak resmi, spesialisasi bahasa ijab qabul, dan status kesiapan bertugas di KUA.')

@section('content')
<div class="row g-4">
    <!-- Kolom Kiri: Kartu Ringkasan Identitas & Statistik -->
    <div class="col-lg-4">
        <div class="card card-custom p-4 text-center mb-4">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle shadow-sm"
                style="width: 84px; height: 84px; background: linear-gradient(135deg, #064E3B 0%, #0F766E 100%); color: #FFFFFF; font-size: 2rem; font-weight: 800; border: 3px solid var(--mn-gold);">
                {{ strtoupper(substr($officiant->user->name, 0, 1)) }}
            </div>
            <h5 class="fw-bold text-dark mb-1">{{ $officiant->user->name }}</h5>
            <p class="text-muted small mb-2">NIP. {{ $officiant->nip }}</p>
            <div class="d-flex justify-content-center flex-wrap gap-2 mb-3">
                <span class="badge" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #10B981;">
                    {{ $officiant->assigned_kua }}
                </span>
                @if($officiant->is_available)
                    <span class="badge bg-success">Siap Bertugas</span>
                @else
                    <span class="badge bg-secondary">Cuti / Sedang Sibuk</span>
                @endif
            </div>

            <div class="border-top pt-3 mt-2">
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-light border">
                            <div class="fw-bold text-dark fs-5">{{ $stats['total'] }}</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Total Tugas</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-light border">
                            <div class="fw-bold text-warning fs-5">{{ $stats['active'] }}</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Aktif</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-2 rounded-3 bg-light border">
                            <div class="fw-bold text-success fs-5">{{ $stats['completed'] }}</div>
                            <small class="text-muted" style="font-size: 0.7rem;">Terlaksana</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Formulir Pembaruan Profil & Ketersediaan -->
    <div class="col-lg-8">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center gap-2 mb-4 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #064E3B;">
                    <i data-lucide="user-cog" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Pengaturan Identitas &amp; Ketersediaan Penghulu</h5>
                    <small class="text-muted">Perubahan status ketersediaan akan langsung terlihat oleh Admin KUA saat penjadwalan.</small>
                </div>
            </div>

            <form method="POST" action="{{ route('penghulu.profile.update') }}">
                @csrf
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $officiant->user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Email Akun</label>
                        <input type="text" class="form-control bg-light" value="{{ $officiant->user->email }}" readonly disabled>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">NIP Penghulu (Resmi Kemenag)</label>
                        <input type="text" class="form-control bg-light" value="{{ $officiant->nip }}" readonly disabled>
                        <small class="text-muted" style="font-size: 0.72rem;">NIP dikelola oleh Admin KUA / Super Admin.</small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">KUA Wilayah Tugas</label>
                        <input type="text" class="form-control bg-light" value="{{ $officiant->assigned_kua }}" readonly disabled>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number', $officiant->user->phone_number) }}" placeholder="Contoh: 081234567893">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-dark">Keahlian / Bahasa Ijab Qabul</label>
                        <input type="text" name="specialization" class="form-control" value="{{ old('specialization', $officiant->specialization) }}" placeholder="Contoh: Bahasa Indonesia, Arab, Inggris">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-dark">Status Ketersediaan Bertugas <span class="text-danger">*</span></label>
                    <select name="is_available" class="form-select" required>
                        <option value="1" {{ old('is_available', $officiant->is_available) ? 'selected' : '' }}>Tersedia / Siap Menerima Penugasan Akad</option>
                        <option value="0" {{ !old('is_available', $officiant->is_available) ? 'selected' : '' }}>Tidak Tersedia Sementara (Cuti / Tugas Luar Daerah)</option>
                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                    <a href="{{ route('penghulu.dashboard') }}" class="btn btn-light border">Kembali</a>
                    <button type="submit" class="btn btn-mn-primary px-4">
                        <i data-lucide="save" style="width: 15px; height: 15px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Simpan Perubahan Profil</span>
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
