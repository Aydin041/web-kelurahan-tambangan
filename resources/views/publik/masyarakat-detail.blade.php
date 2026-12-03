@extends('layouts.publik')

@php
    $judulProker = trim(str_replace('(Contoh)', '', $proker->judul));
@endphp

@section('judul', $judulProker . ' — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section section-white">
    <div class="container">
        <div style="margin-bottom: 18px;">
            <a href="{{ route('masyarakat.index') }}" class="btn btn-secondary btn-sm">
                &larr; Kembali ke Daftar Proker
            </a>
        </div>

        <article class="card" style="margin-bottom: 28px;">
            <x-inisial-avatar
                :url="$proker->fotoUrl()"
                :alt="$judulProker"
                :inisial="$proker->inisial()"
                :lazy="false"
            />
            <div class="card-body" style="padding: 22px;">
                <div class="actions-inline">
                    <span class="badge badge-accent">{{ $proker->labelKategori() }}</span>
                    @if ($proker->tanggal_mulai)
                        <span class="badge">
                            {{ $proker->tanggal_mulai->format('d M Y') }}
                            @if ($proker->tanggal_selesai)
                                – {{ $proker->tanggal_selesai->format('d M Y') }}
                            @endif
                        </span>
                    @endif
                </div>

                <h1 class="detail-title">{{ $judulProker }}</h1>

                <div class="info-panel" style="margin: 12px 0;">
                    <h2 style="font-size: 1.05rem; margin-bottom: 6px;">Tujuan Program</h2>
                    <p style="margin: 0;">{{ $proker->tujuan }}</p>
                </div>

                <div style="white-space: pre-line; line-height: 1.7;">{{ $proker->isi }}</div>
            </div>
        </article>

        <div>
            <div class="section-header">
                <h2 class="section-title">Dokumentasi Foto Proker</h2>
                <a href="{{ route('galeri.index', ['kategori' => $proker->kategori]) }}" class="btn btn-secondary btn-sm">
                    Lihat Galeri Lainnya
                </a>
            </div>

            @if ($proker->galeri->isEmpty())
                <div class="card">
                    <div class="card-body">
                        <p style="margin: 0; color: var(--text-secondary);">Belum ada foto dokumentasi untuk proker ini.</p>
                    </div>
                </div>
            @else
                <div class="grid-cards">
                    @foreach ($proker->galeri as $foto)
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
                                <h3 class="card-title" style="font-size: 1rem;">{{ $judulFoto }}</h3>
                                @if ($foto->tanggal_kegiatan)
                                    <div class="card-meta">{{ $foto->tanggal_kegiatan->format('d M Y') }}</div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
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
