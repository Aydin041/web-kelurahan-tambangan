@extends('layouts.public')

@section('title', 'Terjadi Kesalahan — SIDIKU')

@section('content')
<div class="max-w-container mx-auto px-4 sm:px-6 py-20 text-center">
    <span class="inline-block px-3.5 py-1 rounded-full bg-red-100 text-red-800 text-xs font-semibold mb-4">500</span>
    <h1 class="text-3xl font-extrabold text-ink">Terjadi kesalahan pada server</h1>
    <p class="text-sm text-muted mt-2 max-w-md mx-auto">Silakan coba beberapa saat lagi atau kembali ke halaman beranda.</p>
    <a href="{{ route('home') }}" class="inline-flex items-center justify-center mt-6 px-6 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark">
        Kembali ke Beranda
    </a>
</div>
@endsection
