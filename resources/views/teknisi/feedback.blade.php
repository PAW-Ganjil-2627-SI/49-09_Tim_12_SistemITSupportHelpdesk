<!DOCTYPE html>
<html>

<head>
    <title>Permintaan Berhasil</title>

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
                Permintaan Berhasil
            </h1>

            <p>
                Teknisi berhasil dipilih.
            </p>

        </section>

        <section class="card">

            <div class="success">
                Permintaan Anda berhasil dikirim.
            </div>

            <h2>
                Detail Permintaan
            </h2>

            <p>
                <strong>Kategori Masalah:</strong><br>
                {{ $kategori }}
            </p>

            <p>
                <strong>Target Penyelesaian:</strong><br>
                {{ $target }} Jam
            </p>

            <p>
                <strong>Nama Teknisi:</strong><br>
                {{ $teknisi->nama_teknisi }}
            </p>

            <p>
                <strong>Keahlian:</strong><br>
                {{ $teknisi->keahlian === 'DB'
                    ? 'Database/Software Support'
                    : $teknisi->keahlian
                }}
            </p>

            <p>
                <strong>Kontak Internal Teknisi:</strong><br>
                {{ $teknisi->kontak_internal }}
            </p>

            <p>
                <strong>Kontak Anda:</strong><br>
                {{ $kontak_user }}
            </p>

        </section>

    </main>

</body>

</html>
