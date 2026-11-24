
@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')

@php
    $kategori = strtoupper(trim($artikel->kategori));

    $icon = match ($kategori) {
        'NETWORK' => 'fa-wifi',
        'ACCOUNT' => 'fa-lock',
        'HARDWARE' => 'fa-laptop',
        'SOFTWARE' => 'fa-gear',
        default => 'fa-book-open',
    };

    $backUrl = auth()->user()->role === 'admin'
        ? route('admin.dashboard')
        : route('user.dashboard');
@endphp

<div class="article-detail-wrapper">

    <!-- TOMBOL KEMBALI -->
    <a href="{{ $backUrl }}" class="article-back-link">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke daftar artikel
    </a>


    <!-- KARTU DETAIL ARTIKEL -->
    <article class="article-detail-card">

        <!-- BAGIAN JUDUL -->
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


        <!-- LANGKAH PENYELESAIAN -->
        <section class="article-steps">

            <div class="article-section-heading">

                <div class="article-section-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>

                <div>
                    <h2>Langkah Penyelesaian</h2>
                    <p>Ikuti panduan berikut untuk mengatasi masalah.</p>
                </div>

            </div>

            <div class="article-steps-content">
                {!! nl2br(e($artikel->langkah)) !!}
            </div>

        </section>


        <!-- KOTAK TIPS -->
        <div class="article-tip-box">

            <div class="article-tip-icon">
                <i class="fa-solid fa-lightbulb"></i>
            </div>

            <div>
                <h3>Catatan Bantuan</h3>
                <p>
                    Ikuti setiap langkah secara berurutan.
                    Jika masalah belum terselesaikan,
                    hubungi tim IT Support untuk mendapatkan bantuan lebih lanjut.
                </p>
            </div>

        </div>

    </article>

</div>

@endsection
