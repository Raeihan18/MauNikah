@extends('layouts.dashboard')

@section('title', 'Manajemen Tema Undangan')
@section('page_title', 'Kelola Tema Undangan Online')
@section('page_subtitle', 'Katalog dan manajemen tema desain undangan digital pernikahan.')

@section('content')
<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold font-serif mb-1">Daftar Tema Undangan Digital</h5>
            <p class="text-muted small mb-0">Aktifkan atau nonaktifkan tema yang dapat dipilih oleh calon pengantin.</p>
        </div>
    </div>

    <div class="table-responsive mn-emerald-table-box mb-3">
        <table class="table table-mn-emerald table-hover align-middle mb-0 table-mn-responsive-sm">
            <thead>
                <tr>
                    <th class="ps-3">Nama Tema</th>
                    <th>Slug URL</th>
                    <th>Palet Warna</th>
                    <th>Status Tema</th>
                    <th class="text-center pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($themes as $t)
                    <tr>
                        <td>
                            <strong class="font-serif fs-6">{{ $t->name }}</strong><br>
                            <small class="text-muted">Template: {{ $t->blade_view }}</small>
                        </td>
                        <td><code>{{ $t->slug }}</code></td>
                        <td>
                            <div class="d-flex gap-1">
                                <span class="badge border" style="background-color: {{ $t->color_palette['primary'] ?? '#5C4033' }}; color: #fff;">Primer</span>
                                <span class="badge border" style="background-color: {{ $t->color_palette['accent'] ?? '#C5A059' }}; color: #fff;">Aksen</span>
                                <span class="badge border text-dark" style="background-color: {{ $t->color_palette['bg'] ?? '#FAF6F0' }};">Latar</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $t->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $t->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <form method="POST" action="{{ route('superadmin.themes.toggle', $t->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-xs {{ $t->is_active ? 'btn-outline-danger' : 'btn-outline-success' }} py-1 px-2">
                                    {{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
