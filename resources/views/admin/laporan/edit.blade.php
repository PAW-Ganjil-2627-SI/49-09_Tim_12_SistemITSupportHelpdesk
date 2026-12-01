@extends('layouts.app')
@section('title', 'Detail Laporan')

@section('content')

<div class="report-detail-wrapper">

    {{-- Header halaman --}}
    <div class="report-detail-header">
        <div>
            <a href="{{ route('admin.laporan.index') }}" class="back">
                ← Kembali ke daftar laporan
            </a>

            <h2>Detail Laporan Masalah</h2>
            <p>Informasi lengkap mengenai laporan kendala IT yang disampaikan pengguna.</p>
        </div>

        <div class="report-detail-number">
            <span>ID Laporan</span>
            <strong>#{{ $laporan->id }}</strong>
        </div>
    </div>

    {{-- Informasi utama laporan --}}
    <div class="report-detail-card">

        <div class="report-detail-card-header">
            <h3>Informasi Laporan</h3>

            <span class="status-badge {{ $laporan->status === 'Selesai' ? 'status-selesai' : 'status-on-progress' }}">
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
                    {{ $laporan->created_at?->format('d F Y, H:i') ?? '-' }}
                </span>
            </div>

            <div class="report-detail-item">
                <span class="report-detail-label">Kategori Masalah</span>
                <span class="report-detail-value">
                    {{ $laporan->kategori?->nama_kategori ?? '-' }}
                </span>
            </div>

            <div class="report-detail-item">
                <span class="report-detail-label">Kontak User</span>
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
            <div class="report-description-box">
                {{ $laporan->deskripsi ?? '-' }}
            </div>
        </div>

    </div>

    {{-- Informasi teknisi --}}
    <div class="report-detail-card">

        <div class="report-detail-card-header">
            <h3>Informasi Teknisi</h3>
        </div>

        @if($laporan->teknisi)
            <div class="report-detail-grid">

                <div class="report-detail-item">
                    <span class="report-detail-label">Nama Teknisi</span>
                    <span class="report-detail-value">
                        {{ $laporan->teknisi->nama_teknisi }}
                    </span>
                </div>

                <div class="report-detail-item">
                    <span class="report-detail-label">Keahlian</span>
                    <span class="report-detail-value">
                        {{ $laporan->teknisi->keahlian }}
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
                    <span class="report-detail-value">
                        {{ $laporan->teknisi->ketersediaan }} Jam
                    </span>
                </div>

            </div>
        @else
            <div class="report-description-box">
                Belum ada teknisi yang dipilih untuk menangani laporan ini.
            </div>
        @endif

    </div>

</div>

@endsection
