@extends('layouts.public')

@section('title', 'SIDIKU — Katalog UMKM Kelurahan Tambangan')

@section('content')
{{-- Hero Navy Radial Gradient --}}
<section class="text-white pt-12 pb-20 lg:pt-16 lg:pb-24" style="background: radial-gradient(ellipse at 70% 30%, #1a3672 0%, #0a1431 70%);">
    <div class="max-w-container mx-auto px-4 sm:px-6">
        <div class="max-w-3xl space-y-6">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/20 text-white text-xs font-semibold backdrop-blur-sm">
                <span class="w-2 h-2 rounded-full bg-gold"></span>
                Kelurahan Tambangan &middot; Kec. Mijen, Semarang
            </span>
            <h1 class="text-[32px] lg:text-[50px] font-extrabold leading-[1.12] tracking-tight">
                Temukan Usaha Warga <span class="text-gold">Kelurahan Tambangan</span>
            </h1>
            <p class="text-base sm:text-lg text-slate-200 max-w-2xl leading-relaxed pl-4 border-l-4 border-gold">
                Jelajahi katalog UMKM lokal, lihat lokasi di peta, hubungi langsung lewat WhatsApp, dan buka menu digital lengkap dalam satu sentuhan.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <a href="{{ route('umkm.index') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-gold text-[#0a1431] font-bold text-sm hover:opacity-90 transition-opacity">
                    Lihat Daftar UMKM
                </a>
                <a href="{{ route('map') }}" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-white/10 border border-white/20 text-white font-semibold text-sm hover:bg-white/20 transition-colors">
                    Buka Peta Persebaran
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Overlapping Stat Cards --}}
<section class="max-w-container mx-auto px-4 sm:px-6 -mt-10 sm:-mt-12 relative z-10 mb-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">UMKM Terbit</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $publishedCount }}</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-soft text-accent flex items-center justify-center font-extrabold text-sm">U</span>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">Kategori Usaha</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $categoryCount }}</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-soft text-accent flex items-center justify-center font-extrabold text-sm">K</span>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">Menu Digital</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $menuCount }}</p>
            </div>
            <span class="w-10 h-10 rounded-xl bg-gold-soft text-gold flex items-center justify-center font-extrabold text-sm">QR</span>
        </div>
    </div>
</section>

{{-- Jelajahi UMKM --}}
<section class="max-w-container mx-auto px-4 sm:px-6 py-10">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
        <div>
            <h2 class="text-[22px] lg:text-[30px] font-extrabold text-ink">Jelajahi UMKM</h2>
            <p class="text-sm text-muted mt-1">Usaha terbaru dari warga Kelurahan Tambangan.</p>
        </div>
        <a href="{{ route('umkm.index') }}" class="text-sm font-semibold text-accent hover:underline">
            Lihat semua UMKM &rarr;
        </a>
    </div>

    <div class="flex gap-2 overflow-x-auto pb-4 mb-6">
        <a href="{{ route('umkm.index') }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold bg-ink text-white">
            Semua
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('umkm.index', ['kategori' => $category->slug]) }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold bg-surface border border-border text-muted hover:border-accent hover:text-accent">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($latestUmkms as $umkm)
            <x-umkm-card :umkm="$umkm" />
        @empty
            <div class="col-span-full bg-surface border border-border rounded-2xl p-10 text-center text-muted">
                Belum ada UMKM yang diterbitkan.
            </div>
        @endforelse
    </div>
</section>

{{-- Cuplikan Peta --}}
<section class="max-w-container mx-auto px-4 sm:px-6 py-10">
    <div class="bg-surface border border-border rounded-2xl p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-[22px] lg:text-[30px] font-extrabold text-ink">Peta Persebaran UMKM</h2>
                <p class="text-sm text-muted mt-1">Temukan lokasi usaha terdekat di Kelurahan Tambangan.</p>
            </div>
            <a href="{{ route('map') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-accent text-accent text-sm font-semibold hover:bg-soft">
                Buka Peta Penuh
            </a>
        </div>
        <div id="sidiku-map"
             data-url="{{ route('map.data') }}"
             data-default-lat="{{ config('sidiku.map.default_lat') }}"
             data-default-lng="{{ config('sidiku.map.default_lng') }}"
             data-default-zoom="{{ config('sidiku.map.default_zoom') }}"
             class="w-full h-80 rounded-xl border border-border z-10"></div>
    </div>
</section>

{{-- Bagian Gelap: Lihat Menu Lengkap --}}
<section class="bg-dark-band text-white mt-12">
    <div class="max-w-container mx-auto px-4 sm:px-6 py-14">
        <div class="max-w-2xl mb-10">
            <span class="inline-block px-3 py-1 rounded-full bg-dark-card text-soft text-xs font-semibold mb-3">Menu Digital</span>
            <h2 class="text-[22px] lg:text-[30px] font-extrabold">Lihat menu lengkap lewat satu scan</h2>
            <p class="text-sm sm:text-base text-white/75 mt-2">
                Setiap warung memiliki kode QR yang langsung terhubung ke folder menu Google Drive mereka.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-dark-card rounded-2xl p-6">
                <div class="w-9 h-9 rounded-xl bg-accent text-white font-extrabold flex items-center justify-center mb-4">1</div>
                <h3 class="font-bold text-lg mb-2">Scan</h3>
                <p class="text-sm text-white/75">Arahkan kamera HP ke kode QR yang tertempel di meja atau etalase warung.</p>
            </div>
            <div class="bg-dark-card rounded-2xl p-6">
                <div class="w-9 h-9 rounded-xl bg-accent text-white font-extrabold flex items-center justify-center mb-4">2</div>
                <h3 class="font-bold text-lg mb-2">Buka</h3>
                <p class="text-sm text-white/75">Folder Google Drive berisi daftar menu dan katalog produk langsung terbuka.</p>
            </div>
            <div class="bg-dark-card rounded-2xl p-6">
                <div class="w-9 h-9 rounded-xl bg-accent text-white font-extrabold flex items-center justify-center mb-4">3</div>
                <h3 class="font-bold text-lg mb-2">Pilih</h3>
                <p class="text-sm text-white/75">Pilih menu favorit Anda lalu pesan langsung di tempat atau lewat WhatsApp.</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    @vite('resources/js/map.js')
@endpush
