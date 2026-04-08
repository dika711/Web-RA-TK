@extends('layouts.admin')

@section('title','Tambah Guru')

@section('content')
<div class="container">
    <h4 class="mb-4 fw-bold">➕ Tambah Guru</h4>

    <form action="{{ route('admin.guru.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Guru</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <input type="text" name="jabatan" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>

        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.guru.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
