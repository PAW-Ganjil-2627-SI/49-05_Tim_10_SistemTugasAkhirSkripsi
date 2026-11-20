<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Forbidden - Akses Ditolak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-center py-5">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body py-5">
                        <h1 class="display-1 fw-bold text-danger">403</h1>
                        <h3 class="fw-bold mb-3">Akses Ditolak</h3>
                        <p class="text-muted mb-4">
                            {{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki hak akses untuk halaman ini.' }}
                        </p>
                        <a href="{{ route('dosen.index') }}" class="btn btn-primary">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>