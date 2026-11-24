@extends('layouts.app')
@section('title', 'Tambah Artikel')

@section('content')
<div class="form-container">
    <a href="{{ route('admin.dashboard') }}" class="back">← Kembali ke daftar</a>
    <h2>Form Tambah Artikel Knowledge Base</h2>

    <form action="{{ route('admin.artikel.store') }}" method="POST" class="data-form">
        @csrf
        <label for="kategori">Kategori</label>
        <select name="kategori" id="kategori" required>
            @foreach(['NETWORK', 'HARDWARE', 'SOFTWARE', 'ACCOUNT'] as $k)
                <option value="{{ $k }}" {{ old('kategori') === $k ? 'selected' : '' }}>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori') <p class="form-error">{{ $message }}</p> @enderror

        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required>
        @error('judul') <p class="form-error">{{ $message }}</p> @enderror

        <label for="deskripsi">Deskripsi</label>
        <textarea name="deskripsi" id="deskripsi" rows="3" required>{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <p class="form-error">{{ $message }}</p> @enderror

        <label for="langkah">Langkah Penyelesaian</label>
        <textarea name="langkah" id="langkah" rows="6" required>{{ old('langkah') }}</textarea>
        @error('langkah') <p class="form-error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Simpan Artikel</button>
    </form>
</div>
@endsection
