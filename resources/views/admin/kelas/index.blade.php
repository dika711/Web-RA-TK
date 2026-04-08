@extends('layouts.admin')

@section('title','Data Kelas')

@section('content')
<div class="container-fluid">

    <h4 class="fw-bold mb-4">🏫 Data Kelas</h4>

    {{-- FORM TAMBAH KELAS --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-3">
                        <input type="text" 
                               name="nama_kelas" 
                               class="form-control" 
                               placeholder="Nama Kelas" 
                               required>
                    </div>

                    <div class="col-md-3">
                        <input type="text" 
                               name="wali_kelas" 
                               class="form-control" 
                               placeholder="Wali Kelas" 
                               required>
                    </div>

                    <div class="col-md-3">
                        <input type="text" 
                               name="tahun_ajaran" 
                               class="form-control" 
                               placeholder="Tahun Ajaran (2024/2025)" 
                               required>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Simpan
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- TABLE DATA --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Kelas</th>
                        <th>Wali Kelas</th>
                        <th>Tahun Ajaran</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelas as $k)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $k->nama_kelas }}</td>
                        <td>{{ $k->wali_kelas }}</td>
                        <td>{{ $k->tahun_ajaran }}</td>
                       <td class="text-center">

    {{-- EDIT --}}
    <a href="{{ route('admin.kelas.edit', $k->id) }}" 
       class="btn btn-sm btn-warning me-1">
        ✏ Edit
    </a>

    {{-- DELETE --}}
    <form action="{{ route('admin.kelas.destroy', $k->id) }}" 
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
                            Data kelas belum tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
