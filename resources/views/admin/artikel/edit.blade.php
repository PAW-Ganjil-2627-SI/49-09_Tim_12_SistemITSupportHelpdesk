@extends('layouts.app')
@section('title', 'Edit Artikel')

@section('content')
<div class="form-container">
    <a href="{{ route('admin.dashboard') }}" class="back">← Kembali ke daftar</a>
    <h2>Form Edit Artikel</h2>

    <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" class="data-form">
        @csrf @method('PUT')
        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori" required>
            @foreach(['NETWORK', 'HARDWARE', 'SOFTWARE', 'ACCOUNT'] as $k)
                <option value="{{ $k }}" {{ old('kategori', $artikel->kategori) === $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>

        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" value="{{ old('judul', $artikel->judul) }}" required>

        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="3" required>{{ old('deskripsi', $artikel->deskripsi) }}</textarea>

        <label for="langkah">Langkah Penyelesaian</label>
        <textarea name="langkah" id="langkah" rows="6" required>{{ old('langkah', $artikel->langkah) }}</textarea>

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</div>
@endsection
