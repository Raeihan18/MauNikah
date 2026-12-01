@extends('layouts.app')

@section('title', 'MauNikah — Sistem Informasi Persiapan Administrasi & Layanan Digital Pernikahan')

@section('content')
<!-- Hero Section -->
<section class="py-5" style="background: linear-gradient(135deg, rgba(250, 246, 240, 0.95), rgba(253, 251, 247, 0.98)), url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80') center/cover;">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge bg-mn-gold px-3 py-2 rounded-pill text-white fw-semibold mb-3">
                    <i class="bi bi-shield-check me-1"></i> Layanan Persiapan Administrasi Terpadu
                </span>
                <h1 class="display-4 fw-bold text-mn-primary mb-3 font-serif">
                    Mempersiapkan Hari Bahagia, Menjadi Lebih Mudah & Terstruktur
                </h1>
                <p class="lead text-muted mb-4">
                    MauNikah mengintegrasikan pengisian data calon pengantin, checklist persyaratan otomatis berdasarkan kondisi pasangan, verifikasi berkas KUA, jadwal akad, undangan digital online, hingga pendaftaran nikah massal dalam satu ekosistem.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn btn-mn-primary btn-lg shadow-sm">
                        <i class="bi bi-pencil-square me-2"></i> Mulai Persiapan Nikah
                    </a>
                    <a href="{{ route('public.guides') }}" class="btn btn-mn-outline btn-lg">
                        <i class="bi bi-journal-check me-2"></i> Cek Syarat & Panduan
                    </a>
                </div>

                <!-- Fast Feature Badges -->
                <div class="row mt-5 pt-3 g-3 border-top border-secondary-subtle">
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-magic fs-2 text-mn-gold me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Checklist Otomatis</h6>
                                <small class="text-muted">Sesuai kondisi mempelai</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-shield-lock-fill fs-2 text-mn-gold me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Verifikasi Online</h6>
                                <small class="text-muted">Aman & terpantau</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-envelope-paper-heart fs-2 text-mn-gold me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">Undangan Online</h6>
                                <small class="text-muted">Banyak pilihan tema</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <!-- Countdown Widget Card -->
                <div class="card card-custom p-4 border-0 shadow-lg position-relative overflow-hidden">
                    <div class="position-absolute top-0 start-0 w-100 bg-mn-primary" style="height: 6px;"></div>
                    <div class="text-center mb-3">
                        <i class="bi bi-heartbreak-fill text-mn-gold fs-1 d-none"></i>
                        <span class="badge bg-light text-mn-primary px-3 py-1 rounded-pill fw-semibold border">
                            <i class="bi bi-alarm me-1"></i> Hitung Mundur Pernikahan
                        </span>
                        <h4 class="mt-2 fw-bold font-serif">Menuju Hari Sakral</h4>
                        @if($upcomingApp && !empty($upcomingApp->coupleProfile?->groom_name) && !empty($upcomingApp->coupleProfile?->bride_name))
                            <p class="text-muted small mb-0 fw-semibold">{{ $upcomingApp->coupleProfile->groom_name }} & {{ $upcomingApp->coupleProfile->bride_name }}</p>
                            <small class="text-mn-gold fw-semibold">{{ \Carbon\Carbon::parse($upcomingApp->proposed_date)->format('d F Y') }}</small>
                        @else
                            <p class="text-muted small mb-0">Hitung Mundur Waktu Menuju Akad Nikah</p>
                            <small class="text-mn-gold fw-semibold">{{ now()->addDays(28)->format('d F Y') }}</small>
                        @endif
                    </div>

                    <!-- Countdown Timer Units -->
                    <div class="row g-2 text-center my-3" id="weddingCountdown">
                        <div class="col-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <h2 class="mb-0 fw-bold text-mn-primary" id="cdDays">28</h2>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Hari</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <h2 class="mb-0 fw-bold text-mn-primary" id="cdHours">14</h2>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Jam</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <h2 class="mb-0 fw-bold text-mn-primary" id="cdMinutes">35</h2>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Menit</small>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-3 bg-light rounded-3 border">
                                <h2 class="mb-0 fw-bold text-mn-primary" id="cdSeconds">50</h2>
                                <small class="text-muted text-uppercase" style="font-size: 0.7rem;">Detik</small>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-mn-cream p-3 border-0 rounded-3 mt-2 text-center">
                        <small class="text-muted d-block mb-2">Ingin membuat hitung mundur dan undangan digital Anda sendiri?</small>
                        <a href="{{ route('register') }}" class="btn btn-mn-gold btn-sm fw-bold">Buat Undangan Digital Gratis</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5 Alur Langkah Administrasi Nikah -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge bg-light text-mn-primary px-3 py-2 rounded-pill fw-semibold border">Alur Pelayanan Digital</span>
            <h2 class="fw-bold font-serif mt-2">5 Tahapan Mudah Menuju Akad Nikah</h2>
            <p class="text-muted">Proses terstruktur dan transparan mempermudah calon pengantin dan petugas KUA</p>
        </div>

        <div class="row g-4">
            <div class="col-lg col-md-4 col-sm-6 text-center">
                <div class="p-3">
                    <div class="rounded-circle bg-mn-primary text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 64px; height: 64px;">
                        <span class="fs-4 fw-bold">1</span>
                    </div>
                    <h6 class="fw-bold">Daftar Akun</h6>
                    <p class="text-muted small">Registrasi calon pengantin secara online melalui sistem MauNikah.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 text-center">
                <div class="p-3">
                    <div class="rounded-circle bg-mn-primary text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 64px; height: 64px;">
                        <span class="fs-4 fw-bold">2</span>
                    </div>
                    <h6 class="fw-bold">Isi Data Mempelai</h6>
                    <p class="text-muted small">Lengkapi identitas kedua calon pengantin, wali, mahar, dan rencana akad.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 text-center">
                <div class="p-3">
                    <div class="rounded-circle bg-mn-gold text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 64px; height: 64px;">
                        <span class="fs-4 fw-bold">3</span>
                    </div>
                    <h6 class="fw-bold">Unggah Dokumen</h6>
                    <p class="text-muted small">Checklist otomatis menentukan berkas wajib (KTP, KK, N1, N2, N4, dll).</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 text-center">
                <div class="p-3">
                    <div class="rounded-circle bg-mn-primary text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 64px; height: 64px;">
                        <span class="fs-4 fw-bold">4</span>
                    </div>
                    <h6 class="fw-bold">Verifikasi KUA</h6>
                    <p class="text-muted small">Verifikator memeriksa berkas secara teliti dan memberikan catatan bila revisi.</p>
                </div>
            </div>
            <div class="col-lg col-md-4 col-sm-6 text-center">
                <div class="p-3">
                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 64px; height: 64px;">
                        <i class="bi bi-check2 fs-3"></i>
                    </div>
                    <h6 class="fw-bold">Jadwal & Penghulu</h6>
                    <p class="text-muted small">Penetapan jadwal resmi akad nikah dan konfirmasi penugasan penghulu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kegiatan Nikah Massal Aktif -->
