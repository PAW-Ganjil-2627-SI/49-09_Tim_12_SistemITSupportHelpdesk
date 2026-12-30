@extends('layouts.app')
@section('title', 'Pilih Teknisi')

@section('content')

<link rel="stylesheet" href="{{ asset('css/teknisi.css') }}">

<div class="technician-page technician-choice-page">

    {{-- Header dan Breadcrumb --}}
    <div class="technician-header">

        <nav class="technician-breadcrumb" aria-label="Breadcrumb">

            <a href="{{ route('user.laporan.create') }}">
                Laporkan Masalah
            </a>

            <span aria-hidden="true">&gt;</span>

            <span aria-current="page">Pilih Teknisi</span>

        </nav>

        <h2>Pilih Teknisi</h2>

        <p>Pilih teknisi yang sesuai dengan kebutuhan laporanmu.</p>

    </div>

    <section class="technician-choice-panel">

        {{-- Informasi Laporan --}}
        <div class="technician-report-info">

            <div>
                <p>Kategori Masalah</p>
                <strong>{{ $kategori }}</strong>
            </div>

            <div>
                <p>Prioritas Penanganan</p>
                <strong>{{ $target }} Jam</strong>
            </div>

        </div>

        @if($teknisis->count() > 0)

            {{-- Header Daftar Teknisi --}}
            <div class="technician-choice-header">

                <h3>Teknisi Tersedia</h3>

                <p>
                    {{ $teknisis->count() }} teknisi sesuai dengan kebutuhan laporanmu
                </p>

            </div>

            {{-- Form Pilih Teknisi --}}
            <form action="{{ route('user.teknisi.pilih.store') }}" method="POST">

                @csrf

                <input
                    type="hidden"
                    name="laporan_id"
                    value="{{ $laporan->id }}"
                >

                <div class="technician-choice-list">

                    @foreach($teknisis as $t)

                        <label class="technician-choice-option">

                            <input
                                type="radio"
                                name="teknisi_id"
                                value="{{ $t->id }}"
                                {{ old('teknisi_id') == $t->id ? 'checked' : '' }}
                                required
                            >

                            <div class="technician-choice-detail">

                                <strong>
                                    {{ $t->nama_teknisi }}
                                </strong>

                                <p>
                                    Ketersediaan: {{ $t->ketersediaan }} Jam
                                </p>

                            </div>

                            <span class="technician-skill skill-{{ strtolower($t->keahlian) }}">

                                {{ $t->keahlian === 'DB' ? 'Software / DB' : $t->keahlian }}

                            </span>

                        </label>

                    @endforeach

                </div>

                @error('teknisi_id')
                    <p class="technician-choice-error">
                        {{ $message }}
                    </p>
                @enderror

                {{-- Tombol Konfirmasi --}}
                <div class="technician-choice-actions">

                    <button type="submit" class="btn">
                        Konfirmasi Pilihan
                    </button>

                </div>

            </form>

        @else

            {{-- Jika Tidak Ada Teknisi --}}
            <div class="technician-choice-empty">

                <h3>Teknisi Belum Tersedia</h3>

                <p>
                    Tidak ada teknisi {{ $kategori }}
                    yang tersedia untuk prioritas {{ $target }} jam.
                </p>

                <a href="{{ route('user.laporan.create') }}" class="btn">
                    Kembali
                </a>

            </div>

        @endif

    </section>

</div>

@endsection