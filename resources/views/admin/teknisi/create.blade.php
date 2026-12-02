@extends('layouts.app')
@section('title', 'Tambah Teknisi')

@section('content')
<div class="form-container">
    <a href="{{ route('admin.teknisi.index') }}" class="back">← Kembali ke daftar teknisi</a>
    <h2>Form Tambah Data Teknisi</h2>

    <form action="{{ route('admin.teknisi.store') }}" method="POST" class="data-form">
        @csrf
        <label for="nama_teknisi">Nama Teknisi</label>
        <input type="text" name="nama_teknisi" id="nama_teknisi" value="{{ old('nama_teknisi') }}" placeholder="Nama lengkap teknisi" required>
        @error('nama_teknisi') <p class="form-error">{{ $message }}</p> @enderror

        <label for="keahlian">Keahlian</label>
        <select name="keahlian" id="keahlian" required>
            <option value="">Pilih Keahlian</option>
            <option value="Hardware" {{ old('keahlian') === 'Hardware' ? 'selected' : '' }}>Hardware</option>
            <option value="Network" {{ old('keahlian') === 'Network' ? 'selected' : '' }}>Network</option>
            <option value="DB" {{ old('keahlian') === 'DB' ? 'selected' : '' }}>Software / DB</option>
        </select>
        @error('keahlian') <p class="form-error">{{ $message }}</p> @enderror

        <label for="kontak_internal">Kontak Internal</label>
        <input type="text" name="kontak_internal" id="kontak_internal" value="{{ old('kontak_internal') }}" placeholder="No. telp internal / ext." required>
        @error('kontak_internal') <p class="form-error">{{ $message }}</p> @enderror

        <label for="ketersediaan">Ketersediaan (Jam)</label>
        <input type="number" name="ketersediaan" id="ketersediaan" value="{{ old('ketersediaan') }}" min="1" placeholder="Contoh: 6" required>
        @error('ketersediaan') <p class="form-error">{{ $message }}</p> @enderror

        <button type="submit" class="btn">Simpan Data Teknisi</button>
    </form>
</div>
@endsection
