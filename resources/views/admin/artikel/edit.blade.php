@extends('layouts.app')
@section('title', 'Edit Panduan')

@section('content')

<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">

<div class="guide-form-page guide-admin-form">

    {{-- Header dan Breadcrumb --}}
    <div class="guide-form-header">
        <nav class="guide-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('admin.artikel.index') }}">Kelola Panduan</a>
            <span aria-hidden="true">&gt;</span>
            <span aria-current="page">Edit Panduan</span>
        </nav>

        <h2>Edit Panduan</h2>
        <p>Perbarui informasi panduan yang telah terdaftar dalam sistem.</p>
    </div>

    {{-- Form Edit Panduan --}}
    <section class="panel guide-form-card">

        <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" class="data-form">
            @csrf
            @method('PUT')

            {{-- Kategori --}}
            <div class="form-group">
                <label for="kategori">Kategori Panduan</label>

                <select name="kategori" id="kategori" required>
                    <option value="">Pilih kategori panduan</option>

                    @foreach (['HARDWARE', 'NETWORK', 'SOFTWARE', 'ACCOUNT'] as $kategori)
                        <option value="{{ $kategori }}"
                            @selected(old('kategori', $artikel->kategori) === $kategori)>
                            {{ ucfirst(strtolower($kategori)) }}
                        </option>
                    @endforeach
                </select>

                @error('kategori')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Judul --}}
            <div class="form-group">
                <label for="judul">Judul Panduan</label>

                <input type="text"
                    name="judul"
                    id="judul"
                    value="{{ old('judul', $artikel->judul) }}"
                    placeholder="Contoh: Cara Mengatasi WiFi Tidak Terhubung"
                    maxlength="255"
                    required>

                @error('judul')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="form-group">
                <label for="deskripsi">Deskripsi Panduan</label>

                <textarea name="deskripsi"
                        id="deskripsi"
                        rows="3"
                        placeholder="Masukkan deskripsi singkat panduan"
                        required>{{ old('deskripsi', $artikel->deskripsi) }}</textarea>

                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Langkah Penyelesaian --}}
            <div class="form-group">
                <label for="langkah">Langkah Penyelesaian</label>

                <textarea name="langkah"
                        id="langkah"
                        rows="8"
                        placeholder="Tuliskan langkah penyelesaian secara berurutan"
                        required>{{ old('langkah', $artikel->langkah) }}</textarea>

                @error('langkah')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="guide-form-actions">

                <a href="{{ route('admin.artikel.index') }}" class="btn guide-cancel-btn">
                    Batal
                </a>

                <button type="submit" class="btn guide-save-btn">
                    Simpan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection