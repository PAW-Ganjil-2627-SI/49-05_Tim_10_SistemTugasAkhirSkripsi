<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen Pembimbing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Daftar Dosen Pembimbing</h4>
                        
                        {{-- Tombol Tambah hanya muncul untuk yang berhak (Admin / Gate manage-dosen) --}}
                        @can('manage-dosen')
                            <a href="{{ route('dosen.create') }}" class="btn btn-light btn-sm">Tambah Dosen</a>
                        @endcan
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>NIDN</th>
                                    <th>Nama Dosen</th>
                                    <th>Email</th>
                                    <th>Bidang Keahlian</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($dosens as $dosen)
                                <tr>
                                    <td>{{ $dosen->nidn }}</td>
                                    <td>{{ $dosen->nama_dosen }}</td>
                                    <td>{{ $dosen->email }}</td>
                                    <td>{{ $dosen->bidang_keahlian }}</td>
                                    <td>
                                        <form action="{{ route('dosen.destroy', $dosen->nidn) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            
                                            {{-- Tombol Edit menggunakan Policy update ($dosen) --}}
                                            @can('update', $dosen)
                                                <a href="{{ route('dosen.edit', $dosen->nidn) }}" class="btn btn-warning btn-sm">Edit</a>
                                            @endcan

                                            @csrf
                                            @method('DELETE')

                                            {{-- Tombol Hapus menggunakan Policy delete ($dosen)[cite: 9] --}}
                                            @can('delete', $dosen)
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                            @endcan
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data dosen.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>