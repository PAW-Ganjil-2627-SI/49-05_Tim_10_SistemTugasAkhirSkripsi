<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dosen Pembimbing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-semibold" href="{{ route('dosen.index') }}">Modul Dosen Pembimbing</a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a class="nav-link text-white-50" href="{{ route('dosen.index') }}">Daftar Dosen</a>

                @auth
                    <span class="text-white small">{{ auth()->user()->username }} ({{ auth()->user()->role }})</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                    </form>
                @else
                    <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Daftar Dosen Pembimbing</h4>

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
                                            @can('update', $dosen)
                                                <a href="{{ route('dosen.edit', $dosen->nidn) }}" class="btn btn-warning btn-sm">Edit</a>
                                            @endcan

                                            @csrf
                                            @method('DELETE')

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