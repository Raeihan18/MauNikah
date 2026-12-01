@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Seluruh Akun Pengguna')
@section('page_subtitle', 'Pusat pengelolaan akun seluruh peran pengguna dalam ekosistem MauNikah.')

@section('content')
    <div class="card card-custom p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold font-serif mb-1">Daftar Seluruh Pengguna Sistem</h5>
                <p class="text-muted small mb-0">Kelola akun calon pengantin, verifikator, penghulu, dan administrator.</p>
            </div>
            <button type="button" class="btn btn-mn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newUserModal">
                <i class="bi bi-person-plus me-1"></i> Tambah Pengguna Baru
            </button>
        </div>

        <!-- Filter & Search -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div class="mn-folder-tabs-scroll flex-grow-1 mb-0 border-bottom-0">
                <div class="mn-folder-tabs-bar">
                    <a href="{{ route('superadmin.users', request()->only('q')) }}"
                        class="mn-folder-tab {{ !request('role') ? 'active' : '' }}">Semua Role</a>
                    @foreach($roles as $r)
                        <a href="{{ route('superadmin.users', array_merge(request()->only('q'), ['role' => $r->name])) }}"
                            class="mn-folder-tab {{ request('role') === $r->name ? 'active' : '' }}">
                            {{ $r->display_name }}
                        </a>
                    @endforeach
                </div>
            </div>
            <form method="GET" action="{{ route('superadmin.users') }}" class="d-flex gap-2"
                style="max-width: 340px; width: 100%;">
                @if(request('role'))
                    <input type="hidden" name="role" value="{{ request('role') }}">
                @endif
                <input type="text" name="q" class="form-control form-control-sm"
                    placeholder="Cari nama / email / telepon..." value="{{ request('q') }}">
                <button class="btn btn-mn-primary btn-sm d-inline-flex align-items-center gap-1 px-3 text-nowrap"
                    type="submit">
                    <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                    <span>Cari</span>
                </button>
            </form>
        </div>

        <!-- Table -->
        <div class="mn-emerald-table-box table-responsive mb-3">
            <table class="table table-hover align-middle mb-0 table-mn-emerald table-mn-responsive">
                <thead>
                    <tr>
                        <th class="ps-3">Nama Pengguna</th>
                        <th>Email &amp; Kontak</th>
                        <th>Role / Peran</th>
                        <th>Status Akun</th>
                        <th>Terdaftar Sejak</th>
                        <th class="text-center pe-3" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td class="ps-3"><strong>{{ $u->name }}</strong></td>
                            <td>
                                <span>{{ $u->email }}</span><br>
                                <small class="text-muted"><i class="bi bi-whatsapp"></i> {{ $u->phone_number ?: '-' }}</small>
                            </td>
                            <td class="th-nowrap">
                                <span class="role-badge {{ $u->primary_role }}">{{ $u->role_display_name }}</span>
                            </td>
                            <td class="th-nowrap">
                                <span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Dinonaktifkan' }}
                                </span>
                            </td>
                            <td class="th-nowrap"><small class="text-muted">{{ $u->created_at->format('d M Y') }}</small></td>
                            <td class="text-center pe-3 th-nowrap">
                                <div class="btn-action-group justify-content-center">
                                    <button type="button" class="btn btn-xs btn-outline-warning py-1 px-2"
                                        data-bs-toggle="modal" data-bs-target="#resetPasswordModal{{ $u->id }}"
                                        title="Reset Password">
                                        <i class="bi bi-key"></i>
                                    </button>
                                    <form method="POST" action="{{ route('superadmin.users.toggle', $u->id) }}"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-xs {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} py-1 px-2"
                                            title="{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="bi {{ $u->is_active ? 'bi-lock' : 'bi-unlock' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Reset Password Modal -->
                        <div class="modal fade" id="resetPasswordModal{{ $u->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('superadmin.users.reset_password', $u->id) }}">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title font-serif fw-bold">Reset Password Pengguna</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="mb-3">Atur ulang password untuk akun: <strong>{{ $u->name }}</strong>
                                                ({{ $u->email }})</p>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Password Baru (Minimal 8
                                                    karakter)</label>
                                                <input type="password" name="new_password" class="form-control"
                                                    placeholder="Masukkan password baru" required minlength="8">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning">Reset Password</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ditemukan data pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>

    <!-- Modal Tambah Pengguna Baru -->
    <div class="modal fade" id="newUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('superadmin.users.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title font-serif fw-bold">Tambah Akun Pengguna Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required
                                placeholder="Contoh: H. Ahmad Subarjo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Email <span
                                    class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control" required
                                placeholder="email@instansi.go.id">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone_number" class="form-control" placeholder="081234567890">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Pilih Role / Hak Akses <span
                                    class="text-danger">*</span></label>
                            <select name="role" class="form-select" required>
                                @foreach($roles as $r)
                                    <option value="{{ $r->name }}">{{ $r->display_name }} ({{ $r->name }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Password Awal (Min. 8 karakter) <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" required minlength="8"
                                value="password123">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-mn-primary">Buat Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection