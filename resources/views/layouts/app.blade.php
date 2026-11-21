
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'IT Helpdesk')</title>

    <!-- CSS Website -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Font Awesome untuk ikon kategori -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

    <!-- HEADER WEBSITE -->
    <header class="header">
        <h1>📚 Knowledge Base</h1>
        <p>Pusat panduan & solusi mandiri IT Support</p>
    </header>


    <!-- KONTEN UTAMA -->
    <main class="container">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>


    <!-- FOOTER -->
    <footer class="footer">
        © {{ date('Y') }} IT Helpdesk — Modul Knowledge Base (Laravel)
    </footer>

</body>
</html>
