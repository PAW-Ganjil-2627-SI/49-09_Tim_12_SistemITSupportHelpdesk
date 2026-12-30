<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    // Menampilkan daftar panduan berdasarkan role pengguna
    public function index(Request $request)
    {
        $cari = $request->input('cari');
        $kategori = $request->input('kategori');

        $artikels = Artikel::query()
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                        ->orWhere('deskripsi', 'like', "%{$cari}%");
                });
            })
            ->when(
                $kategori && strtoupper(trim($kategori)) !== 'SEMUA',
                function ($query) use ($kategori) {
                    $query->whereRaw(
                        'UPPER(TRIM(kategori)) = ?',
                        [strtoupper(trim($kategori))]
                    );
                }
            )
            ->orderBy('id', 'desc')
            ->get();

        $halaman = auth()->user()->role === 'admin'
            ? 'admin.artikel.index'
            : 'user.artikel.index';

        return view($halaman, compact('artikels', 'cari', 'kategori'));
    }

    // ADMIN - Menampilkan form tambah panduan
    public function create()
    {
        return view('admin.artikel.create');
    }

    // ADMIN - Menyimpan panduan baru
    public function store(Request $request)
    {
        Artikel::create($this->validasiArtikel($request));

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Panduan berhasil ditambahkan.');
    }

    // Menampilkan detail panduan untuk admin dan user
    public function show(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('artikel.show', compact('artikel'));
    }

    // ADMIN - Menampilkan form edit panduan
    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikel'));
    }

    // ADMIN - Memperbarui panduan
    public function update(Request $request, string $id)
    {
        $validated = $this->validasiArtikel($request);

        $artikel = Artikel::findOrFail($id);
        $artikel->update($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Panduan berhasil diperbarui.');
    }

    // ADMIN - Menghapus panduan
    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Panduan berhasil dihapus.');
    }

    // Validasi data tambah dan edit panduan
    private function validasiArtikel(Request $request): array
    {
        return $request->validate([
            'kategori' => 'required|in:NETWORK,HARDWARE,SOFTWARE',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah' => 'required|string',
        ]);
    }
}