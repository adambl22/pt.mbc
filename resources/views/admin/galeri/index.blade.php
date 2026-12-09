@extends('admin.template')

@section('title', 'Data Galeri')
@section('page-heading', 'Data Galeri')

@section('content')
<div class="admin-panel">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Daftar Foto Galeri</h5>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">Tambah Galeri</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul / Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galeris as $index => $galeri)
                <tr>
                    <td>{{ $galeris->firstItem() + $index }}</td>
                    <td>
                        @if($galeri->gambar)
                            <img src="{{ Str::startsWith($galeri->gambar, 'galeri/') ? asset('storage/' . $galeri->gambar) : asset('img/' . $galeri->gambar) }}" alt="Gambar" width="80" class="rounded">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $galeri->judul ?? $galeri->keterangan }}</td>
                    <td>
                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada foto galeri.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        {{ $galeris->links() }}
    </div>
</div>
@endsection