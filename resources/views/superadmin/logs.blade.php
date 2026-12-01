@extends('layouts.dashboard')

@section('title', 'Audit Log Sistem')
@section('page_title', 'Audit Log Aktivitas Pengguna')
@section('page_subtitle', 'Audit log jejak aktivitas pengguna dan keamanan operasional sistem.')

@section('content')
    <div class="card card-custom p-4">
        <!-- Search Bar -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
            <form method="GET" action="{{ route('superadmin.logs') }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1" style="max-width: 540px;">
                @if(request('module'))
                    <input type="hidden" name="module" value="{{ request('module') }}">
                @endif
                <div class="input-group input-group-sm flex-grow-1">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i data-lucide="search" style="width: 14px; height: 14px;"></i></span>
                    <input type="text" name="q" class="form-control border-start-0"
                        placeholder="Cari aksi / deskripsi / IP..." value="{{ request('q') }}">
                </div>
                <button class="btn btn-mn-primary btn-sm d-inline-flex align-items-center gap-1 fw-semibold px-3" type="submit">
                    <i data-lucide="search" style="width: 14px; height: 14px;"></i> Cari
                </button>
                @if(request('q') || request('module'))
                    <a href="{{ route('superadmin.logs') }}" class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1">
                        <i data-lucide="rotate-ccw" style="width: 13px; height: 13px;"></i> Reset
                    </a>
                @endif
            </form>
        </div>

        <!-- Module Folder Tabs -->
        <div class="mn-folder-tabs-scroll">
            <div class="mn-folder-tabs-bar">
                <a href="{{ route('superadmin.logs', request()->except('module', 'page')) }}"
                    class="mn-folder-tab {{ !request('module') ? 'active' : '' }}">Semua Modul</a>
                @foreach($modules as $m)
                    <a href="{{ route('superadmin.logs', array_merge(request()->except('page'), ['module' => $m])) }}"
                        class="mn-folder-tab {{ request('module') === $m ? 'active' : '' }}">
                        {{ $m }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive mn-emerald-table-box mb-3">
            <table class="table table-mn-emerald table-hover align-middle mb-0 small table-mn-responsive-lg">
                <thead>
                    <tr>
                        <th class="th-nowrap ps-3">Waktu (WIB)</th>
                        <th class="th-nowrap">Pengguna</th>
                        <th class="th-nowrap">Aksi</th>
                        <th class="th-nowrap">Modul</th>
                        <th>Keterangan Aktivitas</th>
                        <th class="th-nowrap pe-3">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td><small class="text-muted">{{ $log->created_at->format('d/m/Y H:i:s') }}</small></td>
                            <td>
                                @if($log->user)
                                    <strong>{{ $log->user->name }}</strong><br>
                                    <small class="text-muted">{{ $log->user->email }}</small>
                                @else
                                    <span class="text-muted">Sistem</span>
                                @endif
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $log->action }}</span></td>
                            <td><span class="badge bg-secondary-subtle text-dark border">{{ $log->module }}</span></td>
                            <td>{{ $log->description }}</td>
                            <td><code>{{ $log->ip_address ?: '127.0.0.1' }}</code></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat aktivitas yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $logs->withQueryString()->links() }}
        </div>
    </div>
@endsection