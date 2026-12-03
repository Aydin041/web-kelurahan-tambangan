@extends('layouts.publik')

@section('judul', 'Galeri Dokumentasi — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <div>
                <h1 class="section-title" style="font-size: 1.7rem;">Galeri Dokumentasi Kegiatan</h1>
                <p class="section-subtitle">
                    Dokumentasi pendampingan UMKM dan program kerja KKN di Kelurahan Tambangan.
                </p>
            </div>
            <span class="badge">{{ $daftarGaleri->total() }} foto</span>
        </div>

        @if (count($daftarKategori) > 0)
            <div class="filter-bar">
                <div class="chip-list" role="navigation" aria-label="Filter kategori galeri">
                    <a
                        href="{{ route('galeri.index') }}"
                        class="chip {{ $kategoriAktif === '' ? 'is-active' : '' }}"
                    >
                        Semua Kategori
                    </a>
                    @foreach ($daftarKategori as $kode => $label)
                        <a
                            href="{{ route('galeri.index', ['kategori' => $kode]) }}"
                            class="chip {{ $kategoriAktif === $kode ? 'is-active' : '' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($daftarGaleri->isEmpty())
            <div class="card">
                <div class="card-body">
                    <p style="margin: 0; color: var(--text-secondary);">Belum ada foto galeri yang ditayangkan.</p>
                </div>
            </div>
        @else
            <div class="grid-cards">
                @foreach ($daftarGaleri as $foto)
                    @php
                        $judulFoto = trim(str_replace('(Contoh)', '', $foto->judul));
                    @endphp
                    <article class="card card-hover">
                        <button
                            type="button"
                            class="galeri-zoom-trigger"
                            data-zoom-src="{{ $foto->fotoUrl() }}"
                            data-zoom-title="{{ $judulFoto }}"
                            aria-label="Perbesar {{ $judulFoto }}"
                        >
                            <x-inisial-avatar
                                :url="$foto->fotoUrl()"
                                :alt="$judulFoto"
                                :inisial="$foto->inisial()"
                            />
                        </button>
                        <div class="card-body">
                            <div class="actions-inline">
                                <span class="badge badge-accent">{{ $foto->labelKategori() }}</span>
                                @if ($foto->tanggal_kegiatan)
                                    <span class="card-meta">{{ $foto->tanggal_kegiatan->format('d M Y') }}</span>
                                @endif
                            </div>
                            <h2 class="card-title" style="font-size: 1.02rem;">{{ $judulFoto }}</h2>
                            @if ($foto->proker && $foto->proker->status === 'tayang')
                                <a href="{{ route('masyarakat.show', $foto->proker->slug) }}" style="font-size: 0.88rem;">
                                    Lihat proker terkait &rarr;
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($daftarGaleri->hasPages())
                <div class="pagination-wrap">
                    {{ $daftarGaleri->links() }}
                </div>
            @endif
        @endif
    </div>
</section>

<dialog id="galeri-modal" class="galeri-modal" aria-label="Pratinjau foto">
    <div class="galeri-modal-box">
        <img id="galeri-modal-img" src="" alt="" class="galeri-modal-img">
        <div class="galeri-modal-footer">
            <strong id="galeri-modal-title"></strong>
            <button type="button" id="galeri-modal-close" class="btn btn-secondary btn-sm">Tutup</button>
        </div>
    </div>
</dialog>
@endsection
