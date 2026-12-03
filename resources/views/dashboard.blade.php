@extends('layouts.app')

@section('title', 'Dashboard - Sistem Tugas Akhir & Skripsi')

@push('styles')
<style>


    .stat-card {
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1.25rem rgba(15, 23, 42, 0.1) !important;
    }

    .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-purple {
        background-color: #7c3aed;
        border-color: #7c3aed;
        color: #fff;
    }

    .btn-purple:hover {
        background-color: #6d28d9;
        border-color: #6d28d9;
        color: #fff;
    }
</style>
@endpush

@section('content')
    {{-- Hero Banner Berwarna --}}
    <div class="card border-0 shadow-sm mb-4 hero-banner">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge rounded-pill bg-white bg-opacity-25 text-white mb-2 px-3 py-1">
                    Portal Akademik Terpadu
                </span>
                <h3 class="fw-bold mb-1">
                    Selamat Datang, {{ Auth::user()?->username ?? Auth::user()?->name ?? 'Guest' }}
                </h3>
                <p class="text-white text-opacity-75 mb-0">
                    Pengelolaan Tugas Akhir, Dosen Pembimbing, Topik Riset, dan Ruang Sidang dalam satu sistem.
                </p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-warning text-dark fs-6 px-3 py-2 shadow-sm">
                    Role: {{ strtoupper(Auth::user()?->role ?? 'guest') }}
                </span>
                @guest
                    <a href="{{ route('login') }}" class="btn btn-light fw-semibold px-3 py-2 shadow-sm">
                        Login Staf / Admin
                    </a>
                @endguest
            </div>
        </div>
    </div>

    {{-- Kartu Statistik 4 Modul dengan Aksen Warna --}}
    <div class="row g-3 mb-4">
        {{-- 1. Mahasiswa (Biru) --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 stat-card" style="border-top: 4px solid #2563eb !important;">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Total Mahasiswa</div>
                            <h2 class="fw-bold text-primary mt-1 mb-0">{{ $stats['mahasiswa'] }}</h2>
                        </div>
                        <div class="icon-box bg-primary-subtle text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917l-7.5-3.5Z"/>
                                <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466 4.176 9.032Z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ Auth::check() ? route('datamahasiswa.index') : route('datamahasiswa.daftar') }}"
                        class="btn btn-primary btn-sm w-100 fw-medium">
                        {{ Auth::check() ? 'Kelola Mahasiswa' : 'Lihat Daftar Mahasiswa' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- 2. Dosen Pembimbing (Hijau) --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 stat-card" style="border-top: 4px solid #16a34a !important;">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Dosen Pembimbing</div>
                            <h2 class="fw-bold text-success mt-1 mb-0">{{ $stats['dosen'] }}</h2>
                        </div>
                        <div class="icon-box bg-success-subtle text-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7Zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm-5.784 6A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216ZM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('dosen.index') }}" class="btn btn-success btn-sm w-100 fw-medium">
                        Lihat Daftar Dosen
                    </a>
                </div>
            </div>
        </div>

        {{-- 3. Topik Bidang Ilmu (Amber / Kuning Emas) --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 stat-card" style="border-top: 4px solid #f59e0b !important;">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Topik Bidang Ilmu</div>
                            <h2 class="fw-bold text-warning-emphasis mt-1 mb-0">{{ $stats['topik'] }}</h2>
                        </div>
                        <div class="icon-box bg-warning-subtle text-warning-emphasis">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('topik.index') }}" class="btn btn-warning text-dark btn-sm w-100 fw-semibold">
                        Lihat Topik Riset
                    </a>
                </div>
            </div>
        </div>

        {{-- 4. Ruang Sidang (Ungu) --}}
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100 stat-card" style="border-top: 4px solid #7c3aed !important;">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Ruang Sidang</div>
                            <h2 class="fw-bold mt-1 mb-0" style="color: #6d28d9;">{{ $stats['ruang'] }}</h2>
                        </div>
                        <div class="icon-box" style="background-color: #ede9fe; color: #6d28d9;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1ZM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1ZM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1ZM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5v-1Zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5h-1Z"/>
                                <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V1Zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3V1Z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ Auth::check() && Auth::user()->can('tambah-ruang') ? route('ruang.index') : route('ruang.daftar') }}"
                        class="btn btn-purple btn-sm w-100 fw-medium">
                        {{ Auth::check() && Auth::user()->can('tambah-ruang') ? 'Kelola Ruang' : 'Lihat Daftar Ruang' }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Preview Integrasi Antar-Modul --}}
    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background-color: #b91c1c;"></span>
                <span class="fw-bold">Ringkasan Data Mahasiswa Terintegrasi</span>
            </div>
            <span class="badge bg-light text-secondary border">5 Data Terbaru</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc;">
                        <tr class="text-secondary small text-uppercase">
                            <th class="ps-3">NIM</th>
                            <th>Angkatan</th>
                            <th>Program Studi</th>
                            <th>Dosen Pembimbing</th>
                            <th>Topik Riset</th>
                            <th class="pe-3">Ruang Sidang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mahasiswaTerbaru as $mhs)
                            <tr>
                                <td class="ps-3 fw-bold text-dark">{{ $mhs->nim }}</td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis">
                                        {{ $mhs->angkatan }}
                                    </span>
                                </td>
                                <td>
                                    @if ($mhs->prodi?->nama_prodi)
                                        <span class="badge bg-primary-subtle text-primary-emphasis px-2 py-1">
                                            {{ $mhs->prodi->nama_prodi }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="fw-medium">{{ $mhs->dosen?->nama_dosen ?? '-' }}</td>
                                <td>
                                    @if ($mhs->topik?->Pengelolaan_Taksonomi_Topik_Riset)
                                        <span class="badge bg-warning-subtle text-warning-emphasis px-2 py-1">
                                            {{ $mhs->topik->Pengelolaan_Taksonomi_Topik_Riset }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="pe-3">
                                    @if ($mhs->ruang?->nama_ruang)
                                        <span class="badge px-2 py-1" style="background-color: #ede9fe; color: #5b21b6;">
                                            {{ $mhs->ruang->nama_ruang }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data mahasiswa terintegrasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection