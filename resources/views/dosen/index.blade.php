@extends('layouts.app')

@section('title', 'Dosen Pembimbing - Sistem TA & Skripsi')

@section('content')
    @php
        $listDosen = $dosens ?? $dosen ?? $data ?? collect();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Dosen Pembimbing</h4>
            <p class="text-muted mb-0 small">Informasi NIDN, email, dan bidang keahlian dosen pembimbing tugas akhir.</p>
        </div>
        @if (Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('dosen.create') }}" class="btn btn-success btn-sm">
                + Tambah Dosen
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">NIDN</th>
                            <th>Nama Dosen</th>
                            <th>Email</th>
                            <th>Bidang Keahlian</th>
                            @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kaprodi']))
                                <th class="text-end pe-3">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listDosen as $dsn)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $dsn->nidn }}</td>
                                <td>{{ $dsn->nama_dosen }}</td>
                                <td>{{ $dsn->email }}</td>
                                <td>
                                    <span class="badge bg-success-subtle text-success-emphasis">
                                        {{ $dsn->bidang_keahlian }}
                                    </span>
                                </td>
                                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'kaprodi']))
                                    <td class="text-end pe-3 text-nowrap">
                                        <a href="{{ route('dosen.edit', $dsn->nidn) }}" class="btn btn-warning btn-sm">Edit</a>

                                        @if (Auth::user()->role === 'admin')
                                            <form action="{{ route('dosen.destroy', $dsn->nidn) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Hapus data dosen ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada data dosen pembimbing.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection