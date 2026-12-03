@props(['umkm'])

<article class="card">
    <a href="{{ route('umkm.show', $umkm->slug) }}" style="text-decoration: none;">
        <x-inisial-avatar
            :url="$umkm->fotoUrl()"
            :alt="$umkm->nama"
            :inisial="$umkm->inisial()"
        />
    </a>
    <div class="card-body">
        <div class="actions-inline">
            <span class="badge badge-accent">{{ $umkm->labelKategori() }}</span>
            @if ($umkm->produk_count > 0)
                <span class="badge">{{ $umkm->produk_count }} menu/produk</span>
            @endif
        </div>
        <h3 class="card-title">
            <a href="{{ route('umkm.show', $umkm->slug) }}">{{ $umkm->nama }}</a>
        </h3>
        <div class="card-meta">
            Pemilik: {{ $umkm->pemilik }}
            @if ($umkm->rw)
                · RW {{ $umkm->rw }}
            @endif
        </div>
        <p style="margin: 0; color: var(--text-secondary); font-size: 0.92rem;">
            {{ \Illuminate\Support\Str::limit($umkm->deskripsi, 110) }}
        </p>
        <div class="card-footer">
            <a href="{{ route('umkm.show', $umkm->slug) }}" class="btn btn-primary btn-sm">
                Lihat Detail &amp; Menu
            </a>
        </div>
    </div>
</article>
