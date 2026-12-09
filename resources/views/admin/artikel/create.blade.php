@extends('admin.template')

@section('title', 'Tambah Artikel')
@section('page-heading', 'Tambah Artikel')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between mb-4">
        <h3 class="h5 fw-bold mb-0">Form Tambah Artikel</h3>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="judul" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul') }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="konten" class="form-label">Konten / Isi Artikel <span class="text-danger">*</span></label>
            <textarea id="konten" name="konten" rows="6" class="form-control @error('konten') is-invalid @enderror" required>{{ old('konten') }}</textarea>
            @error('konten') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label" for="gambar">Upload Gambar (Opsional)</label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*">
            <small class="text-muted">Format: JPG, PNG, JPEG (Maks. 2MB)</small>
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-end gap-2 pt-4 border-top">
            <button type="submit" class="btn btn-primary">Simpan Artikel</button>
        </div>
    </form>
</div>
@endsection