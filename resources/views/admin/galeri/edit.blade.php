
@extends('admin.template')

@section('title', 'Edit Galeri')
@section('page-heading', 'Edit Galeri')

@section('content')

<div class="admin-panel">

    <h5 class="mb-4">Form Edit Foto Galeri</h5>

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
        action="{{ route('admin.galeri.update', $galeri->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">
                Judul / Keterangan
            </label>

            <input
                type="text"
                name="judul"
                class="form-control"
                value="{{ old('judul', $galeri->judul) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Gambar Saat Ini
            </label>

            @if($galeri->gambar &&
                \Illuminate\Support\Facades\Storage::disk('public')->exists($galeri->gambar))

                <div>
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($galeri->gambar) }}"
                        style="width:200px;height:150px;object-fit:cover;border-radius:5px;">
                </div>

            @else

                <p class="text-danger">
                    Gambar tidak ditemukan.
                </p>

            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">
                Ganti Gambar (Opsional)
            </label>

            <input
                type="file"
                name="gambar"
                class="form-control"
                accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">

            <small class="text-muted">
                Kosongkan jika tidak ingin mengganti gambar.
            </small>
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Perubahan
        </button>

        <a href="{{ route('admin.galeri.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

@endsection
