<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin') — SIDIKU</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-bg text-ink">
    <div class="min-h-screen flex flex-col lg:flex-row">
        {{-- Sidebar Desktop --}}
        <aside class="hidden lg:flex lg:w-64 lg:flex-col bg-surface border-r border-border shrink-0">
            <div class="h-16 px-6 flex items-center gap-2.5 border-b border-border">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-accent text-white text-sm font-extrabold">S</span>
                <span class="font-extrabold text-lg text-ink">SIDIKU Admin</span>
            </div>

            <nav aria-label="Menu admin" class="flex-1 p-4 space-y-1 text-sm font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-soft text-accent-dark' : 'text-muted hover:bg-bg hover:text-ink' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.umkm.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.umkm.*') ? 'bg-soft text-accent-dark' : 'text-muted hover:bg-bg hover:text-ink' }}">
                    Kelola UMKM
                </a>
                <a href="{{ route('admin.kategori.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.kategori.*') ? 'bg-soft text-accent-dark' : 'text-muted hover:bg-bg hover:text-ink' }}">
                    Kategori
                </a>
                <a href="{{ route('admin.akun.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl {{ request()->routeIs('admin.akun.*') ? 'bg-soft text-accent-dark' : 'text-muted hover:bg-bg hover:text-ink' }}">
                    Ubah Password
                </a>
            </nav>

            <div class="p-4 border-t border-border space-y-2 text-sm">
                <a href="{{ route('home') }}" class="block px-3.5 py-2 rounded-xl text-muted hover:bg-bg hover:text-ink font-semibold">
                    &larr; Lihat Website Publik
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2 rounded-xl text-red-700 hover:bg-red-50 font-semibold">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Topbar Mobile --}}
        <header class="lg:hidden bg-surface border-b border-border px-4 py-3">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-extrabold text-ink">
                    <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-accent text-white text-xs">S</span>
                    <span>SIDIKU Admin</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-red-700 px-3 py-1.5 rounded-lg bg-red-50">Keluar</button>
                </form>
            </div>
            <nav class="flex gap-2 overflow-x-auto pt-3 pb-1 text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="shrink-0 px-3 py-1.5 rounded-full {{ request()->routeIs('admin.dashboard') ? 'bg-ink text-white' : 'bg-bg text-muted' }}">Dashboard</a>
                <a href="{{ route('admin.umkm.index') }}" class="shrink-0 px-3 py-1.5 rounded-full {{ request()->routeIs('admin.umkm.*') ? 'bg-ink text-white' : 'bg-bg text-muted' }}">UMKM</a>
                <a href="{{ route('admin.kategori.index') }}" class="shrink-0 px-3 py-1.5 rounded-full {{ request()->routeIs('admin.kategori.*') ? 'bg-ink text-white' : 'bg-bg text-muted' }}">Kategori</a>
                <a href="{{ route('admin.akun.edit') }}" class="shrink-0 px-3 py-1.5 rounded-full {{ request()->routeIs('admin.akun.*') ? 'bg-ink text-white' : 'bg-bg text-muted' }}">Password</a>
                <a href="{{ route('home') }}" class="shrink-0 px-3 py-1.5 rounded-full bg-bg text-accent">Publik</a>
            </nav>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-soft border border-accent/30 text-accent-dark px-4 py-3 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
