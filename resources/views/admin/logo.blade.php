<form action="{{ route('admin.logo.upload') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Upload Logo Sekolah</label>
        <input type="file" name="logo" class="form-control" required>
    </div>

    <button class="btn btn-success">
        Upload Logo
    </button>
</form>
