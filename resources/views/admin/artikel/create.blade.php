@extends('layouts.app')
@section('title', 'Tambah Panduan')

@section('content')

<div class="guide-form-page">

    <div class="guide-form-header">
        <a href="{{ route('admin.artikel.index') }}" class="back">
            ← Kembali ke Daftar Panduan
        </a>

        <h2>Tambah Panduan IT Support</h2>
        <p>Tambahkan panduan troubleshooting agar pengguna dapat mengatasi kendala IT secara mandiri.</p>
    </div>

    <section class="panel guide-form-card">

        <form action="{{ route('admin.artikel.store') }}" method="POST" class="data-form">
            @csrf

            <div class="form-group">
                <label for="kategori">Kategori Panduan</label>

                <select name="kategori" id="kategori" required>
                    <option value="">Pilih kategori</option>

                    @foreach(['HARDWARE', 'NETWORK', 'SOFTWARE'] as $k)
                        <option value="{{ $k }}" {{ old('kategori') === $k ? 'selected' : '' }}>
                            {{ $k }}
                        </option>
                    @endforeach
                </select>

                @error('kategori')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="judul">Judul Panduan</label>

                <input
                    type="text"
                    name="judul"
                    id="judul"
                    value="{{ old('judul') }}"
                    placeholder="Contoh: Cara Mengatasi WiFi Tidak Terhubung"
                    maxlength="255"
                    required
                >

                @error('judul')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Panduan</label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    rows="3"
                    placeholder="Tuliskan penjelasan singkat mengenai masalah dan tujuan panduan ini..."
                    required
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="langkah">Langkah Penyelesaian</label>

                <textarea
                    name="langkah"
                    id="langkah"
                    rows="8"
                    placeholder="Tuliskan langkah penyelesaian secara berurutan..."
                    required
                >{{ old('langkah') }}</textarea>

                @error('langkah')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="guide-form-actions">
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn">
                    Simpan Panduan
                </button>
            </div>

        </form>

    </section>

</div>

@endsection
