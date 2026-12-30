@extends('layouts.app')
@section('title', 'Laporan Berhasil Dikirim')

@section('content')

<link rel="stylesheet" href="{{ asset('css/teknisi.css') }}">

<div class="technician-feedback-page">

    <section class="technician-feedback-card">

        {{-- Status Keberhasilan --}}
        <div class="technician-feedback-header">

            <div class="technician-feedback-icon" aria-hidden="true">
                &#10003;
            </div>

            <div>
                <h2>Permintaan Berhasil Dikirim!</h2>

                <p>Teknisi telah dipilih dan akan segera menghubungimu.</p>
            </div>

        </div>

        {{-- Ringkasan Permintaan --}}
        <div class="technician-feedback-summary">

            <h3>Ringkasan Permintaan</h3>

            <div class="technician-feedback-row">
                <span>Kategori Masalah</span>
                <strong>{{ $kategori }}</strong>
            </div>

            <div class="technician-feedback-row">
                <span>Prioritas Penanganan</span>
                <strong>{{ $target }} Jam</strong>
            </div>

            <div class="technician-feedback-row">
                <span>Nama Teknisi</span>
                <strong>{{ $teknisi->nama_teknisi }}</strong>
            </div>

            <div class="technician-feedback-row">

                <span>Keahlian</span>

                <strong>
                    {{ $teknisi->keahlian === 'DB' ? 'Software / DB' : $teknisi->keahlian }}
                </strong>

            </div>

            <div class="technician-feedback-row">
                <span>Kontak Teknisi</span>
                <strong>{{ $teknisi->kontak_internal }}</strong>
            </div>

            <div class="technician-feedback-row">
                <span>Kontak Anda</span>
                <strong>{{ $kontak_user }}</strong>
            </div>

        </div>

        {{-- Tombol Selesai --}}
        <div class="technician-feedback-actions">

            <a href="{{ route('user.dashboard') }}" class="btn">
                Selesai
            </a>

        </div>

    </section>

</div>

@endsection