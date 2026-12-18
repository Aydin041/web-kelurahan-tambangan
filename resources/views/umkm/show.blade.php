@extends('layouts.public')

@section('title', $umkm->name . ' — SIDIKU')
@section('meta_description', \Illuminate\Support\Str::limit($umkm->description, 150))

@section('content')
<div class="max-w-container mx-auto px-4 sm:px-6 py-10">
    <nav aria-label="Breadcrumb" class="text-xs text-muted mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-accent">Beranda</a>
        <span>/</span>
        <a href="{{ route('umkm.index') }}" class="hover:text-accent">Daftar UMKM</a>
        <span>/</span>
        <span class="text-ink font-semibold">{{ $umkm->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Kolom Kiri: Galeri Foto --}}
        <div class="lg:col-span-6 space-y-3">
            @php
                $cover = $umkm->photos->firstWhere('is_cover', true) ?? $umkm->photos->first();
            @endphp
            <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-placeholder border border-border">
                @if ($cover)
                    <img src="{{ $cover->url }}" alt="{{ $cover->caption ?? $umkm->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-accent-dark/60 font-bold">
                        {{ $umkm->category->name }}
                    </div>
                @endif
            </div>

            @if ($umkm->photos->count() > 1)
                <div class="grid grid-cols-4 gap-3">
                    @foreach ($umkm->photos as $photo)
                        <div class="aspect-[4/3] rounded-xl overflow-hidden bg-placeholder border border-border">
                            <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? $umkm->name }}" loading="lazy" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Info Utama --}}
        <div class="lg:col-span-6 space-y-6">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-soft text-accent-dark text-xs font-semibold">
                    {{ $umkm->category->name }}
                </span>
                <h1 class="text-3xl font-extrabold text-ink mt-3">{{ $umkm->name }}</h1>
                <p class="text-sm text-muted mt-1">Pemilik: <span class="font-semibold text-ink">{{ $umkm->owner_name }}</span></p>
            </div>

            <p class="text-base text-ink/90 leading-relaxed">{{ $umkm->description }}</p>

            <div class="bg-surface border border-border rounded-2xl p-5 space-y-3 text-sm">
                <div>
                    <span class="text-xs font-semibold text-muted uppercase block">Alamat</span>
                    <span class="text-ink font-semibold">
                        {{ $umkm->address }}@if ($umkm->rt_rw), {{ $umkm->rt_rw }}@endif
                    </span>
                </div>
                @if ($umkm->opening_hours)
                    <div>
                        <span class="text-xs font-semibold text-muted uppercase block">Jam Buka</span>
                        <span class="text-ink font-semibold">{{ $umkm->opening_hours }}</span>
                    </div>
                @endif
                @if ($umkm->whatsapp)
                    <div>
                        <span class="text-xs font-semibold text-muted uppercase block">WhatsApp</span>
                        <span class="text-ink font-semibold">+{{ $umkm->whatsapp }}</span>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                @if ($umkm->whatsapp_url)
                    <a href="{{ $umkm->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="flex-1 inline-flex items-center justify-center px-6 py-3.5 rounded-xl bg-accent text-white font-semibold text-sm hover:bg-accent-dark transition-colors">
                        Hubungi via WhatsApp
                    </a>
                @endif
                @if ($umkm->latitude && $umkm->longitude)
                    <a href="{{ route('map', ['fokus' => $umkm->slug]) }}" class="flex-1 inline-flex items-center justify-center px-6 py-3.5 rounded-xl border border-accent text-accent font-semibold text-sm hover:bg-soft transition-colors">
                        Lihat di Peta
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Baris Bawah: Kartu Menu & Peta Mini --}}
    @if ($umkm->menu_url || ($umkm->latitude && $umkm->longitude))
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-10">
            @if ($umkm->menu_url)
                <div class="bg-surface border border-border rounded-2xl p-6 flex flex-col sm:flex-row items-center gap-6">
                    <div class="p-3 bg-white border border-border rounded-xl shrink-0">
                        {!! $qrSvg !!}
                    </div>
                    <div class="text-center sm:text-left">
                        <h2 class="font-bold text-xl text-ink">Menu lengkap</h2>
                        <p class="text-sm text-muted mt-1 mb-4">Scan untuk membuka folder menu di Google Drive atau klik tombol di bawah.</p>
                        <a href="{{ $umkm->menu_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
                            Buka menu &nearr;
                        </a>
                    </div>
                </div>
            @endif

            @if ($umkm->latitude && $umkm->longitude)
                <div class="bg-surface border border-border rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="font-bold text-lg text-ink">Lokasi Usaha</h2>
                        <a href="{{ route('map', ['fokus' => $umkm->slug]) }}" class="text-xs font-semibold text-accent hover:underline">Buka peta penuh &rarr;</a>
                    </div>
                    <div id="mini-map"
                         data-lat="{{ $umkm->latitude }}"
                         data-lng="{{ $umkm->longitude }}"
                         data-name="{{ $umkm->name }}"
                         class="w-full h-56 rounded-xl border border-border z-10"></div>
                </div>
            @endif
        </div>
    @endif

    {{-- UMKM Terkait --}}
    @if ($relatedUmkms->isNotEmpty())
        <section class="mt-14">
            <h2 class="text-2xl font-extrabold text-ink mb-6">UMKM Lain di Kategori {{ $umkm->category->name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($relatedUmkms as $related)
                    <x-umkm-card :umkm="$related" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
    @if ($umkm->latitude && $umkm->longitude)
        @vite('resources/js/map.js')
    @endif
@endpush
