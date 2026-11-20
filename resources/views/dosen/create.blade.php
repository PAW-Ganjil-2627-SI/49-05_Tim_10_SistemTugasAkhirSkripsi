<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen Pembimbing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Tambah Dosen Pembimbing</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('dosen.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">NIDN</label>
                                <input type="text" name="nidn" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Dosen</label>
                                <input type="text" name="nama_dosen" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bidang Keahlian</label>
                                <input type="text" name="bidang_keahlian" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>