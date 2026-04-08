@extends('layouts.admin')

@section('title','Edit Guru')

@section('content')
<div class="container mt-4">

    <h4 class="mb-4 fw-bold">Edit Data Guru</h4>

    <form action="{{ route('admin.guru.update', $guru->id) }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" 
                   name="nama" 
                   value="{{ old('nama', $guru->nama) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" 
                   name="jabatan" 
                   value="{{ old('jabatan', $guru->jabatan) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">

            @if($guru->foto)
                <img src="{{ asset('storage/'.$guru->foto) }}" 
                     width="120" 
                     class="mt-2 rounded">
            @endif
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('admin.guru.index') }}" 
           class="btn btn-secondary">
           Kembali
        </a>

    </form>
</div>
@endsection