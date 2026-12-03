@extends('layouts.admin')

@section('judul', 'Ekspor Data CSV')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Ekspor Data CSV</h1>
        <p class="section-subtitle">Khusus Super Admin: unduh cadangan data UMKM dan produk dalam format CSV (UTF-8 BOM).</p>
    </div>
</div>

<div class="grid-2" style="max-width: 820px;">
    <div class="card">
        <div class="card-body" style="padding: 20px;">
            <h2 class="section-title" style="font-size: 1.2rem; margin-bottom: 6px;">Data UMKM</h2>
            <p style="margin: 0 0 14px; color: var(--text-secondary);">
                Mencakup seluruh kolom data UMKM ({{ $jumlahUmkm }} data) beserta nama kategorinya.
            </p>
            <a href="{{ route('admin.ekspor.umkm') }}" class="btn btn-primary">
                Unduh CSV UMKM
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 20px;">
            <h2 class="section-title" style="font-size: 1.2rem; margin-bottom: 6px;">Data Produk &amp; Menu</h2>
            <p style="margin: 0 0 14px; color: var(--text-secondary);">
                Mencakup seluruh daftar produk ({{ $jumlahProduk }} data) beserta nama dan kode UMKM-nya.
            </p>
            <a href="{{ route('admin.ekspor.produk') }}" class="btn btn-primary">
                Unduh CSV Produk
            </a>
        </div>
    </div>
</div>
@endsection
