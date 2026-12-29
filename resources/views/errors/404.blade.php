@extends('layouts.public')

@section('title', 'Halaman Tidak Ditemukan — SIDIKU')

@section('content')
<div class="max-w-container mx-auto px-4 sm:px-6 py-20 text-center">
    <span class="inline-block px-3.5 py-1 rounded-full bg-soft text-accent-dark text-xs font-semibold mb-4">404</span>
    <h1 class="text-3xl font-extrabold text-ink">Halaman tidak ditemukan</h1>
    <p class="text-sm text-muted mt-2 max-w-md mx-auto">Maaf, halaman atau UMKM yang Anda cari tidak tersedia atau sudah dipindahkan.</p>
    <a href="{{ route('home') }}" class="inline-flex items-center justify-center mt-6 px-6 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark">
        Kembali ke Beranda
    </a>
</div>
@endsection
