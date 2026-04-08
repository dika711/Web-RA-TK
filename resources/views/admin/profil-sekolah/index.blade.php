@extends('layouts.admin')

@section('content')
<div class="container">

    <h4 class="fw-bold mb-4">Edit Profil Sekolah</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.profil-sekolah.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" 
                           name="nama_sekolah" 
                           class="form-control"
                           value="{{ $profil->nama_sekolah ?? '' }}" 
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" 
                              class="form-control"
                              rows="2">{{ $profil->alamat ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" 
                              class="form-control"
                              rows="4">{{ $profil->deskripsi ?? '' }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" 
                           name="tahun_ajaran" 
                           class="form-control"
                           value="{{ $profil->tahun_ajaran ?? '' }}">
                </div>

                <button type="submit" class="btn btn-primary">
                    💾 Simpan Perubahan
                </button>

            </form>

        </div>
    </div>

</div>
@endsection