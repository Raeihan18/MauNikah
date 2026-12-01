<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Wedding Of {{ $invitation->groom_nickname }} & {{ $invitation->bride_nickname }} — MauNikah</title>
    
    <!-- Meta tags for social preview -->
    <meta property="og:title" content="Pernikahan {{ $invitation->groom_nickname }} & {{ $invitation->bride_nickname }}">
    <meta property="og:description" content="Kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam pernikahan kami.">
    <meta property="og:image" content="{{ $invitation->groom_photo_url }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Animate.css for subtle entrance effects -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --inv-primary: {{ $invitation->theme->color_palette['primary'] ?? '#064E3B' }};
            --inv-accent: {{ $invitation->theme->color_palette['accent'] ?? '#D6A441' }};
            --inv-light-accent: #FFF4D6;
            --inv-bg: {{ $invitation->theme->color_palette['bg'] ?? '#FAF8F5' }};
            --inv-dark: #172B2A;
            --inv-muted: #64748B;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--inv-bg);
            color: var(--inv-dark);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        body.locked {
            overflow: hidden;
            height: 100vh;
        }

        .font-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .font-script {
            font-family: 'Alex Brush', cursive;
        }

        /* 1. Cover Gatekeeper */
        #invCover {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(180deg, rgba(6, 78, 59, 0.85) 0%, rgba(3, 59, 48, 0.95) 100%),
                        url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            padding: 2rem 1rem;
            transition: transform 0.8s cubic-bezier(0.77, 0, 0.175, 1), opacity 0.8s ease;
        }

        #invCover.unlocked {
            transform: translateY(-100%);
            opacity: 0;
            pointer-events: none;
        }

        .cover-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(214, 164, 65, 0.35);
            border-radius: 24px;
            padding: 3rem 2rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        .pulse-btn {
            background: linear-gradient(135deg, #D6A441 0%, #B8860B 100%);
            color: #172B2A;
            border: none;
            font-weight: 700;
            padding: 0.8rem 2.2rem;
            border-radius: 50px;
            box-shadow: 0 0 20px rgba(214, 164, 65, 0.5);
            animation: pulseGlow 2s infinite;
            transition: all 0.3s ease;
        }

        .pulse-btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 0 30px rgba(214, 164, 65, 0.8);
            color: #064E3B;
        }

        @keyframes pulseGlow {
            0% { box-shadow: 0 0 0 0 rgba(214, 164, 65, 0.6); }
            70% { box-shadow: 0 0 0 16px rgba(214, 164, 65, 0); }
            100% { box-shadow: 0 0 0 0 rgba(214, 164, 65, 0); }
        }

        /* 2. Main Content Sections */
        .hero-section {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            background: linear-gradient(180deg, rgba(250, 248, 245, 0.82), rgba(250, 248, 245, 0.98)),
                        url('https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=1600&q=80') center/cover;
            padding: 5rem 1.5rem;
        }

        .couple-header-title {
            font-size: 3.8rem;
            font-weight: 700;
            color: var(--inv-primary);
            line-height: 1.2;
        }

        .section-badge {
            background-color: var(--inv-accent);
            color: #172B2A;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 0.75rem;
            padding: 0.4rem 1.2rem;
            border-radius: 50px;
            display: inline-block;
            margin-bottom: 0.8rem;
        }

        .card-custom-inv {
            background: #ffffff;
            border: 1px solid rgba(214, 164, 65, 0.22);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-custom-inv:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.07);
        }

        .profile-img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 8px 24px rgba(6, 78, 59, 0.18);
        }

        /* Countdown */
        .countdown-box {
            background: #fff;
            border: 1px solid rgba(214, 164, 65, 0.25);
            border-radius: 14px;
            padding: 1rem 0.5rem;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.03);
        }

        /* Floating Controls */
        .floating-audio-btn {
            position: fixed;
            bottom: 80px;
            right: 25px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--inv-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.25);
            cursor: pointer;
            z-index: 9998;
            transition: all 0.3s;
        }

        .rotating-disc {
            animation: spinDisc 4s linear infinite;
        }

        @keyframes spinDisc {
            100% { transform: rotate(360deg); }
        }

        /* Bottom Nav Dock */
        .bottom-nav-dock {
            position: fixed;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(6, 78, 59, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(214, 164, 65, 0.3);
            border-radius: 40px;
            padding: 0.4rem 1.2rem;
            display: flex;
            gap: 1.5rem;
            z-index: 9997;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .bottom-nav-dock a {
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.15rem;
            transition: color 0.2s, transform 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
        }

        .bottom-nav-dock a:hover, .bottom-nav-dock a.active {
            color: var(--inv-accent);
            transform: scale(1.15);
        }

        /* Photo Lightbox */
        .gallery-photo-item {
            cursor: pointer;
            overflow: hidden;
            border-radius: 14px;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
        }

        .gallery-photo-item:hover {
            transform: scale(1.03);
        }

        .gallery-photo-item img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-photo-item:hover img {
            transform: scale(1.08);
        }

        /* Copy Toast Notification */
        #globalToast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #064E3B;
            color: #fff;
            padding: 0.6rem 1.5rem;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            z-index: 999999;
            display: none;
            animation: fadeInDown 0.3s ease;
        }
    </style>
</head>
<body class="locked">

    <!-- Audio Background Element -->
    @if($invitation->audio_background)
        <audio id="invitationMusic" loop preload="auto">
            <source src="{{ $invitation->audio_background }}" type="audio/mp3">
        </audio>
        <div class="floating-audio-btn" id="audioToggleBtn" title="Musik Undangan">
            <i class="bi bi-disc fs-4" id="audioDiscIcon"></i>
        </div>
    @endif

    <!-- Toast Notification -->
    <div id="globalToast"><i class="bi bi-check-circle-fill me-2 text-warning"></i><span id="toastMessage">Tersalin!</span></div>

    <!-- 1. COVER GATEKEEPER / ENVELOPE GATE (ACUAN: momenkasih & simanten) -->
    <div id="invCover">
        <div class="cover-card text-center animate__animated animate__fadeIn">
            <span class="section-badge mb-3">WALIMATUL 'URS</span>
            <h1 class="font-serif mb-2" style="font-size: 2.4rem; color: #fff;">
                {{ $invitation->groom_nickname }} <span style="color: var(--inv-accent);">&</span> {{ $invitation->bride_nickname }}
            </h1>
            <p class="text-white-50 small mb-4 font-serif">
                {{ $invitation->groom_name }} &amp; {{ $invitation->bride_name }}
            </p>

            <div class="p-3 rounded-4 mb-4" style="background: rgba(255, 255, 255, 0.1); border: 1px dashed rgba(214, 164, 65, 0.5);">
                <small class="text-white-50 d-block mb-1 text-uppercase" style="letter-spacing: 1px;">Kepada Yth. Bapak/Ibu/Saudara/i:</small>
                <h4 class="fw-bold mb-0 text-white font-serif" style="color: var(--inv-light-accent) !important;">
                    {{ $guestName }}
                </h4>
            </div>

            <p class="small text-white-50 mb-4 px-2" style="line-height: 1.6;">
                Tanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir dan memberikan doa restu di hari istimewa kami.
            </p>

            <button type="button" class="btn pulse-btn" id="openInvitationBtn">
                <i class="bi bi-envelope-open-fill me-2"></i> Buka Undangan
            </button>
        </div>
    </div>

    <!-- MAIN INVITATION BODY -->
    <div id="invitationMain">

        <!-- 2. HERO / HEADER SECTION -->
        <section class="hero-section" id="section-hero">
            <div class="container text-center" style="max-width: 720px;">
                <span class="section-badge">The Wedding Of</span>
                <h1 class="couple-header-title font-serif my-3">
                    {{ $invitation->groom_nickname }} <span style="color: var(--inv-accent);">&</span> {{ $invitation->bride_nickname }}
                </h1>
                <p class="text-muted font-serif fs-5 mb-4">
                    {{ $invitation->groom_name }} <br><span class="small">&amp;</span><br> {{ $invitation->bride_name }}
                </p>

                <!-- Wedding Date Display -->
                @php
                    $akad = $invitation->resolved_akad;
                    $resepsi = $invitation->resolved_resepsi;
                @endphp
                <div class="d-inline-flex align-items-center gap-2 px-4 py-2 bg-white rounded-pill shadow-sm border mb-4">
                    <i class="bi bi-calendar-heart text-warning fs-5"></i>
                    <strong style="color: var(--inv-primary);">{{ $akad['date'] ?? 'Hari Bahagia' }}</strong>
                </div>

                <!-- Live Countdown -->
                <div class="row g-2 justify-content-center my-4" id="weddingCountdown" data-date="{{ $akad['raw_date'] ?? now()->addDays(20)->toDateString() }}">
                    <div class="col-3 col-sm-2">
                        <div class="countdown-box text-center">
                            <h3 class="fw-bold mb-0" style="color: var(--inv-primary);" id="cntDays">00</h3>
                            <small class="text-muted">Hari</small>
                        </div>
                    </div>
                    <div class="col-3 col-sm-2">
                        <div class="countdown-box text-center">
                            <h3 class="fw-bold mb-0" style="color: var(--inv-primary);" id="cntHours">00</h3>
                            <small class="text-muted">Jam</small>
                        </div>
                    </div>
                    <div class="col-3 col-sm-2">
                        <div class="countdown-box text-center">
                            <h3 class="fw-bold mb-0" style="color: var(--inv-primary);" id="cntMins">00</h3>
                            <small class="text-muted">Menit</small>
                        </div>
                    </div>
                    <div class="col-3 col-sm-2">
                        <div class="countdown-box text-center">
                            <h3 class="fw-bold mb-0" style="color: var(--inv-primary);" id="cntSecs">00</h3>
                            <small class="text-muted">Detik</small>
                        </div>
                    </div>
                </div>

                <a href="#section-couple" class="btn btn-outline-dark rounded-pill px-4 mt-2 small">
                    <i class="bi bi-arrow-down me-1"></i> Telusuri Undangan
                </a>
            </div>
        </section>

        <!-- 3. QUOTE / DOA SECTION -->
        <section class="py-5 text-center bg-white border-top border-bottom">
            <div class="container" style="max-width: 680px;">
                <div class="font-script fs-1 mb-2" style="color: var(--inv-accent);">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
                <h5 class="fw-bold font-serif mb-3" style="color: var(--inv-primary);">{{ $invitation->quote_title ?: 'QS. Ar-Rum: 21' }}</h5>
                <p class="font-serif fst-italic text-muted px-3" style="line-height: 1.9; font-size: 1.05rem;">
                    "{{ $invitation->quote_body }}"
                </p>
                <div class="mx-auto mt-4" style="width: 70px; height: 2px; background: linear-gradient(90deg, transparent, var(--inv-accent), transparent);"></div>
            </div>
        </section>

        <!-- 4. MEMPELAI (BRIDE & GROOM PROFILE - LIVE SOURCED) -->
        <section class="py-5" id="section-couple" style="background-color: var(--inv-bg);">
            <div class="container" style="max-width: 900px;">
                <div class="text-center mb-5">
                    <span class="section-badge">Kedua Mempelai</span>
                    <h2 class="font-serif fw-bold" style="color: var(--inv-primary);">Mempelai Yang Berbahagia</h2>
                    <p class="text-muted small">Dengan memohon ridho dan rahmat Allah SWT, kami mengundang Anda untuk merayakan pernikahan kami:</p>
                </div>

                <div class="row g-4 align-items-center">
                    <!-- Mempelai Pria -->
                    <div class="col-md-5">
                        <div class="card-custom-inv p-4 text-center h-100">
                            <img src="{{ $invitation->groom_photo_url }}" alt="{{ $invitation->groom_name }}" class="profile-img mb-3 mx-auto">
                            <h4 class="font-serif fw-bold mb-1" style="color: var(--inv-primary);">{{ $invitation->groom_name }}</h4>
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-1 mb-3">
                                Panggilan: {{ $invitation->groom_nickname }}
                            </span>
                            <p class="text-muted small mb-0 px-2">
                                {{ $invitation->groom_parents }}
                            </p>
                        </div>
                    </div>

                    <!-- Divider & Heart -->
                    <div class="col-md-2 text-center my-3 my-md-0">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 55px; height: 55px; background: #fff; border: 2px solid var(--inv-accent);">
                            <i class="bi bi-heart-fill fs-4" style="color: var(--inv-accent);"></i>
                        </div>
                    </div>

                    <!-- Mempelai Wanita -->
                    <div class="col-md-5">
                        <div class="card-custom-inv p-4 text-center h-100">
                            <img src="{{ $invitation->bride_photo_url }}" alt="{{ $invitation->bride_name }}" class="profile-img mb-3 mx-auto">
                            <h4 class="font-serif fw-bold mb-1" style="color: var(--inv-primary);">{{ $invitation->bride_name }}</h4>
                            <span class="badge rounded-pill bg-light text-dark border px-3 py-1 mb-3">
                                Panggilan: {{ $invitation->bride_nickname }}
                            </span>
                            <p class="text-muted small mb-0 px-2">
                                {{ $invitation->bride_parents }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. JADWAL & LOKASI ACARA (AKAD & RESEPSI) -->
        <section class="py-5 bg-white" id="section-events">
            <div class="container" style="max-width: 850px;">
                <div class="text-center mb-5">
                    <span class="section-badge">Rangkaian Acara</span>
                    <h2 class="font-serif fw-bold" style="color: var(--inv-primary);">Waktu & Tempat Pelaksanaan</h2>
                    <p class="text-muted small">Insya Allah rangkaian acara pernikahan kami akan diselenggarakan pada:</p>
                </div>

                <div class="row g-4">
                    <!-- Akad Nikah Card -->
                    <div class="col-md-6">
                        <div class="card-custom-inv p-4 text-center h-100 position-relative border-top border-4" style="border-top-color: var(--inv-primary) !important;">
                            <div class="mb-3">
                                <span class="d-inline-flex p-3 rounded-circle text-white shadow-sm" style="background-color: var(--inv-primary);">
                                    <i class="bi bi-gem fs-4"></i>
                                </span>
                            </div>
                            <h4 class="font-serif fw-bold mb-2" style="color: var(--inv-primary);">Akad Nikah</h4>
                            <div class="p-2 mb-3 rounded-3" style="background-color: var(--inv-bg);">
                                <div class="fw-bold mb-1" style="color: var(--inv-primary);">{{ $akad['date'] ?? '-' }}</div>
                                <div class="small text-muted"><i class="bi bi-clock me-1 text-warning"></i> {{ $akad['time'] ?? '09:00 WIB' }}</div>
                            </div>
                            <div class="mb-4">
                                <strong class="d-block text-dark">{{ $akad['location'] ?? 'Balai Nikah KUA' }}</strong>
                                <small class="text-muted d-block mt-1">{{ $akad['address'] ?? '-' }}</small>
                            </div>

                            <div class="d-flex flex-column gap-2 mt-auto">
                                <a href="{{ $akad['map_url'] }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Petunjuk Arah (Google Maps)
                                </a>
                                @php
                                    $gcalAkad = "https://www.google.com/calendar/render?action=TEMPLATE&text=" . urlencode("Akad Nikah " . $invitation->groom_nickname . " & " . $invitation->bride_nickname) . "&details=" . urlencode("Akad Nikah di " . ($akad['location'] ?? '')) . "&location=" . urlencode($akad['address'] ?? '');
                                @endphp
                                <a href="{{ $gcalAkad }}" target="_blank" class="btn btn-sm btn-light border rounded-pill">
                                    <i class="bi bi-calendar-plus text-primary me-1"></i> Simpan ke Google Calendar
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Resepsi Card -->
                    <div class="col-md-6">
                        <div class="card-custom-inv p-4 text-center h-100 position-relative border-top border-4" style="border-top-color: var(--inv-accent) !important;">
                            <div class="mb-3">
                                <span class="d-inline-flex p-3 rounded-circle text-white shadow-sm" style="background-color: var(--inv-accent);">
                                    <i class="bi bi-hearts fs-4"></i>
                                </span>
                            </div>
                            <h4 class="font-serif fw-bold mb-2" style="color: var(--inv-primary);">Resepsi Pernikahan</h4>
                            <div class="p-2 mb-3 rounded-3" style="background-color: var(--inv-bg);">
                                <div class="fw-bold mb-1" style="color: var(--inv-primary);">{{ $resepsi['date'] ?? $akad['date'] ?? '-' }}</div>
                                <div class="small text-muted"><i class="bi bi-clock me-1 text-warning"></i> {{ $resepsi['time'] ?? '13:00 - 17:00 WIB' }}</div>
                            </div>
                            <div class="mb-4">
                                <strong class="d-block text-dark">{{ $resepsi['location'] ?? 'Gedung Pertemuan' }}</strong>
                                <small class="text-muted d-block mt-1">{{ $resepsi['address'] ?? '-' }}</small>
                            </div>

                            <div class="d-flex flex-column gap-2 mt-auto">
                                <a href="{{ $resepsi['map_url'] }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Petunjuk Arah (Google Maps)
                                </a>
                                @php
                                    $gcalResepsi = "https://www.google.com/calendar/render?action=TEMPLATE&text=" . urlencode("Resepsi Pernikahan " . $invitation->groom_nickname . " & " . $invitation->bride_nickname) . "&details=" . urlencode("Resepsi Pernikahan di " . ($resepsi['location'] ?? '')) . "&location=" . urlencode($resepsi['address'] ?? '');
                                @endphp
                                <a href="{{ $gcalResepsi }}" target="_blank" class="btn btn-sm btn-light border rounded-pill">
                                    <i class="bi bi-calendar-plus text-primary me-1"></i> Simpan ke Google Calendar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dress code & Live stream info -->
                @if($invitation->dress_code || $invitation->streaming_link)
                    <div class="mt-4 p-3 bg-light rounded-4 border text-center">
                        @if($invitation->dress_code)
                            <div class="small mb-1">
                                <i class="bi bi-palette text-warning me-1"></i> <strong>Dress Code Tamu:</strong> {{ $invitation->dress_code }}
                            </div>
                        @endif
                        @if($invitation->streaming_link)
                            <div class="small mt-2">
                                <i class="bi bi-broadcast text-danger me-1"></i> Siaran Langsung (Live Stream):
                                <a href="{{ $invitation->streaming_link }}" target="_blank" class="fw-bold text-decoration-none" style="color: var(--inv-primary);">
                                    Tonton di Sini <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </section>

        <!-- 6. LOVE STORY TIMELINE -->
        @if(!empty($invitation->love_stories))
        <section class="py-5" style="background-color: var(--inv-bg);">
            <div class="container" style="max-width: 760px;">
                <div class="text-center mb-5">
                    <span class="section-badge">Perjalanan Kasih</span>
                    <h2 class="font-serif fw-bold" style="color: var(--inv-primary);">Kisah Cinta Kami</h2>
                </div>

                <div class="position-relative ps-4" style="border-left: 2px solid var(--inv-accent); margin-left: 15px;">
                    @foreach($invitation->love_stories as $story)
                        <div class="mb-4 position-relative">
                            <div class="position-absolute rounded-circle shadow-sm" style="width: 16px; height: 16px; background-color: var(--inv-accent); left: -25px; top: 5px; border: 3px solid #fff;"></div>
                            <div class="card-custom-inv p-3 p-md-4 ms-2">
                                <span class="badge bg-warning-subtle text-dark small mb-1">{{ $story['year'] ?? '' }}</span>
                                <h5 class="fw-bold font-serif mb-2" style="color: var(--inv-primary);">{{ $story['title'] ?? '' }}</h5>
                                <p class="text-muted small mb-0" style="line-height: 1.7;">{{ $story['story'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        @endif

        <!-- 7. PHOTO GALLERY -->
        @if($invitation->albums->count() > 0)
        <section class="py-5 bg-white" id="section-gallery">
            <div class="container" style="max-width: 960px;">
                <div class="text-center mb-5">
                    <span class="section-badge">Galeri Foto</span>
                    <h2 class="font-serif fw-bold" style="color: var(--inv-primary);">Momen Indah & Kenangan</h2>
                    <p class="text-muted small">Kumpulan dokumentasi prewedding, lamaran, dan hari bahagia kami.</p>

                    <!-- Semua Foto Pill Button -->
                    <div class="d-flex justify-content-center mt-4">
                        <span class="btn btn-sm btn-dark rounded-pill px-4" style="pointer-events: none; cursor: default; letter-spacing: 0.5px;">
                            Semua Foto
                        </span>
                    </div>
                </div>

                <!-- Photos Masonry Grid (Semua Foto) -->
                <div class="row g-3" id="galleryGrid">
                    @php $hasAnyPhoto = false; @endphp
                    @foreach($invitation->albums as $alb)
                        @foreach($alb->photos as $p)
                            @php $hasAnyPhoto = true; @endphp
                            <div class="col-6 col-md-4 col-lg-3 gallery-item">
                                <div class="gallery-photo-item" onclick="openLightbox('{{ $p->file_path }}', '{{ addslashes($p->caption ?? 'Momen Bahagia') }}')">
                                    <img src="{{ $p->file_path }}" alt="{{ $p->caption ?? 'Foto Pernikahan' }}" loading="lazy">
                                    @if($p->caption)
                                        <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white small" style="background: linear-gradient(transparent, rgba(0,0,0,0.7)); font-size: 0.75rem;">
                                            {{ $p->caption }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    @endforeach

                    @if(!$hasAnyPhoto)
                        <!-- Fallback sample gallery -->
                        @php
                            $samples = [
                                'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=600&q=80',
                                'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=600&q=80',
                            ];
                        @endphp
                        @foreach($samples as $sample)
                            <div class="col-6 col-md-3 gallery-item">
                                <div class="gallery-photo-item" onclick="openLightbox('{{ $sample }}', 'Kenangan Bahagia')">
                                    <img src="{{ $sample }}" alt="Sample Photo" loading="lazy">
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </section>
        @endif

        <!-- 8. DIGITAL ENVELOPE / TANDA KASIH -->
        <section class="py-5" id="section-gift" style="background-color: var(--inv-bg);">
            <div class="container text-center" style="max-width: 650px;">
                <span class="section-badge">Tanda Kasih</span>
                <h2 class="font-serif fw-bold mb-3" style="color: var(--inv-primary);">Kado Pernikahan & Doa Restu</h2>
                <p class="text-muted small mb-4 px-3">
                    Doa restu Anda merupakan karunia terindah bagi kami. Namun jika Anda bermaksud memberikan tanda kasih, Anda dapat menyalurkannya melalui:
                </p>

                <!-- Bank Accounts -->
                <div class="d-flex flex-column gap-3 mb-4">
                    @php
                        $bankAccounts = $invitation->bank_accounts ?? [
                            ['bank_name' => 'BCA', 'account_number' => '1234567890', 'account_holder' => $invitation->groom_name],
                            ['bank_name' => 'Bank Syariah Indonesia (BSI)', 'account_number' => '7123456789', 'account_holder' => $invitation->bride_name],
                        ];
                    @endphp

                    @foreach($bankAccounts as $bank)
                        <div class="card-custom-inv p-4 text-start border position-relative">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-success-subtle text-success fw-bold px-3 py-1">{{ $bank['bank_name'] }}</span>
                                <i class="bi bi-credit-card-2-front text-muted fs-4"></i>
                            </div>
                            <div class="font-monospace fs-4 fw-bold text-dark my-1" id="accNum-{{ $loop->index }}">
                                {{ $bank['account_number'] }}
                            </div>
                            <div class="small text-muted mb-3">Atas Nama: <strong class="text-dark">{{ $bank['account_holder'] }}</strong></div>
                            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3" onclick="copyText('{{ $bank['account_number'] }}', 'Nomor rekening {{ $bank['bank_name'] }} berhasil disalin!')">
                                <i class="bi bi-clipboard me-1"></i> Salin Nomor Rekening
                            </button>
                        </div>
                    @endforeach
                </div>

                <!-- Physical Gift Address -->
                @if($invitation->gift_address)
                    <div class="card-custom-inv p-4 text-start border">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-box-seam fs-4 text-warning"></i>
                            <h6 class="fw-bold mb-0" style="color: var(--inv-primary);">Kirim Kado Fisik</h6>
                        </div>
                        <p class="text-muted small mb-3">{{ $invitation->gift_address }}</p>
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3" onclick="copyText('{{ addslashes($invitation->gift_address) }}', 'Alamat pengiriman berhasil disalin!')">
                            <i class="bi bi-clipboard me-1"></i> Salin Alamat Pengiriman
                        </button>
                    </div>
                @endif
            </div>
        </section>

        <!-- 9. RSVP & BUKU TAMU -->
        @if($invitation->enable_rsvp)
        <section class="py-5 bg-white border-top" id="section-rsvp">
            <div class="container" style="max-width: 680px;">
                <div class="text-center mb-4">
                    <span class="section-badge">Buku Tamu</span>
                    <h2 class="font-serif fw-bold" style="color: var(--inv-primary);">Konfirmasi Kehadiran & Doa Restu</h2>
                    <p class="text-muted small">Sampaikan konfirmasi kehadiran serta doa tulus Anda untuk kedua mempelai.</p>
                </div>

                @if(session('wish_success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('wish_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="card-custom-inv p-4 mb-4">
                    <form method="POST" action="{{ route('invitation.wish', $invitation->slug) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap Anda <span class="text-danger">*</span></label>
                            <input type="text" name="guest_name" class="form-control" value="{{ old('guest_name', $guestName !== 'Tamu Undangan' ? $guestName : '') }}" placeholder="Nama Anda / Keluarga" required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-md-7">
                                <label class="form-label small fw-semibold">Konfirmasi Kehadiran <span class="text-danger">*</span></label>
                                <select name="attendance_status" class="form-select" required>
                                    <option value="hadir"> Insya Allah Hadir</option>
                                    <option value="ragu"> Ragu-ragu / Menyesuaikan</option>
                                    <option value="tidak_hadir"> Maaf, Belum Bisa Hadir</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Jumlah Tamu (Pax)</label>
                                <select name="pax" class="form-select">
                                    <option value="1">1 Orang</option>
                                    <option value="2">2 Orang</option>
                                    <option value="3">3 Orang</option>
                                    <option value="4">4 Orang</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Ucapan & Doa Restu <span class="text-danger">*</span></label>
                            <textarea name="message" class="form-control" rows="3" placeholder="Tuliskan ucapan dan untaian doa restu untuk kami..." required></textarea>
                        </div>
                        <button type="submit" class="btn text-white w-100 py-2 fw-bold rounded-pill" style="background-color: var(--inv-primary);">
                            <i class="bi bi-send-fill me-1"></i> Kirim Ucapan & Konfirmasi
                        </button>
                    </form>
                </div>

                <!-- Wishes Feed -->
                <div class="card-custom-inv p-4">
                    <h5 class="font-serif fw-bold mb-3 d-flex justify-content-between align-items-center" style="color: var(--inv-primary);">
                        <span>Untaian Doa & Ucapan</span>
                        <span class="badge bg-light text-dark border">{{ $invitation->wishes->count() }} Ucapan</span>
                    </h5>

                    <div class="d-flex flex-column gap-3" style="max-height: 400px; overflow-y: auto;">
                        @forelse($invitation->wishes as $wish)
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="text-dark">{{ $wish->guest_name }}</strong>
                                    <span class="badge {{ $wish->attendance_status === 'hadir' ? 'bg-success' : ($wish->attendance_status === 'tidak_hadir' ? 'bg-secondary' : 'bg-warning text-dark') }} small">
                                        {{ $wish->attendance_status === 'hadir' ? 'Akan Hadir (' . ($wish->pax ?? 1) . ')' : ucfirst($wish->attendance_status) }}
                                    </span>
                                </div>
                                <p class="mb-1 text-muted small" style="line-height: 1.6;">{{ $wish->message }}</p>
                                <small class="text-muted" style="font-size: 0.72rem;">{{ $wish->created_at->diffForHumans() }}</small>
                            </div>
                        @empty
                            <div class="text-center py-4 text-muted small">
                                <i class="bi bi-chat-heart fs-2 d-block mb-2 text-warning"></i>
                                Belum ada ucapan. Jadilah yang pertama memberikan doa restu!
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
        @endif

        <!-- 10. FOOTER -->
        <footer class="py-5 text-center text-white" style="background-color: var(--inv-primary);">
            <div class="container" style="max-width: 600px;">
                <div class="font-script fs-1 mb-2" style="color: var(--inv-accent);">{{ $invitation->groom_nickname }} & {{ $invitation->bride_nickname }}</div>
                <p class="small text-white-50 mb-4">
                    Merupakan kehormatan & kebahagiaan bagi kami atas kehadiran dan doa restu Bapak/Ibu/Saudara/i.
                </p>
                <div class="border-top border-secondary pt-3 small text-white-50">
                    Dibuat melalui portal resmi <a href="{{ route('home') }}" class="text-warning text-decoration-none fw-bold">MauNikah</a> &mdash; Solusi Digital Pernikahan Terpercaya.
                </div>
            </div>
        </footer>

        <!-- Bottom Navigation Dock -->
        <nav class="bottom-nav-dock">
            <a href="#section-hero" title="Cover"><i class="bi bi-house-door-fill"></i></a>
            <a href="#section-couple" title="Mempelai"><i class="bi bi-people-fill"></i></a>
            <a href="#section-events" title="Acara"><i class="bi bi-calendar-event-fill"></i></a>
            <a href="#section-gallery" title="Galeri"><i class="bi bi-images"></i></a>
            <a href="#section-gift" title="Hadiah"><i class="bi bi-gift-fill"></i></a>
            @if($invitation->enable_rsvp)
                <a href="#section-rsvp" title="Buku Tamu"><i class="bi bi-chat-heart-fill"></i></a>
            @endif
        </nav>
    </div>

    <!-- Lightbox Modal for Photo Preview -->
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-transparent border-0 text-center">
                <div class="modal-body p-0 position-relative">
                    <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal"></button>
                    <img id="lightboxImg" src="" class="img-fluid rounded-4 shadow-lg mb-2" style="max-height: 80vh; object-fit: contain;">
                    <div id="lightboxCaption" class="text-white small fw-semibold"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Open Invitation Gatekeeper
        const invCover = document.getElementById('invCover');
        const openBtn = document.getElementById('openInvitationBtn');
        const music = document.getElementById('invitationMusic');
        const audioDisc = document.getElementById('audioDiscIcon');
        const audioToggleBtn = document.getElementById('audioToggleBtn');
        let isMusicPlaying = false;

        if (openBtn) {
            openBtn.addEventListener('click', function () {
                document.body.classList.remove('locked');
                invCover.classList.add('unlocked');

                // Try autoplay background music
                if (music) {
                    music.play().then(() => {
                        isMusicPlaying = true;
                        if (audioDisc) audioDisc.classList.add('rotating-disc');
                    }).catch(e => {
                        console.log('Autoplay audio blocked by browser policy:', e);
                    });
                }
            });
        }

        // Floating Audio Toggle
        if (audioToggleBtn && music) {
            audioToggleBtn.addEventListener('click', function () {
                if (isMusicPlaying) {
                    music.pause();
                    if (audioDisc) {
                        audioDisc.classList.remove('rotating-disc');
                        audioDisc.className = 'bi bi-play-circle-fill fs-4';
                    }
                    isMusicPlaying = false;
                } else {
                    music.play();
                    if (audioDisc) {
                        audioDisc.className = 'bi bi-disc fs-4 rotating-disc';
                    }
                    isMusicPlaying = true;
                }
            });
        }

        // Live Countdown
        const cdContainer = document.getElementById('weddingCountdown');
        if (cdContainer) {
            const rawTargetDate = cdContainer.getAttribute('data-date');
            const targetTime = new Date(rawTargetDate + 'T09:00:00').getTime();

            function updateCountdown() {
                const now = new Date().getTime();
                const dist = targetTime - now;

                if (dist > 0) {
                    const days = Math.floor(dist / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((dist % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((dist % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((dist % (1000 * 60)) / 1000);

                    document.getElementById('cntDays').innerText = String(days).padStart(2, '0');
                    document.getElementById('cntHours').innerText = String(hours).padStart(2, '0');
                    document.getElementById('cntMins').innerText = String(minutes).padStart(2, '0');
                    document.getElementById('cntSecs').innerText = String(seconds).padStart(2, '0');
                }
            }
            setInterval(updateCountdown, 1000);
            updateCountdown();
        }

        // Lightbox Handler
        const lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
        const lightboxImg = document.getElementById('lightboxImg');
        const lightboxCaption = document.getElementById('lightboxCaption');

        function openLightbox(src, caption) {
            if (lightboxImg) lightboxImg.src = src;
            if (lightboxCaption) lightboxCaption.innerText = caption || '';
            lightboxModal.show();
        }

        // Copy Text Helper
        function copyText(text, successMsg) {
            navigator.clipboard.writeText(text).then(() => {
                const toast = document.getElementById('globalToast');
                const toastMsg = document.getElementById('toastMessage');
                if (toast && toastMsg) {
                    toastMsg.innerText = successMsg || 'Berhasil disalin!';
                    toast.style.display = 'block';
                    setTimeout(() => {
                        toast.style.display = 'none';
                    }, 3000);
                }
            });
        }
    </script>
</body>
</html>
