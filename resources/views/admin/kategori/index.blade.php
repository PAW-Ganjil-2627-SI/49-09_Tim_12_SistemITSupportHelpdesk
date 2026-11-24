@extends('layouts.app')
@section('title', 'Manajemen Kategori Masalah')

@section('content')

<div class="top-actions">
    <h2>🏷️ Kategori Masalah IT</h2>
</div>

<div class="page-grid-2col">

    <section class="panel">
        <div class="table-header">
            <h3>{{ $kategoriEdit ? 'Edit Kategori' : 'Tambah Kategori' }}</h3>
        </div>
        <form action="{{ route('admin.kategori.store') }}" method="POST" class="data-form">
            @csrf
            @if($kategoriEdit)
                <input type="hidden" name="id" value="{{ $kategoriEdit->id }}">
            @endif

            <label for="nama">Nama Kategori</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $kategoriEdit?->nama_kategori) }}" placeholder="Contoh: Hardware" required>
            @error('nama') <p class="form-error">{{ $message }}</p> @enderror

            <label for="deskripsi">Deskripsi</label>
            <input type="text" name="deskripsi" id="deskripsi" value="{{ old('deskripsi', $kategoriEdit?->deskripsi) }}" placeholder="Deskripsi singkat" required>
            @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror

            <label for="prioritas">Prioritas Waktu</label>
            <select name="prioritas" id="prioritas" required>
                @foreach(['6 Jam', '24 Jam', '48 Jam'] as $p)
                    <option value="{{ $p }}" {{ old('prioritas', $kategoriEdit?->prioritas) === $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>
            @error('prioritas') <p class="form-error">{{ $message }}</p> @enderror

            <div style="display:flex; gap:8px; margin-top:8px;">
                <button type="submit" class="btn">{{ $kategoriEdit ? 'Perbarui' : 'Simpan' }}</button>
                @if($kategoriEdit)
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
                @endif
            </div>
        </form>
    </section>

    <section class="panel">
        <div class="table-header">
            <h3>Daftar Kategori ({{ $daftarKategori->count() }})</h3>
            <form method="GET" action="{{ route('admin.kategori.index') }}" class="filter-inline">
                <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari kategori...">
                <button type="submit" class="btn btn-sm">Cari</button>
            </form>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Prioritas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarKategori as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $kategori->nama_kategori }}</strong></td>
                            <td>{{ $kategori->deskripsi }}</td>
                            <td>
                                <span class="priority priority-{{ strtolower(str_replace(' ', '-', $kategori->prioritas)) }}">
                                    {{ $kategori->prioritas }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.kategori.index', ['edit' => $kategori->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">Tidak ada kategori.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
