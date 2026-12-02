
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/flatly/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container py-4">
    <h1 class="text-center text-primary fw-bold p-3">
        Edit Data Mahasiswa
    </h1>

    <hr class="w-50 mx-auto border-primary border-2 opacity-75">

    @if ($errors->any())
        <div class="alert alert-danger mx-auto" style="max-width: 550px;">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('datamahasiswa.update', $dataMahasiswa->id) }}"
          class="mx-auto bg-white shadow rounded p-4 mt-4"
          style="max-width: 550px;">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nim" class="form-label fw-bold">NIM</label>
            <input type="text" class="form-control" id="nim" name="nim"
                   value="{{ old('nim', $dataMahasiswa->nim) }}" required>
        </div>

        <div class="mb-3">
            <label for="angkatan" class="form-label fw-bold">Angkatan</label>
            <input type="number" class="form-control" id="angkatan"
                   name="angkatan"
                   value="{{ old('angkatan', $dataMahasiswa->angkatan) }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="sks_lulus" class="form-label fw-bold">SKS Lulus</label>
            <input type="number" class="form-control" id="sks_lulus"
                   name="sks_lulus" min="0" max="144"
                   value="{{ old('sks_lulus', $dataMahasiswa->sks_lulus) }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="status_keaktifan" class="form-label fw-bold">
                Status Keaktifan
            </label>

            <select class="form-select" id="status_keaktifan"
                    name="status_keaktifan" required>
                <option value="Aktif"
                    {{ old('status_keaktifan', $dataMahasiswa->status_keaktifan) == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="Tidak Aktif"
                    {{ old('status_keaktifan', $dataMahasiswa->status_keaktifan) == 'Tidak Aktif' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary w-100 mt-2">
            Simpan Perubahan
        </button>

        <a href="{{ route('datamahasiswa.daftar') }}"
           class="btn btn-outline-secondary w-100 mt-2">
            Kembali
        </a>
    </form>
</div>

@if (session('success'))
    <div class="modal fade" id="notifikasiModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Berhasil!</h5>
                </div>
                <div class="modal-body text-center py-4">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@if (session('success'))
<script>
    const modal = new bootstrap.Modal(
        document.getElementById('notifikasiModal')
    );
    modal.show();

    setTimeout(() => {
        window.location.href = "{{ route('datamahasiswa.daftar') }}";
    }, 1800);
</script>
@endif

</body>
</html>
