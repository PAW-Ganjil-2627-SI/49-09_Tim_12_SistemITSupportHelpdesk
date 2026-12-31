@extends('layouts.app')
@section('title', $artikel->judul)

@section('content')

<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">

@php
    $kategori = strtolower(trim($artikel->kategori));
    $isAdmin = auth()->user()->role === 'admin';

    $backUrl = $isAdmin
        ? route('admin.artikel.index')
        : route('user.artikel.index');
@endphp

<div class="article-detail-wrapper guide-detail-page">

    {{-- Breadcrumb --}}
    <nav class="guide-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ $backUrl }}">
            {{ $isAdmin ? 'Kelola Panduan' : 'Panduan IT Support' }}
        </a>

        <span aria-hidden="true">&gt;</span>
        <span aria-current="page">Detail Panduan</span>
    </nav>

    <article class="article-detail-card">

        {{-- Informasi Panduan --}}
        <div class="article-detail-header">

            <span class="guide-category category-{{ $kategori }}">
                {{ ucfirst($kategori) }}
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
                <h2>Langkah Penyelesaian</h2>
            </div>

            <div class="article-steps-content">
                {!! nl2br(e($artikel->langkah)) !!}
            </div>

        </section>

        {{-- Catatan Bantuan --}}
        <div class="article-tip-box">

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
