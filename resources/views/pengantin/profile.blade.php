@extends('layouts.dashboard')

@section('title', 'Biodata Mempelai & Wali')
@section('page_title', 'Biodata Mempelai & Wali')
@section('page_subtitle', 'Kelola informasi identitas calon suami, calon istri, orang tua, dan wali nikah.')

@section('content')
<div class="card card-custom p-4 p-md-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h4 class="fw-bold font-serif mb-1" style="color: #064E3B;">Formulir Identitas Calon Pengantin & Wali</h4>
            <p class="text-muted small mb-0">Data ini digunakan untuk verifikasi berkas KUA dan <strong>otomatis tersinkronisasi</strong> ke seluruh role MauNikah serta Undangan Digital Anda.</p>
        </div>
        <div class="mt-2 mt-md-0">
            <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small">
                <i class="bi bi-shield-check me-1"></i> Terintegrasi Multi-Role
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Terdapat data yang belum lengkap atau tidak valid. Silakan periksa formulir di bawah.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('pengantin.profile.update') }}" enctype="multipart/form-data">
        @csrf

        <!-- Calon Mempelai Pria -->
        <div class="p-4 bg-white rounded-3 mb-4 border shadow-sm">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">
                    <i class="bi bi-person-fill text-warning me-2"></i> 1. Identitas Calon Suami (Mempelai Pria)
                </h5>
                <span class="badge bg-light text-muted border">Calon Suami</span>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NIK KTP Calon Suami <span class="text-danger">*</span></label>
                    <input type="text" name="groom_nik" class="form-control @error('groom_nik') is-invalid @enderror" value="{{ old('groom_nik', $profile->groom_nik) }}" placeholder="16 digit NIK" required maxlength="16">
                    @error('groom_nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                    <input type="text" name="groom_name" class="form-control @error('groom_name') is-invalid @enderror" value="{{ old('groom_name', $profile->groom_name) }}" placeholder="Nama sesuai KTP/Ijazah" required>
                    @error('groom_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nama Panggilan <span class="text-muted">(Undangan)</span></label>
                    <input type="text" name="groom_nickname" class="form-control" value="{{ old('groom_nickname', $profile->groom_nickname) }}" placeholder="Contoh: Raeihan">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" name="groom_birth_place" class="form-control @error('groom_birth_place') is-invalid @enderror" value="{{ old('groom_birth_place', $profile->groom_birth_place) }}" placeholder="Kota kelahiran" required>
                    @error('groom_birth_place') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" name="groom_birth_date" class="form-control @error('groom_birth_date') is-invalid @enderror" value="{{ old('groom_birth_date', $profile->groom_birth_date ? $profile->groom_birth_date->format('Y-m-d') : '') }}" required>
                    @error('groom_birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Jenis Kelamin</label>
                    <input type="text" class="form-control bg-light" value="Laki-laki" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Agama <span class="text-danger">*</span></label>
                    <select name="groom_religion" class="form-select">
                        <option value="Islam" {{ old('groom_religion', $profile->groom_religion) == 'Islam' ? 'selected' : '' }}>Islam</option>
                        <option value="Kristen" {{ old('groom_religion', $profile->groom_religion) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                        <option value="Katolik" {{ old('groom_religion', $profile->groom_religion) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                        <option value="Hindu" {{ old('groom_religion', $profile->groom_religion) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option value="Buddha" {{ old('groom_religion', $profile->groom_religion) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                        <option value="Khonghucu" {{ old('groom_religion', $profile->groom_religion) == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status Perkawinan <span class="text-danger">*</span></label>
                    <select name="groom_marital_status" class="form-select" required>
                        <option value="jejaka" {{ old('groom_marital_status', $profile->groom_marital_status) == 'jejaka' ? 'selected' : '' }}>Perjaka (Belum Pernah Menikah)</option>
                        <option value="duda_cerai" {{ old('groom_marital_status', $profile->groom_marital_status) == 'duda_cerai' ? 'selected' : '' }}>Duda Cerai Hidup (Wajib Akta Cerai)</option>
                        <option value="duda_mati" {{ old('groom_marital_status', $profile->groom_marital_status) == 'duda_mati' ? 'selected' : '' }}>Duda Cerai Mati (Wajib Surat Kematian N6)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pekerjaan <span class="text-danger">*</span></label>
                    <input type="text" name="groom_job" class="form-control" value="{{ old('groom_job', $profile->groom_job) }}" placeholder="Contoh: Karyawan Swasta" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pendidikan Terakhir</label>
                    <select name="groom_education" class="form-select">
                        <option value="">Pilih Pendidikan</option>
                        <option value="SD / Sederajat" {{ old('groom_education', $profile->groom_education) == 'SD / Sederajat' ? 'selected' : '' }}>SD / Sederajat</option>
                        <option value="SMP / Sederajat" {{ old('groom_education', $profile->groom_education) == 'SMP / Sederajat' ? 'selected' : '' }}>SMP / Sederajat</option>
                        <option value="SMA / SMK / Sederajat" {{ old('groom_education', $profile->groom_education) == 'SMA / SMK / Sederajat' ? 'selected' : '' }}>SMA / SMK / Sederajat</option>
                        <option value="Diploma (D1 - D3)" {{ old('groom_education', $profile->groom_education) == 'Diploma (D1 - D3)' ? 'selected' : '' }}>Diploma (D1 - D3)</option>
                        <option value="Sarjana (S1 / D4)" {{ old('groom_education', $profile->groom_education) == 'Sarjana (S1 / D4)' ? 'selected' : '' }}>Sarjana (S1 / D4)</option>
                        <option value="Magister (S2)" {{ old('groom_education', $profile->groom_education) == 'Magister (S2)' ? 'selected' : '' }}>Magister (S2)</option>
                        <option value="Doktor (S3)" {{ old('groom_education', $profile->groom_education) == 'Doktor (S3)' ? 'selected' : '' }}>Doktor (S3)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kewarganegaraan</label>
                    <select name="groom_citizenship" class="form-select">
                        <option value="WNI" {{ old('groom_citizenship', $profile->groom_citizenship) == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                        <option value="WNA" {{ old('groom_citizenship', $profile->groom_citizenship) == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="groom_phone" class="form-control" value="{{ old('groom_phone', $profile->groom_phone ?: Auth::user()->phone_number) }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" name="groom_email" class="form-control" value="{{ old('groom_email', $profile->groom_email ?: Auth::user()->email) }}" placeholder="email@contoh.com">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pas Foto <span class="text-muted">(Latar Biru)</span></label>
                    <div class="d-flex align-items-center gap-2">
                        <img id="previewProfileGroom" src="{{ $profile->groom_photo_url }}" 
                             alt="Foto Suami" class="rounded-circle border border-2 shadow-sm" style="width: 44px; height: 44px; object-fit: cover; border-color: #064E3B !important;">
                        <input type="file" name="groom_photo" class="form-control form-control-sm" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewProfilePhoto(this, 'previewProfileGroom')">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Alamat Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                    <textarea name="groom_address" class="form-control @error('groom_address') is-invalid @enderror" rows="2" placeholder="Alamat domisili / KTP calon suami lengkap dengan RT, RW, Kelurahan, Kecamatan, Kota/Kabupaten" required>{{ old('groom_address', $profile->groom_address) }}</textarea>
                    @error('groom_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Orang Tua Calon Suami -->
                <div class="col-12 mt-3 pt-3 border-top">
                    <h6 class="fw-bold font-serif mb-2" style="color: #064E3B;">Data Orang Tua Calon Suami <small class="text-muted fw-normal">(Ditampilkan di Administrasi & Undangan)</small></h6>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama Ayah Kandung</label>
                    <input type="text" name="groom_father_name" class="form-control" value="{{ old('groom_father_name', $profile->groom_father_name) }}" placeholder="Contoh: Hendra Pratama">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama Ibu Kandung</label>
                    <input type="text" name="groom_mother_name" class="form-control" value="{{ old('groom_mother_name', $profile->groom_mother_name) }}" placeholder="Contoh: Wulandari">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Urutan Anak <span class="text-muted">(Child Order)</span></label>
                    <input type="text" name="groom_child_order" class="form-control" value="{{ old('groom_child_order', $profile->groom_child_order) }}" placeholder="Contoh: Putra Pertama / Putra Kedua">
                </div>
            </div>
        </div>

        <!-- Calon Mempelai Wanita -->
        <div class="p-4 bg-white rounded-3 mb-4 border shadow-sm">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">
                    <i class="bi bi-person-heart text-warning me-2"></i> 2. Identitas Calon Istri (Mempelai Wanita)
                </h5>
                <span class="badge bg-light text-muted border">Calon Istri</span>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NIK KTP Calon Istri <span class="text-danger">*</span></label>
                    <input type="text" name="bride_nik" class="form-control @error('bride_nik') is-invalid @enderror" value="{{ old('bride_nik', $profile->bride_nik) }}" placeholder="16 digit NIK" required maxlength="16">
                    @error('bride_nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-5">
                    <label class="form-label small fw-semibold">Nama Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                    <input type="text" name="bride_name" class="form-control @error('bride_name') is-invalid @enderror" value="{{ old('bride_name', $profile->bride_name) }}" placeholder="Nama sesuai KTP/Ijazah" required>
                    @error('bride_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nama Panggilan <span class="text-muted">(Undangan)</span></label>
                    <input type="text" name="bride_nickname" class="form-control" value="{{ old('bride_nickname', $profile->bride_nickname) }}" placeholder="Contoh: Anisa / Nisa">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                    <input type="text" name="bride_birth_place" class="form-control @error('bride_birth_place') is-invalid @enderror" value="{{ old('bride_birth_place', $profile->bride_birth_place) }}" placeholder="Kota kelahiran" required>
                    @error('bride_birth_place') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                    <input type="date" name="bride_birth_date" class="form-control @error('bride_birth_date') is-invalid @enderror" value="{{ old('bride_birth_date', $profile->bride_birth_date ? $profile->bride_birth_date->format('Y-m-d') : '') }}" required>
                    @error('bride_birth_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Jenis Kelamin</label>
                    <input type="text" class="form-control bg-light" value="Perempuan" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Agama <span class="text-danger">*</span></label>
                    <select name="bride_religion" class="form-select">
                        <option value="Islam" {{ old('bride_religion', $profile->bride_religion) == 'Islam' ? 'selected' : '' }}>Islam</option>
                        <option value="Kristen" {{ old('bride_religion', $profile->bride_religion) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                        <option value="Katolik" {{ old('bride_religion', $profile->bride_religion) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                        <option value="Hindu" {{ old('bride_religion', $profile->bride_religion) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                        <option value="Buddha" {{ old('bride_religion', $profile->bride_religion) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                        <option value="Khonghucu" {{ old('bride_religion', $profile->bride_religion) == 'Khonghucu' ? 'selected' : '' }}>Khonghucu</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Status Perkawinan <span class="text-danger">*</span></label>
                    <select name="bride_marital_status" class="form-select" required>
                        <option value="perawan" {{ old('bride_marital_status', $profile->bride_marital_status) == 'perawan' ? 'selected' : '' }}>Perawan (Belum Pernah Menikah)</option>
                        <option value="janda_cerai" {{ old('bride_marital_status', $profile->bride_marital_status) == 'janda_cerai' ? 'selected' : '' }}>Janda Cerai Hidup (Wajib Akta Cerai)</option>
                        <option value="janda_mati" {{ old('bride_marital_status', $profile->bride_marital_status) == 'janda_mati' ? 'selected' : '' }}>Janda Cerai Mati (Wajib Surat Kematian N6)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pekerjaan <span class="text-danger">*</span></label>
                    <input type="text" name="bride_job" class="form-control" value="{{ old('bride_job', $profile->bride_job) }}" placeholder="Contoh: Tenaga Medis / Bidan" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pendidikan Terakhir</label>
                    <select name="bride_education" class="form-select">
                        <option value="">Pilih Pendidikan</option>
                        <option value="SD / Sederajat" {{ old('bride_education', $profile->bride_education) == 'SD / Sederajat' ? 'selected' : '' }}>SD / Sederajat</option>
                        <option value="SMP / Sederajat" {{ old('bride_education', $profile->bride_education) == 'SMP / Sederajat' ? 'selected' : '' }}>SMP / Sederajat</option>
                        <option value="SMA / SMK / Sederajat" {{ old('bride_education', $profile->bride_education) == 'SMA / SMK / Sederajat' ? 'selected' : '' }}>SMA / SMK / Sederajat</option>
                        <option value="Diploma (D1 - D3)" {{ old('bride_education', $profile->bride_education) == 'Diploma (D1 - D3)' ? 'selected' : '' }}>Diploma (D1 - D3)</option>
                        <option value="Sarjana (S1 / D4)" {{ old('bride_education', $profile->bride_education) == 'Sarjana (S1 / D4)' ? 'selected' : '' }}>Sarjana (S1 / D4)</option>
                        <option value="Magister (S2)" {{ old('bride_education', $profile->bride_education) == 'Magister (S2)' ? 'selected' : '' }}>Magister (S2)</option>
                        <option value="Doktor (S3)" {{ old('bride_education', $profile->bride_education) == 'Doktor (S3)' ? 'selected' : '' }}>Doktor (S3)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Kewarganegaraan</label>
                    <select name="bride_citizenship" class="form-select">
                        <option value="WNI" {{ old('bride_citizenship', $profile->bride_citizenship) == 'WNI' ? 'selected' : '' }}>WNI (Warga Negara Indonesia)</option>
                        <option value="WNA" {{ old('bride_citizenship', $profile->bride_citizenship) == 'WNA' ? 'selected' : '' }}>WNA (Warga Negara Asing)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="bride_phone" class="form-control" value="{{ old('bride_phone', $profile->bride_phone) }}" placeholder="08xxxxxxxxxx">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email" name="bride_email" class="form-control" value="{{ old('bride_email', $profile->bride_email) }}" placeholder="email@contoh.com">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Pas Foto <span class="text-muted">(Latar Biru)</span></label>
                    <div class="d-flex align-items-center gap-2">
                        <img id="previewProfileBride" src="{{ $profile->bride_photo_url }}" 
                             alt="Foto Istri" class="rounded-circle border border-2 shadow-sm" style="width: 44px; height: 44px; object-fit: cover; border-color: #D6A441 !important;">
                        <input type="file" name="bride_photo" class="form-control form-control-sm" accept="image/png,image/jpeg,image/jpg,image/webp" onchange="previewProfilePhoto(this, 'previewProfileBride')">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Alamat Lengkap Sesuai KTP <span class="text-danger">*</span></label>
                    <textarea name="bride_address" class="form-control @error('bride_address') is-invalid @enderror" rows="2" placeholder="Alamat domisili / KTP calon istri lengkap dengan RT, RW, Kelurahan, Kecamatan, Kota/Kabupaten" required>{{ old('bride_address', $profile->bride_address) }}</textarea>
                    @error('bride_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- Orang Tua Calon Istri -->
                <div class="col-12 mt-3 pt-3 border-top">
                    <h6 class="fw-bold font-serif mb-2" style="color: #064E3B;">Data Orang Tua Calon Istri <small class="text-muted fw-normal">(Ditampilkan di Administrasi & Undangan)</small></h6>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama Ayah Kandung</label>
                    <input type="text" name="bride_father_name" class="form-control" value="{{ old('bride_father_name', $profile->bride_father_name) }}" placeholder="Contoh: H. Bambang Sulistyo">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nama Ibu Kandung</label>
                    <input type="text" name="bride_mother_name" class="form-control" value="{{ old('bride_mother_name', $profile->bride_mother_name) }}" placeholder="Contoh: Hj. Siti Fatimah">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Urutan Anak <span class="text-muted">(Child Order)</span></label>
                    <input type="text" name="bride_child_order" class="form-control" value="{{ old('bride_child_order', $profile->bride_child_order) }}" placeholder="Contoh: Putri Kedua / Putri Bungsu">
                </div>
            </div>
        </div>

        <!-- Data Wali Nikah -->
        <div class="p-4 bg-white rounded-3 mb-4 border shadow-sm">
            <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3">
                <h5 class="fw-bold font-serif mb-0" style="color: #064E3B;">
                    <i class="bi bi-shield-shaded text-warning me-2"></i> 3. Data Wali Nikah
                </h5>
                <span class="badge bg-light text-muted border">Wali Nikah</span>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Jenis Wali <span class="text-danger">*</span></label>
                    <select name="guardian_type" class="form-select" required>
                        <option value="nasab" {{ old('guardian_type', $profile->guardian_type) == 'nasab' ? 'selected' : '' }}>Wali Nasab (Ayah Kandung / Saudara / Kakek)</option>
                        <option value="hakim" {{ old('guardian_type', $profile->guardian_type) == 'hakim' ? 'selected' : '' }}>Wali Hakim (Penetapan Pengadilan Agama)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Hubungan Wali dengan Mempelai Wanita</label>
                    <input type="text" name="guardian_relation" class="form-control" value="{{ old('guardian_relation', $profile->guardian_relation) }}" placeholder="Contoh: Ayah Kandung">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NIK Wali Nikah</label>
                    <input type="text" name="guardian_nik" class="form-control" value="{{ old('guardian_nik', $profile->guardian_nik) }}" placeholder="16 digit NIK Wali" maxlength="16">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Lengkap Wali Nikah <span class="text-danger">*</span></label>
                    <input type="text" name="guardian_name" class="form-control" value="{{ old('guardian_name', $profile->guardian_name) }}" placeholder="Nama lengkap wali sesuai KTP" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Alamat Wali Nikah</label>
                    <input type="text" name="guardian_address" class="form-control" value="{{ old('guardian_address', $profile->guardian_address) }}" placeholder="Alamat domisili wali nikah">
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-3 pt-2">
            <a href="{{ route('pengantin.dashboard') }}" class="btn btn-outline-secondary px-4">Batal</a>
            <button type="submit" class="btn px-4 text-white" style="background-color: #064E3B;">
                <i class="bi bi-save me-1"></i> Simpan Biodata & Sinkronkan
            </button>
        </div>
    </form>
</div>

<script>
    function previewProfilePhoto(input, targetId) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const el = document.getElementById(targetId);
                if (el) el.src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection
