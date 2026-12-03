@extends('layouts.publik')

@section('judul', 'Portal UMKM & Pendamping Digital Kelurahan Tambangan')

@section('konten')
<section class="hero">
    <div class="container">
        <span class="hero-eyebrow">Kelurahan Tambangan · Mijen, Kota Semarang</span>
        <h1>Direktori UMKM &amp; QR Menu Tetap Kelurahan Tambangan</h1>
        <p>
            Temukan usaha mikro warga Tambangan beserta menu, harga, jam buka, dan lokasi usahanya.
            Setiap UMKM memiliki kode QR beralamat tetap agar kartu QR cetak tidak perlu diganti saat menu diperbarui.
        </p>
        <div class="hero-actions">
            <a href="{{ route('umkm.index') }}" class="btn btn-primary">
                Jelajahi Direktori UMKM
            </a>
            <a
                href="https://keltambangan.semarangkota.go.id"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-secondary"
            >
                Situs Resmi Kelurahan
            </a>
        </div>

        <div class="hero-stats">
            <div class="stat-box">
                <div class="stat-value">{{ $jumlahUmkm }}</div>
                <div class="stat-label">UMKM Tayang</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">{{ $jumlahProker }}</div>
                <div class="stat-label">Proker Pendampingan</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">QR Tetap</div>
                <div class="stat-label">Alamat /m/kode</div>
            </div>
            <div class="stat-box">
                <div class="stat-value">KKN 38</div>
                <div class="stat-label">Unwahas Kelompok 15</div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h2 class="section-title">UMKM Unggulan Kelurahan Tambangan</h2>
                <p class="section-subtitle">Usaha warga yang telah terdata dan siap dikunjungi atau dipesan.</p>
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

<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="grid-2">
            <div class="info-panel">
                <h2 class="section-title" style="margin-bottom: 8px;">Informasi Layanan Resmi &amp; Syarat IUMK</h2>
                <p style="margin: 0 0 10px; color: var(--text-secondary);">
                    Berita kelurahan, layanan kependudukan, dan profil kelembagaan tetap tersedia di situs resmi Kelurahan Tambangan.
                    Untuk pengurusan Izin Usaha Mikro dan Kecil (IUMK), warga dapat menyiapkan berkas berikut:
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
                <div class="card-body">
                    <h2 class="section-title" style="margin-bottom: 4px;">Cuplikan Program Kerja KKN</h2>
                    <p class="section-subtitle" style="margin: 0 0 10px;">
                        Kegiatan pendampingan digital dan pemberdayaan masyarakat di Kelurahan Tambangan.
                    </p>
                    @if ($prokerCuplikan->isEmpty())
                        <p style="margin: 0; color: var(--text-secondary);">
                            Belum ada cuplikan proker yang ditayangkan.
                        </p>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @foreach ($prokerCuplikan as $proker)
                                <div style="padding-bottom: 10px; border-bottom: 1px solid var(--border-card);">
                                    <span class="badge badge-accent">{{ $proker->labelKategori() }}</span>
                                    <h3 style="margin: 6px 0 4px; font-size: 1rem;">{{ $proker->judul }}</h3>
                                    <p style="margin: 0; font-size: 0.9rem; color: var(--text-secondary);">
                                        {{ $proker->ringkasan }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
