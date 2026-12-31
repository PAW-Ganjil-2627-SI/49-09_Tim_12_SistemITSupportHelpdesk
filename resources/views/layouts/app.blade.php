<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'IT Support & Helpdesk')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body class="{{ Auth::check() ? 'dashboard-body' : '' }}">

    @if (Auth::check())

        @php
            $role = Auth::user()->role;
            $initials = \Illuminate\Support\Str::of(Auth::user()->name)
                ->squish()
                ->explode(' ')
                ->take(2)
                ->map(fn ($word) => mb_substr($word, 0, 1))
                ->implode('');

            // Menu Admin
            if ($role === 'admin') {
                $menu = [
                    [
                        'label' => 'Kelola Laporan',
                        'route' => 'admin.laporan.index',
                    ],
                    [
                        'label' => 'Kelola Teknisi',
                        'route' => 'admin.teknisi.index',
                    ],
                    [
                        'label' => 'Kelola Panduan',
                        'route' => 'admin.artikel.index',
                    ],
                ];
            }

            // Menu User
            else {
                $menu = [
                    [
                        'label' => 'Laporkan Masalah',
                        'route' => 'user.laporan.create',
                    ],
                    [
                        'label' => 'Panduan IT Support',
                        'route' => 'user.artikel.index',
                    ],
                ];
            }
        @endphp

        <div class="app-shell">

            <!-- SIDEBAR -->
            <aside class="sidebar">

                <!-- BRAND -->
                <div class="sidebar-brand">
                    <div>
                        <h2>IT SUPPORT</h2>
                        <span>HELPDESK SYSTEM</span>
                    </div>
                </div>

                <!-- MENU NAVIGASI -->
                <nav class="sidebar-menu">

                    @foreach ($menu as $item)

                        @php
                            $namaRoute = $item['route'];
                            $routeTersedia = Route::has($namaRoute);
                            $polaAktif = str_replace('.index', '.*', $namaRoute);
                        @endphp

                        @if ($routeTersedia)

                            <a
                                href="{{ route($namaRoute) }}"
                                class="{{ request()->routeIs($polaAktif) ? 'active' : '' }}"
                            >
                                {{ $item['label'] }}
                            </a>

                        @else

                            <a
                                href="#"
                                class="menu-disabled"
                                style="opacity: 0.65; cursor: not-allowed;"
                                onclick="return false;"
                            >
                                {{ $item['label'] }}
                            </a>

                        @endif

                    @endforeach

                </nav>

                <!-- PROFIL DAN LOGOUT -->
                <div class="sidebar-bottom">

                    <div class="sidebar-profile">
                        <div class="sidebar-avatar" aria-hidden="true">{{ mb_substr(mb_strtoupper($initials), 0, 2) }}</div>
                        <div class="sidebar-profile-info">
                            <strong>{{ Auth::user()->name }}</strong>
                            <span>{{ $role === 'admin' ? 'Administrator' : 'Pengguna' }}</span>
                        </div>
                    </div>

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="logout-form"
                    >
                        @csrf

                        <button type="submit" class="logout-button">
                            <i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>
                            Keluar
                        </button>
                    </form>

                </div>

            </aside>

            <!-- KONTEN UTAMA -->
            <main class="main-area">

                <div class="main-content">

                    <!-- NOTIFIKASI SUKSES -->
                    @if (session('success') && !request()->routeIs('admin.teknisi.index', 'admin.artikel.index', 'admin.laporan.index'))
                        <div class="alert success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- NOTIFIKASI ERROR -->
                    @if ($errors->any() && !request()->routeIs(
                    'admin.teknisi.create',
                    'admin.teknisi.edit',
                    'user.laporan.create'
                    ))
                        <div class="alert error">
                        <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                        </ul>
                        </div>
                    @endif

                    <!-- KONTEN HALAMAN -->
                    @yield('content')

                </div>

            </main>

        </div>

    @else

        <!-- LAYOUT HALAMAN PUBLIK -->
        <div class="container">

            <header class="top-banner">
                <h1>IT SUPPORT &amp; HELPDESK</h1>
            </header>

            <!-- NOTIFIKASI SUKSES -->
            @if (session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- NOTIFIKASI ERROR -->
            @if ($errors->any())
                <div class="alert error">
                    <ul style="margin: 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- KONTEN HALAMAN PUBLIK -->
            @yield('content')

        </div>

    @endif

</body>
</html>
