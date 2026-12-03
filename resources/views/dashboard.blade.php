@extends('layouts.app')

@section('title', 'Dashboard - Sistem TA & Skripsi')

@section('content')
    @php
        $jmlMahasiswa = $totalMahasiswa ?? $jumlahMahasiswa ?? \App\Models\DataMahasiswa::count();
        $jmlDosen     = $totalDosen ?? $jumlahDosen ?? \App\Models\Dosen::count();
        $jmlTopik     = $totalTopik ?? $jumlahTopik ?? \App\Models\TopikBidangIlmu::count();
        $jmlRuang     = $totalRuang ?? $jumlahRuang ?? \App\Models\Ruang::count();
    @endphp

    {{-- Banner Selamat Datang --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h3 class="fw-bold mb-0">
                    Selamat Datang, {{ Auth::check() ? Auth::user()->name : 'Guest' }}
                </h3>
            </div>
            <div>
                <span class="badge bg-warning text-dark fw-bold px-3 py-2 fs-6">
                    Role: {{ Auth::check() ? strtoupper(Auth::user()->role) : 'GUEST' }}
                </span>
            </div>
        </div>
    </div>

    {{-- 4 Kartu Ringkasan Modul --}}
    <div class="row g-4">
        {{-- Card 1: Mahasiswa --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #2563eb !important;">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-2">Total Mahasiswa</div>
                            <div class="display-6 fw-bold text-primary">{{ $jmlMahasiswa }}</div>
                        </div>
                        <div class="p-2 rounded-3" style="background-color: #dbeafe; color: #2563eb;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8.211 2.047a.5.5 0 0 0-.422 0l-7.5 3.5a.5.5 0 0 0 .025.917l7.5 3a.5.5 0 0 0 .372 0L14 7.14V13a1 1 0 0 0-1 1v2h3v-2a1 1 0 0 0-1-1V6.739l.686-.275a.5.5 0 0 0 .025-.917z"/>
                                <path d="M4.176 9.032a.5.5 0 0 0-.656.327l-.5 1.7a.5.5 0 0 0 .294.605l4.5 1.8a.5.5 0 0 0 .372 0l4.5-1.8a.5.5 0 0 0 .294-.605l-.5-1.7a.5.5 0 0 0-.656-.327L8 10.466z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ Auth::check() ? route('datamahasiswa.index') : route('datamahasiswa.daftar') }}"
                        class="btn btn-primary w-100 fw-semibold">
                        {{ Auth::check() ? 'Kelola Mahasiswa' : 'Lihat Data Mahasiswa' }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Card 2: Dosen Pembimbing --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #16a34a !important;">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-2">Dosen Pembimbing</div>
                            <div class="display-6 fw-bold text-success">{{ $jmlDosen }}</div>
                        </div>
                        <div class="p-2 rounded-3" style="background-color: #dcfce7; color: #16a34a;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('dosen.index') }}" class="btn btn-success w-100 fw-semibold">
                        Lihat Daftar Dosen
                    </a>
                </div>
            </div>
        </div>

        {{-- Card 3: Topik Bidang Ilmu --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #eab308 !important;">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-2">Topik Bidang Ilmu</div>
                            <div class="display-6 fw-bold" style="color: #854d0e;">{{ $jmlTopik }}</div>
                        </div>
                        <div class="p-2 rounded-3" style="background-color: #fef9c3; color: #854d0e;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ route('topik.index') }}" class="btn btn-warning text-dark w-100 fw-semibold">
                        Lihat Topik Riset
                    </a>
                </div>
            </div>
        </div>

        {{-- Card 4: Ruang Sidang --}}
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #7c3aed !important;">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-bold text-uppercase mb-2">Ruang Sidang</div>
                            <div class="display-6 fw-bold" style="color: #7c3aed;">{{ $jmlRuang }}</div>
                        </div>
                        <div class="p-2 rounded-3" style="background-color: #ede9fe; color: #7c3aed;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z"/>
                                <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3z"/>
                            </svg>
                        </div>
                    </div>
                    <a href="{{ (Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas'])) ? route('ruang.index') : route('ruang.daftar') }}"
                        class="btn w-100 fw-semibold text-white" style="background-color: #7c3aed;">
                        {{ (Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas'])) ? 'Kelola Ruang' : 'Lihat Ruang Sidang' }}
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection