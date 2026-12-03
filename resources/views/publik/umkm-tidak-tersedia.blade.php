@extends('layouts.publik')

@section('judul', 'UMKM Tidak Tersedia — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section">
    <div class="container" style="max-width: 640px;">
        <div class="card">
            <div class="card-body" style="padding: 28px 22px; text-align: center;">
                <span class="badge badge-warning" style="margin: 0 auto 8px;">Alamat QR</span>
                <h1 style="margin: 0 0 8px; font-size: 1.5rem;">UMKM tidak tersedia</h1>
                <p style="margin: 0 0 20px; color: var(--text-secondary);">
                    Halaman UMKM yang Anda pindai belum ditayangkan, sudah disembunyikan, atau kode QR tidak ditemukan.
                </p>
                <div class="actions-inline" style="justify-content: center;">
                    <a href="{{ route('umkm.index') }}" class="btn btn-primary">
                        Buka Direktori UMKM
                    </a>
                    <a href="{{ route('beranda') }}" class="btn btn-secondary">
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
