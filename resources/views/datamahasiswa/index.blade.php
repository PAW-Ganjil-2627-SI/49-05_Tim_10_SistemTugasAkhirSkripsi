@extends('layouts.app')

@section('title', 'Kelola Data Mahasiswa - Sistem TA & Skripsi')

@section('content')
    @php
        $listMahasiswa = $mahasiswas ?? $dataMahasiswa ?? $datamahasiswa ?? $data ?? collect();
        $listProdi = $prodis ?? \App\Models\Prodi::all();
        $listDosen = $dosens ?? \App\Models\Dosen::all();
        $listTopik = $topiks ?? \App\Models\TopikBidangIlmu::all();
        $listRuang = $ruangs ?? \App\Models\Ruang::all();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Data Mahasiswa</h4>
            <p class="text-muted mb-0 small">Tambah dan kelola relasi mahasiswa dengan Prodi, Dosen, Topik, dan Ruang Sidang.</p>
        </div>
        <a href="{{ route('datamahasiswa.daftar') }}" class="btn btn-outline-secondary btn-sm">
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

    {{-- Form Tambah Data Mahasiswa --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold py-3">
            Tambah Mahasiswa Baru
        </div>
        <div class="card-body">
            <form action="{{ route('datamahasiswa.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">NIM</label>
                        <input type="text" name="nim" class="form-control" placeholder="Contoh: 102022500146" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Angkatan</label>
                        <input type="text" name="angkatan" class="form-control" placeholder="Contoh: 2025" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">SKS Lulus</label>
                        <input type="number" name="sks_lulus" class="form-control" value="0" min="0" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Status Keaktifan</label>
                        <select name="status_keaktifan" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Cuti">Cuti</option>
                            <option value="Lulus">Lulus</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Program Studi</label>
                        <select name="prodi_id" class="form-select">
                            <option value="">-- Pilih Prodi --</option>
                            @foreach ($listProdi as $prodi)
                                <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Dosen Pembimbing</label>
                        <select name="dosen_nidn" class="form-select">
                            <option value="">-- Pilih Dosen --</option>
                            @foreach ($listDosen as $dosen)
                                <option value="{{ $dosen->nidn }}">{{ $dosen->nama_dosen }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Topik Riset</label>
                        <select name="topik_id" class="form-select">
                            <option value="">-- Pilih Topik --</option>
                            @foreach ($listTopik as $topik)
                                <option value="{{ $topik->id }}">{{ $topik->Pengelolaan_Taksonomi_Topik_Riset }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Ruang Sidang</label>
                        <select name="kode_ruang" class="form-select">
                            <option value="">-- Pilih Ruang --</option>
                            @foreach ($listRuang as $ruang)
                                <option value="{{ $ruang->kode_ruang }}">{{ $ruang->nama_ruang }} ({{ $ruang->kode_ruang }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3 text-end">
                    <button type="submit" class="btn btn-primary btn-sm px-4">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Tabel Data Mahasiswa --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">NIM</th>
                            <th>Angkatan</th>
                            <th>SKS</th>
                            <th>Status</th>
                            <th>Prodi</th>
                            <th>Dosen</th>
                            <th>Topik</th>
                            <th>Ruang</th>
                            <th class="text-end pe-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listMahasiswa as $mhs)
                            <tr>
                                <td class="ps-3 fw-semibold">{{ $mhs->nim }}</td>
                                <td>{{ $mhs->angkatan }}</td>
                                <td>{{ $mhs->sks_lulus }}</td>
                                <td>{{ $mhs->status_keaktifan }}</td>
                                <td>{{ $mhs->prodi?->nama_prodi ?? '-' }}</td>
                                <td>{{ $mhs->dosen?->nama_dosen ?? '-' }}</td>
                                <td>{{ $mhs->topik?->Pengelolaan_Taksonomi_Topik_Riset ?? '-' }}</td>
                                <td>{{ $mhs->ruang?->nama_ruang ?? '-' }}</td>
                                <td class="text-end pe-3 text-nowrap">
                                    <a href="{{ route('datamahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('datamahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Belum ada data mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection