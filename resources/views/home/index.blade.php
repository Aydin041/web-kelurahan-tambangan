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

            <div class="lg:col-span-4">
                @php
                    $collageItems = $latestUmkms->filter(fn ($u) => $u->coverPhoto !== null)->take(3)->values();
                @endphp
                <div class="grid grid-cols-2 gap-3">
                    @for ($i = 0; $i < 3; $i++)
                        @php $item = $collageItems->get($i); @endphp
                        <div class="{{ $i === 0 ? 'col-span-2 aspect-[16/9]' : 'aspect-[4/3]' }} rounded-[20px] overflow-hidden border border-white/15 bg-dark-card shadow-lg">
                            @if ($item && $item->coverPhoto)
                                <img src="{{ $item->coverPhoto->url }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-dark-card to-[#1e4273] flex items-center justify-center text-white/40 text-xs font-semibold">
                                    {{ $item ? $item->name : 'UMKM Tambangan' }}
                                </div>
                            @endif
                        </div>
                    @endfor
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
            <span class="w-11 h-11 rounded-xl bg-soft text-accent flex items-center justify-center font-extrabold text-sm">U</span>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">Kategori Usaha</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $categoryCount }}</p>
            </div>
            <span class="w-11 h-11 rounded-xl bg-soft text-accent flex items-center justify-center font-extrabold text-sm">K</span>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-6 shadow-md flex items-center justify-between">
            <div>
                <span class="text-xs font-semibold text-muted uppercase tracking-wider">Menu Digital</span>
                <p class="text-3xl font-extrabold text-ink mt-1">{{ $menuCount }}</p>
            </div>
            <span class="w-11 h-11 rounded-xl bg-gold-soft text-gold flex items-center justify-center font-extrabold text-sm">QR</span>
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
