@extends('layouts.admin')

@section('title','Tambah Fasilitas')

@section('content')
<div class="container">
    <h4 class="mb-4 fw-bold">➕ Tambah Fasilitas Sekolah</h4>

    <form action="{{ route('admin.fasilitas.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Fasilitas</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
