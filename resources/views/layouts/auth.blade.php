<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Helpdesk')</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

    <script>
        document.querySelectorAll('.auth-toggle').forEach(toggle => {
            const input = document.getElementById(toggle.getAttribute('aria-controls'));
            const icon = toggle.querySelector('i');
            const label = input.labels[0].textContent.replace('*', '').trim().toLowerCase();

            toggle.addEventListener('click', () => {
                const visible = input.type === 'password';
                input.type = visible ? 'text' : 'password';
                toggle.setAttribute('aria-label', (visible ? 'Sembunyikan ' : 'Tampilkan ') + label);
                icon.classList.toggle('fa-eye', !visible);
                icon.classList.toggle('fa-eye-slash', visible);
            });
        });
    </script>
</body>
</html>
