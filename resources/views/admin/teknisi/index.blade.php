@extends('layouts.app')
@section('title', 'Data Teknisi')

@section('content')

<div class="technician-page">

    {{-- Header --}}
    <div class="technician-header">
        <div>
            <h2>Data Teknisi</h2>
            <p>Kelola informasi teknisi, keahlian, dan ketersediaan untuk menangani laporan masalah IT.</p>
        </div>

        <a href="{{ route('admin.teknisi.create') }}" class="btn">
            + Tambah Teknisi
        </a>
    </div>

    {{-- Ringkasan --}}
    <div class="technician-summary">
        <div class="technician-summary-card">
            <span class="summary-icon">👨‍💻</span>
            <div>
                <p>Total Teknisi</p>
                <h3>{{ $teknisis->count() }}</h3>
            </div>
        </div>
    </div>

    {{-- Tabel Teknisi --}}
    <section class="panel technician-panel">

        <div class="table-header">
            <div>
                <h3>Daftar Teknisi</h3>
                <p>Informasi seluruh teknisi yang terdaftar dalam sistem.</p>
            </div>
            <span class="technician-total">
                {{ $teknisis->count() }} Teknisi
            </span>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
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

                            <td>
                                <strong class="technician-name">
                                    {{ $teknisi->nama_teknisi }}
                                </strong>
                            </td>

                            <td>
                                <span class="technician-skill skill-{{ strtolower($teknisi->keahlian) }}">
                                    {{ $teknisi->keahlian === 'DB' ? 'Software / DB' : $teknisi->keahlian }}
                                </span>
                            </td>

                            <td>{{ $teknisi->kontak_internal }}</td>

                            <td>
                                <span class="technician-availability">
                                    {{ $teknisi->ketersediaan }} Jam
                                </span>
                            </td>

                            <td>
                                <div class="technician-actions">
                                    <a href="{{ route('admin.teknisi.edit', $teknisi->id) }}"
                                    class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.teknisi.destroy', $teknisi->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus teknisi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada data teknisi yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </section>

</div>

@endsection
