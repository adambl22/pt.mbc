<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT. Mitra Bangun Cemerlang</title>
    <!-- Memanggil Tailwind via Vite (NPM) -->
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">
    
    <!-- Navbar -->
    <nav class="bg-slate-600 text-amber-400 shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-wide">PT. MBC</a>
            <ul class="flex space-x-6 items-center">
                <li><a href="{{ route('home') }}" class="hover:text-indigo-200">Beranda</a></li>
                <li><a href="{{ route('about') }}" class="hover:text-indigo-200">Tentang Kami</a></li>
                
                <!-- Produk Kain -->
                <li><a href="{{ route('kain.index') }}" class="hover:text-indigo-200">Produk Kain</a></li>
                
                <!-- ✅ TAMBAHAN: Menu Artikel & Galeri -->
                <li><a href="{{ route('artikel.index') }}" class="hover:text-indigo-200">Artikel</a></li>
                <li><a href="{{ route('galeri.index') }}" class="hover:text-indigo-200">Galeri</a></li>
                
                <!-- Kontak -->
                <li><a href="{{ route('contact') }}" class="hover:text-indigo-200">Kontak</a></li>
                
                <!-- Menu Admin -->
                @auth
                    <li><a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-200 font-semibold underline">Dashboard Admin</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="hover:text-indigo-200 font-semibold">Login Admin</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container mx-auto px-4 py-8 flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-4 mt-auto">
        <p>&copy; {{ date('Y') }} PT. Mitra Bangun Cemerlang. All rights reserved.</p>
    </footer>

</body>
</html>