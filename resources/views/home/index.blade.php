@extends('layouts.public')

@section('title', 'SIDIKU — Katalog UMKM Kelurahan Tambangan')

@section('content')
{{-- Hero Navy Radial Gradient --}}
<section class="text-white pt-12 pb-20 lg:pt-16 lg:pb-24" style="background: radial-gradient(ellipse at 70% 30%, #1a3672 0%, #0a1431 70%);">
    <div class="max-w-container mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-8 space-y-6">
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

            <div class="lg:col-span-4 flex justify-center lg:justify-end">
                <div class="bg-white/10 border border-white/20 backdrop-blur-md rounded-full p-4 shadow-2xl">
                    <img src="{{ asset('images/logo-kkn.jpg') }}" alt="Logo KKN Tematik 38 Desa Tambangan Kelompok 15" class="w-48 h-48 sm:w-56 sm:h-56 rounded-full object-contain bg-white p-3">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Overlapping Stat Cards --}}
<section class="max-w-container mx-auto px-4 sm:px-6 -mt-10 sm:-mt-12 relative z-10 mb-12">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">UMKM Terbit</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $publishedCount }}</p>
            </div>
            <span class="w-11 h-11 rounded-xl bg-gold-soft flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M16 2C10.477 2 6 6.477 6 12C6 19.5 16 30 16 30C16 30 26 19.5 26 12C26 6.477 21.523 2 16 2Z" fill="#D69A2D"/>
                    <circle cx="16" cy="12" r="4" fill="#FDF4E1"/>
                </svg>
            </span>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">Kategori Usaha</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $categoryCount }}</p>
            </div>
            <span class="w-11 h-11 rounded-xl bg-soft flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-ink" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                </svg>
            </span>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">Menu Digital</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $menuCount }}</p>
            </div>
            <span class="w-11 h-11 rounded-xl bg-gold-soft flex items-center justify-center shrink-0">
                <svg class="w-6 h-6 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <path d="M14 14h3v3h-3zM17 17h4v4h-4zM14 20h3"/>
                </svg>
            </span>
        </div>
    </div>
</section>

{{-- Bagian Gelap: Lihat Menu Lengkap --}}
<section class="bg-dark-band text-white mt-8">
    <div class="max-w-container mx-auto px-4 sm:px-6 py-14">
        <div class="max-w-2xl mb-10">
            <span class="inline-block px-3 py-1 rounded-full bg-dark-card text-gold text-xs font-semibold mb-3">Menu Digital</span>
            <h2 class="text-[22px] lg:text-[30px] font-extrabold">Lihat menu lengkap lewat satu scan</h2>
            <p class="text-sm sm:text-base text-white/75 mt-2">
                Setiap warung memiliki kode QR yang langsung terhubung ke folder menu Google Drive mereka.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-dark-card rounded-2xl p-6 border border-white/10">
                <div class="w-9 h-9 rounded-xl bg-gold text-[#0a1431] font-extrabold flex items-center justify-center mb-4">1</div>
                <h3 class="font-bold text-lg mb-2">Scan</h3>
                <p class="text-sm text-white/75">Arahkan kamera HP ke kode QR yang tertempel di meja atau etalase warung.</p>
            </div>
            <div class="bg-dark-card rounded-2xl p-6 border border-white/10">
                <div class="w-9 h-9 rounded-xl bg-gold text-[#0a1431] font-extrabold flex items-center justify-center mb-4">2</div>
                <h3 class="font-bold text-lg mb-2">Buka</h3>
                <p class="text-sm text-white/75">Folder Google Drive berisi daftar menu dan katalog produk langsung terbuka.</p>
            </div>
            <div class="bg-dark-card rounded-2xl p-6 border border-white/10">
                <div class="w-9 h-9 rounded-xl bg-gold text-[#0a1431] font-extrabold flex items-center justify-center mb-4">3</div>
                <h3 class="font-bold text-lg mb-2">Pilih</h3>
                <p class="text-sm text-white/75">Pilih menu favorit Anda lalu pesan langsung di tempat atau lewat WhatsApp.</p>
            </div>
        </div>
    </div>
</section>
@endsection
