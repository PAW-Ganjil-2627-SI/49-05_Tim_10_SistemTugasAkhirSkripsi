<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-4">

        <h1 class="text-center text-primary fw-bold p-3">
            Daftar Data Mahasiswa
        </h1>

        <hr class="w-50 mx-auto border-primary border-2 opacity-75">

        <div class="d-flex justify-content-end my-4">
            <a href="#" class="btn btn-primary">
                + Tambah Data Mahasiswa
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle text-center shadow rounded overflow-hidden">

                <thead class="table-primary">
                    <tr>
                        <th>NIM</th>
                        <th>Angkatan</th>
                        <th>SKS Lulus</th>
                        <th>Status Keaktifan</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dataMahasiswa as $mahasiswa)
                        <tr>
                            <td>{{ $mahasiswa->nim }}</td>
                            <td>{{ $mahasiswa->angkatan }}</td>
                            <td>{{ $mahasiswa->sks_lulus }}</td>

                            <td>
                                @if ($mahasiswa->status_keaktifan === 'Aktif')
                                    <span class="badge rounded-pill bg-success px-3 py-2">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary px-3 py-2">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('datamahasiswa.edit', $mahasiswa->id) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('datamahasiswa.destroy', $mahasiswa->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted py-4">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

</body>

</html>
