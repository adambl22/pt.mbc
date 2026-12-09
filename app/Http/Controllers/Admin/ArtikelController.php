<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf; // ✅ Import DomPDF untuk cetak PDF

class ArtikelController extends Controller
{
    /**
     * Menampilkan daftar artikel beserta fitur pencarian.
     */
    public function index(Request $request) // ✅ Tambahkan Request $request
    {
        // ✅ Ambil keyword pencarian
        $search = $request->input('search');

        // ✅ Logika pencarian berdasarkan judul atau konten
        $artikels = Artikel::when($search, function ($query, $search) {
                        return $query->where('judul', 'like', "%{$search}%")
                                     ->orWhere('konten', 'like', "%{$search}%");
                    })
                    ->latest()
                    ->paginate(10)
                    ->withQueryString();

        // ✅ Kirim $search ke view
        return view('admin.artikel.index', compact('artikels', 'search'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('gambar'); // ✅ Gunakan except agar gambar tidak tertimpa null
        $data['slug'] = Str::slug($request->judul);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        Artikel::create($data);
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('gambar'); // ✅ Gunakan except
        $data['slug'] = Str::slug($request->judul);

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('artikel', 'public');
        }

        $artikel->update($data);
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diupdate.');
    }

    public function destroy(Artikel $artikel)
    {
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }
        $artikel->delete();
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * ✅ Method untuk mencetak laporan PDF Artikel
     */
    public function cetakPdf()
    {
        $artikels = Artikel::all();
        
        $pdf = Pdf::loadView('admin.artikel.pdf', compact('artikels'));
        return $pdf->download('laporan-artikel.pdf');
    }
}