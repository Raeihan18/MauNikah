<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checklist Persyaratan Nikah — {{ $application ? $application->application_number : 'DRAFT' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Times New Roman', Times, serif; font-size: 12pt; }
        .header-kop { border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="p-4">
    <div class="no-print mb-3 text-end">
        <button onclick="window.print()" class="btn btn-primary btn-sm"><i class="bi bi-printer"></i> Cetak / Simpan PDF</button>
    </div>

    <div class="header-kop text-center">
        <h5 class="fw-bold mb-0 text-uppercase">KEMENTERIAN AGAMA REPUBLIK INDONESIA</h5>
        <h6 class="fw-bold mb-0 text-uppercase">KANTOR URUSAN AGAMA KECAMATAN</h6>
        <small>Sistem Informasi Persiapan Administrasi dan Layanan Digital Pernikahan (MauNikah)</small>
    </div>

    <div class="text-center mb-4">
        <h5 class="fw-bold text-decoration-underline mb-1">LEMBAR KENDALI PERSYARATAN ADMINISTRASI NIKAH</h5>
        <small>Nomor Registrasi: <strong>{{ $application ? $application->application_number : 'DRAFT (Belum Terbit)' }}</strong></small>
    </div>

    <!-- Data Pasangan -->
    <table class="table table-sm table-borderless mb-4">
        <tr>
            <td style="width: 200px;">Nama Calon Suami</td>
            <td style="width: 15px;">:</td>
            <td><strong>{{ $profile->groom_name ?: 'Belum Diisi' }}</strong> (NIK: {{ $profile->groom_nik ?: 'Belum Diisi' }})</td>
        </tr>
        <tr>
            <td>Nama Calon Istri</td>
            <td>:</td>
            <td><strong>{{ $profile->bride_name ?: 'Belum Diisi' }}</strong> (NIK: {{ $profile->bride_nik ?: 'Belum Diisi' }})</td>
        </tr>
        <tr>
            <td>Nama Wali Nikah</td>
            <td>:</td>
            <td>{{ $profile->guardian_name ?: 'Belum Diisi' }} ({{ $profile->guardian_relation ?: $profile->guardian_type }})</td>
        </tr>
        <tr>
            <td>Rencana Tanggal Akad</td>
            <td>:</td>
            <td>{{ $application ? \Carbon\Carbon::parse($application->proposed_date)->format('d F Y') . ' (Pukul ' . $application->proposed_time . ')' : 'Belum Ditentukan' }}</td>
        </tr>
        <tr>
            <td>Tempat Pelaksanaan</td>
            <td>:</td>
            <td>{{ $application ? ($application->venue_type === 'di_kua' ? 'Di Kantor KUA (Rp 0)' : 'Di Luar Kantor KUA (PNBP Rp 600.000)') : 'Belum Ditentukan' }}</td>
        </tr>
    </table>

    <!-- Tabel Checklist -->
    <table class="table table-bordered table-sm align-middle">
        <thead class="table-light text-center">
            <tr>
                <th style="width: 40px;">No</th>
                <th>Nama Dokumen Persyaratan</th>
                <th style="width: 120px;">Sasaran</th>
                <th style="width: 120px;">Kelengkapan</th>
                <th style="width: 150px;">Status Verifikasi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applicableRequirements as $index => $req)
                @php $doc = $uploadedDocs->get($req->id); @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $req->name }}</td>
                    <td class="text-center">{{ ucfirst($req->target_party) }}</td>
                    <td class="text-center">{{ $doc ? '[ V ] Ada' : '[   ] Belum' }}</td>
                    <td class="text-center">{{ $doc ? ucfirst($doc->status) : 'Menunggu' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="row mt-5">
        <div class="col-6 text-center">
            <p class="mb-5">Calon Pengantin,</p>
            <p class="fw-bold mb-0">({{ $profile->groom_name }})</p>
        </div>
        <div class="col-6 text-center">
            <p class="mb-5">Petugas Verifikator KUA,</p>
            <p class="fw-bold mb-0">( ............................................ )</p>
        </div>
    </div>
</body>
</html>
