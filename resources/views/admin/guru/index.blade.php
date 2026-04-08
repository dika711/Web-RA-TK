@extends('layouts.admin')

@section('title', 'Data Guru')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">👩‍🏫👨‍🏫 Data Guru</h4>
        <button class="btn btn-primary"
                data-bs-toggle="collapse"
                data-bs-target="#formGuru">
            + Tambah Guru
        </button>
    </div>

    {{-- FORM TAMBAH GURU --}}
    <div class="collapse mb-4" id="formGuru">
        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.guru.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nama Guru</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Jabatan</label>
                            <input type="text"
                                   name="jabatan"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Foto Guru</label>
                            <input type="file"
                                   name="foto"
                                   class="form-control"
                                   accept="image/*">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        💾 Simpan Data
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- TABEL DATA GURU --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="15%">Foto</th>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                @forelse ($guru as $g)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>

                        <td class="text-center">
                            @if ($g->foto)
                                <img src="{{ asset('storage/'.$g->foto) }}"
                                     class="rounded"
                                     width="60">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>

                        <td>{{ $g->nama }}</td>
                        <td>{{ $g->jabatan }}</td>

                        <td class="text-center">

                            {{-- EDIT --}}
                            <a href="{{ route('admin.guru.edit', $g->id) }}"
                               class="btn btn-sm btn-warning me-1">
                                ✏ Edit
                            </a>

                            {{-- DELETE --}}
                            <form action="{{ route('admin.guru.destroy', $g->id) }}"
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
                        <td colspan="5"
                            class="text-center text-muted">
                            Data guru belum tersedia
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection