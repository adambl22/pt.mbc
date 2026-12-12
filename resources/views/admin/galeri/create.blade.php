{{-- resources/views/admin/galeri/create.blade.php --}}
@extends('admin.template')

@section('title', 'Tambah Galeri')
@section('page-heading', 'Tambah Galeri')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between mb-4">
        <h3 class="h5 fw-bold mb-0">Form Tambah Galeri</h3>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="judul" class="form-label">Judul / Keterangan Foto <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label" for="gambar">Upload Gambar <span class="text-danger">*</span></label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*" required onchange="previewImage(event)">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div class="mt-3">
                <img id="img-preview" src="" alt="Preview Gambar" class="img-thumbnail d-none" style="max-height: 250px; object-fit: cover;">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-4 border-top">
            <button type="submit" class="btn btn-primary">Simpan Galeri</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('img-preview');
            output.src = reader.result;
            output.classList.remove('d-none');
        };
        if(event.target.files[0]){
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endpush