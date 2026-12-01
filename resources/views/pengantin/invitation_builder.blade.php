@extends('layouts.dashboard')

@section('title', 'Builder Undangan Digital')
@section('page_title', 'Builder Undangan Digital')
@section('page_subtitle', 'Kustomisasi desain, live sync biodata KUA, dan bagikan undangan digital pernikahan Anda.')

@section('content')
<div class="row g-4">
    <!-- Header Banner -->
    <div class="col-12">
        <div class="card card-custom p-4 p-md-5 border-0 shadow-sm" style="background: linear-gradient(135deg, #064E3B 0%, #0B5D46 100%); color: #fff;">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <span class="badge px-3 py-1 rounded-pill mb-2" style="background-color: #D6A441; color: #172B2A; font-weight: 600;">
                        <i class="bi bi-stars me-1"></i> Sistem Undangan Digital Otomatis
                    </span>
                    <h3 class="fw-bold font-serif mb-1 text-white">Kelola Undangan Pernikahan Digital</h3>
                    <p class="text-white-50 mb-0 small">
                        Terintegrasi langsung dengan database KUA. Seluruh nama mempelai, orang tua, dan agenda akad tersinkron otomatis.
                    </p>
                </div>
                @if($invitation && $invitation->is_published)
                    <div class="mt-3 mt-md-0 d-flex gap-2">
                        <a href="{{ route('invitation.short', $invitation->slug) }}" target="_blank" class="btn px-4 fw-bold" style="background-color: #D6A441; color: #172B2A;">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Undangan (/i/{{ $invitation->slug }})
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="col-12">
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="col-12">
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Card 1: Generator Link Tamu Undangan (Personalized URL ?to=...) -->
    @if($invitation && $invitation->is_published)
    <div class="col-12">
        <div class="card card-custom p-4 border shadow-sm">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                        <i class="bi bi-share-fill"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">Generator Link Tamu Undangan</h5>
                        <small class="text-muted">Buat tautan personalisasi khusus untuk setiap nama tamu atau keluarga (contoh: <code>?to=Nama%20Tamu</code>)</small>
                    </div>
                </div>
                <span class="badge bg-warning-subtle text-dark border px-3 py-1">Fitur Personalisasi</span>
            </div>

            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nama Tamu / Keluarga yang Dituju</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" id="guestInputName" class="form-control" placeholder="Contoh: Rehan & Anshori" value="Bapak/Ibu/Sahabat">
                    </div>
                </div>
                <div class="col-md-7">
                    <label class="form-label small fw-semibold">Tautan Personal Siap Dibagikan</label>
                    <div class="input-group">
                        <input type="text" id="personalizedUrl" class="form-control bg-light font-monospace small" readonly value="{{ url('/i/' . $invitation->slug) }}?to=Bapak%2FIbu%2FSahabat">
                        <button class="btn btn-outline-secondary" type="button" id="copyUrlBtn" title="Salin Tautan">
                            <i class="bi bi-clipboard me-1"></i> Salin
                        </button>
                        <a href="#" target="_blank" id="waShareBtn" class="btn btn-success text-white">
                            <i class="bi bi-whatsapp me-1"></i> Kirim WA
                        </a>
                    </div>
                </div>
            </div>
            <div id="copyToast" class="text-success small mt-2 fw-semibold" style="display: none;">
                <i class="bi bi-check2-circle me-1"></i> Tautan berhasil disalin ke clipboard!
            </div>
        </div>
    </div>
    @endif

    <!-- Card 2: Live Sync Biodata Mempelai (Read-Only Single Source of Truth) -->
    <div class="col-12">
        <div class="card card-custom p-4 border shadow-sm">
            <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                        <i class="bi bi-link-45deg fs-5"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">1. Data Kedua Mempelai (Live Sync KUA)</h5>
                        <small class="text-success fw-semibold">
                            <i class="bi bi-check-circle-fill me-1"></i> Tersinkron Otomatis dari Menu "Data Kedua Mempelai"
                        </small>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
                    <button type="button" class="btn btn-sm btn-warning text-dark fw-bold rounded-pill px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalGantiFoto">
                        <i class="bi bi-camera-fill me-1"></i> Ganti Foto Mempelai
                    </button>
                    <a href="{{ route('pengantin.profile') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        <i class="bi bi-pencil-square me-1"></i> Edit di Data Kedua Mempelai
                    </a>
                </div>
            </div>

            <div class="alert alert-light border d-flex align-items-center gap-3 py-2 px-3 mb-3 rounded-3">
                <i class="bi bi-info-circle-fill fs-4" style="color: #064E3B;"></i>
                <div class="small">
                    <strong>Ketentuan Sistem:</strong> Seluruh informasi nama resmi, gelar, nama panggilan, orang tua, dan foto kedua mempelai diambil langsung dari data verifikasi KUA Anda. Perubahan pada menu biodata akan seketika tampil di undangan ini tanpa perlu input ulang.
                </div>
            </div>

            @if(isset($pasFotoDoc) && $pasFotoDoc && (!$profile->groom_photo || !$profile->bride_photo))
            <div class="alert bg-success-subtle border border-success-subtle text-success-emphasis d-flex flex-wrap align-items-center justify-content-between p-3 mb-4 rounded-3 shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <span class="p-2 bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px;">
                        <i class="bi bi-person-bounding-box fs-5"></i>
                    </span>
                    <div>
                        <div class="fw-bold">Pas Foto Gandeng KUA Sudah Terunggah di Dokumen Persyaratan!</div>
                        <div class="small text-muted">Berkas: <strong>{{ $pasFotoDoc->original_name }}</strong>. Ingin foto ini langsung tampil sebagai foto profil mempelai?</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('pengantin.photos.update') }}" class="mt-2 mt-md-0">
                    @csrf
                    <input type="hidden" name="sync_from_kua_doc" value="1">
                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm fw-semibold">
                        <i class="bi bi-arrow-repeat me-1"></i> Terapkan Pas Foto KUA ke Profil
                    </button>
                </form>
            </div>
            @endif

            <div class="row g-4">
                <!-- Groom Card -->
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100 position-relative">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <img src="{{ $profile->groom_photo_url }}" alt="Foto Suami" class="rounded-circle border border-2 shadow-sm" style="width: 65px; height: 65px; object-fit: cover; border-color: #064E3B !important;">
                                    <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 p-0 rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px;" data-bs-toggle="modal" data-bs-target="#modalGantiFoto" title="Ganti Foto Mempelai Pria">
                                        <i class="bi bi-camera-fill"></i>
                                    </button>
                                </div>
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary small">Mempelai Pria</span>
                                    <h6 class="fw-bold font-serif mb-0" style="color: #064E3B;">{{ $profile->groom_name ?: 'Belum diisi di Biodata' }}</h6>
                                    <small class="text-muted">Panggilan: <strong>{{ $profile->groom_short_name }}</strong></small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalGantiFoto">
                                <i class="bi bi-camera me-1"></i> {{ $profile->groom_photo ? 'Ganti Foto' : 'Unggah Foto' }}
                            </button>
                        </div>
                        <div class="small">
                            <div class="text-muted">Keterangan Keluarga:</div>
                            <div class="fw-semibold text-dark">{{ $profile->groom_parents_formatted }}</div>
                            <div class="text-muted mt-2">Alamat Asal:</div>
                            <div class="text-muted">{{ $profile->groom_address ?: 'Belum diisi di Biodata' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Bride Card -->
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded-3 border h-100 position-relative">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <img src="{{ $profile->bride_photo_url }}" alt="Foto Istri" class="rounded-circle border border-2 shadow-sm" style="width: 65px; height: 65px; object-fit: cover; border-color: #D6A441 !important;">
                                    <button type="button" class="btn btn-sm btn-dark position-absolute bottom-0 end-0 p-0 rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 24px; height: 24px; font-size: 11px;" data-bs-toggle="modal" data-bs-target="#modalGantiFoto" title="Ganti Foto Mempelai Wanita">
                                        <i class="bi bi-camera-fill"></i>
                                    </button>
                                </div>
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary small">Mempelai Wanita</span>
                                    <h6 class="fw-bold font-serif mb-0" style="color: #064E3B;">{{ $profile->bride_name ?: 'Belum diisi di Biodata' }}</h6>
                                    <small class="text-muted">Panggilan: <strong>{{ $profile->bride_short_name }}</strong></small>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 py-1 small fw-semibold" data-bs-toggle="modal" data-bs-target="#modalGantiFoto">
                                <i class="bi bi-camera me-1"></i> {{ $profile->bride_photo ? 'Ganti Foto' : 'Unggah Foto' }}
                            </button>
                        </div>
                        <div class="small">
                            <div class="text-muted">Keterangan Keluarga:</div>
                            <div class="fw-semibold text-dark">{{ $profile->bride_parents_formatted }}</div>
                            <div class="text-muted mt-2">Alamat Asal:</div>
                            <div class="text-muted">{{ $profile->bride_address ?: 'Belum diisi di Biodata' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Builder Form -->
    <div class="col-12">
        <form method="POST" action="{{ route('pengantin.invitation.update') }}">
            @csrf

            <!-- Card 3: Live Sync Jadwal Akad & Input Resepsi -->
            <div class="card card-custom p-4 border shadow-sm mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                            <i class="bi bi-calendar-event fs-5"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">2. Jadwal & Lokasi Acara</h5>
                            <small class="text-muted">Akad nikah tersinkron otomatis dari data KUA; lengkapi rincian resepsi di bawah.</small>
                        </div>
                    </div>
                    <a href="{{ route('pengantin.application') }}" class="btn btn-sm btn-outline-success mt-2 mt-md-0">
                        <i class="bi bi-pencil-square me-1"></i> Edit di Rencana Akad
                    </a>
                </div>

                <div class="row g-4">
                    <!-- Akad Nikah (Live Sync) -->
                    @php
                        $resolvedAkad = $invitation ? $invitation->resolved_akad : [];
                    @endphp
                    <div class="col-md-6 border-end">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold font-serif mb-0" style="color: #064E3B;">
                                <i class="bi bi-gem text-warning me-1"></i> Akad Nikah (Data Resmi KUA)
                            </h6>
                            <span class="badge bg-success-subtle text-success small">Live Sourced</span>
                        </div>
                        <div class="p-3 bg-light rounded-3 mb-3 border">
                            <div class="mb-2">
                                <small class="text-muted d-block">Tanggal Pelaksanaan:</small>
                                <strong class="text-dark">{{ $resolvedAkad['date'] ?? '-' }}</strong>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Waktu Akad:</small>
                                <strong class="text-dark">{{ $resolvedAkad['time'] ?? '-' }}</strong>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Tempat / Lokasi:</small>
                                <strong class="text-dark">{{ $resolvedAkad['location'] ?? '-' }}</strong>
                            </div>
                            <div>
                                <small class="text-muted d-block">Alamat Lengkap:</small>
                                <span class="text-muted small">{{ $resolvedAkad['address'] ?? '-' }}</span>
                            </div>
                        </div>
                        <small class="text-muted">
                            <i class="bi bi-lock me-1"></i> Jadwal akad nikah diatur melalui menu pendaftaran nikah resmi untuk memastikan kesesuaian dengan agenda penghulu KUA.
                        </small>
                    </div>

                    <!-- Resepsi Pernikahan (Form Editable) -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h6 class="fw-bold font-serif mb-0" style="color: #064E3B;">
                                <i class="bi bi-hearts text-warning me-1"></i> Resepsi Pernikahan
                            </h6>
                            <span class="badge bg-light text-muted border small">Kustomisasi</span>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Tanggal & Hari Resepsi</label>
                            <input type="text" name="resepsi_date" class="form-control" value="{{ old('resepsi_date', $invitation?->event_details['resepsi']['date'] ?? $resolvedAkad['date'] ?? '') }}" placeholder="Contoh: Sabtu, 28 November 2026">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Waktu Resepsi</label>
                            <input type="text" name="resepsi_time" class="form-control" value="{{ old('resepsi_time', $invitation?->event_details['resepsi']['time'] ?? '13:00 - 17:00 WIB') }}" placeholder="Contoh: 11:00 - 16:00 WIB">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Nama Tempat / Gedung</label>
                            <input type="text" name="resepsi_location" class="form-control" value="{{ old('resepsi_location', $invitation?->event_details['resepsi']['location'] ?? '') }}" placeholder="Contoh: Ballroom Hotel Grand Sahid / Rumah Mempelai">
                        </div>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold">Alamat Lengkap Resepsi</label>
                            <textarea name="resepsi_address" class="form-control" rows="2" placeholder="Alamat jalan lengkap gedung/tempat resepsi">{{ old('resepsi_address', $invitation?->event_details['resepsi']['address'] ?? '') }}</textarea>
                        </div>
                        <div>
                            <label class="form-label small fw-semibold">Tautan Google Maps Resepsi</label>
                            <input type="url" name="resepsi_map_url" class="form-control" value="{{ old('resepsi_map_url', $invitation?->event_details['resepsi']['map_url'] ?? '') }}" placeholder="https://maps.app.goo.gl/...">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 4: Tema Desain & Pengaturan Tautan -->
            <div class="card card-custom p-4 border shadow-sm mb-4">
                <div class="d-flex align-items-center gap-2 border-bottom pb-3 mb-4">
                    <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                        <i class="bi bi-palette2 fs-5"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">3. Pilihan Tema & Tautan Undangan</h5>
                        <small class="text-muted">Pilih gaya visual yang elegan dan tentukan URL cantik undangan Anda.</small>
                    </div>
                </div>

                <!-- Theme Selection -->
                <div class="row g-3 mb-4">
                    @foreach($themes as $theme)
                        <div class="col-md-3 col-sm-6">
                            <label class="card p-3 text-center h-100 cursor-pointer border rounded-3 transition-all {{ old('wedding_theme_id', $invitation?->wedding_theme_id) == $theme->id ? 'border-2 border-warning shadow-sm' : '' }}">
                                <input type="radio" name="wedding_theme_id" value="{{ $theme->id }}" class="form-check-input mb-2 mx-auto" {{ old('wedding_theme_id', $invitation?->wedding_theme_id) == $theme->id ? 'checked' : ($loop->first && !$invitation ? 'checked' : '') }} required>
                                <i class="bi bi-palette-fill fs-2 mb-1" style="color: {{ $theme->color_palette['accent'] ?? '#D6A441' }}"></i>
                                <h6 class="fw-bold mb-1 font-serif text-dark">{{ $theme->name }}</h6>
                                <div class="d-flex justify-content-center gap-1 mt-2">
                                    <span class="d-inline-block rounded-circle" style="width: 14px; height: 14px; background-color: {{ $theme->color_palette['primary'] ?? '#064E3B' }};"></span>
                                    <span class="d-inline-block rounded-circle" style="width: 14px; height: 14px; background-color: {{ $theme->color_palette['accent'] ?? '#D6A441' }};"></span>
                                    <span class="d-inline-block rounded-circle" style="width: 14px; height: 14px; background-color: {{ $theme->color_palette['bg'] ?? '#FAF6F0' }};"></span>
                                </div>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Custom Slug / Alamat Undangan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white small">{{ url('/i/') }}/</span>
                            <input type="text" name="slug" class="form-control" value="{{ old('slug', $invitation?->slug ?: Str::slug($profile->groom_short_name . '-' . $profile->bride_short_name)) }}" placeholder="nama-pasangan" required>
                        </div>
                        <small class="text-muted">Undangan dapat diakses di <code>/i/{slug}</code> atau <code>/undangan/{slug}</code></small>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Dress Code / Busana Tamu</label>
                        <input type="text" name="dress_code" class="form-control" value="{{ old('dress_code', $invitation?->dress_code ?? 'Busana Muslim Rapi / Formal / Earth Tone') }}" placeholder="Contoh: Busana Muslim / Formal / Pastel">
                    </div>
                </div>
            </div>

            <!-- Card 5: Kutipan Doa, Musik Latar & Streaming -->
            <div class="card card-custom p-4 border shadow-sm mb-4">
                <div class="d-flex align-items-center gap-2 border-bottom pb-3 mb-4">
                    <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                        <i class="bi bi-music-note-beamed fs-5"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">4. Kutipan Ayat, Musik & Live Streaming</h5>
                        <small class="text-muted">Nuansa syahdu dengan lantunan ayat suci dan alunan musik instrumental romantis.</small>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Judul Kutipan Ayat / Doa</label>
                        <input type="text" name="quote_title" class="form-control" value="{{ old('quote_title', $invitation?->quote_title ?: 'QS. Ar-Rum: 21') }}">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">URL Musik Latar (File MP3 Langsung)</label>
                        <input type="url" name="audio_background" class="form-control" value="{{ old('audio_background', $invitation?->audio_background ?: 'https://www.bensound.com/bensound-music/bensound-memories.mp3') }}" placeholder="https://domain.com/music.mp3">
                        <small class="text-muted">Musik otomatis diputar ketika tamu menekan tombol "Buka Undangan".</small>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Isi Kutipan Ayat / Makna Doa</label>
                        <textarea name="quote_body" class="form-control" rows="2">{{ old('quote_body', $invitation?->quote_body ?: 'Dan di antara tanda-tanda kebesaran-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang.') }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small fw-semibold">Tautan Siaran Langsung (Live Streaming YouTube / Zoom)</label>
                        <input type="url" name="streaming_link" class="form-control" value="{{ old('streaming_link', $invitation?->streaming_link) }}" placeholder="https://youtube.com/live/... atau https://zoom.us/...">
                    </div>
                </div>
            </div>

            <!-- Card 6: Kisah Cinta (Love Story) -->
            <div class="card card-custom p-4 border shadow-sm mb-4">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                            <i class="bi bi-clock-history fs-5"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">5. Kisah Perjalanan Cinta (Love Story)</h5>
                            <small class="text-muted">Bagikan momen berharga awal pertemuan hingga melangkah ke pelaminan.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success" id="addStoryBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Momen
                    </button>
                </div>

                <div id="loveStoriesContainer" class="d-flex flex-column gap-3">
                    @php
                        $stories = $invitation?->love_stories ?? [
                            ['title' => 'Pertama Berjumpa', 'year' => '2023', 'story' => 'Pertemuan tak sengaja di sebuah seminar yang berujung pada percakapan hangat penuh makna.'],
                            ['title' => 'Momen Lamaran', 'year' => '2025', 'story' => 'Di hadapan kedua keluarga besar, niat tulus diikat dalam sebuah ikatan komitmen lamaran.'],
                            ['title' => 'Menuju Hari Bahagia', 'year' => '2026', 'story' => 'Memohon ridho Allah SWT dan doa restu untuk menyempurnakan separuh agama dalam ikatan suci pernikahan.'],
                        ];
                    @endphp

                    @foreach($stories as $idx => $st)
                        <div class="p-3 bg-light rounded-3 border story-item">
                            <div class="row g-2 align-items-center mb-2">
                                <div class="col-md-7">
                                    <input type="text" name="love_stories_title[]" class="form-control form-control-sm" value="{{ $st['title'] ?? '' }}" placeholder="Judul Momen (Contoh: Pertama Berjumpa)" required>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="love_stories_year[]" class="form-control form-control-sm" value="{{ $st['year'] ?? '' }}" placeholder="Tahun / Tanggal (Contoh: 2023)">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-story-btn"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                            <textarea name="love_stories_story[]" class="form-control form-control-sm" rows="2" placeholder="Ceritakan kisah singkat momen ini...">{{ $st['story'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Card 7: Tanda Kasih & Rekening Bank (Digital Envelope) -->
            <div class="card card-custom p-4 border shadow-sm mb-4">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                            <i class="bi bi-gift fs-5"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">6. Tanda Kasih & Rekening Bank (Amplop Digital)</h5>
                            <small class="text-muted">Fasilitas kado digital tanpa mengurangi rasa hormat bagi tamu yang berhalangan hadir.</small>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-success" id="addBankBtn">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Rekening
                    </button>
                </div>

                <div id="bankAccountsContainer" class="d-flex flex-column gap-3 mb-3">
                    @php
                        $banks = $invitation?->bank_accounts ?? [
                            ['bank_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => $profile->groom_name],
                            ['bank_name' => 'Bank Syariah Indonesia (BSI)', 'account_number' => '7123456789', 'account_holder' => $profile->bride_name],
                        ];
                    @endphp

                    @foreach($banks as $idx => $bk)
                        <div class="p-3 bg-light rounded-3 border bank-item">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Nama Bank / E-Wallet</label>
                                    <input type="text" name="bank_name[]" class="form-control form-control-sm" value="{{ $bk['bank_name'] ?? '' }}" placeholder="Contoh: BCA / Mandiri / BSI" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-semibold">Nomor Rekening</label>
                                    <input type="text" name="account_number[]" class="form-control form-control-sm" value="{{ $bk['account_number'] ?? '' }}" placeholder="Nomor Rekening" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-semibold">Atas Nama (Pemilik)</label>
                                    <input type="text" name="account_holder[]" class="form-control form-control-sm" value="{{ $bk['account_holder'] ?? '' }}" placeholder="Nama Pemilik">
                                </div>
                                <div class="col-md-1 text-end pt-4">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-bank-btn"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <label class="form-label small fw-semibold">Alamat Penerimaan Kado Fisik (Opsional)</label>
                    <textarea name="gift_address" class="form-control" rows="2" placeholder="Alamat lengkap penerimaan kado fisik">{{ old('gift_address', $invitation?->gift_address ?: $profile->groom_address) }}</textarea>
                </div>
            </div>

            <!-- Card 8: Status Publikasi & Simpan -->
            <div class="card card-custom p-4 border shadow-sm mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="is_published" value="0">
                            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubSwitch" {{ old('is_published', $invitation?->is_published ?? 1) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="pubSwitch" style="color: #064E3B;">Publikasikan Undangan Digital</label>
                        </div>
                        <small class="text-muted d-block">Bila aktif, undangan dapat diakses publik melalui tautan Anda.</small>
                    </div>

                    <div>
                        <div class="form-check form-switch mb-2">
                            <input type="hidden" name="enable_rsvp" value="0">
                            <input class="form-check-input" type="checkbox" name="enable_rsvp" value="1" id="rsvpSwitch" {{ old('enable_rsvp', $invitation?->enable_rsvp ?? 1) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="rsvpSwitch" style="color: #064E3B;">Aktifkan Buku Tamu & RSVP</label>
                        </div>
                        <small class="text-muted d-block">Tamu dapat mengisi ucapan doa dan konfirmasi kehadiran.</small>
                    </div>

                    <button type="submit" class="btn px-4 py-2 text-white fw-bold shadow-sm" style="background-color: #064E3B;">
                        <i class="bi bi-save me-1"></i> Simpan Pengaturan Undangan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Card 9: Multi-Album Photo Gallery Manager -->
    <div class="col-12">
        <div class="card card-custom p-4 border shadow-sm">
            <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom pb-3 mb-4">
                <div class="d-flex align-items-center gap-2">
                    <span class="p-2 rounded-3 text-white" style="background-color: #064E3B;">
                        <i class="bi bi-images fs-5"></i>
                    </span>
                    <div>
                        <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">7. Galeri Foto Undangan</h5>
                        <small class="text-muted">Kelola koleksi foto dokumentasi prewedding dan momen bahagia Anda.</small>
                    </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-success mt-2 mt-md-0" data-bs-toggle="modal" data-bs-target="#newAlbumModal">
                    <i class="bi bi-folder-plus me-1"></i> Buat Album Baru
                </button>
            </div>

            <!-- Existing Albums Tabs -->
            @if($invitation->albums->count() > 0)
                <style>
                    .album-tab-pill {
                        background-color: #F5F7F5;
                        color: #064E3B;
                        border: 1px solid rgba(6, 78, 59, 0.2);
                        padding: 0.55rem 1.4rem;
                        font-weight: 600;
                        transition: all 0.25s ease;
                    }
                    .album-tab-pill:hover {
                        background-color: rgba(6, 78, 59, 0.08);
                        color: #064E3B;
                    }
                    .album-tab-pill.active {
                        background: linear-gradient(135deg, #064E3B 0%, #0B5D46 100%) !important;
                        color: #ffffff !important;
                        border-color: #064E3B !important;
                        box-shadow: 0 4px 12px rgba(6, 78, 59, 0.25);
                    }
                    .album-tab-pill.active .album-badge-count {
                        background-color: #D6A441 !important;
                        color: #172B2A !important;
                    }
                </style>
                <ul class="nav nav-pills mb-4" id="albumTabs" role="tablist">
                    @foreach($invitation->albums as $album)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link album-tab-pill {{ $loop->first ? 'active' : '' }} rounded-pill me-2" id="tab-album-{{ $album->id }}" data-bs-toggle="pill" data-bs-target="#pane-album-{{ $album->id }}" type="button" role="tab">
                                <i class="bi bi-images me-1"></i> {{ $album->title }}
                                <span class="badge rounded-pill ms-1 album-badge-count" style="background-color: rgba(6, 78, 59, 0.15); color: #064E3B;">
                                    {{ $album->photos->count() }}
                                </span>
                            </button>
                        </li>
                    @endforeach
                </ul>

                <div class="tab-content" id="albumTabsContent">
                    @foreach($invitation->albums as $album)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="pane-album-{{ $album->id }}" role="tabpanel">
                            <div class="p-3 bg-light rounded-3 border mb-3 d-flex flex-wrap justify-content-between align-items-center">
                                <div>
                                    <span class="badge px-3 py-1 rounded-pill small mb-1" style="background-color: #FFF4D6; color: #B8860B; border: 1px solid rgba(214, 164, 65, 0.3); font-weight: 600;">
                                        {{ strtoupper($album->category) }}
                                    </span>
                                    <h6 class="fw-bold mb-1 mt-1 text-dark">{{ $album->title }}</h6>
                                    <p class="text-muted small mb-0">{{ $album->description ?: 'Tidak ada deskripsi album.' }}</p>
                                </div>
                                <div class="mt-2 mt-md-0 d-flex gap-2">
                                    <button class="btn btn-sm btn-success text-white" data-bs-toggle="modal" data-bs-target="#uploadPhotosModal-{{ $album->id }}">
                                        <i class="bi bi-cloud-arrow-up me-1"></i> Upload Foto
                                    </button>
                                    @if($invitation->albums->count() > 1)
                                        <form method="POST" action="{{ route('pengantin.invitation.album.delete', $album->id) }}" onsubmit="return confirm('Hapus album {{ $album->title }} beserta seluruh foto di dalamnya?');" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <!-- Photos Grid -->
                            <div class="row g-3">
                                @forelse($album->photos as $photo)
                                    <div class="col-6 col-md-3 col-lg-2">
                                        <div class="card h-100 border rounded-3 overflow-hidden shadow-sm position-relative">
                                            <img src="{{ $photo->file_path }}" class="card-img-top" alt="Foto Galeri" style="height: 140px; object-fit: cover;">
                                            @if($album->cover_photo_id === $photo->id)
                                                <span class="badge position-absolute top-0 start-0 m-2" style="background-color: #D6A441; color: #172B2A;">Sampul</span>
                                            @endif
                                            <div class="p-2 bg-white d-flex justify-content-between align-items-center">
                                                @if($album->cover_photo_id !== $photo->id)
                                                    <form method="POST" action="{{ route('pengantin.invitation.photo.cover', $photo->id) }}">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-link p-0 text-decoration-none small text-warning" title="Jadikan Sampul Album">
                                                            <i class="bi bi-star"></i> Sampul
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="small text-muted"><i class="bi bi-star-fill text-warning"></i> Utama</span>
                                                @endif

                                                <form method="POST" action="{{ route('pengantin.invitation.photo.delete', $photo->id) }}" onsubmit="return confirm('Hapus foto ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-link p-0 text-danger" title="Hapus Foto">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center py-4 text-muted">
                                        <i class="bi bi-image fs-1 d-block mb-2 text-black-50"></i>
                                        <p class="small mb-2">Belum ada foto dalam album ini.</p>
                                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#uploadPhotosModal-{{ $album->id }}">
                                            <i class="bi bi-plus-circle me-1"></i> Upload Foto Sekarang
                                        </button>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <!-- Modal Upload for this Album -->
                        <div class="modal fade" id="uploadPhotosModal-{{ $album->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('pengantin.invitation.album.upload') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="album_id" value="{{ $album->id }}">
                                        <div class="modal-header">
                                            <h5 class="modal-title font-serif fw-bold">Upload Foto ke {{ $album->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Pilih Foto (Bisa Banyak / Multi-Select) <span class="text-danger">*</span></label>
                                                <input type="file" name="photos[]" multiple class="form-control" accept="image/*" required>
                                                <small class="text-muted">Format: JPG, JPEG, PNG, WEBP (Maks 5MB per foto).</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Keterangan / Caption Foto (Opsional)</label>
                                                <input type="text" name="caption" class="form-control" placeholder="Contoh: Senja di Pantai">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-sm text-white" style="background-color: #064E3B;">Unggah Foto</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Buat Album Baru -->
<div class="modal fade" id="newAlbumModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('pengantin.invitation.album.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-serif fw-bold">Buat Album Foto Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Album <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Contoh: Sesi Lamaran Adat Sunda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Album <span class="text-danger">*</span></label>
                        <select name="category" class="form-select" required>
                            <option value="prewedding">Prewedding / Sesi Foto Utama</option>
                            <option value="groom">Mempelai Pria</option>
                            <option value="bride">Mempelai Wanita</option>
                            <option value="together">Foto Bersama Keluarga</option>
                            <option value="memories">Kenangan & Momen Indah</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Deskripsi cerita di balik album ini"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white" style="background-color: #064E3B;">Buat Album</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Ganti Foto Profil Mempelai -->
<div class="modal fade" id="modalGantiFoto" tabindex="-1" aria-labelledby="modalGantiFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST" action="{{ route('pengantin.photos.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-bottom pb-3" style="background: linear-gradient(135deg, #064E3B 0%, #0B6B52 100%); color: white;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="p-2 rounded-circle bg-white text-dark d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;">
                            <i class="bi bi-camera-fill fs-5" style="color: #D6A441;"></i>
                        </span>
                        <div>
                            <h5 class="modal-title font-serif fw-bold mb-0 text-white" id="modalGantiFotoLabel">Ganti / Unggah Foto Profil Mempelai</h5>
                            <small class="text-white-50">Foto wajah akan ditampilkan pada formulir KUA dan undangan digital Anda.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    @if(isset($pasFotoDoc) && $pasFotoDoc)
                        <div class="alert bg-success-subtle border border-success-subtle text-success-emphasis d-flex flex-wrap align-items-center justify-content-between p-3 mb-4 rounded-3">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-person-bounding-box fs-4 text-success"></i>
                                <div>
                                    <strong class="d-block small">Berkas Pas Foto KUA Terdeteksi!</strong>
                                    <span class="small text-muted">Anda telah mengunggah berkas <em>{{ $pasFotoDoc->original_name }}</em> pada Dokumen Persyaratan KUA.</span>
                                </div>
                            </div>
                            <button type="submit" name="sync_from_kua_doc" value="1" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm fw-semibold mt-2 mt-sm-0">
                                <i class="bi bi-arrow-repeat me-1"></i> Terapkan dari Berkas KUA
                            </button>
                        </div>
                    @endif

                    <div class="row g-4">
                        <!-- Groom Photo -->
                        <div class="col-md-6 border-end-md">
                            <div class="card bg-light border p-3 rounded-3 text-center h-100">
                                <span class="badge bg-secondary-subtle text-secondary align-self-center px-3 py-1 mb-2">Mempelai Pria (Suami)</span>
                                <div class="position-relative d-inline-block mx-auto my-3">
                                    <img id="previewModalGroom" 
                                         src="{{ $profile->groom_photo_url }}" 
                                         alt="Foto Suami" 
                                         class="rounded-circle border border-3 shadow" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-color: #064E3B !important;">
                                    <span class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle p-1 shadow" style="font-size: 14px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-camera"></i>
                                    </span>
                                </div>
                                <h6 class="fw-bold font-serif mb-1" style="color: #064E3B;">{{ $profile->groom_name ?: 'Belum diisi di Biodata' }}</h6>
                                <p class="text-muted small mb-3">Panggilan: <strong>{{ $profile->groom_short_name }}</strong></p>

                                <div class="text-start mb-2">
                                    <label class="form-label small fw-bold">Pilih Foto Calon Suami:</label>
                                    <input type="file" name="groom_photo" id="inputModalGroom" class="form-control form-control-sm" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewFile(this, 'previewModalGroom')">
                                    <small class="text-muted d-block mt-1"><i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, WEBP (Maks. 3MB)</small>
                                </div>

                                @if($profile->groom_photo)
                                    <div class="form-check text-start mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_groom_photo" value="1" id="removeGroomCheck">
                                        <label class="form-check-label small text-danger" for="removeGroomCheck">
                                            Hapus foto saat ini (kembalikan ke default avatar)
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Bride Photo -->
                        <div class="col-md-6">
                            <div class="card bg-light border p-3 rounded-3 text-center h-100">
                                <span class="badge bg-secondary-subtle text-secondary align-self-center px-3 py-1 mb-2">Mempelai Wanita (Istri)</span>
                                <div class="position-relative d-inline-block mx-auto my-3">
                                    <img id="previewModalBride" 
                                         src="{{ $profile->bride_photo_url }}" 
                                         alt="Foto Istri" 
                                         class="rounded-circle border border-3 shadow" 
                                         style="width: 120px; height: 120px; object-fit: cover; border-color: #D6A441 !important;">
                                    <span class="position-absolute bottom-0 end-0 bg-dark text-white rounded-circle p-1 shadow" style="font-size: 14px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-camera"></i>
                                    </span>
                                </div>
                                <h6 class="fw-bold font-serif mb-1" style="color: #064E3B;">{{ $profile->bride_name ?: 'Belum diisi di Biodata' }}</h6>
                                <p class="text-muted small mb-3">Panggilan: <strong>{{ $profile->bride_short_name }}</strong></p>

                                <div class="text-start mb-2">
                                    <label class="form-label small fw-bold">Pilih Foto Calon Istri:</label>
                                    <input type="file" name="bride_photo" id="inputModalBride" class="form-control form-control-sm" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewFile(this, 'previewModalBride')">
                                    <small class="text-muted d-block mt-1"><i class="bi bi-info-circle me-1"></i>Format: JPG, PNG, WEBP (Maks. 3MB)</small>
                                </div>

                                @if($profile->bride_photo)
                                    <div class="form-check text-start mt-2">
                                        <input class="form-check-input" type="checkbox" name="remove_bride_photo" value="1" id="removeBrideCheck">
                                        <label class="form-check-label small text-danger" for="removeBrideCheck">
                                            Hapus foto saat ini (kembalikan ke default avatar)
                                        </label>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top py-3 px-4">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm text-white rounded-pill px-4 fw-semibold shadow-sm" style="background-color: #064E3B;">
                        <i class="bi bi-check-circle-fill me-1"></i> Simpan & Terapkan Foto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script for dynamic elements & Guest Link Generator -->
<script>
    function previewFile(input, previewId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewEl = document.getElementById(previewId);
                if (previewEl) {
                    previewEl.src = e.target.result;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        // Guest Link Generator
        const guestInput = document.getElementById('guestInputName');
        const personalizedUrl = document.getElementById('personalizedUrl');
        const copyBtn = document.getElementById('copyUrlBtn');
        const waBtn = document.getElementById('waShareBtn');
        const copyToast = document.getElementById('copyToast');

        const baseUrl = "{{ url('/i/' . ($invitation ? $invitation->slug : '')) }}";
        const groomShort = "{{ $profile->groom_short_name }}";
        const brideShort = "{{ $profile->bride_short_name }}";

        function updateGuestUrl() {
            if (!guestInput || !personalizedUrl) return;
            const name = guestInput.value.trim();
            const encoded = encodeURIComponent(name || 'Tamu Undangan');
            const targetUrl = baseUrl + '?to=' + encoded;
            personalizedUrl.value = targetUrl;

            if (waBtn) {
                const message = `Assalamu’alaikum Warahmatullahi Wabarakatuh.\n\nKepada Yth. *${name || 'Bapak/Ibu/Saudara/i'}*,\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri hari bahagia pernikahan kami:\n\n*${groomShort} & ${brideShort}*\n\nInformasi lengkap dan konfirmasi kehadiran dapat diakses melalui link berikut:\n${targetUrl}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.\n\nWassalamu’alaikum Warahmatullahi Wabarakatuh.`;
                waBtn.href = `https://api.whatsapp.com/send?text=${encodeURIComponent(message)}`;
            }
        }

        if (guestInput) {
            guestInput.addEventListener('input', updateGuestUrl);
            updateGuestUrl();
        }

        if (copyBtn) {
            copyBtn.addEventListener('click', function () {
                personalizedUrl.select();
                navigator.clipboard.writeText(personalizedUrl.value).then(() => {
                    copyToast.style.display = 'block';
                    setTimeout(() => {
                        copyToast.style.display = 'none';
                    }, 3000);
                });
            });
        }

        // Add Story Dynamically
        const addStoryBtn = document.getElementById('addStoryBtn');
        const storiesContainer = document.getElementById('loveStoriesContainer');
        if (addStoryBtn && storiesContainer) {
            addStoryBtn.addEventListener('click', function () {
                const html = `
                    <div class="p-3 bg-light rounded-3 border story-item">
                        <div class="row g-2 align-items-center mb-2">
                            <div class="col-md-7">
                                <input type="text" name="love_stories_title[]" class="form-control form-control-sm" placeholder="Judul Momen" required>
                            </div>
                            <div class="col-md-4">
                                <input type="text" name="love_stories_year[]" class="form-control form-control-sm" placeholder="Tahun / Tanggal">
                            </div>
                            <div class="col-md-1 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-story-btn"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                        <textarea name="love_stories_story[]" class="form-control form-control-sm" rows="2" placeholder="Ceritakan kisah singkat momen ini..."></textarea>
                    </div>
                `;
                storiesContainer.insertAdjacentHTML('beforeend', html);
            });

            storiesContainer.addEventListener('click', function (e) {
                if (e.target.closest('.remove-story-btn')) {
                    e.target.closest('.story-item').remove();
                }
            });
        }

        // Add Bank Account Dynamically
        const addBankBtn = document.getElementById('addBankBtn');
        const banksContainer = document.getElementById('bankAccountsContainer');
        if (addBankBtn && banksContainer) {
            addBankBtn.addEventListener('click', function () {
                const html = `
                    <div class="p-3 bg-light rounded-3 border bank-item">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Nama Bank / E-Wallet</label>
                                <input type="text" name="bank_name[]" class="form-control form-control-sm" placeholder="Contoh: BCA / Mandiri / BSI" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Nomor Rekening</label>
                                <input type="text" name="account_number[]" class="form-control form-control-sm" placeholder="Nomor Rekening" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-semibold">Atas Nama (Pemilik)</label>
                                <input type="text" name="account_holder[]" class="form-control form-control-sm" placeholder="Nama Pemilik">
                            </div>
                            <div class="col-md-1 text-end pt-4">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-bank-btn"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                `;
                banksContainer.insertAdjacentHTML('beforeend', html);
            });

            banksContainer.addEventListener('click', function (e) {
                if (e.target.closest('.remove-bank-btn')) {
                    e.target.closest('.bank-item').remove();
                }
            });
        }
    });
</script>
@endsection
