@extends('layouts.app')
@section('title', 'Panduan IT Support')

@section('content')

<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">

<div class="guide-page guide-list-page guide-user-page">

    {{-- Header --}}
    <div class="guide-header">
        <h2>Panduan IT Support</h2>
        <p>Temukan panduan untuk membantu mengatasi kendala perangkat, jaringan, dan aplikasi.</p>
    </div>

    <section class="panel guide-panel">

        {{-- Header Daftar Panduan --}}
        <div class="table-header guide-list-header">
            <div>
                <h3>Daftar Panduan</h3>
                <p>{{ $artikels->count() }} panduan ditampilkan</p>
            </div>
        </div>

        {{-- Pencarian dan Filter --}}
        <form class="guide-filter" method="GET" action="{{ route('user.artikel.index') }}">

            <input type="search"
                   name="cari"
                   placeholder="Cari panduan yang kamu butuhkan..."
                   aria-label="Cari panduan"
                   value="{{ $cari ?? '' }}">

            <select name="kategori" aria-label="Kategori panduan">
                <option value="SEMUA">Semua Kategori</option>

                @foreach (['HARDWARE', 'NETWORK', 'SOFTWARE'] as $kategoriItem)
                    <option value="{{ $kategoriItem }}"
                        @selected(strtoupper($kategori ?? 'SEMUA') === $kategoriItem)>
                        {{ ucfirst(strtolower($kategoriItem)) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn guide-search-btn">
                Cari
            </button>

            <a href="{{ route('user.artikel.index') }}" class="btn guide-reset-btn">
                Reset
            </a>

        </form>

        {{-- Daftar Panduan --}}
        <div class="guide-list">

            @forelse ($artikels as $artikel)

                @php
                    $kategoriItem = strtolower(trim($artikel->kategori));
                @endphp

                <div class="guide-card">

                    <div class="guide-information">

                        <span class="guide-category category-{{ $kategoriItem }}">
                            {{ ucfirst($kategoriItem) }}
                        </span>

                        <h3>{{ $artikel->judul }}</h3>

                        <p>{{ Str::limit($artikel->deskripsi, 120) }}</p>

                    </div>

                    <div class="guide-actions">

                        <a href="{{ route('user.artikel.show', $artikel->id) }}"
                        class="btn guide-read-btn">
                            Baca Panduan
                        </a>

                    </div>

                </div>

            @empty

                <div class="guide-empty">
                    <p>Tidak ada panduan yang ditemukan.</p>
                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection