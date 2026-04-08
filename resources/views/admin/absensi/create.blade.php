@extends('layouts.admin')

@section('title','Tambah Absensi')

@section('content')
<div class="container">
    <h4 class="mb-4 fw-bold">➕ Tambah Absensi Siswa</h4>

    <form action="{{ route('admin.absensi.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nama Siswa</label>
        <select name="siswa_id" class="form-control" required>
    <option value="">-- Pilih Siswa --</option>
    @foreach($siswas as $siswa)
        <option value="{{ $siswa->id }}">
            {{ $siswa->nama }}
        </option>
    @endforeach
</select>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" class="form-control" required>
    </div>

        <div class="mb-3">
            <label class="form-label">Status Kehadiran</label>
            <select name="status" class="form-select" required>
                <option value="">-- Pilih Status --</option>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpha">Alpha</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>
        <a href="{{ route('admin.absensi.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
