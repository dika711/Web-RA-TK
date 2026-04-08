@extends('layouts.admin')

@section('title','Data Absensi')

@section('content')
<div class="container-fluid">

    <h4 class="fw-bold mb-4">📋 Data Absensi</h4>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM TAMBAH ABSENSI --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.absensi.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Nama Siswa</label>
                        <select name="siswa_id" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            @foreach($siswas as $siswa)
                                <option value="{{ $siswa->id }}">
                                    {{ $siswa->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                            <option value="Sakit">Sakit</option>
                            <option value="Alpha">Alpha</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            💾 Simpan
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- TABEL DATA ABSENSI --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Siswa</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $key => $absen)
                        <tr>
                            <td class="text-center">{{ $key + 1 }}</td>
                            <td>{{ $absen->siswa->nama ?? '-' }}</td>
                            <td class="text-center">{{ $absen->tanggal }}</td>
                            <td class="text-center">
                                @if($absen->status == 'Hadir')
                                    <span class="badge bg-success">Hadir</span>
                                @elseif($absen->status == 'Izin')
                                    <span class="badge bg-warning text-dark">Izin</span>
                                @elseif($absen->status == 'Sakit')
                                    <span class="badge bg-info text-dark">Sakit</span>
                                @else
                                    <span class="badge bg-danger">Alpha</span>
                                @endif
                            </td>

                            <td class="text-center">

                                {{-- EDIT --}}
                                <a href="{{ route('admin.absensi.edit', $absen->id) }}"
                                   class="btn btn-sm btn-warning me-1">
                                    ✏
                                </a>

                                {{-- DELETE --}}
                                <form action="{{ route('admin.absensi.destroy', $absen->id) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        🗑
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Belum ada data absensi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</div>
@endsection