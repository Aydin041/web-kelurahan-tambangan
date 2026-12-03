<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Portal UMKM Kelurahan Tambangan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <a href="{{ route('beranda') }}" class="brand">
                <span class="brand-badge">KT</span>
                <span>Portal UMKM Tambangan</span>
            </a>
            <button
                type="button"
                class="nav-toggle"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="menu-publik"
            >
                Menu
            </button>
            <nav id="menu-publik" class="nav-menu" data-nav-menu aria-label="Navigasi utama">
                <a href="{{ route('beranda') }}" class="nav-link {{ request()->routeIs('beranda') ? 'is-active' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('umkm.index') }}" class="nav-link {{ request()->routeIs('umkm.*') ? 'is-active' : '' }}">
                    Direktori UMKM
                </a>
                <a href="{{ route('masyarakat.index') }}" class="nav-link {{ request()->routeIs('masyarakat.*') ? 'is-active' : '' }}">
                    Masyarakat
                </a>
                <a href="{{ route('galeri.index') }}" class="nav-link {{ request()->routeIs('galeri.*') ? 'is-active' : '' }}">
                    Galeri
                </a>
                <a href="{{ route('kontak.index') }}" class="nav-link {{ request()->routeIs('kontak.*') ? 'is-active' : '' }}">
                    Kontak
                </a>
                <a
                    href="https://keltambangan.semarangkota.go.id"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="nav-link"
                >
                    Situs Resmi Kelurahan
                </a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'is-active' : '' }}">
                        Masuk Admin
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('konten')
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <strong style="color: var(--text-primary);">Portal UMKM &amp; Pendamping Digital Kelurahan Tambangan</strong>
                <p style="margin: 6px 0 0;">
                    Kecamatan Mijen, Kota Semarang · KKN Tematik Periode 38 Unwahas, Kelompok 15.
                </p>
            </div>
            <div>
                <strong style="color: var(--text-primary);">Tautan Resmi Kelurahan</strong>
                <div class="footer-links" style="margin-top: 6px;">
                    <a href="{{ route('kontak.index') }}">
                        Kontak &amp; Aspirasi Warga
                    </a>
                    <a href="https://keltambangan.semarangkota.go.id" target="_blank" rel="noopener noreferrer">
                        Portal Resmi Kelurahan Tambangan
                    </a>
                    <a href="https://keltambangan.semarangkota.go.id/umkm" target="_blank" rel="noopener noreferrer">
                        Informasi IUMK Kelurahan
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
