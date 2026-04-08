@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- WELCOME --}}
<div class="mb-4 p-4 rounded shadow-sm text-white"
     style="background: linear-gradient(135deg, #4CAF50, #81C784);">
    <h3 class="fw-bold mb-1"> Selamat Datang, Admin!</h3>
    <p class="mb-0">Sistem Informasi Sekolah RA NURUL IMAN</p>
</div>

{{-- STATISTIK --}}
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"
             style="background: linear-gradient(135deg, #42A5F5, #64B5F6); color: white;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Total Siswa</h6>
                    <h2 class="fw-bold">{{ $totalSiswa }}</h2>
                </div>
                <div style="font-size: 3rem;">👶</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"
             style="background: linear-gradient(135deg, #FFB300, #FFD54F); color: #4E342E;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Total Guru</h6>
                    <h2 class="fw-bold">{{ $totalGuru }}</h2>
                </div>
                <div style="font-size: 3rem;">👩‍🏫</div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100"
             style="background: linear-gradient(135deg, #AB47BC, #CE93D8); color: white;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6>Total Kelas</h6>
                    <h2 class="fw-bold">{{ $totalKelas }}</h2>
                </div>
                <div style="font-size: 3rem;">🏫</div>
            </div>
        </div>
    </div>

</div>

{{-- MENU CEPAT --}}
<div class="row g-4">

    <div class="col-md-3">
        <a href="{{ route('admin.siswa.index') }}" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 hover-card">
                <div class="card-body">
                    <div class="fs-1">📋</div>
                    <h6 class="fw-bold mt-2">Data Siswa</h6>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('admin.guru.index') }}" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 hover-card">
                <div class="card-body">
                    <div class="fs-1">👩‍🏫</div>
                    <h6 class="fw-bold mt-2">Data Guru</h6>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('admin.absensi.index') }}" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 hover-card">
                <div class="card-body">
                    <div class="fs-1">📅</div>
                    <h6 class="fw-bold mt-2">Absensi</h6>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3">
        <a href="{{ route('admin.kelas.index') }}" class="text-decoration-none">
            <div class="card text-center shadow-sm h-100 hover-card">
                <div class="card-body">
                    <div class="fs-1">🏫</div>
                    <h6 class="fw-bold mt-2">Kelas</h6>
                </div>
            </div>
        </a>
    </div>

</div>


@endsection
