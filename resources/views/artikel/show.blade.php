@extends('layouts.app')
@section('title', $artikel->judul)

@section('content')

@php
    $kategori = strtoupper(trim($artikel->kategori));

    $icon = match($kategori) {
        'NETWORK'  => 'fa-wifi',
        'HARDWARE' => 'fa-laptop',
        'SOFTWARE' => 'fa-gear',
        default    => 'fa-book-open',
    };

    $backUrl = auth()->user()->role === 'admin'
        ? route('admin.artikel.index')
        : route('user.artikel.index');
@endphp

<div class="article-detail-wrapper">

    <a href="{{ $backUrl }}" class="article-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Daftar Panduan
    </a>

    <article class="article-detail-card">

        {{-- Informasi Panduan --}}
        <div class="article-detail-header">

            <div class="article-category-icon">
                <i class="fa-solid {{ $icon }}"></i>
            </div>

            <span class="badge badge-{{ strtolower($kategori) }}">
                {{ $kategori }}
            </span>

            <h1>{{ $artikel->judul }}</h1>

            <p class="article-description">
                {{ $artikel->deskripsi }}
            </p>

        </div>

        <div class="article-divider"></div>

        {{-- Langkah Penyelesaian --}}
        <section class="article-steps">

            <div class="article-section-heading">

                <div class="article-section-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div>
                    <h2>Langkah Penyelesaian</h2>
                    <p>Ikuti panduan berikut untuk mengatasi masalah secara bertahap.</p>
                </div>

            </div>

            <div class="article-steps-content">
                {!! nl2br(e($artikel->langkah)) !!}
            </div>

        </section>

        {{-- Catatan Bantuan --}}
        <div class="article-tip-box">

            <div class="article-tip-icon">
                <i class="fa-solid fa-lightbulb"></i>
            </div>

            <div>
                <h3>Catatan Bantuan</h3>
                <p>
                    Ikuti setiap langkah secara berurutan.
                    Jika masalah belum terselesaikan, silakan buat laporan
                    melalui menu Laporkan Masalah agar tim IT Support
                    dapat membantu.
                </p>
            </div>

        </div>

    </article>

</div>

@endsection
