@extends('layouts.app')
@section('title', 'Edit Laporan')

@section('content')

<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">

<div class="report-detail-wrapper report-edit-page">

    {{-- Breadcrumb --}}
    <nav class="report-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('admin.laporan.index') }}">Kelola Laporan Masalah</a>
        <span aria-hidden="true">&gt;</span>
        <span aria-current="page">Edit Laporan</span>
    </nav>

    {{-- Header --}}
    <div class="report-detail-header">

        <div>
            <h2>Edit Laporan</h2>
            <p>Lihat informasi laporan dan perbarui status penyelesaian masalah IT.</p>
        </div>

        <div class="report-detail-number">
            <span>ID Laporan</span>
            <strong>#{{ $laporan->id }}</strong>
        </div>

    </div>

    {{-- Informasi Laporan --}}
    <section class="report-detail-card">

        <div class="report-detail-card-header">
            <h3>Informasi Laporan</h3>

            <span class="report-status {{ $laporan->status === 'Selesai' ? 'status-success' : 'status-progress' }}">
                {{ $laporan->status }}
            </span>
        </div>

        <div class="report-detail-grid">

            <div class="report-detail-item">
                <span class="report-detail-label">Nama Pelapor</span>
                <span class="report-detail-value">
                    {{ $laporan->user?->name ?? '-' }}
                </span>
            </div>

            <div class="report-detail-item">
                <span class="report-detail-label">Tanggal Laporan</span>
                <span class="report-detail-value">
                    {{ $laporan->created_at?->format('d/m/Y, H:i') ?? '-' }}
                </span>
            </div>

            <div class="report-detail-item">
                <span class="report-detail-label">Kategori Masalah</span>

                @php
                    $namaKategori = $laporan->kategori?->nama_kategori ?? '-';
                @endphp

                <span class="report-category category-{{ strtolower(trim($namaKategori)) }}">
                    {{ $namaKategori }}
                </span>
            </div>

            <div class="report-detail-item">
                <span class="report-detail-label">Kontak Pengguna</span>
                <span class="report-detail-value">
                    {{ $laporan->kontak_user ?? '-' }}
                </span>
            </div>

        </div>

        <div class="report-description-section">

            <span class="report-detail-label">Judul Laporan</span>

            <p class="report-detail-value">
                {{ $laporan->judul ?? '-' }}
            </p>

            <span class="report-detail-label">Deskripsi Masalah</span>

            <div class="report-description-box">{{ $laporan->deskripsi ?? '-' }}</div>

        </div>

    </section>

    {{-- Informasi Teknisi --}}
    <section class="report-detail-card">

        <div class="report-detail-card-header">
            <h3>Informasi Teknisi</h3>
        </div>

        @if ($laporan->teknisi)

            <div class="report-detail-grid">

                <div class="report-detail-item">
                    <span class="report-detail-label">Nama Teknisi</span>
                    <span class="report-detail-value">
                        {{ $laporan->teknisi->nama_teknisi }}
                    </span>
                </div>

                <div class="report-detail-item">
                    <span class="report-detail-label">Keahlian</span>

                    <span class="report-category category-{{ strtolower($laporan->teknisi->keahlian) }}">
                        {{ $laporan->teknisi->keahlian === 'DB'
                            ? 'Software / DB'
                            : $laporan->teknisi->keahlian }}
                    </span>
                </div>

                <div class="report-detail-item">
                    <span class="report-detail-label">Kontak Teknisi</span>
                    <span class="report-detail-value">
                        {{ $laporan->teknisi->kontak_internal ?? '-' }}
                    </span>
                </div>

                <div class="report-detail-item">
                    <span class="report-detail-label">Ketersediaan Teknisi</span>

                    <span class="report-availability availability-{{ $laporan->teknisi->ketersediaan }}">
                        {{ $laporan->teknisi->ketersediaan }} Jam
                    </span>
                </div>

            </div>

        @else

            <div class="report-description-box">
                Belum ada teknisi yang dipilih untuk menangani laporan ini.
            </div>

        @endif

    </section>

    {{-- Form Perubahan Status --}}
    <section class="report-detail-card">

        <div class="report-detail-card-header">
            <h3>Perbarui Status Laporan</h3>
        </div>

        <form action="{{ route('admin.laporan.updateStatus', $laporan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-group report-status-field">
                <label for="status">Status Laporan</label>

                <select name="status" id="status" required>

                    <option value="On Progress"
                        @selected(old('status', $laporan->status) === 'On Progress')>
                        On Progress
                    </option>

                    <option value="Selesai"
                        @selected(old('status', $laporan->status) === 'Selesai')>
                        Selesai
                    </option>

                </select>

                @error('status')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="report-form-actions">

                <a href="{{ route('admin.laporan.index') }}" class="btn report-cancel-btn">
                    Batal
                </a>

                <button type="submit" class="btn report-save-btn">
                    Simpan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
