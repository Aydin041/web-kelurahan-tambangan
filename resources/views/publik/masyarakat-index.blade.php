@extends('layouts.publik')

@section('judul', 'Program Kerja KKN — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <div>
                <h1 class="section-title" style="font-size: 1.7rem;">Program Kerja &amp; Pemberdayaan Masyarakat</h1>
                <p class="section-subtitle">
                    Daftar program kerja KKN Tematik Periode 38 Unwahas Kelompok 15 di Kelurahan Tambangan.
                </p>
            </div>
            <span class="badge">{{ $daftarProker->total() }} proker tayang</span>
        </div>

        @if (count($daftarKategori) > 0)
            <div class="filter-bar">
                <div class="chip-list" role="navigation" aria-label="Filter kategori proker">
                    <a
                        href="{{ route('masyarakat.index') }}"
                        class="chip {{ $kategoriAktif === '' ? 'is-active' : '' }}"
                    >
                        Semua Kategori
                    </a>
                    @foreach ($daftarKategori as $kode => $label)
                        <a
                            href="{{ route('masyarakat.index', ['kategori' => $kode]) }}"
                            class="chip {{ $kategoriAktif === $kode ? 'is-active' : '' }}"
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($daftarProker->isEmpty())
            <div class="card">
                <div class="card-body">
                    <p style="margin: 0; color: var(--text-secondary);">
                        Belum ada program kerja yang ditayangkan untuk kategori ini.
                    </p>
                </div>
            </div>
        @else
            <div class="grid-cards">
                @foreach ($daftarProker as $proker)
                    @php
                        $judulProker = trim(str_replace('(Contoh)', '', $proker->judul));
                    @endphp
                    <article class="card card-hover">
                        <a href="{{ route('masyarakat.show', $proker->slug) }}" class="card-media-link">
                            <x-inisial-avatar
                                :url="$proker->fotoUrl()"
                                :alt="$judulProker"
                                :inisial="$proker->inisial()"
                            />
                        </a>
                        <div class="card-body">
                            <div class="actions-inline">
                                <span class="badge badge-accent">{{ $proker->labelKategori() }}</span>
                                @if ($proker->galeri_count > 0)
                                    <span class="badge">{{ $proker->galeri_count }} foto</span>
                                @endif
                            </div>
                            <h2 class="card-title">
                                <a href="{{ route('masyarakat.show', $proker->slug) }}">{{ $judulProker }}</a>
                            </h2>
                            @if ($proker->tanggal_mulai)
                                <div class="card-meta">
                                    {{ $proker->tanggal_mulai->format('d M Y') }}
                                    @if ($proker->tanggal_selesai)
                                        – {{ $proker->tanggal_selesai->format('d M Y') }}
                                    @endif
                                </div>
                            @endif
                            <p class="card-desc">{{ \Illuminate\Support\Str::limit($proker->ringkasan, 120) }}</p>
                            <div class="card-footer">
                                <a href="{{ route('masyarakat.show', $proker->slug) }}" class="btn btn-primary btn-sm" style="width: 100%;">
                                    Baca Selengkapnya
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($daftarProker->hasPages())
                <div class="pagination-wrap">
                    {{ $daftarProker->links() }}
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
