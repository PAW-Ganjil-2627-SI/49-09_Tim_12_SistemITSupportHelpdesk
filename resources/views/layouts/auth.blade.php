<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Helpdesk')</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">

    <div class="auth-wrapper">

        {{-- Bagian kiri: gambar ilustrasi --}}
        <div class="auth-image-panel">
            <img
                src="{{ asset('images/technical-support.jpg') }}"
                alt="IT Support Helpdesk"
                class="auth-side-image"
            >
        </div>

        {{-- Bagian kanan: form Login atau Daftar --}}
        <div class="auth-form-panel">
            @yield('content')
        </div>

    </div>

</body>
</html>
