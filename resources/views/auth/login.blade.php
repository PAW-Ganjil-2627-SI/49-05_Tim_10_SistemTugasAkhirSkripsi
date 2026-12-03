<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Sistem Tugas Akhir Skripsi</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-body-secondary">

    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">

        <div class="row justify-content-center w-100">
            <div class="col-12 col-md-8 col-lg-6 col-xl-5">

                <div class="mb-4">
                    <h1 class="display-6 fw-bold text-dark">
                        Sistem Tugas Akhir Skripsi
                    </h1>

                    <p class="text-secondary mb-0">
                        Sistem informasi pengelolaan data mahasiswa peserta Tugas Akhir dan Skripsi.
                    </p>
                </div>

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-dark text-white py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login Pengguna
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <p class="text-secondary mb-4">
                            Silakan masukkan username dan password untuk mengakses sistem.
                        </p>

                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>
                                {{ session('success') }}

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle me-2"></i>
                                {{ $errors->first() }}

                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('login.process') }}" method="POST">

                            @csrf

                            <div class="mb-4">
                                <label for="username" class="form-label fw-semibold">
                                    Username
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="username"
                                    name="username"
                                    placeholder="Masukkan username"
                                    value="{{ old('username') }}"
                                    required
                                    autofocus
                                >
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">
                                    Password
                                </label>

                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan password"
                                        required
                                    >

                                    <button
                                        class="btn btn-outline-secondary"
                                        type="button"
                                        onclick="togglePassword()"
                                    >
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Remember Me -->
                            <div class="form-check mb-4">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="remember"
                                    value="1"
                                    id="remember"
                                >

                                <label class="form-check-label" for="remember">
                                    Ingat saya
                                </label>
                            </div>

                            <button type="submit" class="btn btn-dark w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Masuk
                            </button>

                        </form>

                    </div>
                </div>

                <div class="text-center text-secondary mt-4">
                    <small>
                        &copy; {{ date('Y') }} Sistem Tugas Akhir Skripsi.
                        All Rights Reserved.
                    </small>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>
</html>
