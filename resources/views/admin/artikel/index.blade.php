@extends('layouts.app')
@section('title', 'Kelola Panduan')

@section('content')

<div class="guide-page">

    <div class="guide-header">
        <div>
            <h2>Kelola Panduan IT Support</h2>
            <p>Kelola panduan penyelesaian masalah perangkat, jaringan, dan aplikasi.</p>
        </div>

        <a href="{{ route('admin.artikel.create') }}" class="btn">
            <i class="fa-solid fa-plus"></i>
            Tambah Panduan
        </a>
    </div>

    <form class="guide-filter" method="GET" action="{{ route('admin.artikel.index') }}">

        <input
            type="search"
            name="cari"
            placeholder="Cari judul atau deskripsi panduan..."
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

        <button type="submit" class="btn">
            Cari
        </button>

        <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <section class="panel guide-panel">

        <div class="table-header">
            <div>
                <h3>Daftar Panduan</h3>
                <p>Daftar panduan yang dapat dibaca oleh pengguna.</p>
            </div>

            <span class="guide-count">
                {{ $artikels->count() }} Panduan
            </span>
        </div>

        @forelse($artikels as $artikel)

            @php
                $kategoriItem = strtoupper(trim($artikel->kategori));

                $icon = match($kategoriItem) {
                    'NETWORK' => 'fa-wifi',
                    'HARDWARE' => 'fa-laptop',
                    'SOFTWARE' => 'fa-gear',
                    default => 'fa-book-open',
                };
            @endphp

            <div class="guide-card">

                <div class="guide-card-content">

                    <div class="guide-category-icon">
                        <i class="fa-solid {{ $icon }}"></i>
                    </div>

                    <div class="guide-information">

                        <span class="guide-category">
                            {{ $kategoriItem }}
                        </span>

                        <h3>{{ $artikel->judul }}</h3>

                        <p>
                            {{ Str::limit($artikel->deskripsi, 120) }}
                        </p>

                    </div>

                </div>

                <div class="guide-actions">

                    <a
                        href="{{ route('admin.artikel.show', $artikel->id) }}"
                        class="btn btn-sm"
                    >
                        <i class="fa-solid fa-eye"></i>
                        Lihat
                    </a>

                    <a
                        href="{{ route('admin.artikel.edit', $artikel->id) }}"
                        class="btn btn-sm btn-secondary"
                    >
                        <i class="fa-solid fa-pen"></i>
                        Edit
                    </a>

                    <form
                        action="{{ route('admin.artikel.destroy', $artikel->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus panduan ini?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fa-solid fa-trash"></i>
                            Hapus
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="empty-state">
                <i class="fa-solid fa-book-open"></i>
                <p>Belum ada panduan yang tersedia.</p>
                <span>Silakan tambahkan panduan baru melalui tombol Tambah Panduan.</span>
            </div>

        @endforelse

    </section>

</div>

@endsection
