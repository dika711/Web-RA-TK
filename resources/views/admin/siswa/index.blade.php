@extends('layouts.admin')

@section('title','Data Siswa')

@section('content')
<div class="container-fluid">

    <h4 class="fw-bold mb-4">👧👦 Data Siswa</h4>

    {{-- FORM TAMBAH SISWA --}}
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('admin.siswa.store') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">NIS</label>
                        <input type="text" 
                               name="nis" 
                               class="form-control" 
                               placeholder="Masukkan NIS"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Nama Siswa</label>
                        <input type="text" 
                               name="nama" 
                               class="form-control" 
                               placeholder="Masukkan nama siswa"
                               required>
                    </div>
                    <div class="col-md-3">
    <label class="form-label">Tanggal Lahir</label>
    <input type="date" 
           name="tanggal_lahir" 
           class="form-control"
           required>
</div>

<div class="col-md-3">
    <label class="form-label">Alamat</label>
    <input type="text" 
           name="alamat" 
           class="form-control"
           placeholder="Masukkan alamat"
           required>
</div>
                    <div class="col-md-2">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" 
                                class="form-select" 
                                required>
                            <option value="">Pilih</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Kelas</label>
                        <select name="kelas_id" 
                                class="form-select" 
                                required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id }}">
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Foto</label>
                        <input type="file" 
                               name="foto" 
                               class="form-control">
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" 
                                class="btn btn-primary px-4">
                            💾 Simpan Data
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABLE DATA SISWA --}}
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Foto</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Jenis Kelamin</th>
                        <th>Kelas</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td class="text-center">
                            @if($s->foto)
                                <img src="{{ asset('storage/'.$s->foto) }}" 
                                     width="50" 
                                     height="50"
                                     class="rounded-circle object-fit-cover">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>{{ $s->nis }}</td>
                        <td>{{ $s->nama }}</td>

                        <td class="text-center">
                            @if($s->jenis_kelamin == 'L')
                                <span class="badge bg-primary">Laki-laki</span>
                            @else
                                <span class="badge bg-pink text-dark">Perempuan</span>
                            @endif
                        </td>

                        <td>{{ $s->kelas->nama_kelas ?? '-' }}</td>

                        <td class="text-center">

    {{-- EDIT --}}
    <a href="{{ route('admin.siswa.edit', $s->id) }}" 
       class="btn btn-sm btn-warning me-1">
        ✏ Edit
    </a>

    {{-- DELETE --}}
    <form action="{{ route('admin.siswa.destroy', $s->id) }}" 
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
                        <td colspan="7" class="text-center text-muted py-4">
                            Data siswa belum tersedia
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection
