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
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*" required>
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-end gap-2 pt-4 border-top">
            <button type="submit" class="btn btn-primary">Simpan Galeri</button>
        </div>
    </form>
</div>
@endsection