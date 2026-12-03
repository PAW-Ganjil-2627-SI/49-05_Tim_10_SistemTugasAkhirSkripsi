<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Tugas Akhir & Skripsi')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        html {
            overflow-y: scroll;
        }

        .navbar .nav-link {
            border-bottom: 2px solid transparent;
        }

        .navbar .nav-link.active {
            border-bottom-color: #fff;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-black shadow-sm">
        <div class="container">

            <a class="navbar-brand fw-semibold"
                href="{{ \Illuminate\Support\Facades\Route::has('dashboard') ? route('dashboard') : url('/') }}">
                Sistem TA & Skripsi
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-2">

                    @if (\Illuminate\Support\Facades\Route::has('dashboard'))
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}"
                                class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                Dashboard
                            </a>
                        </li>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('datamahasiswa.daftar'))
                        <li class="nav-item">
                            <a href="{{ Auth::check() && \Illuminate\Support\Facades\Route::has('datamahasiswa.index') ? route('datamahasiswa.index') : route('datamahasiswa.daftar') }}"
                                class="nav-link text-white {{ request()->routeIs('datamahasiswa.*') ? 'active' : '' }}">
                                Mahasiswa
                            </a>
                        </li>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('dosen.index'))
                        <li class="nav-item">
                            <a href="{{ route('dosen.index') }}"
                                class="nav-link text-white {{ request()->routeIs('dosen.*') ? 'active' : '' }}">
                                Dosen
                            </a>
                        </li>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('topik.index'))
                        <li class="nav-item">
                            <a href="{{ route('topik.index') }}"
                                class="nav-link text-white {{ request()->routeIs('topik.*') ? 'active' : '' }}">
                                Topik Riset
                            </a>
                        </li>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('ruang.daftar'))
                        <li class="nav-item">
                            <a href="{{ Auth::check() && Auth::user()->can('tambah-ruang') && \Illuminate\Support\Facades\Route::has('ruang.index') ? route('ruang.index') : route('ruang.daftar') }}"
                                class="nav-link text-white {{ request()->routeIs('ruang.*') ? 'active' : '' }}">
                                Ruang Sidang
                            </a>
                        </li>
                    @endif

                </ul>

                <div class="d-flex align-items-center gap-3">
                    @auth
                        <span class="text-white-50 small">
                            {{ Auth::user()->username ?? Auth::user()->name }}
                            <span class="badge bg-secondary ms-1">{{ strtoupper(Auth::user()->role ?? 'user') }}</span>
                        </span>

                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm">
                                Logout
                            </button>
                        </form>
                    @else
                        <span class="badge bg-secondary">Guest</span>
                        @if (\Illuminate\Support\Facades\Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                Login
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')

</body>

</html>