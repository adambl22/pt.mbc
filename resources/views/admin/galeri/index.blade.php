
@extends('admin.template')

@section('title', 'Data Galeri')
@section('page-heading', 'Data Galeri')

@section('content')

<div class="admin-panel">

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi error --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Error validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Daftar Foto Galeri</h5>

        <a href="{{ route('admin.galeri.create') }}"
           class="btn btn-primary btn-sm">
            Tambah Galeri
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">

            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="200">Gambar</th>
                    <th>Judul / Keterangan</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($galeris as $index => $galeri)

                <tr>
                    <td>
                        {{ $galeris->firstItem() + $index }}
                    </td>

                    <td>
                        @if($galeri->gambar &&
                            \Illuminate\Support\Facades\Storage::disk('public')->exists($galeri->gambar))

                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($galeri->gambar) }}"
                                alt="{{ $galeri->judul }}"
                                style="width:120px;height:85px;object-fit:cover;border-radius:5px;"
                            >

                        @else

                            <span class="text-danger">
                                Gambar tidak ditemukan
                            </span>

                        @endif
                    </td>

                    <td>
                        {{ $galeri->judul }}
                    </td>

                    <td>
                        <a href="{{ route('admin.galeri.edit', $galeri->id) }}"
                           class="btn btn-sm btn-warning">
                            Edit
                        </a>

                        <form
                            action="{{ route('admin.galeri.destroy', $galeri->id) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin menghapus foto ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm btn-danger">
                                Hapus
                            </button>

                        </form>
                    </td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada foto galeri.
                    </td>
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
