<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard') - RA NURUL IMAN</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-size: 15px;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2e7d32, #43a047);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
        }

        .sidebar a,
        .sidebar button {
            color: #e8f5e9;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-radius: 10px;
            margin-bottom: 6px;
            border: none;
            background: transparent;
            width: 100%;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active,
        .sidebar button:hover {
            background-color: rgba(255,255,255,0.18);
            padding-left: 22px;
        }

        .sidebar hr {
            border-color: rgba(255,255,255,.3);
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 260px;
            min-height: 100vh;
        }

        .navbar-custom {
            background: #fff;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .content {
            padding: 30px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: #66bb6a;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>

    @stack('css')
</head>

<body>

{{-- SIDEBAR --}}
<div class="sidebar">

    <div class="text-center mb-4">
        <img src="{{ asset('storage/logo/logo-sekolah.png') }}"
             alt="Logo Sekolah"
             style="height:60px"
             class="mb-2 rounded-circle shadow-sm">
        <h6 class="text-white fw-bold">RA NURUL IMAN</h6>
    </div>

    <a href="{{ route('admin.dashboard') }}"
       class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>

    <a href="{{ route('admin.profil-sekolah.edit') }}"
       class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Profil Sekolah
    </a>

    <a href="{{ route('admin.siswa.index') }}"
       class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Data Siswa
    </a>

    <a href="{{ route('admin.guru.index') }}"
       class="{{ request()->routeIs('admin.guru.*') ? 'active' : '' }}">
        <i class="bi bi-person-badge"></i> Data Guru
    </a>

    <a href="{{ route('admin.kelas.index') }}"
       class="{{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Kelas
    </a>

    <a href="{{ route('admin.absensi.index') }}"
       class="{{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Absensi
    </a>

    <a href="{{ route('admin.berita.index') }}"
       class="{{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
        <i class="bi bi-newspaper"></i> Berita
    </a>

    <hr>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">
            <i class="bi bi-box-arrow-right"></i> Logout
        </button>
    </form>

</div>

{{-- MAIN --}}
<div class="main">

    {{-- NAVBAR --}}
    <div class="navbar-custom">
        <span class="fw-semibold">@yield('title', 'Dashboard')</span>

        <div class="d-flex align-items-center gap-2">
            <span class="text-muted">
                {{ auth()->user()->name ?? 'Admin' }}
            </span>
            <div class="avatar">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="content">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
