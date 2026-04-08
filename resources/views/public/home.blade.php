@extends('layouts.public')

@section('title', 'Beranda')
@section('meta_description', 'RA Nurul Iman Kota Batu membentuk generasi Islami, cerdas, dan berakhlak mulia.')

@section('content')

{{-- HERO --}}
<section class="hero hero-full d-flex align-items-center text-center">
    <div class="container position-relative text-white">
        <h1 class="fw-bold">Selamat Datang di RA Nurul Iman Kota Batu</h1>
        <p class="lead mt-3">
            Membentuk generasi Islami, cerdas, dan berakhlak mulia
        </p>

        <a href="{{ route('profil.sekolah') }}" class="btn btn-warning btn-lg mt-3">
            Lihat Profil Sekolah
        </a>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="py-5">
    <div class="container">
        <h3 class="text-center section-title mb-5">Kenapa Memilih Kami?</h3>

        <div class="row text-center mb-5">
            <div class="col-md-4">
                <i class="bi bi-star-fill fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Pendidikan Islami</h5>
                <p class="small">Pembiasaan akhlak & nilai agama sejak dini</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-people-fill fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Guru Profesional</h5>
                <p class="small">Tenaga pengajar berpengalaman & ramah anak</p>
            </div>

            <div class="col-md-4">
                <i class="bi bi-building fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Fasilitas Lengkap</h5>
                <p class="small">Ruang belajar aman & nyaman</p>
            </div>
        </div>

        {{-- BERITA TERBARU --}}
        <h4 class="mb-4 text-center">📰 Berita Terbaru</h4>

        <div class="row">
            @forelse ($beritas as $b)
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4 h-100">
                        @if($b->gambar)
                            <img src="{{ asset('storage/'.$b->gambar) }}"
                                 class="card-img-top"
                                 alt="{{ $b->judul }}">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold">{{ $b->judul }}</h6>

                            <a href="{{ route('berita.show', $b->slug) }}"
                               class="btn btn-sm btn-success mt-auto">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">
                        Belum ada berita tersedia.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- KONTAK & ALAMAT --}}
<section id="kontak" class="py-5 bg-light">
    <div class="container">
        <h3 class="text-center mb-4">📍 Kontak & Alamat</h3>

        <div class="row">
            <div class="col-md-6">
                <p><strong>RA Nurul Iman Kota Batu</strong></p>
                <p>Jl. Langsep No.6 Caru Pendem Junrejo, Kota Batu, Jawa Timur</p>
                <p>📞 085259334943</p>
                <p>✉️ ranuruliman@gmail.com</p>

                <p class="mt-3">
                    <a href="https://instagram.com/ranurulimankotabatu"
                       target="_blank"
                       class="text-decoration-none">
                        <i class="bi bi-instagram fs-5 text-danger"></i>
                        @ranurulimankotabatu
                    </a>
                </p>

                <a href="https://instagram.com/ranurulimankotabatu"
                   target="_blank"
                   class="btn btn-danger mt-2">
                    <i class="bi bi-instagram"></i>
                    Follow Instagram Kami
                </a>
            </div>

            <div class="col-md-6">
                <div class="ratio ratio-4x3">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=YOUR_EMBED_CODE"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
