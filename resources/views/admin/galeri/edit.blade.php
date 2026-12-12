{{-- resources/views/admin/galeri/edit.blade.php --}}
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
            <label class="form-label">Gambar Saat Ini</label>
            <div class="mb-2">
                @if($galeri->gambar)
                    <img src="{{ Storage::url($galeri->gambar) }}" alt="Gambar Lama" class="img-thumbnail" style="max-height: 200px;">
                @else
                    <span class="text-muted">Tidak ada gambar</span>
                @endif
            </div>

            <label class="form-label" for="gambar">Ganti Gambar (Opsional)</label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

            <div class="mt-3">
                <img id="img-preview" src="" alt="Preview Gambar Baru" class="img-thumbnail d-none" style="max-height: 250px; object-fit: cover;">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 pt-4 border-top">
            <button type="submit" class="btn btn-primary">Perbarui Galeri</button>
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