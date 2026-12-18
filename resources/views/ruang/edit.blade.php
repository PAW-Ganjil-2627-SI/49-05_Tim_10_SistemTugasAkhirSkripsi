@extends('layouts.app')

@section('title', 'Edit Ruang Sidang - Sistem TA & Skripsi')

@section('content')
    @php
        $item = $ruang ?? $data;
        $fasilitasText = is_array($item->fasilitas)
            ? implode(', ', $item->fasilitas)
            : ($item->fasilitas ?? '');
    @endphp

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Ruang</h4>
            <p class="text-muted mb-0 small">Perbarui kode ruang, nama ruang, gedung, kapasitas, dan fasilitas sidang.</p>
        </div>
        <a href="{{ route('ruang.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Kelola Ruang
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold py-3">
            Edit Ruang Sidang ({{ $item->kode_ruang }})
        </div>
        <div class="card-body">
            <form action="{{ route('ruang.update', $item->kode_ruang) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kode Ruang</label>
                        <input type="text" name="kode_ruang" class="form-control"
                            value="{{ old('kode_ruang', $item->kode_ruang) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Nama Ruang</label>
                        <input type="text" name="nama_ruang" class="form-control"
                            value="{{ old('nama_ruang', $item->nama_ruang) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Gedung</label>
                        <input type="text" name="no_gedung" class="form-control"
                            value="{{ old('no_gedung', $item->no_gedung) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold">Kapasitas</label>
                        <input type="number" name="kapasitas" class="form-control" min="1"
                            value="{{ old('kapasitas', $item->kapasitas) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Fasilitas</label>
                        <input type="text" name="fasilitas" class="form-control"
                            placeholder="Contoh: Proyektor, AC, Papan Tulis, Sound System"
                            value="{{ old('fasilitas', $fasilitasText) }}">
                    </div>
                </div>

                <div class="mt-3 d-flex gap-2 justify-content-end">
                    <a href="{{ route('ruang.index') }}" class="btn btn-secondary btn-sm px-3">Kembali</a>
                    <button type="submit" class="btn btn-warning fw-semibold btn-sm px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection