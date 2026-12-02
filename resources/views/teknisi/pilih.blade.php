@extends('layouts.app')
@section('title', 'Pilih Teknisi')

@section('content')

<div class="form-container">
    <h2>Pilih Teknisi untuk Laporan Anda</h2>

    <p style="color:#64748b; margin-bottom:20px;">
        Kategori: <strong>{{ $kategori }}</strong>
        &mdash;
        Prioritas Penanganan: <strong>{{ $target }} Jam</strong>
    </p>

    @if($teknisis->count() > 0)
        <form action="{{ route('user.teknisi.pilih.store') }}" method="POST" class="data-form">
            @csrf

            <input type="hidden" name="laporan_id" value="{{ $laporan->id }}">

            <div class="teknisi-list">
                @foreach($teknisis as $t)
                    <label class="teknisi-option">
                        <input
                            type="radio"
                            name="teknisi_id"
                            value="{{ $t->id }}"
                            required
                        >

                        <div class="teknisi-card">
                            <div class="teknisi-avatar">
                                <i class="fa-solid fa-user-gear"></i>
                            </div>

                            <div>
                                <strong>{{ $t->nama_teknisi }}</strong>

                                <span class="badge badge-keahlian">
                                    {{ $t->keahlian === 'DB' ? 'Software/DB' : $t->keahlian }}
                                </span>

                                <p style="font-size:13px;color:#64748b;">
                                    Ketersediaan: {{ $t->ketersediaan }} Jam
                                </p>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>

            <button type="submit" class="btn" style="margin-top:20px;">
                Konfirmasi Pilihan Teknisi
            </button>
        </form>
    @else
        <div class="empty-state">
            <i class="fa-solid fa-triangle-exclamation"></i>

            <p>
                Tidak ada teknisi {{ $kategori }}
                yang tersedia untuk prioritas {{ $target }} jam.
            </p>

            <a href="{{ route('user.laporan.create') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>
    @endif
</div>

@endsection
