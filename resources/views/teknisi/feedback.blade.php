@extends('layouts.app')
@section('title', 'Laporan Berhasil Dikirim')

@section('content')

<div class="feedback-wrapper">
    <div class="feedback-icon-wrap">
        <i class="fa-solid fa-circle-check"></i>
    </div>

    <h2>Permintaan Berhasil Dikirim!</h2>

    <p class="feedback-subtitle">
        Teknisi telah dipilih dan akan segera menghubungi Anda.
    </p>

    <div class="feedback-card">
        <div class="feedback-row">
            <span>Kategori Masalah</span>
            <strong>{{ $kategori }}</strong>
        </div>

        <div class="feedback-row">
            <span>Prioritas Penanganan</span>
            <strong>{{ $target }} Jam</strong>
        </div>

        <div class="feedback-row">
            <span>Nama Teknisi</span>
            <strong>{{ $teknisi->nama_teknisi }}</strong>
        </div>

        <div class="feedback-row">
            <span>Keahlian</span>
            <strong>
                {{ $teknisi->keahlian === 'DB' ? 'Software / DB' : $teknisi->keahlian }}
            </strong>
        </div>

        <div class="feedback-row">
            <span>Kontak Teknisi</span>
            <strong>{{ $teknisi->kontak_internal }}</strong>
        </div>

        <div class="feedback-row">
            <span>Kontak Anda</span>
            <strong>{{ $kontak_user }}</strong>
        </div>
    </div>

    <a href="{{ route('user.dashboard') }}" class="btn" style="margin-top:20px;">
        Kembali ke Dashboard
    </a>
</div>

@endsection
