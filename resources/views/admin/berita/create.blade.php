@extends('layouts.admin')


@section('title','Tambah Berita')

@section('content')
<h4 class="mb-3">📰 Tambah Berita</h4>

<form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Isi Berita</label>
        <textarea name="isi" rows="5" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Gambar</label>
        <input type="file" name="gambar" class="form-control" onchange="previewImage(event)">
        <img id="preview" class="mt-3 rounded shadow" style="max-width: 250px; display:none;">
    </div>

    <button class="btn btn-success">Simpan</button>
     <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
        ⬅ Dashboard
    </a>
</div>
</form>

<script>
function previewImage(event){
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>
@endsection
