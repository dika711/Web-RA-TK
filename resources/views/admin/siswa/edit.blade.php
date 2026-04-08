@extends('layouts.admin')

@section('title','Edit Siswa')

@section('content')
<div class="container mt-4">

    <h4 class="mb-4 fw-bold">Edit Data Siswa</h4>

    <form action="{{ route('admin.siswa.update', $siswa->id) }}" 
          method="POST" 
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label>NIS</label>
                <input type="text" name="nis" 
                       value="{{ old('nis', $siswa->nis) }}"
                       class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nama</label>
                <input type="text" name="nama" 
                       value="{{ old('nama', $siswa->nama) }}"
                       class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                    <option value="L" {{ $siswa->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ $siswa->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" 
                       value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                       class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Kelas</label>
                <select name="kelas_id" class="form-control" required>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" 
                            {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Foto</label>
                <input type="file" name="foto" class="form-control">
                
                @if($siswa->foto)
                    <img src="{{ asset('storage/'.$siswa->foto) }}" 
                         width="100" 
                         class="mt-2 rounded">
                @endif
            </div>

            <div class="col-md-12 mb-3">
                <label>Alamat</label>
                <textarea name="alamat" 
                          class="form-control" 
                          rows="3" required>{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>

        </div>

        <button type="submit" class="btn btn-success">
            Update
        </button>

        <a href="{{ route('admin.siswa.index') }}" 
           class="btn btn-secondary">
           Kembali
        </a>

    </form>

</div>
@endsection