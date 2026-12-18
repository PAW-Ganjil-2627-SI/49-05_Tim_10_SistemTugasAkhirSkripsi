@extends('layouts.app')

@section('title', 'Kelola Ruang Sidang - Sistem TA & Skripsi')

@section('content')
    @php
        $listRuang = $ruangs ?? $ruang ?? $dataRuang ?? $data ?? \App\Models\Ruang::all();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Ruang Sidang</h4>
            <p class="text-muted mb-0 small">Tambah, ubah, dan kelola data ruangan beserta fasilitas sidang tugas akhir.</p>
        </div>
        <a href="{{ route('ruang.daftar') }}" class="btn btn-outline-secondary btn-sm">
            Lihat Tampilan Publik
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Tambah Ruang --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold py-3">
            Tambah Ruang Sidang Baru
        </div>
        <div class="card-body">
            <form action="{{ route('ruang.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kode Ruang</label>
                        <input type="text" name="kode_ruang" class="form-control" placeholder="Contoh: KU3.02.01" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Nama Ruang</label>
                        <input type="text" name="nama_ruang" class="form-control" placeholder="Ruang Sidang 1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Gedung</label>
                        <input type="text" name="no_gedung" class="form-control" placeholder="Gedung TULT" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" min="1" value="20" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Fasilitas</label>
                        <input type="text" name="fasilitas" class="form-control" placeholder="Contoh: Proyektor, AC, Papan Tulis, Sound System">
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-dark btn-sm px-4">Simpan Ruang</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Daftar Ruang --}}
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
                            <th>Fasilitas</th>
                            <th>TESTTT</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listRuang as $rng)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $rng->kode_ruang }}</td>
                                <td>{{ $rng->nama_ruang }}</td>
                                <td>{{ $rng->no_gedung }}</td>
                                <td>{{ $rng->kapasitas }} Orang</td>
                                <td>{{ $rng->fasilitas ?: '-' }}</td>
                                <td>{{ $rng->nama_kolom ?? '-' }}
                                <td class="text-end pe-3 text-nowrap">
                                    @if (Auth::check() && in_array(Auth::user()->role, ['admin', 'petugas']))
                                        <a href="{{ route('ruang.edit', $rng->kode_ruang) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endif

                                    @if (Auth::check() && Auth::user()->role === 'admin')
                                        <form action="{{ route('ruang.destroy', $rng->kode_ruang) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus ruang sidang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data ruang sidang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection