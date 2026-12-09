<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index()
    {
        // Ambil artikel terbaru, tampilkan 6 per halaman
        $artikels = Artikel::latest()->paginate(6);
        
        // Arahkan ke view publik (buat file resources/views/artikel.blade.php)
        return view('artikel', compact('artikels'));
    }

    public function show($id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('detail-artikel', compact('artikel')); // Buat view detail-artikel.blade.php
    }
}