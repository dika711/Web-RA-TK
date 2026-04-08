@extends('layouts.public')

@section('title', 'Berita Sekolah')

@section('content')
<div class="container my-5">

    {{-- JUDUL --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold">📰 Berita & Informasi Sekolah</h2>
        <p class="text-muted">
            Informasi terbaru seputar kegiatan dan pengumuman RA Nurul Iman
        </p>
    </div>

    {{-- DAFTAR BERITA --}}
    <div class="row g-4">
        @forelse ($beritas as $berita)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0 berita-card">

                {{-- GAMBAR --}}
                <img src="{{ asset('storage/' . $berita->thumbnail) }}"
                     class="card-img-top"
                     alt="{{ $berita->judul }}"
                     style="height: 200px; object-fit: cover;">

                <div class="card-body d-flex flex-column">

                    {{-- KATEGORI --}}
                    <span class="badge bg-primary mb-2 align-self-start">
                        {{ $berita->kategori ?? 'Berita' }}
                    </span>

                    {{-- JUDUL --}}
                    <h5 class="fw-bold">
                        {{ $berita->judul }}
                    </h5>

                    {{-- TANGGAL --}}
                    <small class="text-muted mb-2">
                        📅 {{ $berita->created_at->translatedFormat('d F Y') }}
                    </small>

                    {{-- RINGKASAN --}}
                    <p class="card-text text-muted flex-grow-1">
                        {{ Str::limit(strip_tags($berita->konten), 100) }}
                    </p>

                    {{-- BUTTON --}}
                    <a href="{{ url('/berita/' . $berita->slug) }}"
                       class="btn btn-outline-primary btn-sm mt-auto">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada berita yang dipublikasikan.</p>
        </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="mt-5 d-flex justify-content-center">
        {{ $beritas->links() }}
    </div>

</div>

{{-- STYLE TAMBAHAN --}}
<style>
.berita-card {
    transition: transform .2s ease, box-shadow .2s ease;
}
.berita-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,.15);
}
</style>
@endsection
