
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class GaleriController extends Controller
{
    // MENAMPILKAN DATA GALERI
    public function index()
    {
        $galeris = Galeri::latest()->paginate(12);

        return view('admin.galeri.index', compact('galeris'));
    }

    // MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('admin.galeri.create');
    }

    // MENYIMPAN GALERI BARU
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $path = null;

        try {
            // Upload gambar ke storage/app/public/galeri
            $path = $request->file('gambar')
                ->store('galeri', 'public');

            // Simpan ke database
            DB::transaction(function () use ($request, $path) {
                Galeri::create([
                    'judul' => $request->judul,
                    'gambar' => $path,
                ]);
            });

            return redirect()
                ->route('admin.galeri.index')
                ->with('success', 'Galeri berhasil ditambahkan!');

        } catch (\Throwable $e) {

            // Hapus file jika penyimpanan database gagal
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan galeri: ' . $e->getMessage());
        }
    }

    // MENAMPILKAN FORM EDIT
    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    // MEMPERBARUI GALERI
    public function update(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $pathLama = $galeri->gambar;
        $pathBaru = null;

        try {
            if ($request->hasFile('gambar')) {
                $pathBaru = $request->file('gambar')
                    ->store('galeri', 'public');
            }

            DB::transaction(function () use ($request, $galeri, $pathBaru) {
                $galeri->judul = $request->judul;

                if ($pathBaru) {
                    $galeri->gambar = $pathBaru;
                }

                $galeri->save();
            });

            // Hapus gambar lama setelah data berhasil diperbarui
            if ($pathBaru && $pathLama) {
                Storage::disk('public')->delete($pathLama);
            }

            return redirect()
                ->route('admin.galeri.index')
                ->with('success', 'Galeri berhasil diperbarui!');

        } catch (\Throwable $e) {

            if ($pathBaru) {
                Storage::disk('public')->delete($pathBaru);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui galeri: ' . $e->getMessage());
        }
    }

    // MENGHAPUS GALERI
    public function destroy($id)
    {
        $galeri = Galeri::findOrFail($id);

        try {
            $path = $galeri->gambar;

            DB::transaction(function () use ($galeri) {
                $galeri->delete();
            });

            if ($path) {
                Storage::disk('public')->delete($path);
            }

            return redirect()
                ->route('admin.galeri.index')
                ->with('success', 'Galeri berhasil dihapus!');

        } catch (\Throwable $e) {

            return back()->with(
                'error',
                'Gagal menghapus galeri: ' . $e->getMessage()
            );
        }
    }
}
