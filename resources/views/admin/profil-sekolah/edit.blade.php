@extends('layouts.admin')

@section('title', 'Edit Profil Sekolah')

@section('content')
<div class="container py-4">

    <h4 class="fw-bold mb-4">✏️ Edit Profil Sekolah</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.profil-sekolah.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Sekolah</label>
            <input type="text"
                   name="nama_sekolah"
                   class="form-control"
                   value="{{ old('nama_sekolah', $profil->nama_sekolah ?? '') }}">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Fasilitas</label>
            <textarea name="fasilitas"
                      rows="4"
                      class="form-control">{{ old('fasilitas', $profil->fasilitas ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Program Kegiatan</label>
            <textarea name="program_kegiatan"
                      rows="6"
                      class="form-control">{{ old('program_kegiatan', $profil->program_kegiatan ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Tahun Ajaran</label>
            <input type="text"
                   name="tahun_ajaran"
                   class="form-control"
                   value="{{ old('tahun_ajaran', $profil->tahun_ajaran ?? '') }}">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                💾 Simpan Perubahan
            </button>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                ← Kembali ke Dashboard
            </a>
        </div>

    </form>

</div>
@endsection