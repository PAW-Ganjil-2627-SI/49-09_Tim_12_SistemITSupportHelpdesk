@extends('layouts.app')
@section('title', 'Edit Teknisi')

@section('content')
<div class="form-container">
    <a href="{{ route('admin.teknisi.index') }}" class="back">← Kembali ke daftar teknisi</a>
    <h2>Form Edit Data Teknisi</h2>

    <form action="{{ route('admin.teknisi.update', $teknisi->id) }}" method="POST" class="data-form">
        @csrf @method('PUT')

        <label for="nama_teknisi">Nama Teknisi</label>
        <input type="text" name="nama_teknisi" id="nama_teknisi" value="{{ old('nama_teknisi', $teknisi->nama_teknisi) }}" required>

        <label for="keahlian">Keahlian</label>
        <select name="keahlian" id="keahlian" required>
            <option value="Hardware" {{ old('keahlian', $teknisi->keahlian) === 'Hardware' ? 'selected' : '' }}>Hardware</option>
            <option value="Network"  {{ old('keahlian', $teknisi->keahlian) === 'Network'  ? 'selected' : '' }}>Network</option>
            <option value="DB"       {{ old('keahlian', $teknisi->keahlian) === 'DB'       ? 'selected' : '' }}>Software / DB</option>
        </select>

        <label for="kontak_internal">Kontak Internal</label>
        <input type="text" name="kontak_internal" id="kontak_internal" value="{{ old('kontak_internal', $teknisi->kontak_internal) }}" required>

        <label for="ketersediaan">Ketersediaan (Jam)</label>
        <input type="number" name="ketersediaan" id="ketersediaan" value="{{ old('ketersediaan', $teknisi->ketersediaan) }}" min="1" required>

        <button type="submit" class="btn">Simpan Perubahan</button>
    </form>
</div>
@endsection
