<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SIDIKU — Katalog UMKM Kelurahan Tambangan')</title>
    <meta name="description" content="@yield('meta_description', 'Sistem Informasi Direktori UMKM Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang. Temukan usaha warga, lokasi peta, WhatsApp, dan menu digital.')">

    <meta property="og:title" content="@yield('title', 'SIDIKU — Katalog UMKM Kelurahan Tambangan')">
    <meta property="og:description" content="@yield('meta_description', 'Katalog UMKM Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col bg-bg text-ink">
    <header class="sticky top-0 z-40 bg-surface/95 backdrop-blur border-b border-border">
        <div class="max-w-container mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-xl tracking-tight text-ink focus:outline-none focus-visible:ring-2 focus-visible:ring-accent rounded-lg px-1">
                <img src="{{ asset('images/logo-kkn.jpg') }}" alt="Logo KKN Tematik 38 Kelompok 15" class="w-9 h-9 rounded-xl object-contain bg-white border border-border p-0.5">
                <span>SIDIKU</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 text-sm font-semibold">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-accent' : 'text-muted hover:text-ink' }} transition-colors">Beranda</a>
                <a href="{{ route('umkm.index') }}" class="{{ request()->routeIs('umkm.*') ? 'text-accent' : 'text-muted hover:text-ink' }} transition-colors">Daftar UMKM</a>
                <a href="{{ route('map') }}" class="{{ request()->routeIs('map') ? 'text-accent' : 'text-muted hover:text-ink' }} transition-colors">Peta</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-accent' : 'text-muted hover:text-ink' }} transition-colors">Tentang</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-soft text-accent-dark hover:bg-accent hover:text-white transition-colors">Panel Admin</a>
                @else
                    <a href="{{ route('login') }}" class="text-muted hover:text-ink transition-colors">Masuk</a>
                @endauth
            </nav>

            <button type="button" id="mobile-menu-btn" aria-label="Buka menu navigasi" aria-expanded="false" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-border text-ink hover:bg-soft focus:outline-none focus-visible:ring-2 focus-visible:ring-accent">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden md:hidden border-t border-border bg-surface px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'bg-soft text-accent-dark' : 'text-ink hover:bg-bg' }}">Beranda</a>
            <a href="{{ route('umkm.index') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('umkm.*') ? 'bg-soft text-accent-dark' : 'text-ink hover:bg-bg' }}">Daftar UMKM</a>
            <a href="{{ route('map') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('map') ? 'bg-soft text-accent-dark' : 'text-ink hover:bg-bg' }}">Peta</a>
            <a href="{{ route('about') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('about') ? 'bg-soft text-accent-dark' : 'text-ink hover:bg-bg' }}">Tentang</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold bg-accent text-white">Panel Admin</a>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2.5 rounded-xl text-sm font-semibold text-muted hover:bg-bg">Masuk Admin</a>
            @endauth
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-surface border-t border-border mt-16">
        <div class="max-w-container mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2.5 font-extrabold text-lg text-ink mb-2">
                    <img src="{{ asset('images/logo-kkn.jpg') }}" alt="Logo KKN Tematik 38 Kelompok 15" class="w-8 h-8 rounded-lg object-contain bg-white border border-border p-0.5">
                    <span>SIDIKU</span>
                </div>
                <p class="text-muted leading-relaxed">
                    Katalog UMKM Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang. Program Kerja KKN Tematik Periode 38 Unwahas Kelompok 15.
                </p>
            </div>
            <div>
                <h3 class="font-semibold text-ink mb-3">Navigasi</h3>
                <ul class="space-y-2 text-muted">
                    <li><a href="{{ route('home') }}" class="hover:text-accent">Beranda</a></li>
                    <li><a href="{{ route('umkm.index') }}" class="hover:text-accent">Daftar UMKM</a></li>
                    <li><a href="{{ route('map') }}" class="hover:text-accent">Peta Persebaran</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-accent">Tentang Program</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-ink mb-3">Pengelola</h3>
                <p class="text-muted mb-3">Kelurahan Tambangan, Kec. Mijen, Semarang.</p>
                <a href="{{ route('login') }}" class="inline-flex items-center text-accent font-semibold hover:underline">Masuk Panel Admin &rarr;</a>
            </div>
        </div>
        <div class="border-t border-border py-4 text-center text-xs text-muted">
            &copy; {{ date('Y') }} SIDIKU Kelurahan Tambangan. KKN Tematik 38 Unwahas Kelompok 15.
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
            const menu = document.getElementById('mobile-menu');
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', String(!expanded));
            menu.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
