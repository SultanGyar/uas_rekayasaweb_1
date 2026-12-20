<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KlinikQ - Reservasi Poliklinik')</title>
    <link rel="stylesheet" href="{{ asset('css/klinikq.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <img src="{{ asset('images/logo-klinikq.png') }}" alt="KlinikQ" class="brand-logo">
            </a>

            @auth
                <div class="nav-links">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('admin.poli.index') }}" class="{{ request()->routeIs('admin.poli.*') ? 'active' : '' }}">Poli</a>
                        <a href="{{ route('admin.dokter.index') }}" class="{{ request()->routeIs('admin.dokter.*') ? 'active' : '' }}">Dokter</a>
                        <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">Jadwal</a>
                        <a href="{{ route('admin.reservasi.index') }}" class="{{ request()->routeIs('admin.reservasi.*') ? 'active' : '' }}">Reservasi</a>
                    @else
                        <a href="{{ route('pasien.dashboard') }}" class="{{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">Dashboard</a>
                        <a href="{{ route('pasien.reservasi.index') }}" class="{{ request()->routeIs('pasien.reservasi.index', 'pasien.reservasi.show') ? 'active' : '' }}">Reservasi Saya</a>
                        <a href="{{ route('pasien.reservasi.create') }}" class="{{ request()->routeIs('pasien.reservasi.create') ? 'active' : '' }}">Buat Reservasi</a>
                    @endif
                </div>

                <div class="nav-user">
                    <span>{{ auth()->user()->name }} &middot; {{ ucfirst(auth()->user()->role) }}</span>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-link-light">Keluar</button>
                    </form>
                </div>
            @else
                <div class="nav-links">
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a>
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Daftar</a>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container">
        @include('partials.alert')
        @yield('content')
    </main>
</body>
</html>
