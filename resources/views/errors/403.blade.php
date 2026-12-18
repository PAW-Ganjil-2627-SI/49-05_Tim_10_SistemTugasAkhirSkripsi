@extends('layouts.app')

@section('title', '403 - Akses Ditolak')

@section('content')
    <div class="d-flex justify-content-center align-items-center" style="min-height: 60vh;">
        <div class="card border-0 shadow-sm text-center p-4" style="max-width: 420px; width: 100%;">
            <div class="card-body">
                <h1 class="display-4 fw-bold text-danger mb-2">403</h1>
                <h5 class="fw-bold mb-2">Akses Ditolak</h5>
                <p class="text-muted small mb-4">Anda tidak memiliki hak akses untuk membuka atau mengubah halaman ini.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-4">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection