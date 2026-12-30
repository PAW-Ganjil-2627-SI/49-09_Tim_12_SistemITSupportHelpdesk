@extends('layouts.app')
@section('title', 'Kelola Panduan')

@section('content')

<link rel="stylesheet" href="{{ asset('css/artikel.css') }}">

<div class="guide-page guide-admin-page">

    {{-- Header --}}
    <div class="guide-header">
        <h2>Kelola Panduan</h2>
        <p>Kelola panduan penyelesaian masalah perangkat, jaringan, dan aplikasi.</p>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    <section class="panel guide-panel">

        {{-- Total Panduan --}}
        <div class="table-header guide-list-header">
            <div>
                <h3>Total Panduan</h3>
                <p>{{ $artikels->count() }} panduan ditampilkan</p>
            </div>

            <a href="{{ route('admin.artikel.create') }}" class="btn guide-add-btn">
                Tambah Panduan
            </a>
        </div>

        {{-- Pencarian dan Filter --}}
        <form class="guide-filter" method="GET" action="{{ route('admin.artikel.index') }}">

            <input type="search"
                   name="cari"
                   placeholder="Cari judul atau deskripsi panduan..."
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

            <button type="submit" class="btn guide-search-btn">Cari</button>

            <a href="{{ route('admin.artikel.index') }}" class="btn guide-reset-btn">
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

                    {{-- Tombol Aksi --}}
                    <div class="guide-actions">

                        <a href="{{ route('admin.artikel.show', $artikel->id) }}"
                           class="btn btn-sm guide-view-btn">
                            Lihat
                        </a>

                        <a href="{{ route('admin.artikel.edit', $artikel->id) }}"
                           class="btn btn-sm guide-edit-btn">
                            Edit
                        </a>

                        <form action="{{ route('admin.artikel.destroy', $artikel->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus panduan ini?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-sm guide-delete-btn">
                                Hapus
                            </button>

                        </form>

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