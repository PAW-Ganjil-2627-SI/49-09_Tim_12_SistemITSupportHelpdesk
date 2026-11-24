<?php

namespace App\Http\Controllers;

use App\Models\KategoriMasalah;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim($request->input('cari', ''));
        $idEdit = (int) $request->input('edit', 0);
        $kategoriEdit = null;

        if ($idEdit > 0) {
            $kategoriEdit = KategoriMasalah::find($idEdit);
        }

        $daftarKategori = $cari !== ''
            ? KategoriMasalah::where('nama_kategori', 'like', "%{$cari}%")->get()
            : KategoriMasalah::all();

        return view('admin.kategori.index', compact('daftarKategori', 'cari', 'kategoriEdit'));
    }

    public function store(Request $request)
    {
        $id = (int) $request->input('id', 0);

        $request->validate([
            'nama' => 'required|max:100|unique:kategori_masalah,nama_kategori,' . $id . ',id',
            'deskripsi' => 'required|max:255',
            'prioritas' => 'required|in:6 Jam,24 Jam,48 Jam',
        ]);

        if ($id > 0) {
            KategoriMasalah::findOrFail($id)->update([
                'nama_kategori' => $request->nama,
                'deskripsi' => $request->deskripsi,
                'prioritas' => $request->prioritas,
            ]);
            return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui.');
        }

        KategoriMasalah::create([
            'nama_kategori' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'prioritas' => $request->prioritas,
        ]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $kategori = KategoriMasalah::find($id);

        if ($kategori) {
            $kategori->delete();
            return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dihapus.');
        }

        return redirect()->route('admin.kategori.index')->with('error', 'Kategori tidak ditemukan.');
    }
}
