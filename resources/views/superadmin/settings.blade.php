@extends('layouts.dashboard')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan Konfigurasi Sistem')
@section('page_subtitle', 'Konfigurasi parameter sistem, identitas visual KUA, dan integrasi subdomain.')

@section('content')
<div class="card card-custom p-4 p-md-5" style="max-width: 850px;">
    <h4 class="fw-bold font-serif mb-1">Identitas &amp; Konfigurasi MauNikah</h4>
    <p class="text-muted small mb-4">Pengaturan identitas website, informasi kontak KUA, dan konfigurasi custom subdomain undangan.</p>

    <div class="p-4 bg-light rounded-3 mb-4 border">
        <h6 class="fw-bold text-mn-primary font-serif mb-3 border-bottom pb-2">
            <i class="bi bi-globe2 text-mn-gold me-2"></i> Konfigurasi Domain &amp; Subdomain Undangan
        </h6>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label small fw-semibold">Domain Utama</label>
                <input type="text" class="form-control" value="maunikah.test" readonly>
                <small class="text-muted">Domain lokal Laragon saat pengembangan.</small>
            </div>
            <div class="col-sm-6">
                <label class="form-label small fw-semibold">Format Alamat Undangan Digital</label>
                <input type="text" class="form-control" value="{subdomain}.maunikah.test atau /undangan/{slug}" readonly>
                <small class="text-muted">Mendukung direct path dan wildcard DNS.</small>
            </div>
        </div>
    </div>

    <div class="p-4 bg-light rounded-3 mb-4 border">
        <h6 class="fw-bold text-mn-primary font-serif mb-3 border-bottom pb-2">
            <i class="bi bi-building text-mn-gold me-2"></i> Identitas Instansi Pelayanan
        </h6>
        <div class="row g-3">
            <div class="col-sm-6">
                <label class="form-label small fw-semibold">Nama Sistem</label>
                <input type="text" class="form-control" value="MauNikah" readonly>
            </div>
            <div class="col-sm-6">
                <label class="form-label small fw-semibold">Unit Pelaksana</label>
                <input type="text" class="form-control" value="Kantor Urusan Agama (KUA) Terpadu" readonly>
            </div>
            <div class="col-sm-6">
                <label class="form-label small fw-semibold">Email Kontak</label>
                <input type="text" class="form-control" value="layanan@maunikah.test" readonly>
            </div>
            <div class="col-sm-6">
                <label class="form-label small fw-semibold">Telepon / WhatsApp</label>
                <input type="text" class="form-control" value="(021) 555-NIKAH" readonly>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 mb-4">
        <i class="bi bi-info-circle-fill me-2"></i> Seluruh pengaturan di atas tersinkronisasi otomatis dengan konfigurasi environment <code>.env</code> aplikasi.
    </div>

    <!-- Danger Zone Card -->
    <div class="p-4 rounded-3 border border-danger-subtle bg-danger bg-opacity-10">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-danger text-white mb-2">ZONA BERBAHAYA</span>
                <h6 class="fw-bold text-danger font-serif mb-1">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Reset Seluruh Data Sistem
                </h6>
                <p class="text-muted small mb-0">
                    Kosongkan seluruh data operasional, pendaftaran nikah, dokumen, dan riwayat agar sistem kembali bersih dari awal (Fresh Install). Akun login tetap dipertahankan.
                </p>
            </div>
            <a href="{{ route('superadmin.settings.reset') }}" class="btn btn-danger btn-sm px-3 fw-semibold">
                <i class="bi bi-trash3 me-1"></i> Buka Menu Reset Data
            </a>
        </div>
    </div>
</div>
@endsection
