@extends('layouts.app')

@section('content')
    <div class="text-center py-20 bg-indigo-50 rounded-lg">
        <h1 class="text-5xl font-bold text-indigo-800 mb-4">Selamat Datang di website PT. MBC</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Penyedia berbagai macam kain berkualitas tinggi untuk kebutuhan fashion, interior, dan industri Anda.</p>
        <a href="{{ route('kain.index') }}" class="mt-8 inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">Lihat Katalog Kain</a>
    </div>
@endsection