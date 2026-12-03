<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Panel Admin') — Portal UMKM Tambangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <span class="brand-badge">ADM</span>
                <span>Panel Admin Tambangan</span>
            </a>
            <button
                type="button"
                class="nav-toggle"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="menu-admin"
            >
                Menu
            </button>
            <nav id="menu-admin" class="nav-menu" data-nav-menu aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                    Dashboard
                </a>
                @can('umkm.kelola')
                    <a href="{{ route('admin.umkm.index') }}" class="nav-link {{ request()->routeIs('admin.umkm.*') ? 'is-active' : '' }}">
                        UMKM
                    </a>
                @endcan
                @can('kategori.kelola')
                    <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'is-active' : '' }}">
                        Kategori
                    </a>
                @endcan
                @can('proker.kelola')
                    <a href="{{ route('admin.proker.index') }}" class="nav-link {{ request()->routeIs('admin.proker.*') ? 'is-active' : '' }}">
                        Proker
                    </a>
                @endcan
                @can('galeri.kelola')
                    <a href="{{ route('admin.galeri.index') }}" class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'is-active' : '' }}">
                        Galeri
                    </a>
                @endcan
                @can('aspirasi.kelola')
                    <a href="{{ route('admin.aspirasi.index') }}" class="nav-link {{ request()->routeIs('admin.aspirasi.*') ? 'is-active' : '' }}">
                        Aspirasi
                    </a>
                @endcan
                @can('log.lihat')
                    <a href="{{ route('admin.log.index') }}" class="nav-link {{ request()->routeIs('admin.log.*') ? 'is-active' : '' }}">
                        Log
                    </a>
                @endcan
                @can('data.ekspor')
                    <a href="{{ route('admin.ekspor.index') }}" class="nav-link {{ request()->routeIs('admin.ekspor.*') ? 'is-active' : '' }}">
                        Ekspor
                    </a>
                @endcan
                @can('pengguna.kelola')
                    <a href="{{ route('admin.pengguna.index') }}" class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'is-active' : '' }}">
                        Pengguna
                    </a>
                @endcan
                @can('pengaturan.kelola')
                    <a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'is-active' : '' }}">
                        Pengaturan
                    </a>
                @endcan
                <a href="{{ route('beranda') }}" class="nav-link">
                    Lihat Situs
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="nav-button-logout">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="section">
        <div class="container">
            <x-flash />
            @yield('konten')
        </div>
    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
