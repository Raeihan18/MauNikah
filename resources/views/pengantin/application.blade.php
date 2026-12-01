@extends('layouts.dashboard')

@section('title', 'Rencana Akad & Lokasi')
@section('page_title', 'Rencana Akad & Lokasi')
@section('page_subtitle', 'Pengisian formulir rencana pelaksanaan akad nikah, lokasi, dan saksi.')

@section('content')
<div class="card card-custom p-4 p-md-5">
    <div class="mb-4">
        <h4 class="fw-bold font-serif mb-1">Rencana Pelaksanaan Akad Pernikahan</h4>
        <p class="text-muted small">Tentukan rincian mahar, bahasa akad ijab qabul, tanggal dan tempat rencana pernikahan.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('pengantin.application.update') }}">
        @csrf

        <div class="row g-4 mb-4">
            <!-- Mahar & Bahasa -->
            <div class="col-md-6">
                <div class="p-4 bg-light rounded-3 h-100 border">
                    <h5 class="fw-bold text-mn-primary font-serif mb-3 border-bottom pb-2">
                        <i class="bi bi-gift text-mn-gold me-2"></i> Rincian Mahar & Bahasa Akad
                    </h5>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi / Wujud Mahar <span class="text-danger">*</span></label>
                        <textarea name="dowry_description" class="form-control" rows="3" placeholder="Contoh: Logam Mulia 10 Gram dan Seperangkat Alat Sholat" required>{{ old('dowry_description', $application?->dowry_description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Estimasi Nominal Mahar (Rupiah)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white">Rp</span>
                            <input type="number" name="dowry_nominal" class="form-control" value="{{ old('dowry_nominal', $application?->dowry_nominal) }}" placeholder="Contoh: 15000000">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Bahasa Pengucapan Ijab Qabul <span class="text-danger">*</span></label>
                        <select name="contract_language" class="form-select" required>
                            <option value="Indonesia" {{ old('contract_language', $application?->contract_language) == 'Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                            <option value="Arab" {{ old('contract_language', $application?->contract_language) == 'Arab' ? 'selected' : '' }}>Bahasa Arab</option>
                            <option value="Inggris" {{ old('contract_language', $application?->contract_language) == 'Inggris' ? 'selected' : '' }}>Bahasa Inggris</option>
                            <option value="Daerah (Jawa/Sunda/dll)" {{ old('contract_language', $application?->contract_language) == 'Daerah (Jawa/Sunda/dll)' ? 'selected' : '' }}>Bahasa Daerah</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Tempat & Waktu Pelaksanaan -->
            <div class="col-md-6">
                <div class="p-4 bg-light rounded-3 h-100 border">
                    <h5 class="fw-bold text-mn-primary font-serif mb-3 border-bottom pb-2">
                        <i class="bi bi-geo-alt text-mn-gold me-2"></i> Tempat & Waktu Rencana Akad
                    </h5>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilihan Lokasi Akad <span class="text-danger">*</span></label>
                        <select name="venue_type" id="venueType" class="form-select" required onchange="toggleVenueAddress()">
                            <option value="di_kua" {{ old('venue_type', $application?->venue_type) == 'di_kua' ? 'selected' : '' }}>Di Kantor KUA (Hari Kerja - Biaya Rp 0 / Gratis)</option>
                            <option value="luar_kua" {{ old('venue_type', $application?->venue_type) == 'luar_kua' ? 'selected' : '' }}>Di Luar Kantor KUA (Gedung/Masjid/Rumah - Tarif PNBP Rp 600.000)</option>
                        </select>
                        <small class="text-muted d-block mt-1">Sesuai PP No. 59 Tahun 2018 tentang Tarif PNBP Kementerian Agama.</small>
                    </div>

                    <div class="mb-3" id="venueAddressGroup">
                        <label class="form-label small fw-semibold">Alamat Lengkap Lokasi Akad</label>
                        <textarea name="venue_address" class="form-control" rows="2" placeholder="Nama Masjid / Gedung / Rumah dan alamat jalan">{{ old('venue_address', $application?->venue_address) }}</textarea>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-sm-7">
                            <label class="form-label small fw-semibold">Rencana Tanggal Akad <span class="text-danger">*</span></label>
                            <input type="date" name="proposed_date" class="form-control" value="{{ old('proposed_date', $application?->proposed_date ? $application->proposed_date->format('Y-m-d') : '') }}" required>
                        </div>
                        <div class="col-sm-5">
                            <label class="form-label small fw-semibold">Jam Akad <span class="text-danger">*</span></label>
                            <input type="time" name="proposed_time" class="form-control" value="{{ old('proposed_time', $application?->proposed_time) }}" required>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Catatan Khusus untuk Petugas</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes', $application?->notes) }}" placeholder="Permintaan khusus bila ada">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3">
            <a href="{{ route('pengantin.dashboard') }}" class="btn btn-outline-secondary">Kembali</a>
            <button type="submit" class="btn btn-mn-primary px-4">
                <i class="bi bi-arrow-right me-1"></i> Simpan & Lanjut ke Berkas Persyaratan
            </button>
        </div>
    </form>
</div>

<script>
    function toggleVenueAddress() {
        const type = document.getElementById('venueType').value;
        const group = document.getElementById('venueAddressGroup');
        if (type === 'di_kua') {
            group.style.opacity = '0.6';
        } else {
            group.style.opacity = '1';
        }
    }
    toggleVenueAddress();
</script>
@endsection
