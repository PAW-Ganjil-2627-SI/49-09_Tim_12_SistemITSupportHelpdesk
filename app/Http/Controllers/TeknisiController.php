<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\LaporanMasalah;
use Illuminate\Http\Request;

class TeknisiController extends Controller
{
    public function index()
    {
        $teknisis = Teknisi::all();
        return view('admin.teknisi.index', compact('teknisis'));
    }

    public function create()
    {
        return view('admin.teknisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_teknisi'    => 'required|string|max:255',
            'keahlian'        => 'required|in:Hardware,Network,DB',
            'kontak_internal' => 'required|string|max:255',
            'ketersediaan'    => 'required|integer|min:1',
        ]);

        Teknisi::create($request->only('nama_teknisi', 'keahlian', 'kontak_internal', 'ketersediaan'));

        return redirect()->route('admin.teknisi.index')->with('success', 'Data teknisi berhasil disimpan.');
    }

    public function edit(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);
        return view('admin.teknisi.edit', compact('teknisi'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_teknisi'    => 'required|string|max:255',
            'keahlian'        => 'required|in:Hardware,Network,DB',
            'kontak_internal' => 'required|string|max:255',
            'ketersediaan'    => 'required|integer|min:1',
        ]);

        Teknisi::findOrFail($id)->update($request->only('nama_teknisi', 'keahlian', 'kontak_internal', 'ketersediaan'));

        return redirect()->route('admin.teknisi.index')->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        Teknisi::findOrFail($id)->delete();
        return redirect()->route('admin.teknisi.index')->with('success', 'Data teknisi berhasil dihapus.');
    }

    public function pilih(Request $request)
    {
        $laporanId = $request->query('laporan_id');
        $laporan   = LaporanMasalah::with('kategori')->findOrFail($laporanId);

        $kategori = $laporan->kategori->nama_kategori;
        $target   = (int) filter_var($laporan->kategori->prioritas, FILTER_SANITIZE_NUMBER_INT);

        $mappingKeahlian = [
            'Hardware' => 'Hardware',
            'Network'  => 'Network',
            'Software' => 'DB',
        ];

        $keahlian  = $mappingKeahlian[$kategori] ?? null;
        $teknisis  = Teknisi::where('keahlian', $keahlian)
                            ->where('ketersediaan', '<=', $target)
                            ->orderBy('ketersediaan', 'asc')
                            ->get();

        return view('teknisi.pilih', compact('laporan', 'teknisis', 'kategori', 'target'));
    }

    public function simpanPilihan(Request $request)
    {
        $request->validate([
            'teknisi_id'  => 'required|exists:teknisis,id',
            'laporan_id'  => 'required|exists:laporan_masalah,id',
            'kontak_user' => 'required|string|max:20',
        ]);

        $teknisi = Teknisi::findOrFail($request->teknisi_id);
        $laporan = LaporanMasalah::with('kategori')->findOrFail($request->laporan_id);

        $laporan->update([
            'teknisi_id'  => $teknisi->id,
            'kontak_user' => '+62' . $request->kontak_user,
            'status'      => 'Sedang Diproses',
        ]);

        $kategori = $laporan->kategori->nama_kategori;
        $target   = (int) filter_var($laporan->kategori->prioritas, FILTER_SANITIZE_NUMBER_INT);

        return view('teknisi.feedback', [
            'teknisi'     => $teknisi,
            'kontak_user' => $laporan->kontak_user,
            'kategori'    => $kategori,
            'target'      => $target,
        ]);
    }
}
