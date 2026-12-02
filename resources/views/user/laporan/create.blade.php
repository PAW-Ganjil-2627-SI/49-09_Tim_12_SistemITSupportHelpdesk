@extends('layouts.app')
@section('title', 'Laporkan Masalah IT')

@section('content')

<div class="user-report-page">
    <div class="user-report-header">
        <h1>Ada Kendala IT? Kami Siap Membantu!</h1>
        <p>Ceritakan kendala IT yang kamu alami melalui formulir berikut. Tim IT Support akan segera menindaklanjuti laporanmu.</p>
    </div>

    <section class="panel user-report-panel">
        <div class="report-guidance">
            <div class="guidance-heading"><strong>Wajib Dibaca Sebelum Mengirim Laporan!</strong></div>
            <p>Agar kami dapat memahami dan menangani kendalamu dengan lebih baik:</p>
            <ul>
                <li>Pilih kategori masalah yang paling sesuai.</li>
                <li>Ceritakan kendala yang kamu alami secara jelas dan lengkap.</li>
                <li>Masukkan kontak aktif yang bisa dihubungi.</li>
                <li>Pastikan informasi yang diberikan sudah sesuai sebelum mengirim laporan.</li>
            </ul>
        </div>

        <form action="{{ route('user.laporan.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="kategori_masalah_id">Kategori Masalah</label>
                <select name="kategori_masalah_id" id="kategori_masalah_id" required>
                    <option value="">Pilih kategori masalah</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}" {{ old('kategori_masalah_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori }} — {{ $item->prioritas }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_masalah_id') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Detail Masalah</label>
                <textarea name="deskripsi" id="deskripsi" rows="5"
                    placeholder="Ceritakan kendala yang kamu alami secara lengkap. Contoh: Laptop saya tidak dapat terhubung ke Wi-Fi sejak pagi..." required>{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="kontak_user">Kontak yang Bisa Dihubungi</label>
                <input type="text" name="kontak_user" id="kontak_user" value="{{ old('kontak_user') }}"
                    placeholder="Contoh: 081234567890" maxlength="255" required>
                @error('kontak_user') <small class="form-error">{{ $message }}</small> @enderror
            </div>

            <div class="report-submit">
                <button type="submit" class="btn-submit-report">
                    Kirim Laporan <span aria-hidden="true">→</span>
                </button>
            </div>
        </form>
    </section>
</div>

@endsection
