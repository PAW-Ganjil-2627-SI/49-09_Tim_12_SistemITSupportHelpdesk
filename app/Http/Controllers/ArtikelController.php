<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    /**
     * Menampilkan daftar panduan.
     * Admin dan user memiliki halaman daftar masing-masing.
     */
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

        if (auth()->user()->role === 'admin') {
            return view('admin.artikel.index', compact(
                'artikels',
                'cari',
                'kategori'
            ));
        }

        return view('user.artikel.index', compact(
            'artikels',
            'cari',
            'kategori'
        ));
    }

    /**
     * Menampilkan form tambah panduan untuk admin.
     */
    public function create()
    {
        return view('admin.artikel.create');
    }

    /**
     * Menyimpan panduan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori' => 'required|in:NETWORK,HARDWARE,SOFTWARE',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah' => 'required|string',
        ]);

        Artikel::create($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Panduan berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail panduan.
     * Admin dan user menggunakan halaman detail yang sama.
     */
    public function show(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('artikel.show', compact('artikel'));
    }

    /**
     * Menampilkan form edit panduan untuk admin.
     */
    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikel'));
    }

    /**
     * Memperbarui data panduan.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'kategori' => 'required|in:NETWORK,HARDWARE,SOFTWARE',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah' => 'required|string',
        ]);

        $artikel = Artikel::findOrFail($id);

        $artikel->update($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Panduan berhasil diperbarui.');
    }

    /**
     * Menghapus panduan.
     */
    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Panduan berhasil dihapus.');
    }
}
