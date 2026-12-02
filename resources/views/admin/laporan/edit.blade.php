@extends('layouts.app')
@section('title', 'Edit Laporan')

@section('content')
<div class="form-container">
    <a href="{{ route('admin.laporan.index') }}" class="back">← Kembali ke daftar laporan</a>
    <h2>Edit Laporan Masalah</h2>

    <form action="{{ route('admin.laporan.update', $laporan->id) }}" method="POST" class="data-form">
        @csrf @method('PUT')

        <label>Pelapor</label>
        <input type="text" value="{{ $laporan->user?->name }}" disabled>

        <label for="kategori_masalah_id">Kategori</label>
        <select name="kategori_masalah_id" id="kategori_masalah_id" required>
            @foreach($kategori as $k)
                <option value="{{ $k->id }}" {{ $laporan->kategori_masalah_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>

        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" value="{{ old('judul', $laporan->judul) }}" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="5" required>{{ old('deskripsi', $laporan->deskripsi) }}</textarea>

        <label for="status">Status</label>
        <select name="status" id="status" required>
            @foreach(['Menunggu', 'Sedang Diproses', 'Selesai'] as $s)
                <option value="{{ $s }}" {{ old('status', $laporan->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</div>
@endsection
