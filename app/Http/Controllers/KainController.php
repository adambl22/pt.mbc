<?php

namespace App\Http\Controllers;

use App\Models\Kain;
use Illuminate\Http\Request;

class KainController extends Controller
{
    /**
     * Menampilkan daftar kain untuk halaman publik (Frontend)
     */
    public function index()
    {
        // ✅ Gunakan paginate(6) untuk membatasi 6 produk per halaman
        $kains = Kain::latest()->paginate(4);
        
        // ✅ Arahkan ke view katalog publik
        return view('index', compact('kains')); 
    }

    /**
     * Menampilkan detail kain untuk halaman publik
     */
    public function show($id)
    {
        $kain = Kain::findOrFail($id);
        
        // ✅ Arahkan ke view detail publik (bukan admin)
        // Pastikan Anda sudah membuat file resources/views/detail-kain.blade.php
        return view('detail-kain', compact('kain')); 
    }
}