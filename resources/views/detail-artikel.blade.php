@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-4xl">
    <!-- Tombol Kembali -->
    <a href="{{ route('artikel.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 mb-6 font-semibold transition">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Kembali ke Daftar Artikel
    </a>

    <article class="bg-white rounded-xl shadow-md overflow-hidden">
        <!-- Gambar Utama (Jika Ada) -->
        @if($artikel->gambar)
            <img 
                src="{{ Str::startsWith($artikel->gambar, 'artikel/') ? asset('storage/' . $artikel->gambar) : asset('img/' . $artikel->gambar) }}" 
                alt="{{ $artikel->judul }}" 
                class="w-full h-64 md:h-96 object-cover"
            >
        @endif

        <div class="p-6 md:p-10">
            <!-- Judul -->
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">{{ $artikel->judul }}</h1>
            
            <!-- Meta Data -->
            <div class="flex items-center text-sm text-gray-500 mb-8 border-b pb-4">
                <span class="mr-4">📅 {{ $artikel->created_at->format('d F Y') }}</span>
            </div>

            {{-- Konten --}}
            <div class="prose max-w-none text-gray-700 leading-relaxed">
            {!! nl2br(e($artikel->konten)) !!}  
            </div>
        </div>
    </article>
</div>
@endsection