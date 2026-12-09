@extends('admin.template')

@section('title', 'Data Artikel')
@section('page-heading', 'Data Artikel')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Daftar Artikel</h5>
        <div>
            <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary btn-sm">Tambah Artikel</a>
            {{-- Tombol PDF opsional, aktifkan jika route admin.artikel.pdf sudah ada --}}
            {{-- <a href="{{ route('admin.artikel.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Cetak PDF</a> --}}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikels as $index => $artikel)
                <tr>
                    <td>{{ $artikels->firstItem() + $index }}</td>
                    <td>
                        @if($artikel->gambar)
                            <img src="{{ Str::startsWith($artikel->gambar, 'artikel/') ? asset('storage/' . $artikel->gambar) : asset('img/' . $artikel->gambar) }}" alt="Gambar" width="50" class="rounded">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $artikel->judul }}</td>
                    <td>{{ $artikel->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.artikel.edit', $artikel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data artikel.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        {{ $artikels->links() }}
    </div>
</div>
@endsection