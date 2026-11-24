<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Helpdesk')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body>

    <header class="header">
        <div class="header-inner">
            <div class="header-brand">
                <i class="fa-solid fa-headset"></i>
                <div>
                    <h1>IT Support &amp; Helpdesk</h1>
                    <p>Sistem Manajemen Layanan IT</p>
                </div>
            </div>
            <nav class="header-nav">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-book-open"></i> Knowledge Base
                        </a>
                        <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                            <i class="fa-solid fa-tags"></i> Kategori
                        </a>
                        <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                            <i class="fa-solid fa-clipboard-list"></i> Laporan
                        </a>
                        <a href="{{ route('admin.teknisi.index') }}" class="nav-link {{ request()->routeIs('admin.teknisi*') ? 'active' : '' }}">
                            <i class="fa-solid fa-wrench"></i> Teknisi
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-book-open"></i> Knowledge Base
                        </a>
                        <a href="{{ route('user.laporan.create') }}" class="nav-link {{ request()->routeIs('user.laporan*') ? 'active' : '' }}">
                            <i class="fa-solid fa-plus-circle"></i> Laporkan Masalah
                        </a>
                    @endif
                    <div class="account-bar">
                        <span class="account-name">
                            <i class="fa-solid fa-circle-user"></i>
                            {{ auth()->user()->name }}
                            <span class="role-badge role-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <i class="fa-solid fa-right-from-bracket"></i> Keluar
                            </button>
                        </form>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} IT Helpdesk — Sistem IT Support
    </footer>

</body>
</html>
