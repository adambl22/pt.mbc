<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12); // Misal 12 foto per halaman
        
        // Arahkan ke view publik (buat file resources/views/galeri.blade.php)
        return view('galeri', compact('galeris'));
    }
}