@extends('admin.template')

@section('title', 'Data Kain')
@section('page-heading', 'Data Kain')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Daftar Kain</h5>
        <div>
            <!-- ✅ Tombol Tambah Kain -->
            <a href="{{ route('admin.kain.create') }}" class="btn btn-primary btn-sm">Tambah Kain</a>
            <!-- ✅ Tombol Cetak PDF -->
            <a href="{{ route('admin.kain.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Cetak PDF</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Kain</th>
                    <th>Jenis</th>
                    <th>Warna</th>
                    <th>Stok</th>
                    <th>Harga/m</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kains as $index => $kain)
                <tr>
                    <td>{{ $kains->firstItem() + $index }}</td>
                    <td>
                        @if($kain->gambar)
                            <!-- ✅ PERBAIKAN: Deteksi otomatis (storage untuk upload baru, img untuk data lama) -->
                            <img 
                                src="{{ Str::startsWith($kain->gambar, 'kain/') ? asset('storage/' . $kain->gambar) : asset('img/' . $kain->gambar) }}" 
                                alt="Gambar" 
                                width="50" 
                                class="rounded"
                            >
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $kain->nama_kain }}</td>
                    <td>{{ $kain->jenis_kain }}</td>
                    <td>{{ $kain->warna }}</td>
                    <td>{{ $kain->stok }} m</td>
                    <td>Rp {{ number_format($kain->harga_per_meter, 0, ',', '.') }}</td>
                    <td>
                        <!-- ✅ Tombol Edit & Hapus -->
                        <a href="{{ route('admin.kain.edit', $kain->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.kain.destroy', $kain->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kain ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data kain.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        {{ $kains->links() }}
    </div>
</div>
@endsection