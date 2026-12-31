@extends('layouts.app')
@section('title', 'Kelola Laporan Masalah')

@section('content')

<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">

<div class="report-admin-page">

    {{-- Header --}}
    <div class="report-header">
        <h2>Kelola Laporan Masalah</h2>
        <p>Kelola laporan masalah IT, penugasan teknisi, dan status penyelesaian laporan.</p>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan Laporan --}}
    <div class="stat-grid report-stat-grid">

        <div class="stat-card report-stat-card">
            <span class="stat-num">{{ $totalLaporan }}</span>
            <span class="stat-label">Total Laporan</span>
        </div>

        <div class="stat-card report-stat-card report-stat-progress">
            <span class="stat-num">{{ $onProgress }}</span>
            <span class="stat-label">On Progress</span>
        </div>

        <div class="stat-card report-stat-card report-stat-success">
            <span class="stat-num">{{ $selesai }}</span>
            <span class="stat-label">Selesai</span>
        </div>

    </div>

    {{-- Daftar Laporan --}}
    <section class="panel report-panel">

        <div class="table-header report-list-header">
            <div>
                <h3>Daftar Laporan Masuk</h3>
                <p>Daftar laporan masalah IT yang diajukan oleh pengguna.</p>
            </div>
        </div>

        {{-- Pencarian dan Filter --}}
        <form method="GET"
              action="{{ route('admin.laporan.index') }}"
              class="report-filter">

            <input type="search"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari laporan..."
                   aria-label="Cari laporan">

            <select name="status" aria-label="Filter status laporan">
                <option value="">Semua Status</option>

                @foreach (['On Progress', 'Selesai'] as $status)
                    <option value="{{ $status }}"
                        @selected(request('status') === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn report-search-btn">
                Cari
            </button>

            <a href="{{ route('admin.laporan.index') }}" class="btn report-reset-btn">
                Reset
            </a>

        </form>

        {{-- Tabel Laporan --}}
        <div class="table-responsive">
            <table>

                <thead>
                    <tr>
                        <th>ID Laporan</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Teknisi</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($laporan as $item)

                        @php
                            $kategori = $item->kategori?->nama_kategori ?? '-';
                        @endphp

                        <tr>

                            <td>#{{ $item->id }}</td>

                            <td>
                                {{ $item->user?->name ?? '-' }}
                            </td>

                            <td>
                                <span class="report-category category-{{ strtolower(trim($kategori)) }}">
                                    {{ $kategori }}
                                </span>
                            </td>

                            <td>
                                {{ $item->teknisi?->nama_teknisi ?? 'Belum dipilih' }}
                            </td>

                            <td>
                                {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- Status Laporan --}}
                            <td>
                                <span class="report-status {{ $item->status === 'Selesai' ? 'status-success' : 'status-progress' }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            {{-- Tombol Aksi --}}
                            <td>
                                <div class="report-actions">

                                    <a href="{{ route('admin.laporan.edit', $item->id) }}"
                                       class="btn btn-sm report-edit-btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.laporan.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus laporan ini? Laporan yang sudah dihapus tidak dapat dikembalikan.')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm report-delete-btn">
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty">
                                Tidak ada laporan yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="report-pagination">
            {{ $laporan->onEachSide(1)->links('admin.laporan.pagination') }}
        </div>

    </section>

</div>

@endsection
