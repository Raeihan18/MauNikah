@extends('layouts.dashboard')

@section('title', 'Kelola Banner Kegiatan')
@section('page_title', 'Kelola Banner & Informasi')
@section('page_subtitle', 'Atur banner promosi, pengumuman nikah massal, dan materi informasi landing page.')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4 pb-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                <i data-lucide="image" style="width: 20px; height: 20px;"></i>
            </div>
            <div>
                <h5 class="fw-bold mb-0 text-dark">Daftar Banner Promosi &amp; Informasi</h5>
                <small class="text-muted">Kelola media visual yang tampil pada portal publik</small>
            </div>
        </div>
        <div>
            <button type="button" class="btn btn-mn-primary btn-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#newBannerModal">
                <i data-lucide="plus-circle" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                <span>Tambah Banner Baru</span>
            </button>
        </div>
    </div>

    <div class="mn-emerald-table-box table-responsive mb-3">
        <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive-sm">
            <thead>
                <tr>
                    <th class="ps-3">Urutan</th>
                    <th>Judul Banner</th>
                    <th>Posisi Tampil</th>
                    <th>URL Tujuan</th>
                    <th class="pe-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $b)
                    <tr>
                        <td class="ps-3"><strong>#{{ $b->sort_order }}</strong></td>
                        <td>
                            <strong class="text-dark">{{ $b->title }}</strong><br>
                            <small class="text-muted font-monospace">{{ $b->image_url }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $b->position }}</span></td>
                        <td><small>{{ $b->link_url ?: '-' }}</small></td>
                        <td class="pe-3">
                            <span class="badge" style="background-color: {{ $b->is_active ? '#D1FAE5' : '#F1F5F9' }}; color: {{ $b->is_active ? '#064E3B' : '#64748B' }}; border: 1px solid {{ $b->is_active ? '#10B981' : '#CBD5E1' }};">
                                {{ $b->is_active ? 'Tayang' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i data-lucide="image" style="width: 36px; height: 36px; color: #CBD5E1; margin-bottom: 0.5rem;"></i>
                            <p class="mb-0">Belum ada banner promosi.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Banner -->
<div class="modal fade" id="newBannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 16px; border: 1px solid var(--mn-border);">
            <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header" style="background-color: #F8FAF9; border-bottom: 1px solid var(--mn-border);">
                    <div class="d-flex align-items-center gap-2">
                        <div class="p-2 rounded-3" style="background-color: #ECFDF5; color: #16A34A;">
                            <i data-lucide="image-plus" style="width: 18px; height: 18px;"></i>
                        </div>
                        <h5 class="modal-title fw-bold text-dark">Tambah Banner Baru</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Banner <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" required placeholder="Contoh: Pendaftaran Nikah Massal 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">File Gambar Banner <span class="text-danger">*</span></label>
                        <input type="file" name="image" class="form-control" required accept="image/*">
                        <small class="text-muted" style="font-size: 0.72rem;">Format: JPG, PNG, WebP (Rasio 16:9 disarankan)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tautan / Link Tujuan (Opsional)</label>
                        <input type="text" name="link_url" class="form-control" placeholder="Contoh: /nikah-massal/nama-slug">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Posisi Penempatan</label>
                            <select name="position" class="form-select">
                                <option value="home_hero">Beranda - Hero</option>
                                <option value="sidebar">Sidebar Dashboard</option>
                                <option value="popup">Pop-up Pengumuman</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Urutan Tampil</label>
                            <input type="number" name="sort_order" class="form-control" value="1" min="1">
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="background-color: #F8FAF9; border-top: 1px solid var(--mn-border);">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mn-primary">
                        <i data-lucide="check" style="width: 16px; height: 16px; display: inline-block; vertical-align: -2px;" class="me-1"></i>
                        <span>Upload &amp; Terbitkan</span>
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
