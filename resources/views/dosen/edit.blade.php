<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dosen Pembimbing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Dosen Pembimbing</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('dosen.update', $dosen->nidn) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">NIDN (Tidak dapat diubah)</label>
                                <input type="text" name="nidn" class="form-control" value="{{ $dosen->nidn }}" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Dosen</label>
                                <input type="text" name="nama_dosen" class="form-control" value="{{ $dosen->nama_dosen }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" value="{{ $dosen->email }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Bidang Keahlian</label>
                                <input type="text" name="bidang_keahlian" class="form-control" value="{{ $dosen->bidang_keahlian }}" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Perbarui</button>
                            <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>