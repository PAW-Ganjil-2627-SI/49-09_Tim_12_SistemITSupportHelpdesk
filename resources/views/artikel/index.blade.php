@extends('layouts.app')
@section('title', 'Knowledge Base')

@section('content')

<div class="top-actions">
    <h2>📚 Knowledge Base</h2>
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.artikel.create') }}" class="btn">+ Tambah Artikel</a>
    @endif
</div>

<form class="filter" method="get" action="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">
    <input type="search" name="cari" placeholder="Cari masalah..." value="{{ $cari }}">
    @php $kategoriTerpilih = strtoupper($kategori ?? 'SEMUA'); @endphp
    <select name="kategori">
        <option value="SEMUA" {{ $kategoriTerpilih === 'SEMUA' ? 'selected' : '' }}>Semua Kategori</option>
        @foreach(['NETWORK', 'HARDWARE', 'SOFTWARE', 'ACCOUNT'] as $k)
            <option value="{{ $k }}" {{ $kategoriTerpilih === $k ? 'selected' : '' }}>{{ $k }}</option>
        @endforeach
    </select>
    <button type="submit">Cari</button>
    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="btn btn-secondary">Reset</a>
</form>

<div class="category-shortcuts">
    <h3 class="category-heading">Pilih Kategori Bantuan</h3>
    <div class="category-grid">
        @php $base = auth()->user()->role === 'admin' ? 'admin.dashboard' : 'user.dashboard'; @endphp
        <a href="{{ route($base, ['kategori' => 'NETWORK']) }}" class="category-card category-network">
            <i class="fa-solid fa-wifi"></i>
            <h3>Network</h3>
            <p>Masalah jaringan dan WiFi</p>
        </a>
        <a href="{{ route($base, ['kategori' => 'ACCOUNT']) }}" class="category-card category-account">
            <i class="fa-solid fa-lock"></i>
            <h3>Account</h3>
            <p>Masalah akun dan akses</p>
        </a>
        <a href="{{ route($base, ['kategori' => 'HARDWARE']) }}" class="category-card category-hardware">
            <i class="fa-solid fa-laptop"></i>
            <h3>Hardware</h3>
            <p>Masalah perangkat keras</p>
        </a>
        <a href="{{ route($base, ['kategori' => 'SOFTWARE']) }}" class="category-card category-software">
            <i class="fa-solid fa-gear"></i>
            <h3>Software</h3>
            <p>Masalah aplikasi & sistem</p>
        </a>
    </div>
</div>

<section class="panel">
    <div class="table-header">
        <h2>Daftar Artikel ({{ $artikels->count() }})</h2>
    </div>

    @forelse($artikels as $artikel)
        <div class="artikel-card">
            <div class="artikel-card-left">
                @php
                    $icon = match(strtoupper(trim($artikel->kategori))) {
                        'NETWORK'  => 'fa-wifi',
                        'ACCOUNT'  => 'fa-lock',
                        'HARDWARE' => 'fa-laptop',
                        'SOFTWARE' => 'fa-gear',
                        default    => 'fa-book-open',
                    };
                @endphp
                <div class="artikel-icon artikel-icon-{{ strtolower($artikel->kategori) }}">
                    <i class="fa-solid {{ $icon }}"></i>
                </div>
                <div>
                    <span class="badge badge-{{ strtolower($artikel->kategori) }}">{{ $artikel->kategori }}</span>
                    <h3 class="artikel-title">{{ $artikel->judul }}</h3>
                    <p class="artikel-desc">{{ Str::limit($artikel->deskripsi, 100) }}</p>
                </div>
            </div>
            <div class="artikel-card-actions">
                @php $showRoute = auth()->user()->role === 'admin' ? route('admin.artikel.show', $artikel->id) : route('user.artikel.show', $artikel->id); @endphp
                <a href="{{ $showRoute }}" class="btn btn-sm">Lihat</a>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.artikel.edit', $artikel->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.artikel.destroy', $artikel->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="empty-state">
            <i class="fa-solid fa-magnifying-glass"></i>
            <p>Tidak ada artikel yang ditemukan.</p>
        </div>
    @endforelse
</section>

@endsection
