@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="fw-bold mb-0 text-success">
            <i class="bi bi-newspaper"></i> Daftar Berita
        </h3>

        <a href="{{ url('/') }}" 
           class="btn btn-outline-success rounded-pill px-4 shadow-sm">
            <i class="bi bi-arrow-left-circle"></i> Kembali ke Home
        </a>
    </div>

    <div class="row">
        @forelse($beritas as $berita)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    @if($berita->gambar)
                        <img src="{{ asset('storage/' . $berita->gambar) }}"
                             class="card-img-top rounded-top-4"
                             style="height:200px;object-fit:cover;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">
                            {{ $berita->judul }}
                        </h5>

                        <p class="card-text text-muted small">
                            {{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 100) }}
                        </p>

                        <a href="{{ route('berita.show', $berita->slug) }}"
                           class="btn btn-success btn-sm mt-auto rounded-pill">
                            <i class="bi bi-book"></i> Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Tidak ada berita tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $beritas->links() }}
    </div>

</div>
@endsection
