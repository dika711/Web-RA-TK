@extends('layouts.app')

@section('title', 'Profil Sekolah')

@section('content')
<div class="container py-5">

    {{-- PROFIL --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold">{{ $profil->nama_sekolah ?? 'RA NURUL IMAN' }}</h2>
        <p>{{ $profil->alamat ?? '-' }}</p>
    </div>

    {{-- VISI MISI --}}
    <div class="row mb-5">
        <div class="col-md-6">
            <h4 class="fw-bold">🎯 Visi</h4>
            <p>{{ $visiMisi->visi ?? '-' }}</p>
        </div>
        <div class="col-md-6">
            <h4 class="fw-bold">📌 Misi</h4>
            <p>{{ $visiMisi->misi ?? '-' }}</p>
        </div>
    </div>

    {{-- GURU --}}
    <h4 class="fw-bold mb-3">👩‍🏫 Guru & Tenaga Pendidik</h4>
    <div class="row">
        @foreach($guru as $g)
        <div class="col-md-3 text-center mb-4">
            <img src="{{ asset('storage/'.$g->foto) }}" class="rounded-circle mb-2" width="120">
            <h6 class="fw-bold">{{ $g->nama }}</h6>
            <small>{{ $g->jabatan }}</small>
        </div>
        @endforeach
    </div>

    {{-- FASILITAS --}}
    <h4 class="fw-bold mb-3">🏫 Fasilitas</h4>
    <div class="row">
        @foreach($fasilitas as $f)
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm">
                <img src="{{ asset('storage/'.$f->foto) }}" class="card-img-top">
                <div class="card-body text-center">
                    <small class="fw-bold">{{ $f->nama_fasilitas }}</small>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>
@endsection
