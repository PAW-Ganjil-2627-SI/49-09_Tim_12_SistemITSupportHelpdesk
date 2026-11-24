<!DOCTYPE html>
<html>

<head>
    <title>Pilih Teknisi</title>

    <link
        rel="stylesheet"
        href="{{ asset('css/style.css') }}">
</head>

<body class="teknisi-module">

    <header>
        <h2>IT Support & Helpdesk</h2>
    </header>

    <main>

        <section class="judul-halaman">

            <h1>
                Pilih Teknisi
            </h1>

            <p>
                Pilih teknisi yang tersedia sesuai kebutuhan Anda.
            </p>

        </section>

        <section class="card">

            <h2>
                Teknisi Tersedia
            </h2>

            <label>
                Kategori Masalah
            </label>

            <div class="info-box">
                {{ $kategori }}
            </div>

            <br>

            <label>
                Target Penyelesaian
            </label>

            <div class="info-box">
                {{ $target }} Jam
            </div>

            <br>

            @if ($teknisis->count() > 0)

                <form
                    action="{{ route('teknisi.pilih.store') }}"
                    method="POST">

                    @csrf

                    <input
                        type="hidden"
                        name="laporan_id"
                        value="{{ $laporan->id }}">

                    <input
                        type="hidden"
                        name="kategori"
                        value="{{ $kategori }}">

                    <input
                        type="hidden"
                        name="target"
                        value="{{ $target }}">

                    <label>
                        Pilih Teknisi
                    </label>

                    <br>

                    <select
                        name="teknisi_id"
                        required>

                        <option value="">
                            -- Pilih Teknisi --
                        </option>

                        @foreach ($teknisis as $teknisi)

                            <option value="{{ $teknisi->id }}">

                                {{ $teknisi->nama_teknisi }}
                                -
                                {{ $teknisi->keahlian === 'DB'
                                    ? 'Database/Software Support'
                                    : $teknisi->keahlian
                                }}

                            </option>

                        @endforeach

                    </select>

                    <br><br>

                    <label>
                        Nomor Telepon
                    </label>

                    <br>

                    <div class="phone-input">

                        <span>
                            +62
                        </span>

                        <input
                            type="tel"
                            name="kontak_user"
                            placeholder="81234567890"
                            pattern="[0-9]{9,13}"
                            minlength="9"
                            maxlength="13"
                            required>

                    </div>

                    <br><br>

                    <button type="submit">
                        Pilih Teknisi
                    </button>

                </form>

            @else

                <div class="success">

                    Tidak ada teknisi
                    {{ $kategori }}
                    yang tersedia untuk target
                    {{ $target }} jam.

                    <br><br>

                    Silakan kembali dan pilih
                    target penyelesaian lainnya.

                </div>

            @endif

        </section>

    </main>

</body>

</html>
