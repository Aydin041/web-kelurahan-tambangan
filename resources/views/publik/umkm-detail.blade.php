@extends('layouts.publik')

@section('judul', $umkm->nama . ' — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section">
    <div class="container">
        <div style="margin-bottom: 16px;">
            <a href="{{ route('umkm.index') }}" class="btn btn-secondary btn-sm">
                &larr; Kembali ke Direktori UMKM
            </a>
        </div>

        <div class="detail-layout">
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <article class="card">
                    <x-inisial-avatar
                        :url="$umkm->fotoUrl()"
                        :alt="$umkm->nama"
                        :inisial="$umkm->inisial()"
                    />
                    <div class="card-body">
                        <div class="actions-inline">
                            <span class="badge badge-accent">{{ $umkm->labelKategori() }}</span>
                            @if ($umkm->rt || $umkm->rw)
                                <span class="badge">
                                    {{ $umkm->rt ? 'RT ' . $umkm->rt : '' }}{{ $umkm->rt && $umkm->rw ? ' / ' : '' }}{{ $umkm->rw ? 'RW ' . $umkm->rw : '' }}
                                </span>
                            @endif
                        </div>

                        <h1 style="margin: 4px 0; font-size: 1.65rem; line-height: 1.25;">{{ $umkm->nama }}</h1>
                        <div class="card-meta">Pemilik: <strong>{{ $umkm->pemilik }}</strong></div>

                        <p style="margin: 8px 0; white-space: pre-line;">{{ $umkm->deskripsi }}</p>

                        <div style="border-top: 1px solid var(--border-card); padding-top: 14px; display: flex; flex-direction: column; gap: 8px;">
                            <div>
                                <strong>Alamat:</strong> {{ $umkm->alamat }}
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

                        <div class="actions-inline" style="margin-top: 12px;">
                            @if ($umkm->kontak_mode === 'whatsapp' && filled($umkm->wa_nomor))
                                <a
                                    href="https://wa.me/{{ $umkm->wa_nomor }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-whatsapp"
                                >
                                    Chat WhatsApp ({{ $umkm->wa_nomor }})
                                </a>
                            @elseif ($umkm->kontak_mode === 'via_kelurahan' && filled($kontakKelurahan))
                                <a
                                    href="https://wa.me/{{ $kontakKelurahan }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-whatsapp"
                                >
                                    Hubungi via Kelurahan ({{ $kontakKelurahan }})
                                </a>
                            @elseif ($umkm->kontak_mode === 'lokasi_saja')
                                <span class="badge">Kunjungi langsung lokasi usaha</span>
                            @endif

                            @if ($umkm->maps_url)
                                <a
                                    href="{{ $umkm->maps_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-secondary"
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
                                >
                                    Lihat Menu PDF
                                </a>
                            @endif
                        </div>
                    </div>
                </article>

                <div>
                    <h2 class="section-title" style="margin-bottom: 12px;">Daftar Menu &amp; Produk</h2>
                    @if ($umkm->produk->isEmpty())
                        <div class="card">
                            <div class="card-body">
                                <p style="margin: 0; color: var(--text-secondary);">
                                    Daftar produk belum ditambahkan oleh admin.
                                </p>
                            </div>
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @foreach ($umkm->produk as $produk)
                                <div class="produk-item">
                                    <x-inisial-avatar
                                        :url="$produk->fotoUrl()"
                                        :alt="$produk->nama"
                                        :inisial="$produk->inisial()"
                                        varian="kotak"
                                    />
                                    <div class="produk-info">
                                        <h3 class="produk-nama">{{ $produk->nama }}</h3>
                                        <div class="produk-harga">{{ $produk->hargaFormat() }}</div>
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

            <aside>
                <div class="qr-box">
                    <h2 style="margin: 0; font-size: 1.05rem;">Kode QR Menu Tetap</h2>
                    <div class="qr-svg-wrap" aria-label="QR Code {{ $umkm->nama }}">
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
