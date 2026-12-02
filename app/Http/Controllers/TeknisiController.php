<?php

namespace App\Http\Controllers;

use App\Models\Teknisi;
use App\Models\LaporanMasalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeknisiController extends Controller
{
    // ADMIN - MENAMPILKAN SELURUH DATA TEKNISI
    public function index()
    {
        $teknisis = Teknisi::all();

        return view('admin.teknisi.index', compact('teknisis'));
    }

    // ADMIN - MENAMPILKAN FORM TAMBAH TEKNISI
    public function create()
    {
        return view('admin.teknisi.create');
    }

    // ADMIN - MENYIMPAN DATA TEKNISI
    public function store(Request $request)
    {
        $request->validate([
            'nama_teknisi'    => 'required|string|max:255',
            'keahlian'        => 'required|in:Hardware,Network,DB',
            'kontak_internal' => 'required|string|max:255',
            'ketersediaan'    => 'required|integer|in:6,24,48',
        ]);

        Teknisi::create($request->only(
            'nama_teknisi',
            'keahlian',
            'kontak_internal',
            'ketersediaan'
        ));

        return redirect()
            ->route('admin.teknisi.index')
            ->with('success', 'Data teknisi berhasil disimpan.');
    }

    // ADMIN - MENAMPILKAN FORM EDIT TEKNISI
    public function edit(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        return view('admin.teknisi.edit', compact('teknisi'));
    }

    // ADMIN - MEMPERBARUI DATA TEKNISI
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_teknisi'    => 'required|string|max:255',
            'keahlian'        => 'required|in:Hardware,Network,DB',
            'kontak_internal' => 'required|string|max:255',
            'ketersediaan'    => 'required|integer|in:6,24,48',
        ]);

        $teknisi = Teknisi::findOrFail($id);

        $teknisi->update($request->only(
            'nama_teknisi',
            'keahlian',
            'kontak_internal',
            'ketersediaan'
        ));

        return redirect()
            ->route('admin.teknisi.index')
            ->with('success', 'Data teknisi berhasil diperbarui.');
    }

    // ADMIN - MENGHAPUS DATA TEKNISI
    public function destroy(string $id)
    {
        $teknisi = Teknisi::findOrFail($id);

        $teknisi->delete();

        return redirect()
            ->route('admin.teknisi.index')
            ->with('success', 'Data teknisi berhasil dihapus.');
    }

    // USER - MEMILIH TEKNISI SESUAI LAPORAN
    public function pilih(Request $request)
    {
        $request->validate([
            'laporan_id' => 'required|integer|exists:laporan_masalah,id',
        ]);

        // Mengambil laporan milik user yang sedang login
        $laporan = LaporanMasalah::with('kategori')
            ->where('id', $request->query('laporan_id'))
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori = $laporan->kategori->nama_kategori;

        // Mengambil prioritas yang dipilih user
        // Contoh: "24 Jam" menjadi 24
        $target = (int) filter_var(
            $laporan->prioritas,
            FILTER_SANITIZE_NUMBER_INT
        );

        // Pemetaan kategori dengan keahlian teknisi
        $mappingKeahlian = [
            'Hardware' => 'Hardware',
            'Network'  => 'Network',
            'Software' => 'DB',
        ];

        $keahlian = $mappingKeahlian[$kategori] ?? null;

        if (!$keahlian) {
            abort(422, 'Kategori masalah tidak memiliki pemetaan teknisi.');
        }

        // Menentukan ketersediaan teknisi berdasarkan prioritas
        $durasiDiizinkan = match ($target) {
            6       => [6],
            24      => [6, 24],
            48      => [6, 24, 48],
            default => [],
        };

        // Mencari teknisi sesuai keahlian dan ketersediaan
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

    // USER - MENYIMPAN TEKNISI PILIHAN
    public function simpanPilihan(Request $request)
    {
        // Kontak tidak perlu diminta lagi karena sudah ada di laporan
        $request->validate([
            'teknisi_id' => 'required|exists:teknisis,id',
            'laporan_id' => 'required|exists:laporan_masalah,id',
        ]);

        // Memastikan laporan benar-benar milik user login
        $laporan = LaporanMasalah::with('kategori')
            ->where('id', $request->laporan_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $kategori = $laporan->kategori->nama_kategori;

        // Pemetaan kategori dengan keahlian teknisi
        $mappingKeahlian = [
            'Hardware' => 'Hardware',
            'Network'  => 'Network',
            'Software' => 'DB',
        ];

        $keahlian = $mappingKeahlian[$kategori] ?? null;

        if (!$keahlian) {
            abort(422, 'Kategori masalah tidak memiliki pemetaan teknisi.');
        }

        // Mengambil prioritas dari laporan
        $target = (int) filter_var(
            $laporan->prioritas,
            FILTER_SANITIZE_NUMBER_INT
        );

        // Aturan ketersediaan teknisi
        $durasiDiizinkan = match ($target) {
            6       => [6],
            24      => [6, 24],
            48      => [6, 24, 48],
            default => [],
        };

        // Memastikan teknisi pilihan benar-benar sesuai
        $teknisi = Teknisi::where('id', $request->teknisi_id)
            ->where('keahlian', $keahlian)
            ->whereIn('ketersediaan', $durasiDiizinkan)
            ->firstOrFail();

        // Menyimpan teknisi pilihan
        // Kontak tetap menggunakan kontak dari formulir laporan
        // Status laporan tidak diubah
        $laporan->update([
            'teknisi_id' => $teknisi->id,
        ]);

        // Menampilkan halaman konfirmasi pilihan teknisi
        return view('teknisi.feedback', [
            'teknisi'     => $teknisi,
            'kontak_user' => $laporan->kontak_user,
            'kategori'    => $kategori,
            'target'      => $target,
        ]);
    }
}
