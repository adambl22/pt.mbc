@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Katalog Kain Kami</h1>
        <p class="text-gray-500">Menampilkan koleksi kain terbaik yang tersedia di gudang kami.</p>
    </div>

    <!-- Grid Layout untuk Menampilkan Data -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        {{-- ✅ Menggunakan @forelse agar bisa menampilkan pesan jika data kosong --}}
        @forelse ($kains as $kain)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300 flex flex-col">
                <!-- ✅ PERBAIKAN: Deteksi otomatis lokasi gambar (storage atau img) -->
                <img 
                    src="{{ Str::startsWith($kain->gambar, 'kain/') ? asset('storage/' . $kain->gambar) : asset('img/' . $kain->gambar) }}" 
                    alt="{{ $kain->nama_kain }}" 
                    class="w-full h-48 object-cover"
                >
                
                <div class="p-4 flex flex-col flex-grow">
                    <span class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">{{ $kain->jenis_kain }}</span>
                    <h2 class="text-lg font-bold text-gray-900 mt-1 mb-2">{{ $kain->nama_kain }}</h2>
                    
                    <div class="text-sm text-gray-600 space-y-1 mb-4 flex-grow">
                        <p><strong>Warna:</strong> {{ $kain->warna }}</p>
                        <p><strong>Stok:</strong> {{ $kain->stok }} meter</p>
                        <p class="text-gray-500 text-xs mt-2">{{ Str::limit($kain->deskripsi, 80) }}</p>
                    </div>
                    
                    <div class="border-t pt-3 mt-auto">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs text-gray-500">Harga / meter</span>
                            <span class="text-lg font-bold text-indigo-700">Rp {{ number_format($kain->harga_per_meter, 0, ',', '.') }}</span>
                        </div>
                        
                        <!-- ✅ TOMBOL DETAIL KAIN -->
                        <a href="{{ route('kain.show', $kain->id) }}" class="block w-full text-center bg-indigo-600 text-white text-sm font-semibold py-2 px-4 rounded hover:bg-indigo-700 transition duration-200">
                            Detail Kain
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-3 lg:col-span-4 text-center py-12 bg-white rounded-lg shadow-sm">
                <p class="text-gray-500">Belum ada produk kain yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- ✅ TAMBAHAN: Link Paginasi -->
    <div class="mt-8 flex justify-center">
        {{ $kains->links() }}
    </div>
@endsection