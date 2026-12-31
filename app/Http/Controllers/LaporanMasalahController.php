<?php

namespace App\Http\Controllers;

use App\Models\LaporanMasalah;
use App\Models\KategoriMasalah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LaporanMasalahController extends Controller
{
    // Daftar kategori masalah yang digunakan sistem
    private function daftarKategori()
    {
        return KategoriMasalah::whereIn('nama_kategori', [
            'Hardware',
            'Network',
            'Software'
        ])
        ->orderByRaw("FIELD(nama_kategori, 'Hardware', 'Network', 'Software')")
        ->get();
    }

    // Menampilkan seluruh laporan untuk admin
    public function index(Request $request)
    {
        $totalLaporan = LaporanMasalah::count();

        $onProgress = LaporanMasalah::where(
            'status',
            'On Progress'
        )->count();

        $selesai = LaporanMasalah::where(
            'status',
            'Selesai'
        )->count();

        $query = LaporanMasalah::with([
            'user',
            'kategori',
            'teknisi'
        ])->latest();

        // Pencarian laporan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($user) use ($search) {
                    $user->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('kategori', function ($kategori) use ($search) {
                    $kategori->where(
                        'nama_kategori',
                        'like',
                        "%{$search}%"
                    );
                })
                ->orWhere('judul', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $laporan = $query->paginate(10)->withQueryString();

        return view('admin.laporan.index', compact(
            'laporan',
            'totalLaporan',
            'onProgress',
            'selesai'
        ));
    }

    // Menampilkan formulir laporan untuk user
    public function create()
    {
        $kategori = $this->daftarKategori();

        return view('user.laporan.create', compact('kategori'));
    }

    // Menyimpan laporan baru
    public function store(Request $request)
    {
        $request->validate([
    'kategori_masalah_id' => [
        'required',
        Rule::exists('kategori_masalah', 'id')
            ->whereIn('nama_kategori', [
                'Hardware',
                'Network',
                'Software'
            ]),
    ],

    'prioritas' => [
        'required',
        Rule::in(['6 Jam', '24 Jam', '48 Jam']),
    ],

    'deskripsi' => 'required|string|min:10',

    'kontak_user' => [
        'bail',
        'required',
        'string',
        'regex:/^[0-9]+$/D',
        'min:10',
        'max:255',
    ],

], [
    'kategori_masalah_id.required' => 'Kategori masalah wajib dipilih.',
    'kategori_masalah_id.exists' => 'Kategori masalah tidak valid.',

    'prioritas.required' => 'Prioritas penanganan wajib dipilih.',
    'prioritas.in' => 'Prioritas penanganan tidak valid.',

    'deskripsi.required' => 'Detail masalah wajib diisi.',
    'deskripsi.min' => 'Detail masalah minimal 10 karakter.',

    'kontak_user.required' => 'Nomor kontak wajib diisi.',
    'kontak_user.regex' => 'Nomor kontak hanya boleh berisi angka.',
    'kontak_user.min' => 'Nomor kontak minimal 10 digit.',
    'kontak_user.max' => 'Nomor kontak melebihi batas karakter.',
]);

        // Membuat laporan baru dengan prioritas pilihan user
        $laporan = LaporanMasalah::create([
            'user_id' => Auth::id(),
            'kategori_masalah_id' => $kategori->id,
            'prioritas' => $request->prioritas,
            'judul' => 'Laporan: ' . $kategori->nama_kategori,
            'deskripsi' => $request->deskripsi,
            'kontak_user' => $request->kontak_user,
            'status' => 'On Progress',
        ]);

        // Setelah laporan dibuat, user diarahkan untuk memilih teknisi
        return redirect()->route(
            'user.teknisi.pilih',
            ['laporan_id' => $laporan->id]
        );
    }

    // Menampilkan halaman detail/edit laporan untuk admin
    public function edit($id)
    {
        $laporan = LaporanMasalah::with([
            'user',
            'kategori',
            'teknisi'
        ])->findOrFail($id);

        $kategori = $this->daftarKategori();

        return view('admin.laporan.edit', compact(
            'laporan',
            'kategori'
        ));
    }

    // Memperbarui informasi laporan oleh admin
    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_masalah_id' => [
                'required',
                Rule::exists('kategori_masalah', 'id')
                    ->whereIn('nama_kategori', [
                        'Hardware',
                        'Network',
                        'Software'
                    ]),
            ],
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'status' => 'required|in:On Progress,Selesai',
        ]);

        $laporan = LaporanMasalah::findOrFail($id);

        $laporan->update($request->only(
            'kategori_masalah_id',
            'judul',
            'deskripsi',
            'status'
        ));

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    // Menghapus laporan
    public function destroy($id)
    {
        LaporanMasalah::findOrFail($id)->delete();

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    // Mengubah status laporan oleh admin
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:On Progress,Selesai',
        ]);

        $laporan = LaporanMasalah::findOrFail($id);

        $laporan->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }
}
