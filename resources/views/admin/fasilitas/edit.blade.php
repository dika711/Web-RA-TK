@extends('layouts.admin')

@section('title','Edit Fasilitas')

@section('content')
<div class="container mt-4">

    <h4 class="fw-bold mb-4">Edit Fasilitas</h4>

    <form action="{{ route('admin.fasilitas.update', $fasilitas->id) }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" 
                   name="nama" 
                   value="{{ old('nama', $fasilitas->nama) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" 
                      class="form-control" 
                      rows="3">{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">

            @if($fasilitas->foto)
                <img src="{{ asset('storage/'.$fasilitas->foto) }}" 
                     width="120" 
                     class="mt-2 rounded">
            @endif
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('admin.fasilitas.index') }}" 
           class="btn btn-secondary">
           Kembali
        </a>

    </form>

</div>
@endsection