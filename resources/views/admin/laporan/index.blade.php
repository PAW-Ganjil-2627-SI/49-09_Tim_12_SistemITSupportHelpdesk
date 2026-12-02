@extends('layouts.app')
@section('title', 'Manajemen Laporan Masalah')

@section('content')

<div class="top-actions">
    <h2>📋 Laporan Masalah</h2>
</div>

{{-- Ringkasan laporan --}}
<div class="stat-grid">
    <div class="stat-card">
        <span class="stat-num">{{ $totalLaporan }}</span>
        <span class="stat-label">Total Laporan</span>
    </div>

    <div class="stat-card stat-info">
        <span class="stat-num">{{ $onProgress }}</span>
        <span class="stat-label">On Progress</span>
    </div>

    <div class="stat-card stat-success">
        <span class="stat-num">{{ $selesai }}</span>
        <span class="stat-label">Selesai</span>
    </div>
</div>

<section class="panel">

    <div class="table-header">
        <h3>Daftar Laporan Masuk</h3>

        {{-- Pencarian dan filter --}}
        <form method="GET"
              action="{{ route('admin.laporan.index') }}"
              class="filter-inline">

            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari laporan..."
            >

            <select name="status">
                <option value="">Semua Status</option>

                @foreach(['On Progress', 'Selesai'] as $s)
                    <option
                        value="{{ $s }}"
                        {{ request('status') === $s ? 'selected' : '' }}
                    >
                        {{ $s }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-sm">
                Filter
            </button>
        </form>
    </div>

    {{-- Tabel laporan --}}
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID Laporan</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Deskripsi Masalah</th>
                    <th>Teknisi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Detail Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporan as $item)
                    <tr>
                        <td>#{{ $item->id }}</td>

                        <td>
                            {{ $item->user?->name ?? '-' }}
                        </td>

                        <td>
                            {{ $item->kategori?->nama_kategori ?? '-' }}
                        </td>

                        <td>
                            {{ Str::limit($item->deskripsi, 45) }}
                        </td>

                        <td>
                            {{ $item->teknisi?->nama_teknisi ?? 'Belum dipilih' }}
                        </td>

                        <td>
                            {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        {{-- Ubah status laporan --}}
                        <td>
                            <form
                                action="{{ route('admin.laporan.updateStatus', $item->id) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PUT')

                                <select
                                    name="status"
                                    onchange="this.form.submit()"
                                    class="status-select"
                                >
                                    <option
                                        value="On Progress"
                                        {{ $item->status === 'On Progress' ? 'selected' : '' }}
                                    >
                                        On Progress
                                    </option>

                                    <option
                                        value="Selesai"
                                        {{ $item->status === 'Selesai' ? 'selected' : '' }}
                                    >
                                        Selesai
                                    </option>
                                </select>
                            </form>
                        </td>

                        {{-- Detail dan hapus laporan --}}
                        <td>
                            <div style="display: flex; gap: 6px; align-items: center;">

                                {{-- Tombol lihat detail --}}
                                <a
                                    href="{{ route('admin.laporan.edit', $item->id) }}"
                                    class="btn btn-sm btn-warning"
                                >
                                    Detail
                                </a>

                                {{-- Tombol hapus --}}
                                <form
                                    action="{{ route('admin.laporan.destroy', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus laporan ini? Laporan yang sudah dihapus tidak dapat dikembalikan.');"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm"
                                        style="background-color: #dc3545; color: white; border: none;"
                                    >
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada laporan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Navigasi halaman --}}
    <div style="margin-top:12px;">
        {{ $laporan->links() }}
    </div>

</section>

@endsection
