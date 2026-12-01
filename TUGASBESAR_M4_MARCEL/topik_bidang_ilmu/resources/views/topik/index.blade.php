@extends('layouts.app')

@section('title', 'Topik dan Bidang Minat')

@push('styles')
<style>
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 4px;
    }
    .page-subtitle {
        color: #64748b;
        margin-bottom: 0;
    }
    .card-custom {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        background-color: #ffffff;
        overflow: hidden;
    }
    .table {
        margin-bottom: 0;
        vertical-align: middle;
    }
    .table thead th {
        background-color: #f1f5f9;
        color: #334155;
        font-weight: 600;
        padding: 14px 16px;
        border-bottom: 2px solid #e2e8f0;
    }
    .table tbody td {
        padding: 14px 16px;
        color: #1e293b;
    }
    .btn-add {
        border-radius: 8px;
        padding: 8px 16px;
        font-weight: 500;
    }
    .table-bordered th,
    .table-bordered td {
        border-color: #e2e8f0;
    }
</style>
@endpush

@section('content')
    <div class="py-2">
        {{-- Header Halaman & Tombol Aksi Utama --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="page-title">Modul Topik dan Bidang Minat</h1>
                <p class="page-subtitle small">Kelola data rumpun ilmu, taksonomi topik riset, fokus, dan kata kunci penelitian.</p>
            </div>

            <div class="d-flex align-items-center gap-2">
                

                <a href="{{ route('topik.create') }}" class="btn btn-primary btn-sm btn-add">
                    + Tambah Topik
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card card-custom">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>
                            <th style="width: 16%;">Rumpun Ilmu</th>
                            <th style="width: 24%;">Pengelolaan Taksonomi Topik Riset</th>
                            <th style="width: 28%;">Deskripsi Fokus</th>
                            <th style="width: 18%;">Kata Kunci Penelitian</th>

                            @auth
                                <th scope="col" class="text-center" style="width: 14%;">Aksi</th>
                            @endauth
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topik_bidang_ilmu as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row->Rumpun_Ilmu }}</td>
                                <td>{{ $row->Pengelolaan_Taksonomi_Topik_Riset }}</td>
                                <td>{{ $row->Deskripsi_Fokus }}</td>
                                <td>{{ $row->Kata_Kunci_Penelitian }}</td>

                                @auth
                                    <td class="text-center">
                                        <div class="d-inline-flex justify-content-center gap-1">
                                            <a href="{{ route('topik.edit', $row->id) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            @if(auth()->user()?->hasRole('admin'))
                                                <form action="{{ route('topik.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                @endauth
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->check() ? 5 : 4 }}" class="text-center py-4 text-muted">
                                    Belum ada data topik penelitian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection