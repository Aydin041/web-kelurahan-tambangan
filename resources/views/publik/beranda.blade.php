@extends('layouts.publik')

@section('judul', 'Portal UMKM & Pendamping Digital Kelurahan Tambangan')

@section('konten')
@php
    $adaHeroFoto = file_exists(public_path('img/dummy/hero.jpg'));
@endphp

<section class="hero-foto">
    @if ($adaHeroFoto)
        <img
            src="{{ asset('img/dummy/hero.jpg') }}"
            alt="Suasana usaha warga Kelurahan Tambangan"
            width="1400"
            height="933"
            decoding="async"
            class="hero-bg-img"
        >
    @endif
    <div class="hero-overlay" aria-hidden="true"></div>

    <div class="container hero-content">
        <span class="hero-chip">Kelurahan Tambangan · Mijen, Kota Semarang</span>
        <h1>
            Direktori <span class="hero-accent">UMKM</span> &amp; QR Menu Tetap Kelurahan Tambangan
        </h1>
        <p class="hero-tagline">
            Temukan usaha mikro warga Tambangan lengkap dengan daftar menu, harga, jam buka, dan alamat QR tetap yang tidak perlu dicetak ulang.
        </p>
        <div class="hero-actions">
            <a href="{{ route('umkm.index') }}" class="btn btn-primary">
                Jelajahi Direktori UMKM
            </a>
            <a
                href="https://keltambangan.semarangkota.go.id"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-outline-light"
            >
                Situs Resmi Kelurahan
            </a>
        </div>
    </div>
</section>

<div class="container hero-summary-wrap">
    <div class="hero-summary-row" aria-label="Ringkasan portal UMKM">
        <div class="summary-card">
            <div class="stat-value">{{ $jumlahUmkm }}</div>
            <div class="stat-label">UMKM Tayang</div>
        </div>
        <div class="summary-card">
            <div class="stat-value">{{ $jumlahKategori }}</div>
            <div class="stat-label">Kategori Usaha</div>
        </div>
        <div class="summary-card">
            <div class="stat-value">{{ $jumlahProker }}</div>
            <div class="stat-label">Proker Pendampingan</div>
        </div>
    </div>
</div>

<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">UMKM Unggulan Kelurahan Tambangan</h2>
                <p class="section-subtitle">Usaha warga yang telah terdata dan siap dikunjungi atau dipesan langsung.</p>
            </div>
            <a href="{{ route('umkm.index') }}" class="btn btn-secondary btn-sm">
                Lihat Semua UMKM
            </a>
        </div>

        @if ($umkmUnggulan->isEmpty())
            <div class="card">
                <div class="card-body">
                    <p style="margin: 0; color: var(--text-secondary);">
                        Belum ada data UMKM yang ditayangkan saat ini.
                    </p>
                </div>
            </div>
        @else
            <div class="grid-cards">
                @foreach ($umkmUnggulan as $umkm)
                    <x-umkm-kartu :umkm="$umkm" />
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section section-cream">
    <div class="container">
        <div class="grid-2">
            <div class="info-panel">
                <h2 class="section-title" style="margin-bottom: 10px;">Layanan Resmi &amp; Syarat IUMK</h2>
                <p style="margin: 0 0 12px; color: var(--text-secondary);">
                    Berita kelurahan, layanan kependudukan, dan profil kelembagaan tetap tersedia di situs resmi Kelurahan Tambangan.
                    Untuk mengurus Izin Usaha Mikro dan Kecil (IUMK), warga dapat menyiapkan berkas berikut:
                </p>
                <ul>
                    <li>Surat pengantar RT / RW / Kelurahan</li>
                    <li>Fotokopi KTP</li>
                    <li>Fotokopi Kartu Keluarga (KK)</li>
                    <li>Pas foto 4x6 sebanyak dua lembar</li>
                    <li>Formulir permohonan IUMK</li>
                </ul>
                <div class="actions-inline">
                    <a
                        href="https://keltambangan.semarangkota.go.id/umkm"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary btn-sm"
                    >
                        Sumber Resmi IUMK Kelurahan
                    </a>
                    <a
                        href="https://keltambangan.semarangkota.go.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-secondary btn-sm"
                    >
                        keltambangan.semarangkota.go.id
                    </a>
                </div>
            </div>

            <div class="card">
                <div class="card-body" style="padding: 20px;">
                    <h2 class="section-title" style="margin-bottom: 4px;">Cuplikan Program Kerja KKN</h2>
                    <p class="section-subtitle" style="margin: 0 0 14px;">
                        Kegiatan pendampingan digital dan pemberdayaan masyarakat di Kelurahan Tambangan.
                    </p>
                    @if ($prokerCuplikan->isEmpty())
                        <p style="margin: 0; color: var(--text-secondary);">
                            Belum ada cuplikan proker yang ditayangkan.
                        </p>
                    @else
                        <div class="proker-list">
                            @foreach ($prokerCuplikan as $proker)
                                @php
                                    $judulProker = trim(str_replace('(Contoh)', '', $proker->judul));
                                @endphp
                                <div class="proker-item">
                                    <span class="badge badge-accent">{{ $proker->labelKategori() }}</span>
                                    <h3>
                                        <a href="{{ route('masyarakat.show', $proker->slug) }}" style="color: var(--text-primary); text-decoration: none;">
                                            {{ $judulProker }}
                                        </a>
                                    </h3>
                                    <p>{{ $proker->ringkasan }}</p>
                                </div>
                            @endforeach
                        </div>
                        <div style="margin-top: 14px;">
                            <a href="{{ route('masyarakat.index') }}" class="btn btn-secondary btn-sm">
                                Lihat Semua Proker
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
