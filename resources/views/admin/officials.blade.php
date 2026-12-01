@extends('layouts.dashboard')

@section('title', 'Data Petugas KUA')
@section('page_title', 'Data Petugas KUA')
@section('page_subtitle', 'Pantau kesiapan penghulu bertugas dan data petugas verifikator berkas pernikahan.')

@section('content')
<div class="row g-4">
    <!-- Daftar Penghulu -->
    <div class="col-lg-7">
        <div class="card card-custom p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #FEF3C7; color: #D97706;">
                    <i data-lucide="award" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Petugas Penghulu / Pencatat Nikah</h5>
                    <small class="text-muted">Kesiapan penghulu resmi KUA untuk memimpin akad nikah</small>
                </div>
            </div>
            
            <div class="mn-emerald-table-box table-responsive mb-3">
                <table class="table table-hover align-middle mb-0 small table-mn-emerald table-mn-responsive-sm">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama &amp; NIP</th>
                            <th>Unit Kerja</th>
                            <th>Keahlian</th>
                            <th>Status</th>
                            <th class="text-center pe-3" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($officiants as $off)
                            <tr>
                                <td class="ps-3">
                                    <strong class="text-dark">{{ $off->user->name }}</strong><br>
                                    <small class="text-muted">NIP: {{ $off->nip }}</small>
                                </td>
                                <td><small>{{ $off->assigned_kua }}</small></td>
                                <td><small>{{ $off->specialization ?: 'Bahasa Indonesia' }}</small></td>
                                <td>
                                    <span class="badge" style="background-color: {{ $off->is_available ? '#D1FAE5' : '#F1F5F9' }}; color: {{ $off->is_available ? '#064E3B' : '#64748B' }}; border: 1px solid {{ $off->is_available ? '#10B981' : '#CBD5E1' }};">
                                        {{ $off->is_available ? 'Siap Tugas' : 'Cuti / Sibuk' }}
                                    </span>
                                </td>
                                <td class="text-center pe-3">
                                    <form method="POST" action="{{ route('admin.officials.officiant.toggle', $off->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $off->is_available ? 'btn-outline-danger' : 'btn-outline-success' }} py-1 px-2" style="font-size: 0.76rem;">
                                            {{ $off->is_available ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data penghulu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Daftar Verifikator -->
    <div class="col-lg-5">
        <div class="card card-custom p-4 h-100">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                    <i data-lucide="shield-check" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Petugas Verifikator Berkas</h5>
                    <small class="text-muted">Petugas pemeriksa kelengkapan dokumen nikah</small>
                </div>
            </div>

            <div class="mn-emerald-table-box table-responsive mb-3">
                <table class="table table-hover align-middle mb-0 small table-mn-emerald table-mn-responsive-sm">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Petugas</th>
                            <th>Kontak Email</th>
                            <th class="pe-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($verifiers as $ver)
                            <tr>
                                <td class="ps-3">
                                    <strong class="text-dark">{{ $ver->name }}</strong><br>
                                    <small class="text-muted"><i data-lucide="phone" style="width: 11px; height: 11px; display: inline-block;"></i> {{ $ver->phone_number ?: '-' }}</small>
                                </td>
                                <td><small>{{ $ver->email }}</small></td>
                                <td class="pe-3">
                                    <span class="badge" style="background-color: #D1FAE5; color: #064E3B; border: 1px solid #10B981;">
                                        Aktif Bertugas
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">Belum ada data verifikator.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>
@endpush
