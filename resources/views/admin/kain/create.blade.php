@extends('admin.template') {{-- ✅ Menggunakan template admin Bootstrap Anda --}}

@section('title', 'Tambah Data Kain')
@section('page-heading', 'Tambah Data Kain')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="h5 fw-bold mb-0">Form Tambah Kain</h3>
        <a href="{{ route('admin.kain.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('admin.kain.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
            <!-- Kolom Kiri -->
            <div class="col-md-6">
                <!-- Input Nama -->
                <div class="mb-3">
                    <label for="nama_kain" class="form-label">Nama Kain <span class="text-danger">*</span></label>
                    <input type="text" id="nama_kain" name="nama_kain" value="{{ old('nama_kain') }}" class="form-control @error('nama_kain') is-invalid @enderror" placeholder="Contoh: Kain Batik Sutra" required>
                    @error('nama_kain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- ✅ TAMBAHAN: Input Jenis Kain -->
                <div class="mb-3">
                    <label for="jenis_kain" class="form-label">Jenis Kain <span class="text-danger">*</span></label>
                    <input type="text" id="jenis_kain" name="jenis_kain" value="{{ old('jenis_kain') }}" class="form-control @error('jenis_kain') is-invalid @enderror" placeholder="Contoh: Katun, Polyester" required>
                    @error('jenis_kain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- ✅ TAMBAHAN: Input Warna -->
                <div class="mb-3">
                    <label for="warna" class="form-label">Warna <span class="text-danger">*</span></label>
                    <input type="text" id="warna" name="warna" value="{{ old('warna') }}" class="form-control @error('warna') is-invalid @enderror" placeholder="Contoh: Merah, Hitam" required>
                    @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- Kolom Kanan -->
            <div class="col-md-6">
                <!-- ✅ TAMBAHAN: Input Stok -->
                <div class="mb-3">
                    <label for="stok" class="form-label">Stok (meter) <span class="text-danger">*</span></label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok') }}" class="form-control @error('stok') is-invalid @enderror" placeholder="Contoh: 100" required>
                    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <!-- ✅ TAMBAHAN: Input Harga -->
                <div class="mb-3">
                    <label for="harga_per_meter" class="form-label">Harga / Meter (Rp) <span class="text-danger">*</span></label>
                    <input type="number" id="harga_per_meter" name="harga_per_meter" value="{{ old('harga_per_meter') }}" class="form-control @error('harga_per_meter') is-invalid @enderror" placeholder="Contoh: 45000" required>
                    @error('harga_per_meter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <!-- Input Deskripsi -->
        <div class="mb-3">
            <label for="deskripsi" class="form-label">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan detail kain...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Upload Gambar -->
        <div class="mb-4">
            <label class="form-label" for="gambar">Upload Gambar (Opsional)</label>
            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar" accept="image/*" onchange="previewImage(event)">
            <small class="text-muted">Format: PNG, JPG, JPEG (Maks. 2MB)</small>
            @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <!-- Preview Gambar -->
        <div id="preview-container" class="mt-3 d-none">
            <p class="text-muted small mb-2">Preview:</p>
            <img id="image-preview" src="#" alt="Preview" class="rounded border shadow-sm" style="width: 150px; height: 150px; object-fit: cover;">
        </div>

        <!-- Tombol Submit -->
        <div class="d-flex justify-content-end gap-2 pt-4 border-top mt-4">
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Data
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