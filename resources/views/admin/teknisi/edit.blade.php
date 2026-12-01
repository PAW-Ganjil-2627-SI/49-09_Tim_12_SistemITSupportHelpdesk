@extends('layouts.app')
@section('title', 'Edit Teknisi')

@section('content')

<div class="technician-form-page">

    <div class="technician-form-header">
        <a href="{{ route('admin.teknisi.index') }}" class="back">
            ← Kembali ke Data Teknisi
        </a>

        <h2>Edit Data Teknisi</h2>
        <p>Perbarui informasi teknisi yang telah terdaftar dalam sistem IT Support.</p>
    </div>

    <section class="technician-form-card">

        <div class="technician-form-card-header">
            <h3>Informasi Teknisi</h3>
            <p>Silakan periksa dan sesuaikan informasi teknisi berikut.</p>
        </div>

        <form action="{{ route('admin.teknisi.update', $teknisi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_teknisi">Nama Teknisi</label>
                <input
                    type="text"
                    name="nama_teknisi"
                    id="nama_teknisi"
                    value="{{ old('nama_teknisi', $teknisi->nama_teknisi) }}"
                    placeholder="Masukkan nama lengkap teknisi"
                    maxlength="255"
                    required
                >
                @error('nama_teknisi')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="keahlian">Keahlian</label>
                <select name="keahlian" id="keahlian" required>
                    <option value="">Pilih keahlian teknisi</option>

                    <option value="Hardware" {{ old('keahlian', $teknisi->keahlian) === 'Hardware' ? 'selected' : '' }}>
                        Hardware
                    </option>

                    <option value="Network" {{ old('keahlian', $teknisi->keahlian) === 'Network' ? 'selected' : '' }}>
                        Network
                    </option>

                    <option value="DB" {{ old('keahlian', $teknisi->keahlian) === 'DB' ? 'selected' : '' }}>
                        Software / DB
                    </option>
                </select>
                @error('keahlian')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="kontak_internal">Kontak Internal</label>
                <input
                    type="text"
                    name="kontak_internal"
                    id="kontak_internal"
                    value="{{ old('kontak_internal', $teknisi->kontak_internal) }}"
                    placeholder="Contoh: 081234567890 atau Ext. 123"
                    maxlength="255"
                    required
                >
                @error('kontak_internal')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="ketersediaan">Ketersediaan Teknisi</label>
                <select name="ketersediaan" id="ketersediaan" required>
                    <option value="">Pilih durasi ketersediaan</option>

                    <option value="6" {{ old('ketersediaan', $teknisi->ketersediaan) == '6' ? 'selected' : '' }}>
                        6 Jam
                    </option>

                    <option value="24" {{ old('ketersediaan', $teknisi->ketersediaan) == '24' ? 'selected' : '' }}>
                        24 Jam
                    </option>

                    <option value="48" {{ old('ketersediaan', $teknisi->ketersediaan) == '48' ? 'selected' : '' }}>
                        48 Jam
                    </option>
                </select>
                @error('ketersediaan')
                    <p class="form-error">{{ $message }}</p>
                @enderror

                <small class="form-hint">
                    Pilih durasi ketersediaan teknisi sesuai kapasitas pengerjaannya.
                </small>
            </div>

            <div class="technician-form-actions">
                <a href="{{ route('admin.teknisi.index') }}" class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </section>

</div>

@endsection