@if($massWeddings->count() > 0)
<section class="py-5 bg-mn-cream">
    <div class="container py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
            <div>
                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-semibold">Program Khusus</span>
                <h2 class="fw-bold font-serif mt-2 mb-1">Pendaftaran Nikah Massal Gratis</h2>
                <p class="text-muted mb-0">Fasilitas terpadu bagi masyarakat yang memenuhi persyaratan khusus.</p>
            </div>
            <a href="{{ route('public.mass_weddings') }}" class="btn btn-mn-outline btn-sm">Lihat Seluruh Kegiatan <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="row g-4">
            @foreach($massWeddings as $mw)
                <div class="col-md-4">
                    <div class="card card-custom h-100 overflow-hidden">
                        <div class="bg-mn-primary p-4 text-white text-center">
                            <i class="bi bi-award fs-1 text-mn-gold mb-2"></i>
                            <h5 class="fw-bold mb-1 font-serif text-white">{{ $mw->title }}</h5>
                            <span class="badge bg-light text-dark rounded-pill">{{ \Carbon\Carbon::parse($mw->event_date)->format('d F Y') }}</span>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-muted small mb-3">{{ Str::limit($mw->description, 130) }}</p>
                            <div class="mt-auto">
                                <ul class="list-unstyled small text-muted mb-3">
                                    <li><i class="bi bi-geo-alt text-mn-gold me-2"></i> {{ $mw->location_name }}</li>
                                    <li><i class="bi bi-people text-mn-gold me-2"></i> Kuota: <strong>{{ $mw->quota }} Pasangan</strong></li>
                                    <li><i class="bi bi-calendar-x text-mn-gold me-2"></i> Tutup: {{ \Carbon\Carbon::parse($mw->registration_end)->format('d M Y') }}</li>
                                </ul>
                                <a href="{{ route('public.mass_wedding_detail', $mw->slug) }}" class="btn btn-mn-primary w-100">
                                    Detail & Daftar Peserta
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Undangan Online Digital Showroom -->
<section class="py-5 bg-white">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-light text-mn-gold px-3 py-1 rounded-pill fw-semibold border">Nilai Tambah MauNikah</span>
            <h2 class="fw-bold font-serif mt-2">Undangan Pernikahan Digital Elegan</h2>
            <p class="text-muted">Buat halaman undangan khusus dengan subdomain sendiri (contoh: <code>pasangan.maunikah.test</code>)</p>
        </div>

        <div class="row g-4">
            @foreach($themes as $theme)
                <div class="col-lg-3 col-md-6">
                    <div class="card card-custom h-100 overflow-hidden text-center">
                        <div class="p-4" style="background-color: {{ $theme->color_palette['bg'] ?? '#FAF6F0' }}; min-height: 180px; display: flex; flex-direction: column; justify-content: center; align-items: center; border-bottom: 1px solid rgba(0,0,0,0.05);">
                            <i class="bi bi-envelope-paper-heart-fill fs-1" style="color: {{ $theme->color_palette['accent'] ?? '#C5A059' }}"></i>
                            <h5 class="fw-bold mt-2 font-serif" style="color: {{ $theme->color_palette['primary'] ?? '#5C4033' }}">{{ $theme->name }}</h5>
                            <span class="badge bg-white text-dark shadow-sm px-2 py-1 small">Tema Responsif</span>
                        </div>
                        <div class="card-body p-3">
                            <a href="{{ ($previewInv = \App\Models\WeddingInvitation::first()) ? route('invitation.show', $previewInv->slug) : route('public.themes') }}" target="_blank" class="btn btn-sm btn-mn-outline w-100">
                                <i class="bi bi-eye me-1"></i> Live Preview
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('public.themes') }}" class="btn btn-mn-gold px-4 py-2">
                <i class="bi bi-palette me-2"></i> Jelajahi Seluruh Pilihan Tema
            </a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5 bg-mn-primary text-white text-center">
    <div class="container py-4">
        <h2 class="display-6 fw-bold font-serif text-white mb-3">Siap Mengurus Persiapan Pernikahan Anda?</h2>
        <p class="lead text-light-50 mb-4 mx-auto" style="max-width: 650px;">
            Daftar sekarang dan nikmati kemudahan pengelolaan berkas, verifikasi cepat, serta pembuatan undangan online langsung di satu platform MauNikah.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('register') }}" class="btn btn-mn-gold btn-lg px-4 shadow">Daftar Akun Calon Pengantin</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Masuk Portal Petugas</a>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Countdown Timer logic
    @if($upcomingApp)
        const targetDate = new Date("{{ $upcomingApp->proposed_date }}T{{ $upcomingApp->proposed_time }}").getTime();
    @else
        const targetDate = new Date().getTime() + (28 * 24 * 60 * 60 * 1000);
    @endif

    function updateCountdown() {
        const now = new Date().getTime();
        const difference = targetDate - now;

        if (difference > 0) {
            const days = Math.floor(difference / (1000 * 60 * 60 * 24));
            const hours = Math.floor((difference % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((difference % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((difference % (1000 * 60)) / 1000);

            document.getElementById('cdDays').innerText = days;
            document.getElementById('cdHours').innerText = hours;
            document.getElementById('cdMinutes').innerText = minutes;
            document.getElementById('cdSeconds').innerText = seconds;
        }
    }

    setInterval(updateCountdown, 1000);
    updateCountdown();
</script>
@endpush
@endsection
