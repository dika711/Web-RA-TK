<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    {{-- TOPBAR --}}
    <nav class="navbar navbar-dark bg-dark px-3">
        <span class="navbar-brand fw-bold">Admin Panel</span>
    </nav>

    <div class="container-fluid">
        <div class="row">

            {{-- SIDEBAR --}}
            <aside class="col-md-3 col-lg-2 bg-white border-end min-vh-100 p-3">
                <h6 class="text-muted mb-3">MENU ADMIN</h6>

                <ul class="nav nav-pills flex-column gap-1">

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">
                            📊 Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}"
                           href="{{ route('admin.siswa.index') }}">
                            👧👦 Data Siswa
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}"
                           href="{{ route('admin.guru.index') }}">
                            👩‍🏫 Data Guru
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}"
                           href="{{ route('admin.fasilitas.index') }}">
                            🏫 Fasilitas Sekolah
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}"
                           href="{{ route('admin.kelas.index') }}">
                            🏷️ Kelas
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}"
                           href="{{ route('admin.absensi.index') }}">
                            📋 Absensi
                        </a>
                    </li>

                    <hr>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="nav-link text-danger bg-transparent border-0 w-100 text-start">
                                🚪 Logout
                            </button>
                        </form>
                    </li>

                </ul>
            </aside>

            {{-- CONTENT --}}
            <main class="col-md-9 col-lg-10 p-4">
                @yield('content')
            </main>

        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
