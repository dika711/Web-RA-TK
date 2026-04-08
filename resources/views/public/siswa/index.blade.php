@extends('layouts.public')

@section('title', 'Data Siswa')

@section('content')
<div class="container py-5 text-center">
    <div class="card shadow-sm p-4">
        <h3 class="fw-bold mb-3">👧🧒 Jumlah Siswa</h3>
        <h1 class="display-4 text-primary">
            {{ $jumlahSiswa }}
        </h1>
        <p class="text-muted mt-3">
            Total siswa terdaftar di sekolah
        </p>
    </div>
</div>
@endsection
