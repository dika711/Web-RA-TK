@extends('layouts.public')

@section('title', 'Profil Sekolah')

@section('content')

<section class="profil-bg">
<div class="profil-overlay">
<div class="container py-5">

{{-- HEADER --}}
<div class="text-center mb-5">
    <h2 class="fw-bold text-white">Profil Sekolah</h2>
    <p class="text-light opacity-75">
        Mengenal lebih dekat RA Nurul Iman Kota Batu
    </p>
</div>

{{-- PROFIL SEKOLAH --}}
@if($profil)
<div class="card shadow-lg border-0 mb-5 profil-card">
    <div class="card-body p-5">

        <div class="text-center mb-4">
            <h3 class="fw-bold">{{ $profil->nama_sekolah }}</h3>
            @if($profil->alamat)
                <p class="text-muted">📍 {{ $profil->alamat }}</p>
            @endif
        </div>

        @if($profil->deskripsi)
            <p class="text-center mb-4">
                {{ $profil->deskripsi }}
            </p>
        @endif

        <div class="row text-center g-4">
            @foreach([
                ['Siswa', $profil->total_siswa],
                ['Guru', $profil->total_guru],
                ['Kelas', $profil->jumlah_kelas],
                ['Tahun Ajaran', $profil->tahun_ajaran],
            ] as [$label, $value])
            <div class="col-md-3 col-6">
                <div class="stat-box">
                    <h4 class="fw-bold mb-0">{{ $value ?? '-' }}</h4>
                    <small class="text-muted">{{ $label }}</small>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>
@endif

{{-- VISI MISI --}}
@if($visiMisi)
<div class="row mb-5 g-4">
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold text-primary">🎯 Visi</h5>
                <p class="mb-0">{{ $visiMisi->visi }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold text-success">📌 Misi</h5>
                {!! nl2br(e($visiMisi->misi)) !!}
            </div>
        </div>
    </div>
</div>
@endif

{{-- GURU --}}
<h4 class="fw-bold text-white mb-3">Tenaga Pendidik</h4>
<div class="row mb-5 g-4">
@forelse($guru as $g)
<div class="col-md-3 col-sm-6">
    <div class="card guru-card shadow-sm border-0 text-center">
        <img src="{{ $g->foto ? asset('storage/'.$g->foto) : asset('images/default-user.png') }}"
             class="guru-img mx-auto mt-4">
        <div class="card-body">
            <h6 class="fw-bold mb-1">{{ $g->nama }}</h6>
            <small class="text-muted">{{ $g->jabatan }}</small>
        </div>
    </div>
</div>
@empty
<p class="text-white">Belum ada data guru.</p>
@endforelse
</div>

{{-- FASILITAS --}}
<h4 class="fw-bold text-white mb-3">Fasilitas Sekolah</h4>
<div class="row g-4">
@forelse($fasilitas as $f)
<div class="col-md-4">
    <div class="card fasilitas-card shadow-sm border-0 h-100">
        <img src="{{ $f->foto ? asset('storage/'.$f->foto) : asset('images/no-image.png') }}"
             class="card-img-top fasilitas-img">
        <div class="card-body">
            <h6 class="fw-bold">{{ $f->nama }}</h6>
            <p class="small text-muted">{{ $f->deskripsi }}</p>
        </div>
    </div>
</div>
@empty
<p class="text-white">Belum ada fasilitas.</p>
@endforelse
</div>

</div>
</div>
</section>

<style>
/* BACKGROUND LOGO FULL LAYAR */
.profil-bg {
    min-height: 100vh;
    background-image: url("{{ asset('storage/logo/logo-sekolah.png') }}");
    background-repeat: no-repeat;
    background-position: center;
    background-size: contain; /* logo utuh, tidak terpotong */
    background-color: #f4f6f8;
}

/* OVERLAY AGAR KONTEN TERBACA */
.profil-overlay {
    min-height: 100vh;
    background: rgba(0, 0, 0, 0.65);
}

/* KARTU PROFIL */
.profil-card {
    border-radius: 16px;
}

/* STAT BOX */
.stat-box {
    background: #6eb0f1;
    padding: 15px;
    border-radius: 12px;
}

/* GURU */
.guru-card {
    border-radius: 14px;
    transition: transform .2s ease;
}
.guru-card:hover {
    transform: translateY(-4px);
}

.guru-img {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border-radius: 50%;
    border: 3px solid #dee2e6;
}

/* FASILITAS */
.fasilitas-img {
    height: 200px;
    object-fit: cover;
}
</style>
