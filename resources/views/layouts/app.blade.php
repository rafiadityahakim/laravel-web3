<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Aplikasi Laravel'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="app-shell bg-light font-sans antialiased">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark app-navbar">
        <div class="container">
            <a class="navbar-brand" href="/">Les Laravel</a>
            <button class="navbar-toggler" type="button" data-navigation-toggle
                    aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="app-nav-collapse" id="mainNavigation">
                <div class="navbar-nav me-auto">
                    @auth
                        <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                    @endauth
                    <a class="nav-link" href="{{ route('catatan.index') }}">Catatan</a>
                </div>
                <div class="navbar-nav align-items-lg-center">
                    @auth
                        <span class="navbar-text me-lg-3">{{ Auth::user()->name }}</span>
                        <a class="nav-link" href="{{ route('profile.edit') }}">Profil saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link">Logout</button>
                        </form>
                    @else
                        <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @isset($header)
        <header class="bg-white shadow-sm">
            <div class="container py-3">{{ $header }}</div>
        </header>
    @endisset

    <main class="container my-4 flex-grow-1">
        @php($flashMessage = session('sukses') ?? session('status'))
        @if ($flashMessage)
            <div id="actionToast" class="app-toast" role="status" aria-live="polite">
                <span>{{ $flashMessage }}</span>
                <button type="button" data-toast-close aria-label="Tutup notifikasi">&times;</button>
            </div>
        @endif

        @hasSection('content')
            @yield('content')
        @elseif(isset($slot))
            {{ $slot }}
        @endif
    </main>

    <footer class="bg-dark text-light text-center py-3 mt-5">
        <small>&copy; {{ date('Y') }} - Belajar Laravel 30 Hari</small>
    </footer>
</body>
</html>
