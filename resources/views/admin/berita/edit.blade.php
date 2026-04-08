@extends('layouts.admin')

@section('title','Edit Berita')

@section('content')
<div class="container mt-4">

    <h4 class="fw-bold mb-4">Edit Berita</h4>

    <form action="{{ route('admin.berita.update', $berita->id) }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Judul</label>
            <input type="text" 
                   name="judul" 
                   value="{{ old('judul', $berita->judul) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Isi</label>
            <textarea name="isi" 
                      class="form-control" 
                      rows="6" required>{{ old('isi', $berita->isi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">

            @if($berita->gambar)
                <img src="{{ asset('storage/'.$berita->gambar) }}" 
                     width="150" 
                     class="mt-2 rounded">
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>
@endsection