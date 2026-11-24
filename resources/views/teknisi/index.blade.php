<!DOCTYPE html>
<html>

<head>
    <title>IT Support & Helpdesk</title>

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
                Modul Teknisi / Support Staff
            </h1>

            <p>
                Pengelolaan Data Teknisi IT
            </p>

        </section>

        <section class="table-card">

            <div class="table-header">

                <h2>
                    Daftar Teknisi
                </h2>

                <a
                    class="tambah"
                    href="{{ route('teknisi.create') }}">

                    + Tambah Teknisi

                </a>

            </div>

            <table>

                <thead>

                    <tr>

                        <th>No</th>

                        <th>
                            Nama Teknisi
                        </th>

                        <th>
                            Keahlian
                        </th>

                        <th>
                            Kontak Internal
                        </th>

                        <th>
                            Ketersediaan
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse ($teknisis as $teknisi)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $teknisi->nama_teknisi }}
                            </td>

                            <td>
                                {{ $teknisi->keahlian === 'DB'
                                    ? 'Database/Software Support'
                                    : $teknisi->keahlian
                                }}
                            </td>

                            <td>
                                {{ $teknisi->kontak_internal }}
                            </td>

                            <td>
                                {{ $teknisi->ketersediaan }} Jam
                            </td>

                            <td>

                                <a
                                    class="edit"
                                    href="{{ route('teknisi.edit', $teknisi->id) }}">

                                    Edit

                                </a>

                                <form
                                    action="{{ route('teknisi.destroy', $teknisi->id) }}"
                                    method="POST"
                                    style="display: inline;">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        class="hapus"
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus data teknisi ini?')">

                                        Hapus

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="data-kosong">

                                Belum ada data teknisi.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </section>

    </main>

</body>

</html>
