<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teknisi;

class TeknisiController extends Controller
{
    // ADMIN: tampilkan semua data teknisi
    public function index()
    {
        $teknisis = Teknisi::all();

        return view('teknisi.index', compact('teknisis'));
    }

    // USER: tampilkan teknisi yang sesuai kategori dan target dari Modul 1
    public function pilih(Request $request)
    {
        $kategori = $request->query('kategori');
        $target = $request->query('target');

        $teknisis = Teknisi::where('keahlian', $kategori)
            ->where('ketersediaan', $target)
            ->get();

        return view('teknisi.pilih', compact(
            'teknisis',
            'kategori',
            'target'
        ));
    }

    // USER: proses pilihan teknisi dan tampilkan feedback
    public function simpanPilihan(Request $request)
    {
        $teknisi = Teknisi::findOrFail($request->teknisi_id);

        return view('teknisi.feedback', [
            'teknisi' => $teknisi,
            'kontak_user' => $request->kontak_user,
            'kategori' => $request->kategori,
            'target' => $request->target,
        ]);
    }

    // ADMIN: tampilkan form tambah data teknisi
    public function create()
    {
        return view('teknisi.create');
    }

    // ADMIN: simpan data teknisi baru
    public function store(Request $request)
    {
        Teknisi::create([
            'nama_teknisi' => $request->nama_teknisi,
            'keahlian' => $request->keahlian,
            'kontak_internal' => $request->kontak_internal,
            'ketersediaan' => $request->ketersediaan,
        ]);

        return redirect()
            ->route('teknisi.index')
            ->with('success', 'Data teknisi berhasil disimpan.');
    }

    // Belum dipakai
    public function show(string $id)
    {
        //
    }

    // ADMIN: tampilkan form edit
    public function edit(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        return view('teknisi.edit', compact('teknisi'));
    }

    // ADMIN: simpan hasil edit
    public function update(Request $request, string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->update([
            'nama_teknisi' => $request->nama_teknisi,
            'keahlian' => $request->keahlian,
            'kontak_internal' => $request->kontak_internal,
            'ketersediaan' => $request->ketersediaan,
        ]);

        return redirect()
            ->route('teknisi.index')
            ->with('success', 'Data teknisi berhasil diperbarui.');
    }

    // ADMIN: hapus data teknisi
    public function destroy(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->delete();

        return redirect()
            ->route('teknisi.index')
            ->with('success', 'Data teknisi berhasil dihapus.');
    }
}