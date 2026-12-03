@extends('layouts.publik')

@section('judul', 'Direktori UMKM — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section">
    <div class="container">
        <div class="section-header">
            <div>
                <h1 class="section-title" style="font-size: 1.65rem;">Direktori UMKM Kelurahan Tambangan</h1>
                <p class="section-subtitle">
                    Cari usaha berdasarkan nama, pemilik, atau pilih kategori usaha.
                </p>
            </div>
            <span class="badge">{{ $daftarUmkm->total() }} UMKM ditemukan</span>
        </div>

        <div class="filter-bar">
            <form action="{{ route('umkm.index') }}" method="GET" class="filter-form-row">
                @if ($kategoriAktif !== '')
                    <input type="hidden" name="kategori" value="{{ $kategoriAktif }}">
                @endif
                <input
                    type="search"
                    name="q"
                    value="{{ $cari }}"
                    class="form-control"
                    placeholder="Cari nama UMKM, pemilik, atau alamat..."
                    aria-label="Cari UMKM"
                >
                <button type="submit" class="btn btn-primary">Cari</button>
                @if ($cari !== '' || $kategoriAktif !== '')
                    <a href="{{ route('umkm.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </form>

            <div class="chip-list" role="navigation" aria-label="Filter kategori UMKM">
                <a
                    href="{{ route('umkm.index', $cari !== '' ? ['q' => $cari] : []) }}"
                    class="chip {{ $kategoriAktif === '' ? 'is-active' : '' }}"
                >
                    Semua Kategori
                </a>
                @foreach (\App\Models\Umkm::KATEGORI as $kodeKategori => $labelKategori)
                    <a
                        href="{{ route('umkm.index', array_filter(['q' => $cari, 'kategori' => $kodeKategori])) }}"
                        class="chip {{ $kategoriAktif === $kodeKategori ? 'is-active' : '' }}"
                    >
                        {{ $labelKategori }}
                    </a>
                @endforeach
            </div>
        </div>

        @if ($daftarUmkm->isEmpty())
            <div class="card">
                <div class="card-body">
                    <p style="margin: 0; color: var(--text-secondary);">
                        Tidak ada UMKM yang cocok dengan pencarian Anda. Coba ubah kata kunci atau reset filter kategori.
                    </p>
                </div>
            </div>
        @else
            <div class="grid-cards">
                @foreach ($daftarUmkm as $umkm)
                    <x-umkm-kartu :umkm="$umkm" />
                @endforeach
            </div>

            @if ($daftarUmkm->hasPages())
                <div class="pagination-wrap">
                    {{ $daftarUmkm->links() }}
                </div>
            @endif
        @endif

        <div class="info-panel" style="margin-top: 28px;">
            <h2 style="font-size: 1.1rem; margin-bottom: 6px;">Ringkasan Syarat Pengurusan IUMK</h2>
            <p style="margin: 0 0 8px; color: var(--text-secondary); font-size: 0.94rem;">
                Pelaku usaha di Kelurahan Tambangan dapat mengurus Izin Usaha Mikro dan Kecil (IUMK) dengan menyiapkan:
                surat pengantar RT/RW/Kelurahan, KTP, KK, pas foto 4x6 dua lembar, dan formulir IUMK.
            </p>
            <a
                href="https://keltambangan.semarangkota.go.id/umkm"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-secondary btn-sm"
            >
                Buka Halaman IUMK Situs Resmi Kelurahan
            </a>
        </div>
    </div>
</section>
@endsection
