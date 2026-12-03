@extends('layouts.app')

@section('title', 'Daftar Ruang Sidang - Sistem TA & Skripsi')

@section('content')
    @php
        $listRuang = $ruangs ?? $ruang ?? $data ?? collect();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Ruang Sidang</h4>
            <p class="text-muted mb-0 small">Informasi ketersediaan ruang, lokasi gedung, kapasitas, dan fasilitas sidang.</p>
        </div>
        @if (Auth::check() && Auth::user()->can('tambah-ruang'))
            <a href="{{ route('ruang.index') }}" class="btn btn-dark btn-sm">
                Kelola Ruang Sidang
            </a>
        @endif
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode Ruang</th>
                            <th>Nama Ruang</th>
                            <th>Gedung</th>
                            <th>Kapasitas</th>
                            <th class="pe-3">Fasilitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listRuang as $rng)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $rng->kode_ruang }}</td>
                                <td>{{ $rng->nama_ruang }}</td>
                                <td>{{ $rng->no_gedung }}</td>
                                <td>{{ $rng->kapasitas }} Orang</td>
                                <td class="pe-3">{{ $rng->fasilitas ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data ruang sidang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection