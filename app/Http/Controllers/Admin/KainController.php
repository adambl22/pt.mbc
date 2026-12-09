<?php

namespace App\Http\Controllers\Admin; 

use App\Http\Controllers\Controller; 
use App\Models\Kain; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class KainController extends Controller
{
    public function index() {
        $kains = Kain::latest()->paginate(10);
        return view('admin.kain.index', compact('kains'));
    }
    
    public function create() {
        return view('admin.kain.create');
    }

    public function store(Request $request) {
        // ✅ VALIDASI FORM (Tambahkan kolom baru)
        $request->validate([
            'nama_kain' => 'required|string|max:255',
            'jenis_kain' => 'required|string|max:255', // Tambahan
            'warna' => 'required|string|max:255',      // Tambahan
            'stok' => 'required|integer',              // Tambahan
            'harga_per_meter' => 'required|numeric',   // Tambahan
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('kain', 'public');
        }

        Kain::create($data);
        return redirect()->route('admin.kain.index')->with('success', 'Data Kain berhasil ditambahkan.');
    }

    public function edit(Kain $kain) {
        return view('admin.kain.edit', compact('kain'));
    }

    public function update(Request $request, Kain $kain) {
        // ✅ VALIDASI FORM UPDATE
        $request->validate([
            'nama_kain' => 'required|string|max:255',
            'jenis_kain' => 'required|string|max:255', // Tambahan
            'warna' => 'required|string|max:255',      // Tambahan
            'stok' => 'required|integer',              // Tambahan
            'harga_per_meter' => 'required|numeric',   // Tambahan
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->except('gambar');

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($kain->gambar) {
                Storage::disk('public')->delete($kain->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('kain', 'public');
        }

        $kain->update($data);
        return redirect()->route('admin.kain.index')->with('success', 'Data Kain berhasil diupdate.');
    }

    public function destroy(Kain $kain) {
        if ($kain->gambar) {
            Storage::disk('public')->delete($kain->gambar);
        }
        $kain->delete();
        return redirect()->route('admin.kain.index')->with('success', 'Data Kain berhasil dihapus.');
    }

    // REPORT PDF
    public function cetakPdf() {
        $kains = Kain::all();
        $pdf = Pdf::loadView('admin.kain.pdf', compact('kains'));
        return $pdf->download('laporan-kain.pdf');
    }
}