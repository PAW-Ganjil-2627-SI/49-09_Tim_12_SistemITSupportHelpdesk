@extends('layouts.app')
@section('title', 'Panduan IT Support')

@section('content')

<div class="guide-page">

    <div class="guide-header">
        <div>
            <h2>Panduan IT Support</h2>
            <p>Temukan panduan untuk membantu mengatasi kendala perangkat, jaringan, dan aplikasi.</p>
        </div>
    </div>

    <form class="guide-filter" method="GET" action="{{ route('user.artikel.index') }}">

        <input
            type="search"
            name="cari"
            placeholder="Cari panduan yang kamu butuhkan..."
            value="{{ $cari ?? '' }}"
        >

        <select name="kategori">
            <option value="SEMUA">Semua Kategori</option>

            @foreach(['HARDWARE', 'NETWORK', 'SOFTWARE'] as $kategoriItem)
                <option
                    value="{{ $kategoriItem }}"
                    {{ strtoupper($kategori ?? 'SEMUA') === $kategoriItem ? 'selected' : '' }}
                >
                    {{ $kategoriItem }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Cari</button>

        <a href="{{ route('user.artikel.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <section class="panel guide-panel">

        <div class="table-header">
            <div>
                <h3>Daftar Panduan</h3>
                <p>Pilih panduan untuk melihat langkah penyelesaiannya.</p>
            </div>

            <span class="guide-count">
                {{ $artikels->count() }} Panduan
            </span>
        </div>

        @forelse($artikels as $artikel)

            <div class="guide-card">

                <div class="guide-card-content">

                    @php
                        $kategori = strtoupper(trim($artikel->kategori));

                        $icon = match($kategori) {
                            'NETWORK' => 'fa-wifi',
                            'HARDWARE' => 'fa-laptop',
                            'SOFTWARE' => 'fa-gear',
                            default => 'fa-book-open',
                        };
                    @endphp

                    <div class="guide-category-icon">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>

                    <div class="guide-information">

                        <span class="guide-category">
                            {{ $kategori }}
                        </span>

                        <h3>{{ $artikel->judul }}</h3>

                        <p>
                            {{ Str::limit($artikel->deskripsi, 120) }}
                        </p>

                    </div>

                </div>

                <div class="guide-actions">
                    <a
                        href="{{ route('user.artikel.show', $artikel->id) }}"
                        class="btn btn-sm"
                    >
                        Baca Panduan →
                    </a>
                </div>

            </div>

        @empty

            <div class="empty-state">
                <i class="fa-solid fa-book-open"></i>
                <p>Belum ada panduan yang tersedia.</p>
                <span>Silakan kembali lagi setelah admin menambahkan panduan.</span>
            </div>

        @endforelse

    </section>

</div>

@endsection
