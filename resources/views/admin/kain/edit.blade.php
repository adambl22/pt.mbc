@extends('admin.template') {{-- ✅ Menggunakan template admin Bootstrap Anda --}}

@section('title', 'Edit Data Kain')
@section('page-heading', 'Edit Data Kain')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="h5 fw-bold mb-0">Form Edit Kain</h3>
        <a href="{{ route('admin.kain.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('admin.kain.update', $kain->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Kolom Kiri -->
            <div class="col-md-6">
                <!-- Input Nama -->
                <div class="mb-3">
                    <label for="nama_kain" class="form-label">Nama Kain <span class="text-danger">*</span></label>
                    <input type="text" id="nama_kain" name="nama_kain" value="{{ old('nama_kain', $kain->nama_kain) }}" class="form-control @error('nama_kain') is-invalid @enderror" required>
                    @error('nama_kain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- ✅ Input Jenis Kain -->
                <div class="mb-3">
                    <label for="jenis_kain" class="form-label">Jenis Kain <span class="text-danger">*</span></label>
                    <input type="text" id="jenis_kain" name="jenis_kain" value="{{ old('jenis_kain', $kain->jenis_kain) }}" class="form-control @error('jenis_kain') is-invalid @enderror" required>
                    @error('jenis_kain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- ✅ Input Warna -->
                <div class="mb-3">
                    <label for="warna" class="form-label">Warna <span class="text-danger">*</span></label>
                    <input type="text" id="warna" name="warna" value="{{ old('warna', $kain->warna) }}" class="form-control @error('warna') is-invalid @enderror" required>
                    @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="col-md-6">
                <!-- ✅ Input Stok -->
                <div class="mb-3">
                    <label for="stok" class="form-label">Stok (meter) <span class="text-danger">*</span></label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok', $kain->stok) }}" class="form-control @error('stok') is-invalid @enderror" required>
                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- ✅ Input Harga -->
                <div class="mb-3">
                    <label for="harga_per_meter" class="form-label">Harga / Meter (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="harga_per_meter" name="harga_per_meter" value="{{ old('harga_per_meter', $kain->harga_per_meter) }}" class="form-control @error('harga_per_meter') is-invalid @enderror" required>
                    @error('harga_per_meter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <!-- Input Deskripsi -->
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kain->deskripsi) }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Tampilkan Gambar Lama & Upload Baru -->
        <div class="mb-4">
            <label class="form-label d-block">Gambar Saat Ini</label>
            @if($kain->gambar)
                {{-- ✅ Perbaikan path gambar: Cek apakah dari storage atau dari folder img --}}
                <img src="{{ Str::startsWith($kain->gambar, 'kain/') ? asset('storage/' . $kain->gambar) : asset('img/' . $kain->gambar) }}" alt="Gambar Lama" class="rounded border shadow-sm mb-3" style="width: 150px; height: 150px; object-fit: cover;">
            @else
                <p class="text-muted fst-italic mb-3">Tidak ada gambar.</p>
            @endif

            <label class="form-label" for="gambar">Ganti Gambar (Opsional)</label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</small>
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Preview Gambar Baru -->
        <div id="preview-container" class="mt-3 d-none">
            <p class="text-muted small mb-2">Preview Gambar Baru:</p>
            <img id="image-preview" src="#" alt="Preview" class="rounded border shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
        </div>

        <!-- Tombol Submit -->
        <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
            <a href="{{ route('admin.kain.index') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Script Preview Gambar -->
<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('image-preview');
            output.src = reader.result;
            document.getElementById('preview-container').classList.remove('d-none');
        };
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endsection