@extends('layouts.app')

@section('title', 'Topik Bidang Ilmu - Sistem TA & Skripsi')

@section('content')
    @php
        $listTopik = $topik_bidang_ilmu ?? $topiks ?? $data ?? collect();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Topik Bidang Ilmu & Riset</h4>
            <p class="text-muted mb-0 small">Taksonomi topik penelitian, deskripsi fokus, dan kata kunci tugas akhir.</p>
        </div>
        @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'operator']))
            <a href="{{ route('topik.create') }}" class="btn btn-warning text-dark fw-semibold btn-sm">
                + Tambah Topik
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
                            <th class="ps-3">No</th>
                            <th>Rumpun Ilmu</th>
                            <th>Topik Riset</th>
                            <th>Deskripsi Fokus</th>
                            <th>Kata Kunci</th>
                            @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'operator']))
                                <th class="text-end pe-3">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listTopik as $index => $tpk)
                            <tr>
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        {{ $tpk->Rumpun_Ilmu }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $tpk->Pengelolaan_Taksonomi_Topik_Riset }}</td>
                                <td>{{ $tpk->Deskripsi_Fokus }}</td>
                                <td class="small text-muted">{{ $tpk->Kata_Kunci_Penelitian }}</td>
                                @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'operator']))
                                    <td class="text-end pe-3 text-nowrap">
                                        <a href="{{ route('topik.edit', $tpk->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                        @if (Auth::user()->role === 'admin')
                                            <form action="{{ route('topik.destroy', $tpk->id) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Hapus topik ini?')">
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
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data topik bidang ilmu.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection