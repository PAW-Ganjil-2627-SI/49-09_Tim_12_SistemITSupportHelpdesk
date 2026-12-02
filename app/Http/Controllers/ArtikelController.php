<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;

class ArtikelController extends Controller
{
    public function index(Request $request)
    {
        $cari     = $request->input('cari');
        $kategori = $request->input('kategori');

        $artikels = Artikel::query()
            ->when($cari, fn($q) => $q->where(fn($q2) => $q2
                ->where('judul', 'like', "%{$cari}%")
                ->orWhere('deskripsi', 'like', "%{$cari}%")))
            ->when($kategori && strtoupper($kategori) !== 'SEMUA', fn($q) =>
                $q->whereRaw('UPPER(TRIM(kategori)) = ?', [strtoupper(trim($kategori))]))
            ->orderBy('id', 'desc')
            ->get();

        return view('artikel.index', compact('artikels', 'cari', 'kategori'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori'  => 'required|in:NETWORK,HARDWARE,SOFTWARE,ACCOUNT',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah'   => 'required|string',
        ]);

        Artikel::create($request->only('kategori', 'judul', 'deskripsi', 'langkah'));

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('artikel.show', compact('artikel'));
    }

    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kategori'  => 'required|in:NETWORK,HARDWARE,SOFTWARE,ACCOUNT',
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'langkah'   => 'required|string',
        ]);

        Artikel::findOrFail($id)->update($request->only('kategori', 'judul', 'deskripsi', 'langkah'));

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Artikel::findOrFail($id)->delete();
        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
