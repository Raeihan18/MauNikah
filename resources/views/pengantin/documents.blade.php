@extends('layouts.dashboard')

@section('title', 'Checklist & Upload Dokumen')
@section('page_title', 'Checklist & Upload Dokumen')
@section('page_subtitle', 'Lengkapi seluruh persyaratan administrasi berkas nikah Anda secara online.')

@section('content')
<div class="card card-custom p-3 p-md-4">
    <!-- Header Page -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #A7F3D0;">
                <i class="bi bi-file-earmark-check fs-2"></i>
            </div>
            <div>
                <h4 class="fw-bold font-serif mb-1 text-mn-primary">Checklist & Upload Dokumen</h4>
                <p class="text-muted small mb-0">Lengkapi seluruh persyaratan administrasi pernikahan Anda.</p>
            </div>
        </div>
        <div class="mt-3 mt-md-0 d-flex gap-2">
            <a href="{{ route('pengantin.documents.print') }}" target="_blank" class="btn btn-mn-outline btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Checklist PDF
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #ECFDF5; color: #065F46; border-left: 4px solid #10B981 !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
                <div>
                    <strong class="d-block">Dokumen Berhasil Dihapus!</strong>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #FFFBEB; color: #92400E; border-left: 4px solid #F59E0B !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-warning"></i>
                <div>
                    <span>{{ session('warning') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="background-color: #FEF2F2; color: #991B1B; border-left: 4px solid #EF4444 !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-x-circle-fill fs-5 me-2 text-danger"></i>
                <div>
                    <strong class="d-block">Gagal Menghapus Dokumen!</strong>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(empty($profile->groom_name) || empty($profile->groom_nik) || empty($profile->bride_name) || empty($profile->bride_nik))
        <div class="alert alert-warning border-0 shadow-sm mb-4 d-flex align-items-center justify-content-between flex-wrap gap-2" role="alert" style="background-color: #FFFBEB; color: #92400E; border-left: 4px solid #F59E0B !important;">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-5 me-2 text-warning"></i>
                <div>
                    <strong>Perhatian: Biodata Kedua Mempelai Belum Lengkap.</strong>
                    <div class="small">Lengkapi data diri kedua mempelai agar dokumen dan berkas yang Anda unggah dapat diproses dan diverifikasi oleh petugas KUA.</div>
                </div>
            </div>
            <a href="{{ route('pengantin.profile') }}" class="btn btn-warning btn-sm text-dark fw-bold">
                <i class="bi bi-pencil-square me-1"></i> Lengkapi Biodata Sekarang
            </a>
        </div>
    @endif

    <!-- 4 Stats Cards Summary -->
    <div class="row g-3 mb-4">
        <!-- Card 1: Terverifikasi -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="mn-stat-summary-card stat-verified">
                <div class="stat-summary-icon">
                    <i class="bi bi-patch-check-fill fs-4 text-white"></i>
                </div>
                <div class="stat-summary-body">
                    <div class="stat-summary-number" id="statVerified">{{ $verifiedCount }}</div>
                    <div class="stat-summary-label">Terverifikasi</div>
                </div>
            </div>
        </div>

        <!-- Card 2: Menunggu Pemeriksaan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="mn-stat-summary-card stat-pending">
                <div class="stat-summary-icon">
                    <i class="bi bi-clock-history fs-4 text-white"></i>
                </div>
                <div class="stat-summary-body">
                    <div class="stat-summary-number" id="statPending">{{ $pendingCount }}</div>
                    <div class="stat-summary-label">Menunggu Pemeriksaan</div>
                </div>
            </div>
        </div>

        <!-- Card 3: Belum Diunggah -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="mn-stat-summary-card stat-unuploaded">
                <div class="stat-summary-icon">
                    <i class="bi bi-cloud-arrow-up-fill fs-4 text-white"></i>
                </div>
                <div class="stat-summary-body">
                    <div class="stat-summary-number" id="statUnuploaded">{{ $unuploadedCount }}</div>
                    <div class="stat-summary-label">Belum Diunggah</div>
                </div>
            </div>
        </div>

        <!-- Card 4: Total Dokumen -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="mn-stat-summary-card stat-total">
                <div class="stat-summary-icon">
                    <i class="bi bi-collection-fill fs-4 text-white"></i>
                </div>
                <div class="stat-summary-body">
                    <div class="stat-summary-number" id="statTotal">{{ $totalRequirementsCount }}</div>
                    <div class="stat-summary-label">Total Dokumen</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progres Kelengkapan Dokumen -->
    <div class="card border-0 shadow-sm rounded-3 p-3 mb-4" style="background-color: #F8FAFC; border: 1px solid #E2E8F0 !important;">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-semibold text-dark small">Progres Kelengkapan Dokumen</span>
            <span class="fw-bold fs-6" style="color: #064E3B;">{{ $progressPercent }}%</span>
        </div>
        <div class="progress" style="height: 10px; border-radius: 999px; background-color: #E2E8F0;">
            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                 style="width: {{ $progressPercent }}%; background: linear-gradient(90deg, #064E3B 0%, #10B981 100%); border-radius: 999px;" 
                 aria-valuenow="{{ $progressPercent }}" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
    </div>

    <!-- Alert Status Pengajuan if Application Exists -->
    @if($application)
        <div class="alert alert-light border p-3 rounded-3 mb-4 d-flex align-items-center justify-content-between shadow-sm">
            <div>
                <span class="text-muted small d-block">Status Pengajuan Anda:</span>
                <span class="fs-6">{!! $application->status_badge !!}</span>
            </div>
            <div class="text-end">
                <span class="text-muted small d-block">Nomor Registrasi:</span>
                <strong>{{ $application->application_number }}</strong>
            </div>
        </div>
    @endif

    <!-- Filter & Search Controls -->
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <div class="input-group input-group-sm" style="width: auto;">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-funnel text-muted"></i></span>
                <select id="filterStatus" class="form-select form-select-sm border-start-0" style="min-width: 170px;">
                    <option value="all">Semua Dokumen</option>
                    <option value="approved">Terverifikasi</option>
                    <option value="pending">Menunggu Pemeriksaan</option>
                    <option value="revision_needed">Perlu Perbaikan</option>
                    <option value="rejected">Ditolak</option>
                    <option value="unuploaded">Belum Diunggah</option>
                </select>
            </div>
            <div class="input-group input-group-sm" style="width: auto;">
                <span class="input-group-text bg-light border-end-0"><i class="bi bi-people text-muted"></i></span>
                <select id="filterParty" class="form-select form-select-sm border-start-0" style="min-width: 160px;">
                    <option value="all">Semua Pihak</option>
                    <option value="Kedua Mempelai">Kedua Mempelai</option>
                    <option value="Calon Suami">Calon Suami</option>
                    <option value="Calon Istri">Calon Istri</option>
                </select>
            </div>
        </div>
        <div class="input-group input-group-sm ms-auto" style="max-width: 280px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari nama dokumen...">
        </div>
    </div>

    <!-- Info Alert: Cara Unggah Berkas -->
    <div class="alert alert-light border small py-2 px-3 mb-3 d-flex align-items-center justify-content-between rounded-3" style="background-color: #F0FDF4; border-color: #BBF7D0 !important; color: #166534;">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-info-circle-fill text-success fs-5"></i>
            <span><strong>Cara Mengunggah:</strong> Klik tombol hijau <strong><i class="bi bi-cloud-arrow-up-fill"></i> Unggah</strong> pada kolom <strong>Aksi</strong> (selalu terlihat di sisi kanan tabel), atau klik langsung badge <strong>Belum Diunggah</strong> pada baris dokumen.</span>
        </div>
    </div>

    <!-- Requirements Table -->
    <div class="table-responsive rounded-3 border mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-responsive-checklist" id="docsTable">
            <thead style="background-color: #064E3B; color: #ffffff;">
                <tr>
                    <th class="col-mn-no text-white" style="background-color: #064E3B;">No</th>
                    <th class="col-mn-doc-name text-white" style="background-color: #064E3B;">Nama Dokumen Persyaratan</th>
                    <th class="col-mn-party text-white" style="background-color: #064E3B;">Pihak Terkait</th>
                    <th class="col-mn-status text-white" style="background-color: #064E3B;">Status Berkas</th>
                    <th class="col-mn-file text-white" style="background-color: #064E3B;">File Terunggah</th>
                    <th class="col-mn-actions col-sticky-action text-white" style="background-color: #064E3B;">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @foreach($applicableRequirements as $index => $req)
                    @php
                        $uploaded = $uploadedDocs->get($req->id);
                        $statusKey = $uploaded ? $uploaded->status : 'unuploaded';
                        $partyLabel = $req->target_party === 'groom' ? 'Calon Suami' : ($req->target_party === 'bride' ? 'Calon Istri' : 'Kedua Mempelai');
                        $fileExt = $uploaded ? strtolower(pathinfo($uploaded->original_name, PATHINFO_EXTENSION)) : '';
                        $isPdf = $fileExt === 'pdf';
                    @endphp
                    <tr class="doc-row" 
                        data-status="{{ $statusKey }}" 
                        data-party="{{ $partyLabel }}" 
                        data-name="{{ strtolower($req->name . ' ' . $req->description) }}">
                        <td class="col-mn-no text-center fw-semibold text-muted">{{ $loop->iteration }}</td>
                        <td class="col-mn-doc-name">
                            <strong class="text-dark d-block">{{ $req->name }}</strong>
                            <small class="text-muted d-block">{{ $req->description }}</small>
                            @if($uploaded && $uploaded->status === 'revision_needed' && $uploaded->latestVerification?->notes)
                                <div class="alert alert-danger p-2 small mt-2 mb-0 rounded-2" style="background-color: #FEF2F2; border: 1px solid #FECACA;">
                                    <i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> <strong>Catatan Verifikator:</strong> {{ $uploaded->latestVerification->notes }}
                                </div>
                            @endif
                        </td>
                        <td class="col-mn-party text-center">
                            <span class="badge bg-light text-dark border">
                                {{ $partyLabel }}
                            </span>
                        </td>
                        <td class="col-mn-status text-center">
                            @if($uploaded)
                                @if($uploaded->status === 'approved')
                                    <span class="badge py-1 px-2 text-nowrap" style="background-color: #ECFDF5; color: #065F46; border: 1px solid #A7F3D0;">
                                        <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
                                    </span>
                                @elseif($uploaded->status === 'pending')
                                    <span class="badge py-1 px-2 text-nowrap" style="background-color: #FFFBEB; color: #92400E; border: 1px solid #FDE68A;">
                                        <i class="bi bi-clock-fill me-1"></i> Menunggu Pemeriksaan
                                    </span>
                                @elseif($uploaded->status === 'revision_needed')
                                    <span class="badge py-1 px-2 text-nowrap" style="background-color: #FEF2F2; color: #991B1B; border: 1px solid #FECACA;">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Perlu Perbaikan
                                    </span>
                                @elseif($uploaded->status === 'rejected')
                                    <span class="badge py-1 px-2 text-nowrap" style="background-color: #F3F4F6; color: #374151; border: 1px solid #D1D5DB;">
                                        <i class="bi bi-x-circle-fill me-1"></i> Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-secondary text-nowrap">{{ $uploaded->status }}</span>
                                @endif
                            @else
                                <button type="button" class="badge py-1 px-2 text-nowrap border-0" 
                                        style="background-color: #F1F5F9; color: #475569; border: 1px solid #CBD5E1; cursor: pointer;" 
                                        data-bs-toggle="modal" data-bs-target="#uploadModal{{ $req->id }}" 
                                        title="Klik untuk mengunggah dokumen ini">
                                    <i class="bi bi-cloud-arrow-up me-1 text-success"></i> Belum Diunggah
                                </button>
                            @endif
                        </td>
                        <td class="col-mn-file">
                            @if($uploaded)
                                <div class="d-flex align-items-center">
                                    @if($isPdf)
                                        <i class="bi bi-file-earmark-pdf-fill text-danger fs-3 me-2 flex-shrink-0"></i>
                                    @else
                                        <i class="bi bi-file-earmark-image-fill text-success fs-3 me-2 flex-shrink-0"></i>
                                    @endif
                                    <div class="overflow-hidden min-w-0">
                                        <a href="{{ route('pengantin.documents.download', $uploaded->id) }}" 
                                           class="text-dark fw-semibold text-decoration-none d-block text-truncate" 
                                           style="max-width: 160px;" 
                                           title="{{ $uploaded->original_name }}" target="_blank">
                                            {{ $uploaded->original_name }}
                                        </a>
                                        <small class="text-muted d-block text-nowrap">
                                            {{ strtoupper($fileExt) }} • 
                                            @if($uploaded->file_size >= 1048576)
                                                {{ round($uploaded->file_size / 1048576, 1) }} MB
                                            @else
                                                {{ round($uploaded->file_size / 1024, 0) }} KB
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="col-mn-actions col-sticky-action text-center">
                            @if($uploaded)
                                <div class="btn-action-group justify-content-center">
                                    <!-- 1. Tombol Lihat (Pratinjau) -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary" 
                                            data-bs-toggle="modal" data-bs-target="#previewModal{{ $uploaded->id }}" 
                                            title="Pratinjau Dokumen">
                                        <i class="bi bi-eye"></i> Lihat
                                    </button>

                                    <!-- 2. Tombol Unduh -->
                                    <a href="{{ route('pengantin.documents.download', $uploaded->id) }}" 
                                       class="btn btn-sm btn-outline-secondary" 
                                       title="Unduh Berkas" target="_blank">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>

                                    <!-- 3. Tombol Ganti File -->
                                    <button type="button" class="btn btn-sm btn-outline-secondary" 
                                            data-bs-toggle="modal" data-bs-target="#uploadModal{{ $req->id }}" 
                                            title="Ganti File Dokumen">
                                        <i class="bi bi-arrow-repeat"></i> Ganti File
                                    </button>

                                    <!-- 4. Tombol Hapus (Warna Merah dengan Ikon Tempat Sampah) -->
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            data-bs-toggle="modal" data-bs-target="#deleteModal{{ $uploaded->id }}" 
                                            title="Hapus Dokumen">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            @else
                                <!-- Tombol Unggah -->
                                <button type="button" class="btn btn-sm btn-mn-primary px-3 text-nowrap shadow-sm fw-semibold" 
                                        data-bs-toggle="modal" data-bs-target="#uploadModal{{ $req->id }}">
                                    <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah
                                </button>
                            @endif
                        </td>
                    </tr>

                    <!-- Upload / Ganti File Modal -->
                    <div class="modal fade" id="uploadModal{{ $req->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content rounded-4 border-0 shadow">
                                <form method="POST" action="{{ route('pengantin.documents.upload') }}" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="requirement_id" value="{{ $req->id }}">
                                    
                                    <div class="modal-header border-bottom pb-3">
                                        <h5 class="modal-title font-serif fw-bold text-mn-primary">
                                            <i class="bi bi-upload me-2 text-mn-gold"></i> {{ $uploaded ? 'Ganti File Dokumen' : 'Unggah Dokumen' }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold text-dark">{{ $req->name }}</label>
                                            <p class="text-muted small mb-0">{{ $req->description }}</p>
                                        </div>
                                        @if($uploaded)
                                            <div class="alert alert-light border small p-2 mb-3 rounded-2">
                                                <i class="bi bi-file-earmark-check text-success me-1"></i> File saat ini: <strong>{{ $uploaded->original_name }}</strong>
                                            </div>
                                        @endif
                                        <div class="mb-3">
                                            <label class="form-label small fw-semibold">Pilih File Baru (PDF, JPG, JPEG, PNG - Maks 5MB) <span class="text-danger">*</span></label>
                                            <input type="file" name="document_file" class="form-control" required accept=".pdf,.jpg,.jpeg,.png">
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top pt-3">
                                        <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-mn-primary px-4">
                                            <i class="bi bi-cloud-arrow-up me-1"></i> {{ $uploaded ? 'Simpan Perubahan' : 'Unggah Sekarang' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    @if($uploaded)
                        <!-- Preview Modal (Pratinjau) -->
                        <div class="modal fade" id="previewModal{{ $uploaded->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content rounded-4 border-0 shadow">
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title font-serif fw-bold text-mn-primary">
                                            <i class="bi bi-eye me-2 text-mn-gold"></i> Pratinjau Dokumen: {{ $req->name }}
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4 text-center bg-light">
                                        <div class="mb-3 text-start bg-white p-3 rounded-3 border">
                                            <div class="row g-2 small">
                                                <div class="col-sm-6">
                                                    <span class="text-muted">Nama File:</span>
                                                    <strong class="d-block text-truncate">{{ $uploaded->original_name }}</strong>
                                                </div>
                                                <div class="col-sm-3">
                                                    <span class="text-muted">Ukuran:</span>
                                                    <strong class="d-block">
                                                        @if($uploaded->file_size >= 1048576)
                                                            {{ round($uploaded->file_size / 1048576, 1) }} MB
                                                        @else
                                                            {{ round($uploaded->file_size / 1024, 0) }} KB
                                                        @endif
                                                    </strong>
                                                </div>
                                                <div class="col-sm-3">
                                                    <span class="text-muted">Status:</span>
                                                    <div class="mt-1">{!! $uploaded->status_badge !!}</div>
                                                </div>
                                            </div>
                                        </div>

                                        @if($isPdf)
                                            <div class="rounded-3 overflow-hidden border bg-white" style="height: 480px;">
                                                <iframe src="{{ route('pengantin.documents.download', $uploaded->id) }}" width="100%" height="100%" style="border: none;"></iframe>
                                            </div>
                                        @else
                                            <div class="rounded-3 overflow-hidden border bg-white p-2 d-flex align-items-center justify-content-center" style="max-height: 480px;">
                                                <img src="{{ route('pengantin.documents.download', $uploaded->id) }}" alt="{{ $req->name }}" class="img-fluid rounded" style="max-height: 460px; object-fit: contain;">
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer border-top">
                                        <a href="{{ route('pengantin.documents.download', $uploaded->id) }}" class="btn btn-mn-outline btn-sm" target="_blank">
                                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru
                                        </a>
                                        <button type="button" class="btn btn-light border btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Konfirmasi Penghapusan (Centered Modal) -->
                        <div class="modal fade" id="deleteModal{{ $uploaded->id }}" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
                            <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
                                <div class="modal-content rounded-4 border-0 shadow-lg p-4 text-center bg-white">
                                    <form method="POST" action="{{ route('pengantin.documents.delete', $uploaded->id) }}">
                                        @csrf
                                        @method('DELETE')

                                        <!-- Ikon Peringatan Kuning/Oranye -->
                                        <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-3" 
                                             style="width: 72px; height: 72px; background-color: #FEF3C7; color: #D97706; border: 4px solid #FDE68A;">
                                            <i class="bi bi-exclamation-triangle-fill fs-1"></i>
                                        </div>

                                        <!-- Judul Modal -->
                                        <h4 class="font-serif fw-bold text-dark mb-2">Hapus Dokumen Ini?</h4>

                                        <!-- Isi Pesan Konfirmasi -->
                                        <p class="text-secondary small mb-3">
                                            Anda yakin ingin menghapus file <strong class="text-dark">{{ $req->name }}</strong>?<br>
                                            <span class="text-danger fw-semibold d-block mt-1">Dokumen yang dihapus tidak dapat dikembalikan.</span>
                                        </p>

                                        <!-- Dokumen Details Box -->
                                        <div class="alert alert-light border small text-start p-2 mb-3 rounded-3" style="background-color: #F8FAFC;">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-file-earmark-text text-muted fs-4 me-2"></i>
                                                <div class="overflow-hidden">
                                                    <span class="text-dark fw-bold d-block text-truncate">{{ $uploaded->original_name }}</span>
                                                    <span class="text-muted" style="font-size: 0.75rem;">Status: {{ ucfirst($uploaded->status === 'approved' ? 'Terverifikasi' : ($uploaded->status === 'pending' ? 'Menunggu Pemeriksaan' : $uploaded->status)) }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Peringatan Khusus jika Dokumen Sudah Terverifikasi -->
                                        @if($uploaded->status === 'approved')
                                            <div class="alert alert-warning text-start small mb-3 rounded-3 p-2" style="background-color: #FFFBEB; border: 1px solid #FDE68A; color: #92400E;">
                                                <i class="bi bi-exclamation-octagon-fill text-warning me-1"></i>
                                                <strong>Perhatian:</strong> Dokumen ini sebelumnya telah berstatus <strong>Terverifikasi</strong>. Menghapusnya akan <strong>membatalkan status verifikasi</strong> dokumen ini dan memberitahu pihak KUA (Verifikator & Admin).
                                            </div>
                                        @endif

                                        <!-- Tombol Aksi Batal dan Hapus Dokumen -->
                                        <div class="d-flex gap-2 justify-content-center mt-4">
                                            <button type="button" class="btn btn-light border px-4 py-2 fw-semibold rounded-3" data-bs-dismiss="modal">
                                                Batal
                                            </button>
                                            <button type="submit" class="btn btn-danger px-4 py-2 fw-semibold rounded-3 shadow-sm">
                                                <i class="bi bi-trash me-1"></i> Hapus Dokumen
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </tbody>
        </table>

        <!-- Empty State for Search/Filter -->
        <div id="noMatchAlert" class="text-center py-5 d-none bg-white">
            <i class="bi bi-search text-muted fs-1 d-block mb-2"></i>
            <h6 class="fw-bold text-dark mb-1">Tidak Ada Dokumen Yang Cocok</h6>
            <p class="text-muted small mb-0">Coba ubah kata kunci pencarian atau filter yang dipilih.</p>
        </div>
    </div>

    <!-- Bottom Information Banner -->
    <div class="alert alert-light border p-3 rounded-3 mt-2 d-flex flex-wrap align-items-center justify-content-between gap-2 shadow-sm" style="background-color: #F8FAFC;">
        <div class="d-flex align-items-center">
            <i class="bi bi-info-circle-fill fs-5 me-2" style="color: #064E3B;"></i>
            <span class="small text-muted">Pastikan semua dokumen diunggah dengan jelas dan sesuai ketentuan.</span>
        </div>
        <a href="{{ route('public.guides') }}" target="_blank" class="small fw-semibold text-decoration-none" style="color: #064E3B;">
            <i class="bi bi-book me-1"></i> Lihat Panduan Dokumen <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</div>

<!-- Instant Filter & Search Client-side Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchInput');
    const filterStatus = document.getElementById('filterStatus');
    const filterParty = document.getElementById('filterParty');
    const rows = document.querySelectorAll('.doc-row');
    const noMatchAlert = document.getElementById('noMatchAlert');

    function applyFilters() {
        const query = searchInput.value.toLowerCase().trim();
        const selectedStatus = filterStatus.value;
        const selectedParty = filterParty.value;
        let visibleCount = 0;

        rows.forEach(function (row) {
            const rowStatus = row.getAttribute('data-status');
            const rowParty = row.getAttribute('data-party');
            const rowName = row.getAttribute('data-name');

            const matchQuery = !query || rowName.includes(query);
            const matchStatus = (selectedStatus === 'all') || (rowStatus === selectedStatus);
            const matchParty = (selectedParty === 'all') || (rowParty === selectedParty);

            if (matchQuery && matchStatus && matchParty) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        if (visibleCount === 0) {
            noMatchAlert.classList.remove('d-none');
        } else {
            noMatchAlert.classList.add('d-none');
        }
    }

    if (searchInput) searchInput.addEventListener('input', applyFilters);
    if (filterStatus) filterStatus.addEventListener('change', applyFilters);
    if (filterParty) filterParty.addEventListener('change', applyFilters);
});
</script>
@endsection