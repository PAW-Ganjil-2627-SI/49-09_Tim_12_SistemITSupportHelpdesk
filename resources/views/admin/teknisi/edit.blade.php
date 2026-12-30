@extends('layouts.app')
@section('title', 'Edit Teknisi')

@section('content')

<link rel="stylesheet" href="{{ asset('css/teknisi.css') }}">

<div class="technician-form-page">

    {{-- Header dan Breadcrumb --}}
    <div class="technician-form-header">

        <nav class="technician-breadcrumb" aria-label="Breadcrumb">

            <a href="{{ route('admin.teknisi.index') }}">
                Data Teknisi
            </a>

            <span aria-hidden="true">&gt;</span>

            <span aria-current="page">Edit Teknisi</span>

        </nav>

        <h2>Edit Teknisi</h2>

        <p>Perbarui informasi teknisi yang telah terdaftar dalam sistem.</p>

    </div>

    {{-- Form Edit Teknisi --}}
    <section class="technician-form-card">

        <form action="{{ route('admin.teknisi.update', $teknisi->id) }}" method="POST">

            @csrf
            @method('PUT')

            {{-- Nama Teknisi --}}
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

            {{-- Keahlian --}}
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

            {{-- Kontak Internal --}}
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

            {{-- Ketersediaan Teknisi --}}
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
                    Pilih durasi sesuai kapasitas pengerjaan teknisi.
                </small>

            </div>

            {{-- Tombol Aksi --}}
            <div class="technician-form-actions">

                <a href="{{ route('admin.teknisi.index') }}"
                   class="btn btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn">
                    Simpan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection