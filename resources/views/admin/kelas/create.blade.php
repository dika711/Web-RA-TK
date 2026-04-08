@extends('layouts.admin')

@section('title','Tambah Kelas')

@section('content')
<div class="container">
    <h4 class="mb-4 fw-bold">➕ Tambah Kelas</h4>

    <form action="{{ route('admin.kelas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Kelas</label>
            <input type="text"
                   name="nama_kelas"
                   class="form-control"
                   placeholder="Contoh: A / B / TK A"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Wali Kelas</label>
            <input type="text"
                   name="wali_kelas"
                   class="form-control"
                   placeholder="Nama Guru">
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>
        <a href="{{ route('admin.kelas.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>
@endsection
