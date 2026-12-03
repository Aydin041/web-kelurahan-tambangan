@props(['umkm'])

@php
    $namaTampil = trim(str_replace('(Contoh)', '', $umkm->nama));
@endphp

<article class="card card-hover">
    <a href="{{ route('umkm.show', $umkm->slug) }}" class="card-media-link">
        <x-inisial-avatar
            :url="$umkm->fotoUrl()"
            :alt="$namaTampil"
            :inisial="$umkm->inisial()"
        />
    </a>
    <div class="card-body">
        <div class="actions-inline">
            <span class="badge badge-accent">{{ $umkm->labelKategori() }}</span>
            @if ($umkm->produk_count > 0)
                <span class="badge">{{ $umkm->produk_count }} menu</span>
            @endif
        </div>
        <h3 class="card-title">
            <a href="{{ route('umkm.show', $umkm->slug) }}">{{ $namaTampil }}</a>
        </h3>
        <div class="card-meta">
            Pemilik: {{ $umkm->pemilik }}
            @if ($umkm->rw)
                · RW {{ $umkm->rw }}
            @endif
        </div>
        <p class="card-desc">
            {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 105) }}
        </p>
        <div class="card-footer">
            <a href="{{ route('umkm.show', $umkm->slug) }}" class="btn btn-primary btn-sm" style="width: 100%;">
                Lihat Detail &amp; Menu
            </a>
        </div>
    </div>
</article>
