@extends('admin.template')

@section('title', 'Edit Galeri')
@section('page-heading', 'Edit Galeri')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between mb-4">
        <h3 class="h5 fw-bold mb-0">Form Edit Galeri</h3>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="judul" class="form-label">Judul / Keterangan Foto <span class="text-danger">*</span></label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}" class="form-control @error('judul') is-invalid @enderror" required>
            @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label d-block">Gambar Saat Ini</label>
            @if($galeri->gambar)
                <img src="{{ Str::startsWith($galeri->gambar, 'galeri/') ? asset('storage/' . $galeri->gambar) : asset('img/' . $galeri->gambar) }}" alt="Gambar" width="150" class="rounded mb-3">
            @else
                <p class="text-muted fst-italic">Tidak ada gambar.</p>
            @endif

            <label class="form-label" for="gambar">Ganti Gambar (Opsional)</label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*">
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="d-flex justify-content-end gap-2 pt-4 border-top">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection