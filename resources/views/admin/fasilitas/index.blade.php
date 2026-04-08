@extends('layouts.admin')

@section('title','Data Fasilitas')

@section('content')
<div class="container-fluid">

    <h4 class="fw-bold mb-4">🏫 Data Fasilitas Sekolah</h4>

    {{-- FORM TAMBAH --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.fasilitas.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" 
                               name="nama" 
                               class="form-control" 
                               placeholder="Nama Fasilitas" 
                               required>
                    </div>

                    <div class="col-md-4">
                        <input type="text" 
                               name="deskripsi" 
                               class="form-control" 
                               placeholder="Deskripsi" 
                               required>
                    </div>

                    <div class="col-md-3">
                        <input type="file" 
                               name="foto" 
                               class="form-control">
                    </div>

                    <div class="col-md-2">
                        <button type="submit" 
                                class="btn btn-primary w-100">
                            💾 Simpan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Foto</th>
                        <th>Nama Fasilitas</th>
                        <th>Deskripsi</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fasilitas as $f)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td class="text-center">
    @if(is_object($f) && !empty($f->foto))
        <img src="{{ asset('storage/'.$f->foto) }}" 
             width="60" 
             class="rounded">
    @else
        <span class="text-muted">—</span>
    @endif
</td>

                        <td>{{ $f->nama }}</td>
                        <td>{{ $f->deskripsi }}</td>

                        <td class="text-center">

                            {{-- EDIT --}}
                            <a href="{{ route('admin.fasilitas.edit', $f->id) }}" 
                               class="btn btn-sm btn-warning me-1">
                                ✏ Edit
                            </a>

                            {{-- DELETE --}}
                            <form action="{{ route('admin.fasilitas.destroy', $f->id) }}" 
                                  method="POST" 
                                  style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    🗑 Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Data fasilitas belum tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection