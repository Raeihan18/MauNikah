@extends('layouts.dashboard')

@section('title', 'Riwayat Verifikasi Dokumen')
@section('page_title', 'Riwayat Pemeriksaan Dokumen')
@section('page_subtitle', 'Riwayat rekapitulasi pemeriksaan dokumen yang telah diproses verifikator.')

@section('content')
<div class="card card-custom p-4">
    <h5 class="fw-bold font-serif mb-3">Daftar Dokumen Yang Telah Anda Periksa</h5>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
            <thead>
                <tr>
                    <th class="ps-3">Waktu Periksa</th>
                    <th>No. Pengajuan</th>
                    <th>Nama Pasangan</th>
                    <th>Nama Dokumen</th>
                    <th>Keputusan</th>
                    <th class="pe-3">Catatan Verifikator</th>
                </tr>
            </thead>
            <tbody>
                @forelse($verifications as $v)
                    <tr>
                        <td class="th-nowrap ps-3"><small class="text-muted">{{ $v->verified_at->format('d M Y, H:i') }}</small></td>
                        <td class="th-nowrap"><strong>{{ $v->document->application->application_number }}</strong></td>
                        <td>
                            <strong>{{ $v->document->application->coupleProfile?->groom_name_display }}</strong> &amp; <strong>{{ $v->document->application->coupleProfile?->bride_name_display }}</strong>
                        </td>
                        <td>{{ $v->document->requirement->name }}</td>
                        <td class="th-nowrap">
                            <span class="badge {{ $v->decision === 'approved' ? 'bg-success' : ($v->decision === 'revision_needed' ? 'bg-danger' : 'bg-dark') }}">
                                {{ ucfirst($v->decision) }}
                            </span>
                        </td>
                        <td class="pe-3"><small class="text-muted">{{ $v->notes ?: '-' }}</small></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat verifikasi dokumen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $verifications->links() }}
    </div>
</div>
@endsection
