<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teknisi;
use App\Models\LaporanMasalah;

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
        $laporanId = $request->query('laporan_id');

        $laporan = LaporanMasalah::with('kategoriMasalah')
            ->findOrFail($laporanId);

        $kategori = $laporan->kategoriMasalah->nama_kategori;

        $target = (int) filter_var(
            $laporan->kategoriMasalah->prioritas,
            FILTER_SANITIZE_NUMBER_INT
        );

        $mappingKeahlian = [
            'Hardware' => 'Hardware',
            'Network' => 'Network',
            'Software' => 'DB',
        ];

        $keahlian = $mappingKeahlian[$kategori] ?? null;

        $teknisis = Teknisi::where('keahlian', $keahlian)
            ->where('ketersediaan', '<=', $target)
            ->orderBy('ketersediaan', 'asc')
            ->get();

        return view('teknisi.pilih', compact(
            'laporan',
            'teknisis',
            'kategori',
            'target'
        ));
    }

    // USER: proses pilihan teknisi dan tampilkan feedback
    public function simpanPilihan(Request $request)
    {
        $teknisi = Teknisi::findOrFail($request->teknisi_id);

        $laporan = LaporanMasalah::with('kategoriMasalah')
            ->findOrFail($request->laporan_id);

        $laporan->update([
            'teknisi_id' => $teknisi->id,
            'kontak_user' => '+62' . $request->kontak_user,
        ]);

        $kategori = $laporan->kategoriMasalah->nama_kategori;

        $target = (int) filter_var(
            $laporan->kategoriMasalah->prioritas,
            FILTER_SANITIZE_NUMBER_INT
        );

        return view('teknisi.feedback', [
            'teknisi' => $teknisi,
            'kontak_user' => $laporan->kontak_user,
            'kategori' => $kategori,
            'target' => $target,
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