
@extends('admin.template')

@section('title', 'Tambah Galeri')
@section('page-heading', 'Tambah Galeri')

@section('content')

<div class="admin-panel">

    <h5 class="mb-4">Form Tambah Foto Galeri</h5>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('admin.galeri.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="mb-3">
            <label class="form-label">
                Judul / Keterangan
            </label>

            <input
                type="text"
                name="judul"
                class="form-control"
                value="{{ old('judul') }}"
                placeholder="Masukkan judul galeri"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Pilih Gambar
            </label>

            <input
                type="file"
                name="gambar"
                class="form-control"
                accept="image/jpeg,image/png,image/jpg,image/gif,image/webp"
                required>

            <small class="text-muted">
                Format JPG, JPEG, PNG, GIF, WEBP. Maksimal 5 MB.
            </small>
        </div>

        <div class="mb-3">
            <img
                id="preview"
                src=""
                style="display:none;width:200px;height:150px;object-fit:cover;border-radius:5px;">
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Galeri
        </button>

        <a href="{{ route('admin.galeri.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

<script>
document.querySelector('input[name="gambar"]').addEventListener('change', function(event) {

    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }

});
</script>

@endsection
