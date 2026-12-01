@extends('layouts.dashboard')

@section('title', 'Reset Seluruh Data Sistem')
@section('page_title', 'Reset Seluruh Data Operasional Website')
@section('page_subtitle', 'Alat pemeliharaan data simulasi dan pengujian sistem MauNikah.')

@section('content')
<div class="container-fluid px-0" style="max-width: 1050px;">
    <!-- Breadcrumb / Header Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small">
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('superadmin.settings') }}" class="text-decoration-none text-muted">Pengaturan</a></li>
                    <li class="breadcrumb-item active text-danger fw-bold" aria-current="page">Reset Seluruh Data</li>
                </ol>
            </nav>
            <h4 class="fw-bold font-serif text-dark mb-0">Reset Seluruh Data Sistem</h4>
        </div>
        <div>
            <a href="{{ route('superadmin.settings') }}" class="btn btn-outline-secondary btn-sm">
                <i data-lucide="arrow-left" style="width: 14px; height: 14px;" class="me-1"></i> Kembali ke Pengaturan
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 4px solid #16A34A !important;">
            <div class="d-flex align-items-center">
                <i data-lucide="check-circle" class="me-2 text-success" style="width: 22px; height: 22px;"></i>
                <div>
                    <strong>Operasi Berhasil:</strong> {{ session('success') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 4px solid #DC2626 !important;">
            <div class="d-flex align-items-center">
                <i data-lucide="alert-triangle" class="me-2 text-danger" style="width: 22px; height: 22px;"></i>
                <div>
                    <strong>Peringatan Validasi:</strong> {{ session('error') }}
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Danger Zone Hero Banner -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden" style="background: linear-gradient(135deg, #7F1D1D 0%, #991B1B 50%, #B91C1C 100%); color: #FFFFFF;">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-start gap-4">
                <div class="rounded-4 p-3 d-none d-md-flex align-items-center justify-content-center" style="background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(8px); width: 72px; height: 72px; flex-shrink: 0;">
                    <i data-lucide="alert-octagon" style="width: 40px; height: 40px; stroke: #FEE2E2;"></i>
                </div>
                <div>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1 text-uppercase fw-bold mb-2" style="letter-spacing: 1px; font-size: 0.72rem; background: #FFFFFF !important; color: #991B1B !important;">
                        ZONA BERBAHAYA (DANGER ZONE)
                    </span>
                    <h3 class="fw-bold font-serif mb-2 text-white">Reset Seluruh Data Operasional Website</h3>
                    <p class="mb-0 text-white-50" style="max-width: 780px; font-size: 0.95rem; line-height: 1.6;">
                        Fitur ini digunakan untuk <strong>mengosongkan seluruh data operasional</strong> dan transaksi pernikahan di MauNikah agar alur pendaftaran dapat dimulai kembali dari awal layaknya website baru (Fresh Install), <strong>tanpa menghapus akun pengguna atau hak akses login</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Live Operational Stats Overview -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center h-100">
                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Total Data Operasional</small>
                <div class="display-6 fw-bold text-danger my-1">{{ number_format($totalRecords, 0, ',', '.') }}</div>
                <span class="badge bg-danger-subtle text-danger align-self-center px-2 py-1" style="font-size: 0.7rem;">Siap Dibersihkan</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center h-100">
                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Pengajuan &amp; Biodata</small>
                <div class="display-6 fw-bold text-dark my-1">{{ $stats['marriage_applications'] }}</div>
                <small class="text-muted" style="font-size: 0.75rem;">{{ $stats['couple_profiles'] }} Profil Mempelai</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center h-100">
                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Berkas &amp; Verifikasi</small>
                <div class="display-6 fw-bold text-dark my-1">{{ $stats['application_documents'] }}</div>
                <small class="text-muted" style="font-size: 0.75rem;">{{ $stats['document_verifications'] }} Riwayat Verifikasi</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-3 p-3 bg-white text-center h-100">
                <small class="text-muted text-uppercase fw-semibold" style="font-size: 0.75rem;">Jadwal &amp; Undangan</small>
                <div class="display-6 fw-bold text-dark my-1">{{ $stats['marriage_schedules'] + $stats['wedding_invitations'] }}</div>
                <small class="text-muted" style="font-size: 0.75rem;">{{ $stats['invitation_photos'] }} Foto Galeri</small>
            </div>
        </div>
    </div>

    <!-- Comparison: Data to Wipe vs Data to Preserve -->
    <div class="row g-4 mb-4">
        <!-- Purged Data Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-danger bg-opacity-10 border-0 p-3 px-4 d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                        <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-danger mb-0">Data yang Akan Dihapus Bersih</h6>
                        <small class="text-muted">Dibersihkan dari database dan media storage</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Pendaftaran &amp; Nomor Registrasi Nikah</span>
                                <small class="text-muted">Seluruh nomor pengajuan (<code>MN-YYYYMM-XXXX</code>), status pendaftaran, dan catatan pendaftaran.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Biodata Kedua Mempelai &amp; Data Orang Tua</span>
                                <small class="text-muted">NIK, tempat tanggal lahir, status sebelum menikah, pekerjaan, alamat, nama orang tua, dan wali nikah.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Berkas Fisik, Dokumen Persyaratan &amp; Foto</span>
                                <small class="text-muted">File upload PDF/JPG di <code>storage/documents</code> dan foto kedua mempelai di <code>storage/photos</code>.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Riwayat Pemeriksaan &amp; Verifikasi Dokumen KUA</span>
                                <small class="text-muted">Catatan verifikator, status validasi per berkas, dan histori catatan perbaikan dokumen.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Penjadwalan Akad &amp; Penugasan Penghulu</span>
                                <small class="text-muted">Jadwal akad nikah (waktu &amp; lokasi) dan penugasan penghulu bertugas.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Undangan Digital, Album Galeri &amp; Ucapan Doa Tamu</span>
                                <small class="text-muted">Pengaturan undangan, album foto di <code>storage/invitation_gallery</code>, dan ucapan selamat dari para tamu.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="x-circle" class="text-danger flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Notifikasi &amp; Log Aktivitas Operasional Lama</span>
                                <small class="text-muted">Seluruh lonceng notifikasi pengguna dan riwayat log aktivitas transaksi lama.</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Preserved Data Card -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                <div class="card-header bg-success bg-opacity-10 border-0 p-3 px-4 d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                        <i data-lucide="shield-check" style="width: 14px; height: 14px;"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold text-success mb-0">Data yang Tetap Dipertahankan (Aman)</h6>
                        <small class="text-muted">Tidak dihapus sehingga pengguna dapat tetap login</small>
                    </div>
                </div>
                <div class="card-body p-4">
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="check-circle-2" class="text-success flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Akun Login Seluruh 5 Role Pengguna</span>
                                <small class="text-muted">Akun Super Admin, Admin KUA, Penghulu, Verifikator, dan Calon Pengantin tetap dapat login dengan email &amp; password yang sama.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="check-circle-2" class="text-success flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Struktur Hak Akses (Role &amp; Permissions RBAC)</span>
                                <small class="text-muted">Semua mapping peran dan izin akses tetap utuh sesuai arsitektur otentikasi sistem.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="check-circle-2" class="text-success flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Profil Petugas &amp; Penghulu KUA</span>
                                <small class="text-muted">Profil NIP, instansi KUA penugasan, dan status ketersediaan penghulu KUA tetap tersimpan.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="check-circle-2" class="text-success flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Master Persyaratan Dokumen Pernikahan</span>
                                <small class="text-muted">Katalog 17 dokumen syarat pernikahan (KTP, KK, N1, N2, N4, Rekomendasi Nikah, dll) tetap siap digunakan.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="check-circle-2" class="text-success flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Tema Undangan Digital &amp; Banner Promosi</span>
                                <small class="text-muted">Pilihan desain tema undangan (Modern Emerald, Elegant Gold, dll) dan materi banner promosi KUA.</small>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i data-lucide="check-circle-2" class="text-success flex-shrink-0 mt-1" style="width: 18px; height: 18px;"></i>
                            <div>
                                <span class="fw-semibold text-dark d-block">Panduan Layanan &amp; Konfigurasi Sistem</span>
                                <small class="text-muted">Artikel panduan pernikahan KUA serta konfigurasi domain &amp; identitas instansi KUA.</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Form Card -->
    <div class="card border-0 shadow-sm rounded-4 bg-white p-4 p-md-5 mb-4" style="border: 1px solid #FECACA !important;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h5 class="fw-bold text-dark font-serif mb-2">Formulir Konfirmasi Eksekusi Reset</h5>
                <p class="text-muted small mb-3">
                    Untuk mencegah kesalahan reset yang tidak disengaja, sistem memerlukan konfirmasi teks khusus. Ketik frasa di bawah ini dengan huruf kapital secara tepat:
                </p>
                <div class="d-inline-flex align-items-center gap-2 p-2 px-3 rounded-3 bg-light border mb-3">
                    <code class="fw-bold text-danger fs-6 user-select-all" id="targetPhrase">RESET SELURUH DATA MAUNIKAH</code>
                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.72rem;" onclick="copyPhrase()">
                        <i data-lucide="copy" style="width: 12px; height: 12px;"></i> Salin
                    </button>
                </div>

                <form id="resetForm" method="POST" action="{{ route('superadmin.settings.reset.execute') }}">
                    @csrf
                    <div class="mb-3" style="max-width: 500px;">
                        <label for="confirmationInput" class="form-label small fw-semibold text-dark">
                            Ketik Frasa Konfirmasi di sini:
                        </label>
                        <input type="text" 
                               name="confirmation_phrase" 
                               id="confirmationInput" 
                               class="form-control form-control-lg font-monospace text-uppercase" 
                               placeholder="RESET SELURUH DATA MAUNIKAH" 
                               autocomplete="off" 
                               required>
                        <div id="phraseMatchFeedback" class="small mt-1 text-muted">
                            Ketik frasa di atas persis sama untuk membuka tombol eksekusi.
                        </div>
                    </div>

                    <button type="button" 
                            id="btnTriggerModal" 
                            class="btn btn-danger btn-lg px-4 d-inline-flex align-items-center gap-2" 
                            disabled 
                            data-bs-toggle="modal" 
                            data-bs-target="#finalConfirmationModal">
                        <i data-lucide="alert-triangle" style="width: 20px; height: 20px;"></i>
                        <span>Reset Seluruh Data Website</span>
                    </button>
                </form>
            </div>

            <div class="col-lg-4 mt-4 mt-lg-0 text-center">
                <div class="p-4 rounded-4 bg-light border d-inline-block text-start">
                    <div class="d-flex align-items-center gap-2 text-warning mb-2">
                        <i data-lucide="info" style="width: 18px; height: 18px;" class="text-danger"></i>
                        <span class="fw-bold text-dark small">Efek Pasca-Reset:</span>
                    </div>
                    <ul class="small text-muted ps-3 mb-0" style="line-height: 1.6;">
                        <li>Semua dashboard role akan menampilkan status 0 pendaftar.</li>
                        <li>Calon pengantin dapat langsung mengisi formulir pendaftaran baru dari awal.</li>
                        <li>Verifikator &amp; Penghulu akan langsung tersinkronisasi membaca database yang sama.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Kedua (Secondary Confirmation Modal) -->
<div class="modal fade" id="finalConfirmationModal" tabindex="-1" aria-labelledby="finalConfirmationModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white p-4">
                <div class="d-flex align-items-center gap-2">
                    <i data-lucide="alert-octagon" style="width: 28px; height: 28px;"></i>
                    <h5 class="modal-title fw-bold mb-0" id="finalConfirmationModalLabel">Konfirmasi Terakhir Eksekusi Reset</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="rounded-circle bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center p-3 mb-3">
                    <i data-lucide="trash-2" style="width: 44px; height: 44px;"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Apakah Anda Yakin Ingin Mengosongkan Data?</h5>
                <p class="text-muted small mb-3">
                    Tindakan ini <strong>tidak dapat dibatalkan (irreversible)</strong>. Seluruh data transaksi, pengajuan nikah, biodata mempelai, dokumen upload, dan foto galeri akan dihapus permanen dari sistem.
                </p>
                <div class="p-3 bg-light rounded-3 border text-start small mb-0">
                    <div class="text-success fw-semibold mb-1">
                        <i data-lucide="check" style="width: 14px; height: 14px;" class="me-1"></i> Akun pengguna tetap aman dan bisa login kembali.
                    </div>
                    <div class="text-danger fw-semibold">
                        <i data-lucide="alert-circle" style="width: 14px; height: 14px;" class="me-1"></i> Seluruh file lampiran dokumen &amp; foto di storage akan dibersihkan.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light p-3 px-4 d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary px-3" data-bs-dismiss="modal">
                    Batal, Kembali
                </button>
                <button type="button" id="btnFinalSubmit" class="btn btn-danger px-4 d-inline-flex align-items-center gap-2">
                    <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    <i data-lucide="check-circle" id="btnIcon" style="width: 18px; height: 18px;"></i>
                    <span id="btnText">Ya, Bersihkan &amp; Reset Sekarang</span>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const targetPhrase = "RESET SELURUH DATA MAUNIKAH";
        const input = document.getElementById('confirmationInput');
        const triggerBtn = document.getElementById('btnTriggerModal');
        const feedback = document.getElementById('phraseMatchFeedback');
        const finalSubmitBtn = document.getElementById('btnFinalSubmit');
        const resetForm = document.getElementById('resetForm');
        const btnSpinner = document.getElementById('btnSpinner');
        const btnIcon = document.getElementById('btnIcon');
        const btnText = document.getElementById('btnText');

        if (input) {
            input.addEventListener('input', function () {
                const val = this.value.trim().toUpperCase();
                if (val === targetPhrase) {
                    triggerBtn.removeAttribute('disabled');
                    triggerBtn.classList.remove('btn-secondary');
                    triggerBtn.classList.add('btn-danger');
                    feedback.innerHTML = '<span class="text-success fw-semibold"><i data-lucide="check" style="width: 14px; height: 14px;" class="me-1"></i> Frasa cocok! Silakan klik tombol di bawah untuk melanjutkan.</span>';
                } else {
                    triggerBtn.setAttribute('disabled', 'disabled');
                    triggerBtn.classList.remove('btn-danger');
                    triggerBtn.classList.add('btn-secondary');
                    feedback.innerHTML = '<span class="text-muted">Ketik frasa di atas persis sama untuk membuka tombol eksekusi.</span>';
                }
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });
        }

        if (finalSubmitBtn) {
            finalSubmitBtn.addEventListener('click', function () {
                // Show spinner & disable button to prevent double-submit
                finalSubmitBtn.setAttribute('disabled', 'disabled');
                if (btnSpinner) btnSpinner.classList.remove('d-none');
                if (btnIcon) btnIcon.classList.add('d-none');
                if (btnText) btnText.textContent = 'Sedang Memproses Reset...';

                // Submit form
                resetForm.submit();
            });
        }
    });

    function copyPhrase() {
        const text = "RESET SELURUH DATA MAUNIKAH";
        navigator.clipboard.writeText(text).then(() => {
            const input = document.getElementById('confirmationInput');
            if (input) {
                input.value = text;
                input.dispatchEvent(new Event('input'));
                input.focus();
            }
        });
    }
</script>
@endpush
