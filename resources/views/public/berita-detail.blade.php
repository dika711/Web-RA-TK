```blade
@extends('layouts.public')

@section('title', $berita->judul)

@section('content')
<div class="container py-5">

    {{-- JUDUL --}}
    <h1>{{ $berita->judul }}</h1>

<img src="{{ asset('storage/' . $berita->gambar) }}" class="img-fluid mb-3">

<div>
    {!! nl2br(e($berita->isi)) !!}
</div>


    {{-- INFO --}}
    <div class="text-muted mb-4">
        <i class="bi bi-calendar-event"></i>
        {{ $berita->created_at->format('d M Y') }}
        &nbsp; | &nbsp;
        <i class="bi bi-person"></i>
        {{ $berita->penulis ?? 'Admin' }}
    </div>

    {{-- GAMBAR --}}
    @if ($berita->gambar)
        <div class="mb-4 text-center">
            <img src="{{ asset('storage/' . $berita->gambar) }}"
                 class="img-fluid rounded shadow"
                 alt="{{ $berita->judul }}">
        </div>
    @endif

    {{-- ISI BERITA --}}
    <div class="fs-5 lh-lg">
        {!! $berita->isi !!}
    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="mt-5">
      <a href="{{ route('berita.index') }}"
   class="btn btn-outline-secondary btn-sm mb-4">
    ← Kembali ke Daftar Berita
</a>

</a>
        </a>
    </div>

</div>
@endsection
```
