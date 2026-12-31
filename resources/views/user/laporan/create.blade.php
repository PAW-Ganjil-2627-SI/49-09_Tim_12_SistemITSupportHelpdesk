@extends('layouts.app')
@section('title', 'Laporkan Masalah')

@section('content')

<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">

<div class="user-report-page report-create-page">

    {{-- Header halaman --}}
    <div class="user-report-header">
        <h2>Laporkan Masalah</h2>
        <p>
            Ceritakan kendala IT yang kamu alami agar tim IT Support
            dapat membantu.
        </p>
    </div>

    {{-- Panduan pengisian --}}
    <div class="report-guidance">

        <h3>Panduan Pengisian Laporan</h3>

        <ol>
            <li>Pilih kategori masalah yang paling sesuai.</li>
            <li>Pilih prioritas waktu penanganan yang kamu inginkan.</li>
            <li>Jelaskan kendala yang kamu alami secara jelas dan lengkap.</li>
            <li>Masukkan nomor kontak aktif yang dapat dihubungi.</li>
            <li>Pastikan seluruh informasi sudah benar sebelum mengirim laporan.</li>
        </ol>

    </div>

    {{-- Formulir laporan --}}
    <section class="report-create-card">

        @error('draft')
            <p class="form-error" role="alert">{{ $message }}</p>
        @enderror

        <form
            action="{{ route('user.laporan.store') }}"
            method="POST"
            class="user-report-form"
        >

            @csrf

            {{-- Kategori Masalah --}}
            <div class="form-group">

                <label for="kategori_masalah_id">
                    Kategori Masalah
                </label>

                <select
                    name="kategori_masalah_id"
                    id="kategori_masalah_id"
                    required
                >

                    <option value="">
                        Pilih kategori masalah
                    </option>

                    @foreach($kategori as $item)

                        <option
                            value="{{ $item->id }}"
                            @selected(old('kategori_masalah_id') == $item->id)
                        >
                            {{ $item->nama_kategori }}
                        </option>

                    @endforeach

                </select>

                @error('kategori_masalah_id')
                    <p class="form-error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Prioritas Penanganan --}}
            <div class="form-group">

                <label for="prioritas">
                    Prioritas Penanganan
                </label>

                <select
                    name="prioritas"
                    id="prioritas"
                    required
                >

                    <option value="">
                        Pilih prioritas penanganan
                    </option>

                    @foreach(['6 Jam', '24 Jam', '48 Jam'] as $prioritas)

                        <option
                            value="{{ $prioritas }}"
                            @selected(old('prioritas') === $prioritas)
                        >
                            {{ $prioritas }}
                        </option>

                    @endforeach

                </select>

                @error('prioritas')
                    <p class="form-error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Detail Masalah --}}
            <div class="form-group report-full-width">

                <label for="deskripsi">
                    Detail Masalah
                </label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    rows="5"
                    placeholder="Ceritakan kendala IT yang kamu alami secara lengkap..."
                    required
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="form-error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Kontak User --}}
            <div class="form-group report-full-width">

                <label for="kontak_user">
                    Kontak yang Bisa Dihubungi
                </label>

                <input
                    type="text"
                    name="kontak_user"
                    id="kontak_user"
                    value="{{ old('kontak_user') }}"
                    placeholder="Contoh: 081234567890"
                    inputmode="numeric"
                    maxlength="255"
                    required
                >

                @error('kontak_user')
                    <p class="form-error">{{ $message }}</p>
                @enderror

            </div>

            {{-- Tombol Kirim --}}
            <div class="report-submit">

                <button
                    type="submit"
                    class="btn btn-submit-report"
                >
                    Kirim Laporan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
