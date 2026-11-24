@extends('layouts.app')
@section('title', 'Manajemen Teknisi')

@section('content')

<div class="top-actions">
    <h2>🔧 Manajemen Teknisi</h2>
    <a href="{{ route('admin.teknisi.create') }}" class="btn">+ Tambah Teknisi</a>
</div>

<section class="panel">
    <div class="table-header">
        <h3>Daftar Teknisi ({{ $teknisis->count() }})</h3>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Teknisi</th>
                    <th>Keahlian</th>
                    <th>Kontak Internal</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($teknisis as $teknisi)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $teknisi->nama_teknisi }}</strong></td>
                        <td>
                            <span class="badge badge-keahlian">
                                {{ $teknisi->keahlian === 'DB' ? 'Software/DB' : $teknisi->keahlian }}
                            </span>
                        </td>
                        <td>{{ $teknisi->kontak_internal }}</td>
                        <td>{{ $teknisi->ketersediaan }} Jam</td>
                        <td>
                            <a href="{{ route('admin.teknisi.edit', $teknisi->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.teknisi.destroy', $teknisi->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data teknisi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty">Belum ada data teknisi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
