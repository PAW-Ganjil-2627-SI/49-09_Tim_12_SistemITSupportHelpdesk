
@extends('layouts.app')

@section('title', 'Daftar Artikel')

@section('content')

    <!-- 1. FORM PENCARIAN -->
    <form class="filter" method="get" action="{{ route('artikel.index') }}">

        <input
            type="search"
            name="cari"
            placeholder="Cari masalah..."
            value="{{ $cari }}"
        >

        @php
            $kategoriTerpilih = strtoupper($kategori ?? 'SEMUA');
        @endphp

        <select name="kategori">
            <option value="SEMUA"
                {{ $kategoriTerpilih === 'SEMUA' ? 'selected' : '' }}>
                Semua Kategori
            </option>

            @foreach(['NETWORK', 'HARDWARE', 'SOFTWARE', 'ACCOUNT'] as $k)
                <option value="{{ $k }}"
                    {{ $kategoriTerpilih === $k ? 'selected' : '' }}>
                    {{ $k }}
                </option>
            @endforeach
        </select>

        <button type="submit">Cari</button>

        <a href="{{ route('artikel.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>


    <!-- 2. KATEGORI BANTUAN -->
    <div class="category-shortcuts">

        <h3 class="category-heading">Pilih Kategori Bantuan</h3>

        <div class="category-grid">

            <!-- NETWORK -->
            <a href="{{ route('artikel.index', ['kategori' => 'NETWORK']) }}"
               class="category-card category-network">
                <i class="fa-solid fa-wifi"></i>
                <h3>Network</h3>
                <p>Masalah jaringan dan WiFi</p>
            </a>

            <!-- ACCOUNT -->
            <a href="{{ route('artikel.index', ['kategori' => 'ACCOUNT']) }}"
               class="category-card category-account">
                <i class="fa-solid fa-lock"></i>
                <h3>Account</h3>
                <p>Masalah akun dan login</p>
            </a>

            <!-- HARDWARE -->
            <a href="{{ route('artikel.index', ['kategori' => 'HARDWARE']) }}"
               class="category-card category-hardware">
                <i class="fa-solid fa-laptop"></i>
                <h3>Hardware</h3>
                <p>Masalah komputer dan perangkat</p>
            </a>

            <!-- SOFTWARE -->
            <a href="{{ route('artikel.index', ['kategori' => 'SOFTWARE']) }}"
               class="category-card category-software">
                <i class="fa-solid fa-gear"></i>
                <h3>Software</h3>
                <p>Masalah aplikasi dan program</p>
            </a>

        </div>
    </div>


    <!-- 3. JUDUL DAFTAR ARTIKEL -->
    <div class="top-actions">

        <h2>Daftar Artikel</h2>

        @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('artikel.create') }}" class="btn">
                + Tambah Artikel
            </a>
        @endif

    </div>


    <!-- JUMLAH ARTIKEL -->
    <p class="info">
        Artikel ditemukan: {{ $artikels->count() }}
    </p>


    <!-- 4. KONTEN ARTIKEL -->
    @if($artikels->count() > 0)

        <div class="grid">

            @foreach($artikels as $artikel)

                <div class="card">

                    <span class="badge badge-{{ strtolower($artikel->kategori) }}">
                        {{ $artikel->kategori }}
                    </span>

                    <h3>{{ $artikel->judul }}</h3>

                    <p>{{ $artikel->deskripsi }}</p>

                    <div class="card-actions">

                        <!-- TOMBOL LIHAT UNTUK SEMUA ROLE -->
                        <a href="{{ route('artikel.show', $artikel->id) }}"
                           class="btn btn-secondary">
                            Lihat
                        </a>


                        <!-- KHUSUS ADMIN -->
                        @if(auth()->check() && auth()->user()->role === 'admin')

                            <a href="{{ route('artikel.edit', $artikel->id) }}"
                               class="btn">
                                Edit
                            </a>

                            <form
                                action="{{ route('artikel.destroy', $artikel->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus artikel ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>

                            </form>

                        @endif

                    </div>
                </div>

            @endforeach

        </div>

    @else

        <div class="empty">
            <h3>Artikel tidak ditemukan</h3>
            <p>Coba kata kunci lain atau tambahkan artikel baru.</p>
        </div>

    @endif

@endsection
