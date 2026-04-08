@extends('layouts.admin')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Data Kelas</h4>

    <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Kelas</label>
            <input type="text" name="nama_kelas" 
                   value="{{ $kelas->nama_kelas }}" 
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Wali Kelas</label>
            <input type="text" name="wali_kelas" 
                   value="{{ $kelas->wali_kelas }}" 
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tahun Ajaran</label>
            <input type="text" name="tahun_ajaran" 
                   value="{{ $kelas->tahun_ajaran }}" 
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>
        <a href="{{ route('admin.kelas.index') }}" 
           class="btn btn-secondary">
           Kembali
        </a>
    </form>
</div>
@endsection