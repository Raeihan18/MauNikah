@extends('layouts.dashboard')

@section('title', 'Kelola Panduan Nikah')
@section('page_title', 'Kelola Panduan & Informasi')
@section('page_subtitle', 'Tulis artikel panduan alur pendaftaran, regulasi KUA, dan informasi biaya pernikahan.')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                <i data-lucide="book-open" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Daftar Artikel Panduan Pernikahan</h5>
                <small class="text-muted">Materi edukasi dan regulasi pernikahan untuk calon pengantin</small>
            </div>
        </div>
        <div>
            <button type="button" class="btn btn-mn-primary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#newGuideModal">
                <i data-lucide="plus-circle" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                <span>Tulis Panduan Baru</span>
            </button>
        </div>
    </div>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive-sm">
            <thead>
                <tr>
                    <th class="ps-3">Judul Panduan</th>
                    <th>Kategori</th>
                    <th>Ringkasan Isi</th>
                    <th class="pe-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guides as $g)
                    <tr>
                        <td class="ps-3">
                            <strong class="text-dark">{{ $g->title }}</strong><br>
                            <small class="text-muted font-monospace">/panduan/{{ $g->slug }}</small>
                        </td>
                        <td>
                            <span class="badge" style="background-color: #ECFDF5; color: #064E3B; border: 1px solid #A7F3D0;">
                                {{ $g->category }}
                            </span>
                        </td>
                        <td><small class="text-secondary">{{ Str::limit(strip_tags($g->content), 85) }}</small></td>
                        <td class="pe-3">
                            <span class="badge" style="background-color: {{ $g->is_published ? '#D1FAE5' : '#F1F5F9' }}; color: {{ $g->is_published ? '#064E3B' : '#64748B' }}; border: 1px solid {{ $g->is_published ? '#10B981' : '#CBD5E1' }};">
                                {{ $g->is_published ? 'Tayang' : 'Draft' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i data-lucide="book-open" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Belum ada artikel panduan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tulis Panduan Baru -->
<div class="modal fade" id="newGuideModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 16px; border: 1px solid var(--mn-border);">
            <form method="POST" action="{{ route('admin.guides.store') }}">
                @csrf
                <div class="modal-header" style="background-color: #F8FAF9; border-bottom: 1px solid var(--mn-border);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                            <i data-lucide="file-text" style="width: 18px; height: 18px;"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark">Tulis Artikel Panduan Baru</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Panduan <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Ketentuan Biaya & Lokasi Akad Nikah">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="category" class="form-control" placeholder="Contoh: Alur Nikah / Biaya & Regulasi" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Urutan Tampil</label>
                            <input type="number" name="order_index" class="form-control" value="1" min="1">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Isi Konten Panduan <span class="text-danger">*</span></label>
                        <textarea name="content" class="form-control" rows="8" placeholder="Tuliskan isi panduan lengkap di sini..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #F8FAF9; border-top: 1px solid var(--mn-border);">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mn-primary">
                        <i data-lucide="check" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Simpan &amp; Publikasikan</span>
                    </button>
                </div>
            </form>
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
