@extends('layouts.publik')

@php
    $namaTampil = trim(str_replace('(Contoh)', '', $umkm->nama));
    $alamatTampil = trim(str_replace('(Contoh)', '', $umkm->alamat));
@endphp

@section('judul', $namaTampil . ' — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section section-white">
    <div class="container">
        <div style="margin-bottom: 18px;">
            <a href="{{ route('umkm.index') }}" class="btn btn-secondary btn-sm">
                &larr; Kembali ke Direktori UMKM
            </a>
        </div>

        <div class="detail-layout">
            <div style="display: flex; flex-direction: column; gap: 24px;">
                <article class="card">
                    <x-inisial-avatar
                        :url="$umkm->fotoUrl()"
                        :alt="$namaTampil"
                        :inisial="$umkm->inisial()"
                        :lazy="false"
                    />
                    <div class="card-body" style="padding: 22px;">
                        <div class="actions-inline">
                            <span class="badge badge-accent">{{ $umkm->labelKategori() }}</span>
                            @if ($umkm->rt || $umkm->rw)
                                <span class="badge">
                                    {{ $umkm->rt ? 'RT ' . $umkm->rt : '' }}{{ $umkm->rt && $umkm->rw ? ' / ' : '' }}{{ $umkm->rw ? 'RW ' . $umkm->rw : '' }}
                                </span>
                            @endif
                        </div>

                        <h1 class="detail-title">{{ $namaTampil }}</h1>
                        <div class="card-meta">Pemilik: <strong>{{ $umkm->pemilik }}</strong></div>

                        <p style="margin: 10px 0; white-space: pre-line;">{{ $umkm->deskripsi }}</p>

                        <div class="detail-info-list">
                            <div>
                                <strong>Alamat:</strong> {{ $alamatTampil }}
                                @if ($umkm->rt || $umkm->rw)
                                    ({{ $umkm->rt ? 'RT ' . $umkm->rt : '' }}{{ $umkm->rt && $umkm->rw ? ' ' : '' }}{{ $umkm->rw ? 'RW ' . $umkm->rw : '' }})
                                @endif
                            </div>
                            @if ($umkm->jam_operasional)
                                <div>
                                    <strong>Jam Operasional:</strong> {{ $umkm->jam_operasional }}
                                </div>
                            @endif
                        </div>
                    </div>
                </article>

                <div>
                    <h2 class="section-title" style="margin-bottom: 14px;">Daftar Menu &amp; Produk</h2>
                    @if ($umkm->produk->isEmpty())
                        <div class="card">
                            <div class="card-body">
                                <p style="margin: 0; color: var(--text-secondary);">
                                    Daftar produk belum ditambahkan oleh admin.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="produk-list">
                            @foreach ($umkm->produk as $produk)
                                @php
                                    $namaProduk = trim(str_replace('(Contoh)', '', $produk->nama));
                                @endphp
                                <div class="produk-item">
                                    <x-inisial-avatar
                                        :url="$produk->fotoUrl()"
                                        :alt="$namaProduk"
                                        :inisial="$produk->inisial()"
                                        varian="kotak"
                                    />
                                    <div class="produk-info">
                                        <div class="produk-header-row">
                                            <h3 class="produk-nama">{{ $namaProduk }}</h3>
                                            <div class="produk-harga">{{ $produk->hargaFormat() }}</div>
                                        </div>
                                        @if ($produk->keterangan)
                                            <p class="produk-ket">{{ $produk->keterangan }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <aside class="detail-sidebar">
                <div class="card" style="margin-bottom: 16px;">
                    <div class="card-body" style="padding: 18px; gap: 12px;">
                        <h2 style="margin: 0; font-size: 1.08rem;">Kontak &amp; Lokasi</h2>

                        @if ($umkm->kontak_mode === 'whatsapp' && filled($umkm->wa_nomor))
                            <a
                                href="https://wa.me/{{ $umkm->wa_nomor }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-whatsapp"
                                style="width: 100%;"
                            >
                                Chat WhatsApp ({{ $umkm->wa_nomor }})
                            </a>
                        @elseif ($umkm->kontak_mode === 'via_kelurahan' && filled($kontakKelurahan))
                            <a
                                href="https://wa.me/{{ $kontakKelurahan }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-whatsapp"
                                style="width: 100%;"
                            >
                                Hubungi via Kelurahan ({{ $kontakKelurahan }})
                            </a>
                        @elseif ($umkm->kontak_mode === 'lokasi_saja')
                            <span class="badge" style="justify-content: center; padding: 8px 12px;">
                                Kunjungi langsung lokasi usaha
                            </span>
                        @endif

                        @if ($umkm->maps_url)
                            <a
                                href="{{ $umkm->maps_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-secondary"
                                style="width: 100%;"
                            >
                                Buka di Google Maps
                            </a>
                        @endif

                        @if ($umkm->menu_pdf_url)
                            <a
                                href="{{ $umkm->menu_pdf_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-secondary"
                                style="width: 100%;"
                            >
                                Lihat Menu PDF
                            </a>
                        @endif
                    </div>
                </div>

                <div class="qr-box">
                    <h2 style="margin: 0; font-size: 1.05rem;">Kode QR Menu Tetap</h2>
                    <div class="qr-svg-wrap" aria-label="QR Code {{ $namaTampil }}">
                        {!! $qrSvg !!}
                    </div>
                    <div style="font-size: 0.85rem; color: var(--text-secondary); word-break: break-all;">
                        Kode: <strong>{{ $umkm->kode }}</strong><br>
                        {{ $umkm->urlQr() }}
                    </div>
                    <a href="{{ route('umkm.cetak-qr', $umkm->slug) }}" class="btn btn-primary btn-sm" style="width: 100%;">
                        Buka Kartu QR Siap Cetak
                    </a>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
