<?php

namespace App\Http\Controllers;

use App\Models\LaporanMasalah;
use App\Models\KategoriMasalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LaporanMasalahController extends Controller
{
    public function index(Request $request)
    {
        $totalLaporan = LaporanMasalah::count();
        $menunggu = LaporanMasalah::where('status', 'Menunggu')->count();
        $diproses = LaporanMasalah::where('status', 'Sedang Diproses')->count();
        $selesai = LaporanMasalah::where('status', 'Selesai')->count();

        $query = LaporanMasalah::with(['user', 'kategori'])->latest();

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })->orWhereHas('kategori', function ($q) use ($request) {
                $q->where('nama_kategori', 'like', '%' . $request->search . '%');
            })->orWhere('judul', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = $query->paginate(10)->withQueryString();

        return view('admin.laporan.index', compact(
            'laporan', 'totalLaporan', 'menunggu', 'diproses', 'selesai'
        ));
    }

    public function create()
    {
        $kategori = KategoriMasalah::all();
        return view('user.laporan.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_masalah_id' => 'required|exists:kategori_masalah,id',
            'deskripsi' => 'required|string|min:10',
            'kontak_user' => 'required|string|max:255',
        ]);

        $kategori = KategoriMasalah::findOrFail($request->kategori_masalah_id);

        $laporan = LaporanMasalah::create([
            'user_id' => Auth::id(),
            'kategori_masalah_id' => $request->kategori_masalah_id,
            'judul' => 'Laporan: ' . $kategori->nama_kategori,
            'deskripsi' => $request->deskripsi,
            'kontak_user' => $request->kontak_user,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('user.teknisi.pilih', ['laporan_id' => $laporan->id]);
    }

    public function edit($id)
    {
        $laporan = LaporanMasalah::with(['user', 'kategori'])->findOrFail($id);
        $kategori = KategoriMasalah::all();
        return view('admin.laporan.edit', compact('laporan', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_masalah_id' => 'required|exists:kategori_masalah,id',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:Menunggu,Sedang Diproses,Selesai',
        ]);

        LaporanMasalah::findOrFail($id)->update($request->only(
            'kategori_masalah_id', 'judul', 'deskripsi', 'status'
        ));

        return redirect()->route('admin.laporan.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        LaporanMasalah::findOrFail($id)->delete();
        return redirect()->route('admin.laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu,Sedang Diproses,Selesai',
        ]);

        LaporanMasalah::findOrFail($id)->update(['status' => $request->status]);

        return redirect()->route('admin.laporan.index')->with('success', 'Status laporan berhasil diperbarui.');
    }
}
