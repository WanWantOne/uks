<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UKS') - Sistem Informasi UKS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar">
        <a class="navbar-brand" href="{{ route('dashboard') }}">UKS</a>

        <div class="navbar-menu">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
               href="{{ route('dashboard') }}">
                Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}"
               href="{{ route('siswa.index') }}">
                Siswa
            </a>
            <a class="nav-link {{ request()->routeIs('obat.*') ? 'active' : '' }}"
               href="{{ route('obat.index') }}">
                Obat
            </a>
            <a class="nav-link {{ request()->routeIs('kunjungan.*') ? 'active' : '' }}"
               href="{{ route('kunjungan.index') }}">
                Kunjungan
            </a>
        </div>
    </nav>

    <main class="main">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
