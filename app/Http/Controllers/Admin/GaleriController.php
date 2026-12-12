<?php

namespace App\Http\Controllers\Admin; // PENTING: Perhatikan namespace Admin

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    // 1. Menampilkan daftar galeri di admin
    public function index()
    {
        $galeris = Galeri::latest()->paginate(10);
        return view('admin.galeri.index', compact('galeris'));
    }

    // 2. Menampilkan form tambah
    public function create()
    {
        return view('admin.galeri.create');
    }

    // 3. STORE CONTROLLER: Menyimpan data & Upload Gambar
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'judul'  => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Maks 2MB
        ]);

        // Cek apakah ada file yang di-upload
        if ($request->hasFile('gambar')) {
            
            // Simpan file ke folder storage/app/public/galeri
            // Laravel otomatis akan membuat nama file unik (hash)
            $path = $request->file('gambar')->store('galeri', 'public');

            // Simpan data ke database
            Galeri::create([
                'judul'  => $request->judul,
                'gambar' => $path, // Yang disimpan hanya path-nya saja
            ]);

            // Redirect kembali ke halaman index admin dengan pesan sukses
            return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil ditambahkan!');
        }

        // Jika gagal
        return redirect()->back()->with('error', 'Gagal mengupload gambar.')->withInput();
    }

    // 4. Menampilkan form edit
    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    // 5. Memproses update data
    public function update(Request $request, Galeri $galeri)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = ['judul' => $request->judul];

        // Jika user mengupload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
                Storage::disk('public')->delete($galeri->gambar);
            }
            // Simpan gambar baru
            $data['gambar'] = $request->file('gambar')->store('galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil diperbarui!');
    }

    // 6. Menghapus data
    public function destroy(Galeri $galeri)
    {
        // Hapus file fisik dari storage sebelum menghapus database
        if ($galeri->gambar && Storage::disk('public')->exists($galeri->gambar)) {
            Storage::disk('public')->delete($galeri->gambar);
        }
        
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Galeri berhasil dihapus!');
    }
}