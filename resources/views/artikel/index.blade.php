@extends('layouts.app')
@section('title', 'Panduan IT Support')

@section('content')

<div class="guide-page">

    {{-- Header --}}
    <div class="guide-header">
        <div>
            <h2>Panduan IT Support</h2>
            <p>Kelola panduan troubleshooting untuk membantu pengguna mengatasi kendala IT.</p>
        </div>

        <a href="{{ route('admin.artikel.create') }}" class="btn">
            + Tambah Panduan
        </a>
    </div>

    {{-- Pencarian --}}
    <form class="guide-filter" method="GET" action="{{ route('admin.artikel.index') }}">
        <input
            type="search"
            name="cari"
            placeholder="Cari judul atau panduan..."
            value="{{ $cari ?? '' }}"
        >

        <select name="kategori">
            <option value="SEMUA">Semua Kategori</option>
            @foreach(['HARDWARE', 'NETWORK', 'SOFTWARE'] as $kategoriItem)
                <option
                    value="{{ $kategoriItem }}"
                    {{ strtoupper($kategori ?? 'SEMUA') === $kategoriItem ? 'selected' : '' }}
                >
                    {{ ucfirst(strtolower($kategoriItem)) }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Cari</button>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Reset</a>
    </form>

    {{-- Daftar Panduan --}}
    <section class="panel guide-panel">

        <div class="table-header">
            <div>
                <h3>Daftar Panduan</h3>
                <p>Artikel panduan yang tersedia untuk pengguna.</p>
            </div>

            <span class="guide-count">
                {{ $artikels->count() }} Panduan
            </span>
        </div>

        @forelse($artikels as $artikel)

            <div class="guide-card">

                <div class="guide-card-content">

                    <div class="guide-category-icon">
                        @php
                            $icon = match(strtoupper(trim($artikel->kategori))) {
                                'NETWORK' => 'fa-wifi',
                                'HARDWARE' => 'fa-laptop',
                                'SOFTWARE' => 'fa-gear',
                                default => 'fa-book-open',
                            };
                        @endphp

                        <i class="fa-solid {{ $icon }}"></i>
                    </div>

                    <div class="guide-information">

                        <span class="guide-category">
                            {{ $artikel->kategori }}
                        </span>

                        <h3>{{ $artikel->judul }}</h3>

                        <p>
                            {{ Str::limit($artikel->deskripsi, 120) }}
                        </p>

                    </div>

                </div>

                <div class="guide-actions">

                    <a href="{{ route('admin.artikel.show', $artikel->id) }}"
                    class="btn btn-sm">
                        Lihat
                    </a>

                    <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                    class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form
                        action="{{ route('admin.artikel.destroy', $artikel->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus panduan ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                            Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="empty-state">
                <i class="fa-solid fa-book-open"></i>
                <p>Belum ada panduan yang tersedia.</p>
                <span>Tambahkan panduan agar pengguna dapat memperoleh bantuan IT.</span>
            </div>

        @endforelse

    </section>

</div>

@endsection
