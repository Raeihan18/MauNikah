@extends('layouts.dashboard')

@section('title', 'Periksa Berkas: ' . $application->application_number)
@section('page_title', 'Lembar Kerja Verifikasi Berkas')
@section('page_subtitle', 'Pemeriksaan keabsahan dokumen persyaratan pernikahan calon pengantin.')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <a href="{{ route('verifikator.applications') }}" class="btn btn-outline-secondary btn-sm mb-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Antrean
            </a>
            <h4 class="fw-bold font-serif mb-0">Pemeriksaan Berkas: {{ $application->application_number }}</h4>
        </div>
        <div>
            <span class="fs-6">{!! $application->status_badge !!}</span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Ringkasan Biodata Pengantin -->
        <div class="col-lg-5">
            <!-- Calon Suami -->
            <div class="card card-custom p-3 mb-3 shadow-sm border">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                    <h6 class="fw-bold text-mn-primary mb-0 font-serif">
                        <i class="bi bi-person-fill text-mn-gold me-2"></i> Calon Suami (Mempelai Pria)
                    </h6>
                    @if(!empty($application->coupleProfile->groom_photo))
                        <img src="{{ $application->coupleProfile->groom_photo_url }}" alt="Foto Suami" class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;">
                    @endif
                </div>
                <table class="table table-sm table-borderless small mb-0">
                    <tr>
                        <td class="text-muted" style="width: 130px;">Nama Lengkap:</td>
                        <td>
                            @if(!empty($application->coupleProfile->groom_name))
                                <strong class="text-dark">{{ $application->coupleProfile->groom_name }}</strong>
                            @else
                                <span class="text-muted fst-italic">Belum Diisi</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">NIK KTP:</td>
                        <td>
                            @if(!empty($application->coupleProfile->groom_nik))
                                <code class="text-dark bg-light px-2 py-1 rounded">{{ $application->coupleProfile->groom_nik }}</code>
                            @else
                                <span class="text-muted fst-italic">Belum Diisi</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">TTL:</td>
                        <td>{{ $application->coupleProfile->groom_ttl_formatted }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jenis Kelamin:</td>
                        <td>{{ $application->coupleProfile->groom_gender_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status:</td>
                        <td><span class="badge bg-light text-dark border">{{ $application->coupleProfile->groom_marital_status_label }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Agama:</td>
                        <td>{{ $application->coupleProfile->groom_religion_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pekerjaan:</td>
                        <td>{{ $application->coupleProfile->groom_job_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pendidikan:</td>
                        <td>{{ $application->coupleProfile->groom_education_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kewarganegaraan:</td>
                        <td>{{ $application->coupleProfile->groom_citizenship_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. Telepon / WA:</td>
                        <td>{{ $application->coupleProfile->groom_phone_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email:</td>
                        <td>{{ $application->coupleProfile->groom_email_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted align-top">Alamat KTP:</td>
                        <td>{{ $application->coupleProfile->groom_address_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted align-top border-top pt-2">Data Orang Tua:</td>
                        <td class="border-top pt-2">
                            <div><span class="text-muted">Ayah:</span> <strong>{{ $application->coupleProfile->groom_father_name_display }}</strong></div>
                            <div><span class="text-muted">Ibu:</span> <strong>{{ $application->coupleProfile->groom_mother_name_display }}</strong></div>
                            @if(!empty($application->coupleProfile->groom_child_order))
                                <div class="text-muted small">({{ $application->coupleProfile->groom_child_order }})</div>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Calon Istri -->
            <div class="card card-custom p-3 mb-3 shadow-sm border">
                <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                    <h6 class="fw-bold text-mn-primary mb-0 font-serif">
                        <i class="bi bi-person-heart text-mn-gold me-2"></i> Calon Istri (Mempelai Wanita)
                    </h6>
                    @if(!empty($application->coupleProfile->bride_photo))
                        <img src="{{ $application->coupleProfile->bride_photo_url }}" alt="Foto Istri" class="rounded-circle border" style="width: 38px; height: 38px; object-fit: cover;">
                    @endif
                </div>
                <table class="table table-sm table-borderless small mb-0">
                    <tr>
                        <td class="text-muted" style="width: 130px;">Nama Lengkap:</td>
                        <td>
                            @if(!empty($application->coupleProfile->bride_name))
                                <strong class="text-dark">{{ $application->coupleProfile->bride_name }}</strong>
                            @else
                                <span class="text-muted fst-italic">Belum Diisi</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">NIK KTP:</td>
                        <td>
                            @if(!empty($application->coupleProfile->bride_nik))
                                <code class="text-dark bg-light px-2 py-1 rounded">{{ $application->coupleProfile->bride_nik }}</code>
                            @else
                                <span class="text-muted fst-italic">Belum Diisi</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">TTL:</td>
                        <td>{{ $application->coupleProfile->bride_ttl_formatted }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jenis Kelamin:</td>
                        <td>{{ $application->coupleProfile->bride_gender_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status:</td>
                        <td><span class="badge bg-light text-dark border">{{ $application->coupleProfile->bride_marital_status_label }}</span></td>
                    </tr>
                    <tr>
                        <td class="text-muted">Agama:</td>
                        <td>{{ $application->coupleProfile->bride_religion_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pekerjaan:</td>
                        <td>{{ $application->coupleProfile->bride_job_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pendidikan:</td>
                        <td>{{ $application->coupleProfile->bride_education_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Kewarganegaraan:</td>
                        <td>{{ $application->coupleProfile->bride_citizenship_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">No. Telepon / WA:</td>
                        <td>{{ $application->coupleProfile->bride_phone_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email:</td>
                        <td>{{ $application->coupleProfile->bride_email_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted align-top">Alamat KTP:</td>
                        <td>{{ $application->coupleProfile->bride_address_display }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted align-top border-top pt-2">Data Orang Tua:</td>
                        <td class="border-top pt-2">
                            <div><span class="text-muted">Ayah:</span> <strong>{{ $application->coupleProfile->bride_father_name_display }}</strong></div>
                            <div><span class="text-muted">Ibu:</span> <strong>{{ $application->coupleProfile->bride_mother_name_display }}</strong></div>
                            @if(!empty($application->coupleProfile->bride_child_order))
                                <div class="text-muted small">({{ $application->coupleProfile->bride_child_order }})</div>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Data Wali & Rencana Akad -->
            <div class="card card-custom p-3 shadow-sm border">
                <h6 class="fw-bold text-mn-primary border-bottom pb-2 font-serif">
                    <i class="bi bi-shield-shaded text-mn-gold me-2"></i> Wali & Rencana Pernikahan
                </h6>
                <table class="table table-sm table-borderless small mb-0">
                    <tr>
                        <td class="text-muted" style="width: 130px;">Nama Wali:</td>
                        <td>
                            @if(!empty($application->coupleProfile->guardian_name))
                                <strong>{{ $application->coupleProfile->guardian_name }}</strong>
                                <span class="text-muted">({{ $application->coupleProfile->guardian_relation ?: ucfirst($application->coupleProfile->guardian_type) }})</span>
                            @else
                                <span class="text-muted fst-italic">Belum Diisi</span>
                            @endif
                        </td>
                    </tr>
                    @if(!empty($application->coupleProfile->guardian_nik))
                        <tr>
                            <td class="text-muted">NIK Wali:</td>
                            <td><code>{{ $application->coupleProfile->guardian_nik }}</code></td>
                        </tr>
                    @endif
                    @if(!empty($application->coupleProfile->guardian_address))
                        <tr>
                            <td class="text-muted">Alamat Wali:</td>
                            <td>{{ $application->coupleProfile->guardian_address }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="text-muted">Rencana Akad:</td>
                        <td><strong>{{ \Carbon\Carbon::parse($application->proposed_date)->format('d F Y') }}</strong> (Pukul
                            {{ substr($application->proposed_time, 0, 5) }} WIB)</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi Akad:</td>
                        <td>
                            <span class="badge {{ $application->venue_type === 'di_kua' ? 'bg-success' : 'bg-primary' }}">
                                {{ $application->venue_type === 'di_kua' ? 'Di Kantor KUA (Rp0)' : 'Luar KUA (PNBP Rp600.000)' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Wujud Mahar:</td>
                        <td>{{ $application->dowry_description ?: 'Belum Diisi' }} @if($application->dowry_nominal)(Rp {{ number_format($application->dowry_nominal, 0, ',', '.') }})@endif</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Bahasa Akad:</td>
                        <td>Bahasa {{ $application->contract_language ?: 'Indonesia' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <!-- Kolom Kanan: Lembar Periksa Dokumen -->
        <div class="col-lg-7">
            <div class="card card-custom p-4">
                <h5 class="fw-bold font-serif mb-3 text-mn-primary">Daftar Dokumen Persyaratan Yang Wajib Dipenuhi</h5>
                <p class="text-muted small mb-4">Periksa kelengkapan dan keabsahan berkas di bawah ini. Tentukan status
                    validasi per dokumen.</p>

                <div class="accordion" id="docsAccordion">
                    @foreach($applicableRequirements as $index => $req)
                        @php
                            $doc = $uploadedDocs->get($req->id);
                        @endphp
                        <div class="accordion-item mb-3 border rounded-3 overflow-hidden">
                            <h2 class="accordion-header" id="heading{{ $req->id }}">
                                <button class="accordion-button {{ $doc ? '' : 'collapsed' }} bg-light" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse{{ $req->id }}">
                                    <div class="d-flex w-100 justify-content-between align-items-center me-3">
                                        <div>
                                            <strong class="text-dark">{{ $loop->iteration }}. {{ $req->name }}</strong>
                                            <small class="d-block text-muted">{{ $req->description }}</small>
                                        </div>
                                        <div>
                                            @if($doc)
                                                {!! $doc->status_badge !!}
                                            @else
                                                <span class="badge bg-secondary-subtle text-muted border">Belum Ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </button>
                            </h2>
                            <div id="collapse{{ $req->id }}"
                                class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                data-bs-parent="#docsAccordion">
                                <div class="accordion-body p-4 bg-white">
                                    @if($doc)
                                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                            <div>
                                                <span class="text-muted small d-block">File Terunggah:</span>
                                                <strong>{{ $doc->original_name }}</strong> ({{ round($doc->file_size / 1024, 1) }}
                                                KB)
                                            </div>
                                            <div>
                                                <a href="{{ route('pengantin.documents.download', $doc->id) }}" target="_blank"
                                                    class="btn btn-mn-outline btn-sm">
                                                    <i class="bi bi-box-arrow-up-right me-1"></i> Buka / Unduh Berkas
                                                </a>
                                            </div>
                                        </div>

                                        <!-- Form Keputusan Verifikator -->
                                        <form method="POST"
                                            action="{{ route('verifikator.applications.verify', $application->id) }}">
                                            @csrf
                                            <input type="hidden" name="document_id" value="{{ $doc->id }}">

                                            <div class="row g-3 align-items-end">
                                                <div class="col-sm-5">
                                                    <label class="form-label small fw-semibold">Keputusan Verifikasi <span
                                                            class="text-danger">*</span></label>
                                                    <select name="decision" class="form-select form-select-sm" required>
                                                        <option value="approved" {{ $doc->status === 'approved' ? 'selected' : '' }}>
                                                            Disetujui (Valid / Sah)</option>
                                                        <option value="revision_needed" {{ $doc->status === 'revision_needed' ? 'selected' : '' }}>⚠️ Perlu Perbaikan (Revisi)</option>
                                                        <option value="rejected" {{ $doc->status === 'rejected' ? 'selected' : '' }}>❌
                                                            Ditolak (Tidak Sah)</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-7">
                                                    <label class="form-label small fw-semibold">Catatan / Alasan Revisi</label>
                                                    <input type="text" name="notes" class="form-control form-control-sm"
                                                        placeholder="Catatan arahan perbaikan jika revisi"
                                                        value="{{ $doc->latestVerification?->notes }}">
                                                </div>
                                                <div class="col-12 text-end">
                                                    <button type="submit" class="btn btn-sm btn-mn-primary">
                                                        <i class="bi bi-check2-circle me-1"></i> Simpan Status Berkas
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    @else
                                        <div class="alert alert-warning mb-0 small">
                                            <i class="bi bi-exclamation-circle me-1"></i> Calon pengantin belum mengunggah dokumen
                                            persyaratan ini.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection