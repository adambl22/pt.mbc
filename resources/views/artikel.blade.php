@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Artikel Terbaru</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse($artikels as $artikel)
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-xl font-bold mb-2">{{ $artikel->judul }}</h2>
                <p class="text-gray-600 mb-4">{{ Str::limit($artikel->konten, 100) }}</p>
                <a href="{{ route('artikel.show', $artikel->id) }}" class="text-indigo-600 hover:underline">Baca Selengkapnya &rarr;</a>
            </div>
        @empty
            <p class="text-gray-500">Belum ada artikel.</p>
        @endforelse
    </div>
    <div class="mt-8">
        {{ $artikels->links() }}
    </div>
</div>
@endsection