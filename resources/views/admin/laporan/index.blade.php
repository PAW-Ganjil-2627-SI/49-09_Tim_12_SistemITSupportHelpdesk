@extends('layouts.app')
@section('title', 'Manajemen Laporan Masalah')

@section('content')

<div class="top-actions">
    <h2>📋 Laporan Masalah</h2>
</div>

<div class="stat-grid">
    <div class="stat-card"><span class="stat-num">{{ $totalLaporan }}</span><span class="stat-label">Total Laporan</span></div>
    <div class="stat-card stat-warning"><span class="stat-num">{{ $menunggu }}</span><span class="stat-label">Menunggu</span></div>
    <div class="stat-card stat-info"><span class="stat-num">{{ $diproses }}</span><span class="stat-label">Sedang Diproses</span></div>
    <div class="stat-card stat-success"><span class="stat-num">{{ $selesai }}</span><span class="stat-label">Selesai</span></div>
</div>

<section class="panel">
    <div class="table-header">
        <h3>Daftar Tiket Laporan</h3>
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="filter-inline">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari laporan...">
            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['Menunggu', 'Sedang Diproses', 'Selesai'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm">Filter</button>
        </form>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelapor</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $item)
                    <tr>
                        <td>{{ $laporan->firstItem() + $loop->index }}</td>
                        <td>{{ $item->user?->name ?? '-' }}</td>
                        <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                        <td>{{ Str::limit($item->judul, 40) }}</td>
                        <td>
                            <span class="status-badge status-{{ Str::slug($item->status) }}">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td>{{ $item->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.laporan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.laporan.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus laporan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Belum ada laporan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:12px;">{{ $laporan->links() }}</div>
</section>

@endsection
