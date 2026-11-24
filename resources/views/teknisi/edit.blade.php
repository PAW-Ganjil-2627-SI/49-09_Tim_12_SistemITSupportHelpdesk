<!DOCTYPE html>
<html>

<head>
    <title>Edit Teknisi</title>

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
                Edit Data Teknisi
            </h1>

            <p>
                Modul Teknisi / Support Staff
            </p>

        </section>

        <section class="card">

            <h2>
                Form Edit Teknisi
            </h2>

            <form
                action="{{ route('teknisi.update', $teknisi->id) }}"
                method="POST">

                @csrf

                @method('PUT')

                <label>
                    Nama Teknisi:
                </label>

                <br>

                <input
                    type="text"
                    name="nama_teknisi"
                    value="{{ $teknisi->nama_teknisi }}"
                    required>

                <br><br>

                <label>
                    Keahlian:
                </label>

                <br>

                <select
                    name="keahlian"
                    required>

                    <option
                        value="Network"
                        {{ $teknisi->keahlian == 'Network' ? 'selected' : '' }}>
                        Network
                    </option>

                    <option
                        value="DB"
                        {{ $teknisi->keahlian == 'DB' ? 'selected' : '' }}>
                        Database/Software Support
                    </option>

                    <option
                        value="Hardware"
                        {{ $teknisi->keahlian == 'Hardware' ? 'selected' : '' }}>
                        Hardware
                    </option>

                </select>

                <br><br>

                <label>
                    Kontak Internal:
                </label>

                <br>

                <input
                    type="text"
                    name="kontak_internal"
                    value="{{ $teknisi->kontak_internal }}"
                    required>

                <br><br>

                <label>
                    Ketersediaan:
                </label>

                <br>

                <select
                    name="ketersediaan"
                    required>

                    <option
                        value="6"
                        {{ $teknisi->ketersediaan == 6 ? 'selected' : '' }}>
                        6 Jam
                    </option>

                    <option
                        value="24"
                        {{ $teknisi->ketersediaan == 24 ? 'selected' : '' }}>
                        24 Jam
                    </option>

                    <option
                        value="48"
                        {{ $teknisi->ketersediaan == 48 ? 'selected' : '' }}>
                        48 Jam
                    </option>

                </select>

                <br><br>

                <button type="submit">
                    Simpan Perubahan
                </button>

            </form>

        </section>

    </main>

</body>

</html>
