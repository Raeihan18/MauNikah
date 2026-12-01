@extends('layouts.dashboard')

@section('title', 'Role & Permissions Matrix')
@section('page_title', 'Role & Permissions Matrix')
@section('page_subtitle', 'Pengaturan peran dan matriks otoritas akses fitur sistem MauNikah.')

@section('content')
<div class="card card-custom p-4">
    <div class="mb-4">
        <h5 class="fw-bold font-serif mb-1">Matriks Hak Akses Pengguna (RBAC)</h5>
        <p class="text-muted small">Pembagian hak akses dan otoritas setiap role pengguna pada sistem MauNikah.</p>
    </div>

    <div class="row g-4">
        @foreach($roles as $role)
            <div class="col-md-6 col-lg-4">
                <div class="card card-custom h-100 p-4 border-top border-4 border-{{ $role->name === 'super_admin' ? 'danger' : ($role->name === 'admin' ? 'primary' : ($role->name === 'verifikator' ? 'success' : ($role->name === 'penghulu' ? 'warning' : 'secondary'))) }}">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="fw-bold font-serif mb-0">{{ $role->display_name }}</h5>
                        <span class="role-badge {{ $role->name }}">{{ $role->name }}</span>
                    </div>
                    <p class="text-muted small mb-3">{{ $role->description }}</p>

                    <h6 class="small fw-bold text-uppercase text-muted border-bottom pb-1">Hak Akses Utama:</h6>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-1">
                        @if($role->name === 'super_admin')
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Akses penuh seluruh sistem</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen pengguna &amp; peran</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Konfigurasi website &amp; tema</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Audit log aktivitas pengguna</li>
                        @elseif($role->name === 'admin')
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pengelolaan data calon pengantin</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Penetapan jadwal akad &amp; penghulu</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Manajemen nikah massal &amp; peserta</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Rekapitulasi &amp; cetak laporan</li>
                        @elseif($role->name === 'verifikator')
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Akses antrean berkas pengajuan</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Validasi keabsahan dokumen (ACC/Tolak)</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pemberian catatan perbaikan dokumen</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Riwayat verifikasi berkas</li>
                        @elseif($role->name === 'penghulu')
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Kalender tugas akad nikah</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Informasi mahar &amp; bahasa akad</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Konfirmasi kesediaan penugasan</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Update pelaksanaan akad (berita acara)</li>
                        @else
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Mengisi data kedua calon mempelai &amp; wali</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Checklist dokumen otomatis</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Upload berkas &amp; pantau verifikasi</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pembuatan undangan digital online</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i> Pendaftaran kegiatan nikah massal</li>
                        @endif
                    </ul>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
