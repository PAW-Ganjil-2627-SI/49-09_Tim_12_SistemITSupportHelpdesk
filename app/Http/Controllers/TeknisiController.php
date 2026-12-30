<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\LaporanMasalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeknisiController extends Controller
{
    // ADMIN - Menampilkan data teknisi
    public function index()
    {
        $teknisis = Teknisi::all();

        return view('admin.teknisi.index', compact('teknisis'));
    }

    // ADMIN - Menampilkan form tambah
    public function create()
    {
        return view('admin.teknisi.create');
    }

    // ADMIN - Menyimpan data teknisi
    public function store(Request $request)
    {
        $data = $this->validasiTeknisi($request);

        Teknisi::create($data);

        return redirect()
            ->route('admin.teknisi.index')
            ->with('success', 'Data teknisi berhasil disimpan.');
    }

    // ADMIN - Menampilkan form edit
    public function edit(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        return view('admin.teknisi.edit', compact('teknisi'));
    }

    // ADMIN - Memperbarui data teknisi
    public function update(Request $request, string $id)
    {
        $data = $this->validasiTeknisi($request);
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->update($data);

        return redirect()
            ->route('admin.teknisi.index')
            ->with('success', 'Data teknisi berhasil diperbarui.');
    }

    // ADMIN - Menghapus data teknisi
    public function destroy(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);
        $teknisi->delete();

        return redirect()
            ->route('admin.teknisi.index')
            ->with('success', 'Data teknisi berhasil dihapus.');
    }

    // USER - Menampilkan pilihan teknisi
    public function pilih(Request $request)
    {
        $request->validate([
            'laporan_id' => 'required|integer|exists:laporan_masalah,id',
        ]);

        $laporan = LaporanMasalah::with('kategori')
            ->where('id', $request->query('laporan_id'))
            ->where('user_id', Auth::id())
            ->firstOrFail();

        [$kategori, $target, $keahlian, $durasiDiizinkan] =
            $this->kriteriaTeknisi($laporan);

        $teknisis = Teknisi::where('keahlian', $keahlian)
            ->whereIn('ketersediaan', $durasiDiizinkan)
            ->orderBy('ketersediaan', 'asc')
            ->get();

        return view('teknisi.pilih', compact(
            'laporan',
            'teknisis',
            'kategori',
            'target'
        ));
    }

    // USER - Menyimpan teknisi pilihan
    public function simpanPilihan(Request $request)
    {
        $request->validate([
            'teknisi_id' => 'required|exists:teknisis,id',
            'laporan_id' => 'required|exists:laporan_masalah,id',
        ]);

        $laporan = LaporanMasalah::with('kategori')
            ->where('id', $request->laporan_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        [$kategori, $target, $keahlian, $durasiDiizinkan] =
            $this->kriteriaTeknisi($laporan);

        $teknisi = Teknisi::where('id', $request->teknisi_id)
            ->where('keahlian', $keahlian)
            ->whereIn('ketersediaan', $durasiDiizinkan)
            ->firstOrFail();

        $laporan->update([
            'teknisi_id' => $teknisi->id,
        ]);

        return view('teknisi.feedback', [
            'teknisi'     => $teknisi,
            'kontak_user' => $laporan->kontak_user,
            'kategori'    => $kategori,
            'target'      => $target,
        ]);
    }

    // Validasi data tambah dan edit teknisi
    private function validasiTeknisi(Request $request)
    {
        return $request->validate([
            'nama_teknisi'    => 'required|string|max:255',
            'keahlian'        => 'required|in:Hardware,Network,DB',
            'kontak_internal' => 'bail|required|string|regex:/^[0-9]+$/D|min:10|max:255',
            'ketersediaan'    => 'required|integer|in:6,24,48',
        ], [
            'kontak_internal.regex' => 'Kontak hanya boleh berisi angka.',
            'kontak_internal.min'   => 'Kontak harus terdiri dari minimal 10 digit.',
        ]);
    }

    // Menentukan kriteria teknisi berdasarkan laporan
    private function kriteriaTeknisi($laporan)
    {
        $kategori = $laporan->kategori->nama_kategori;

        $target = (int) filter_var(
            $laporan->prioritas,
            FILTER_SANITIZE_NUMBER_INT
        );

        $mappingKeahlian = [
            'Hardware' => 'Hardware',
            'Network'  => 'Network',
            'Software' => 'DB',
        ];

        $keahlian = $mappingKeahlian[$kategori] ?? null;

        if (!$keahlian) {
            abort(422, 'Kategori masalah tidak memiliki pemetaan teknisi.');
        }

        $durasiDiizinkan = match ($target) {
            6       => [6],
            24      => [6, 24],
            48      => [6, 24, 48],
            default => [],
        };

        return [$kategori, $target, $keahlian, $durasiDiizinkan];
    }
}