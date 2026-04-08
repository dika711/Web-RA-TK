<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'RA Nurul Iman')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- BASIC SEO --}}
    <meta name="description" content="@yield('meta_description', 'RA Nurul Iman Kota Batu - Pendidikan Islami berkualitas untuk anak usia dini.')">
    <meta name="keywords" content="RA Nurul Iman, TK Islam Kota Batu, PAUD Kota Batu, Sekolah Islam Batu">
    <meta name="author" content="RA Nurul Iman Kota Batu">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- OPEN GRAPH --}}
    <meta property="og:title" content="@yield('title', 'RA Nurul Iman') - RA Nurul Iman Kota Batu">
    <meta property="og:description" content="@yield('meta_description', 'Pendidikan Islami berkualitas untuk anak usia dini.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo.png') }}">
    <meta property="og:site_name" content="RA Nurul Iman Kota Batu">
    <meta property="og:locale" content="id_ID">

    {{-- TWITTER CARD --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'RA Nurul Iman') - RA Nurul Iman Kota Batu">
    <meta name="twitter:description" content="@yield('meta_description', 'Pendidikan Islami berkualitas untuk anak usia dini.')">
    <meta name="twitter:image" content="{{ asset('images/logo.png') }}">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- GLOBAL STYLE --}}
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .hero-full {
            min-height: 100vh;
            background:
                linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
                url("{{ asset('storage/logo/logo-sekolah.png') }}");
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
        }

        .section-title {
            font-weight: 700;
            margin-bottom: 30px;
        }

        footer {
            background: #1e293b;
            color: #fff;
        }

        footer a {
            color: #fff;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>

    @yield('style')
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">RA Nurul Iman</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="{{ route('profil.sekolah') }}" class="nav-link">Profil</a></li>
                <li class="nav-item"><a href="/berita" class="nav-link">Berita</a></li>
                <li class="nav-item"><a href="/#kontak" class="nav-link">Kontak</a></li>
                <li class="nav-item">
                    <a href="https://instagram.com/username_ig_anda"
                       target="_blank"
                       class="nav-link">
                       <i class="bi bi-instagram"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- CONTENT --}}
<div style="margin-top: 72px">
    @yield('content')
</div>

{{-- FOOTER --}}
<footer class="mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold">RA Nurul Iman</h5>
                <p class="small">
                    Lembaga pendidikan anak usia dini berbasis nilai Islami.
                </p>
            </div>

            <div class="col-md-4">
                <h6 class="fw-bold">Navigasi</h6>
                <ul class="list-unstyled small">
                    <li><a href="/">Home</a></li>
                    <li><a href="{{ route('profil.sekolah') }}">Profil</a></li>
                    <li><a href="/berita">Berita</a></li>
                    <li><a href="/#kontak">Kontak</a></li>
                </ul>
            </div>

            <div class="col-md-4">
                <h6 class="fw-bold">Ikuti Kami</h6>
                <a href="https://instagram.com/username_ig_anda" target="_blank">
                    <i class="bi bi-instagram"></i> Instagram
                </a>
            </div>
        </div>

        <hr class="border-light mt-4">

        <div class="text-center small">
            © {{ date('Y') }} RA Nurul Iman Kota Batu. All rights reserved.
        </div>
    </div>
</footer>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@yield('script')

</body>
</html>
