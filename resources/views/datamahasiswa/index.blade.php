<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-start mb-4">

            <div>
                <h2 class="text-primary fw-bold">Data Mahasiswa</h2>
                <p class="text-muted">
                    Pengelolaan data mahasiswa peserta Tugas Akhir dan Skripsi.
                </p>
            </div>

            @if (Auth::check())
                <form action="{{ route('logout') }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin logout?')">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Login
                </a>
            @endif

        </div>

        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Total Mahasiswa</h6>
                        <h2 class="fw-bold text-primary">
                            {{ \App\Models\DataMahasiswa::count() }}
                        </h2>
                        <small class="text-muted">
                            Mahasiswa terdaftar
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Mahasiswa Aktif</h6>
                        <h2 class="fw-bold text-success">
                            {{ \App\Models\DataMahasiswa::where('status_keaktifan', 'Aktif')->count() }}
                        </h2>
                        <small class="text-muted">
                            Status keaktifan aktif
                        </small>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Mahasiswa Tidak Aktif</h6>
                        <h2 class="fw-bold text-secondary">
                            {{ \App\Models\DataMahasiswa::where('status_keaktifan', 'Tidak Aktif')->count() }}
                        </h2>
                        <small class="text-muted">
                            Status keaktifan tidak aktif
                        </small>
                    </div>
                </div>
            </div>

        </div>

        <div class="card shadow-sm border-0">

            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">Tambah Data Mahasiswa</h5>
            </div>

            <div class="card-body p-4">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>Data gagal ditambahkan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('datamahasiswa.store') }}" method="POST">

                    @csrf

                    <div class="mb-3">
                        <label for="nim" class="form-label fw-bold">
                            NIM
                        </label>

                        <input type="text" class="form-control @error('nim') is-invalid @enderror" id="nim"
                            name="nim" value="{{ old('nim') }}" placeholder="Masukkan NIM mahasiswa" required>

                        @error('nim')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="angkatan" class="form-label fw-bold">
                            Angkatan
                        </label>

                        <input type="number" class="form-control @error('angkatan') is-invalid @enderror"
                            id="angkatan" name="angkatan" value="{{ old('angkatan') }}" placeholder="Contoh: 2022"
                            min="2000" max="2100" required>

                        @error('angkatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="sks_lulus" class="form-label fw-bold">
                            SKS Lulus
                        </label>

                        <input type="number" class="form-control @error('sks_lulus') is-invalid @enderror"
                            id="sks_lulus" name="sks_lulus" value="{{ old('sks_lulus') }}"
                            placeholder="Masukkan jumlah SKS lulus" min="0" max="144" required>

                        @error('sks_lulus')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status_keaktifan" class="form-label fw-bold">
                            Status Keaktifan
                        </label>

                        <select class="form-select @error('status_keaktifan') is-invalid @enderror"
                            id="status_keaktifan" name="status_keaktifan" required>

                            <option value="">-- Pilih Status --</option>

                            <option value="Aktif" {{ old('status_keaktifan') == 'Aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>

                            <option value="Tidak Aktif"
                                {{ old('status_keaktifan') == 'Tidak Aktif' ? 'selected' : '' }}>
                                Tidak Aktif
                            </option>

                        </select>

                        @error('status_keaktifan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Tambah Data
                        </button>

                        <button type="reset" class="btn btn-outline-secondary">
                            Reset
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
