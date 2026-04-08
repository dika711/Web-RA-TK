@extends('layouts.app')

@section('title', $berita->judul)

@section('content')
<div class="container my-5">

    {{-- NAVIGASI --}}
    <a href="{{ route('berita.index') }}"
       class="btn btn-outline-secondary btn-sm mb-4">
        ← Kembali ke Berita
    </a>

    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- JUDUL --}}
            <h1 class="fw-bold mb-3 text-center">
                {{ $berita->judul }}
            </h1>

            {{-- META --}}
            <p class="text-muted text-center mb-4">
                📅 {{ $berita->created_at->translatedFormat('d F Y') }}
            </p>

            {{-- GAMBAR --}}
            @if($berita->gambar)
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $berita->gambar) }}"
                         class="img-fluid rounded shadow-sm berita-img"
                         alt="{{ $berita->judul }}">
                </div>
            @endif

            {{-- ISI --}}
            <div class="berita-content">
                {!! $berita->isi !!}
            </div>

        </div>
    </div>

</div>

{{-- STYLE TAMBAHAN --}}
<style>
.berita-img {
    max-height: 420px;
    object-fit: cover;
}

.berita-content {
    font-size: 1.05rem;
    line-height: 1.8;
    color: #374151;
}

.berita-content p {
    margin-bottom: 1.1rem;
}

.berita-content img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 15px 0;
}
</style>
@endsection
