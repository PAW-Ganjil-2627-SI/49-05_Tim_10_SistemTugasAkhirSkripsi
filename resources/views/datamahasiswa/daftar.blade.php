@extends('layouts.app')

@section('title', 'Daftar Mahasiswa - Sistem TA & Skripsi')

@section('content')
    @php
        $listMahasiswa = $mahasiswas ?? $dataMahasiswa ?? $datamahasiswa ?? $data ?? collect();
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Daftar Mahasiswa Tugas Akhir & Skripsi</h4>
            <p class="text-muted mb-0 small">Data mahasiswa terintegrasi dengan Program Studi, Dosen Pembimbing, Topik Riset, dan Ruang Sidang.</p>
        </div>
        @auth
            <a href="{{ route('datamahasiswa.index') }}" class="btn btn-primary btn-sm">
                Kelola Data Mahasiswa
            </a>
        @endauth
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>NIM</th>
                            <th>Angkatan</th>
                            <th>SKS Lulus</th>
                            <th>Status</th>
                            <th>Program Studi</th>
                            <th>Dosen Pembimbing</th>
                            <th>Topik Riset</th>
                            <th class="pe-3">Ruang Sidang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($listMahasiswa as $index =>$mhs)
                            <tr>
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $mhs->nim }}</td>
                                <td>{{ $mhs->angkatan }}</td>
                                <td>{{ $mhs->sks_lulus }} SKS</td>
                                <td>
                                    <span class="badge {{ $mhs->status_keaktifan === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $mhs->status_keaktifan }}
                                    </span>
                                </td>
                                <td>{{ $mhs->prodi?->nama_prodi ?? '-' }}</td>
                                <td>{{ $mhs->dosen?->nama_dosen ?? '-' }}</td>
                                <td>{{ $mhs->topik?->Pengelolaan_Taksonomi_Topik_Riset ?? '-' }}</td>
                                <td class="pe-3">{{ $mhs->ruang?->nama_ruang ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    Belum ada data mahasiswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection