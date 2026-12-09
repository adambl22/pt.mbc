@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Judul Halaman -->
    <div class="mb-8 text-center">
        <h1 class="text-3xl font-bold text-gray-800">Galeri Kami</h1>
        <p class="text-gray-500 mt-2">Koleksi momen dan dokumentasi terbaik dari PT. Mitra Bangun Cemerlang.</p>
    </div>

    <!-- Grid Galeri -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($galeris as $galeri)
            <div class="bg-white rounded-xl shadow-md overflow-hidden group hover:shadow-xl transition duration-300">
                <!-- Container Gambar -->
                <div class="relative w-full h-64 overflow-hidden">
                    <img 
                        src="{{ Str::startsWith($galeri->gambar, 'galeri/') ? asset('storage/' . $galeri->gambar) : asset('img/' . $galeri->gambar) }}" 
                        alt="{{ $galeri->judul }}" 
                        class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                    >
                </div>
                
                <!-- Keterangan Gambar -->
                <div class="p-4 text-center">
                    <h2 class="text-lg font-semibold text-gray-800">{{ $galeri->judul }}</h2>
                </div>
            </div>
        @empty
            <div class="col-span-1 sm:col-span-2 md:col-span-3 lg:col-span-4 text-center py-12 bg-white rounded-xl shadow-sm">
                <p class="text-gray-500">Belum ada foto galeri yang diunggah.</p>
            </div>
        @endforelse
    </div>

    <!-- Paginasi -->
    @if($galeris->hasPages())
        <div class="mt-8 flex justify-center">
            {{ $galeris->links() }}
        </div>
    @endif
</div>
@endsection