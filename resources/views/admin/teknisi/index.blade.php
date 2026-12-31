@extends('layouts.app')
@section('title', 'Kelola Data Teknisi')

@section('content')

<link rel="stylesheet" href="{{ asset('css/teknisi.css') }}">

<div class="technician-page">

    {{-- Header Halaman --}}
    <div class="technician-header">
        <div>
            <h2>Kelola Data Teknisi</h2>
            <p>Kelola informasi teknisi, keahlian, dan ketersediaan untuk menangani laporan masalah IT.</p>
        </div>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tabel Teknisi --}}
    <section class="panel technician-panel">

        <div class="table-header technician-list-header">
            <div>
                <h3>Total Teknisi</h3>
                <p>{{ $teknisis->count() }} teknisi terdaftar</p>
            </div>

            <a href="{{ route('admin.teknisi.create') }}" class="btn technician-add-btn">
                Tambah Teknisi
            </a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Teknisi</th>
                        <th>Keahlian</th>
                        <th>Kontak</th>
                        <th>Ketersediaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($teknisis as $teknisi)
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
                                <span class="technician-availability availability-{{ $teknisi->ketersediaan }}">
                                    {{ $teknisi->ketersediaan }} Jam
                                </span>
                            </td>

                            <td>
                                <div class="technician-actions">
                                    <a href="{{ route('admin.teknisi.edit', $teknisi->id) }}"
                                       class="btn btn-sm technician-edit-btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.teknisi.destroy', $teknisi->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus teknisi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm technician-delete-btn">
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
