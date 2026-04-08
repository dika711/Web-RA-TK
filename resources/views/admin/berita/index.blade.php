```blade
@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
<div class="container-fluid py-4">

    {{-- JUDUL --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">📰 Manajemen Berita</h4>
        <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
            + Tambah Berita
        </a>
    </div>
 <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        ⬅ Dashboard
    </a>
</div>
    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABEL --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Judul</th>
                        <th width="15%">Tanggal</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($beritas as $berita)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $berita->judul }}</td>
                            <td>{{ $berita->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('admin.berita.edit', $berita->id) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.berita.destroy', $berita->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin hapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Data berita belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
```
