<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Tambahkan ini untuk manajemen file

class GaleriController extends Controller
{
    // 1. Menampilkan galeri di halaman publik
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12); 
        return view('galeri', compact('galeris'));
    }

    // 2. Menampilkan form tambah galeri (Admin)
    public function create()
    {
        // Pastikan Anda memiliki file view di resources/views/admin/galeri/create.blade.php
        return view('admin.galeri.create'); 
    }

    // 3. Memproses data dari form dan menyimpannya ke database
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul'  => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Maksimal 2MB
        ]);

        // Cek apakah ada file gambar yang di-upload
        if ($request->hasFile('gambar')) {
            
            // Simpan gambar ke folder storage/app/public/galeri
            $path = $request->file('gambar')->store('galeri', 'public');

            // Simpan data ke database
            Galeri::create([
                'judul'  => $request->judul,
                'gambar' => $path, // Yang disimpan adalah path-nya (misal: galeri/abc.jpg)
            ]);

            // Redirect kembali ke halaman admin dengan pesan sukses
            return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Gagal mengupload gambar.');
    }
}