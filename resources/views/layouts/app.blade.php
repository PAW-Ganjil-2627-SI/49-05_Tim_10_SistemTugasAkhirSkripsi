<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modul Topik & Bidang Minat')</title>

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

    <nav class="navbar navbar-expand-lg navbar-dark bg-black">
        <div class="container">

            <a class="navbar-brand fw-semibold" href="{{ route('topik.index') }}">
                Modul Topik
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">

                <a href="{{ route('topik.index') }}"
                    class="nav-link text-white {{ request()->routeIs('topik.*') ? 'active' : '' }}"
                    @if (request()->routeIs('topik.*')) aria-current="page" @endif>
                    Data Topik
                </a>

                @if (\Illuminate\Support\Facades\Route::has('ruang.daftar'))
                    <a href="{{ route('ruang.daftar') }}"
                        class="nav-link text-white {{ request()->routeIs('ruang.daftar') ? 'active' : '' }}"
                        @if (request()->routeIs('ruang.daftar')) aria-current="page" @endif>
                        Daftar Ruang
                    </a>
                @endif

                @if (Auth::check())
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                        Login
                    </a>
                @endif

            </div>
        </div>
    </nav>

    <div class="container py-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>