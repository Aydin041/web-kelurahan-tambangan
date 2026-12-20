@extends('layouts.public')

@section('title', 'Tentang SIDIKU — Kelurahan Tambangan')

@section('content')
<div class="max-w-container mx-auto px-4 sm:px-6 py-12 animate-fade-up">
    <div class="max-w-3xl space-y-6">
        <div class="flex items-center gap-4">
            <img src="{{ asset('images/logo-kkn.jpg') }}" alt="Logo KKN Tematik 38 Unwahas Kelompok 15" class="h-14 w-14 rounded-xl object-contain bg-white border border-border p-1 shadow-sm shrink-0">
            <div>
                <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-gold-soft text-ink border border-gold/30 text-xs font-semibold">
                    Program KKN Tematik 38 Unwahas Kelompok 15
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-ink mt-1">Tentang SIDIKU</h1>
            </div>
        </div>
        <p class="text-base text-muted leading-relaxed">
            <strong>SIDIKU</strong> (Sistem Informasi Direktori UMKM) adalah website katalog usaha warga Kelurahan Tambangan, Kecamatan Mijen, Kota Semarang. Platform ini dikembangkan sebagai luaran program kerja KKN Tematik Periode 38 Universitas Wahid Hasyim (Unwahas) Kelompok 15.
        </p>

        <div class="bg-surface border border-border rounded-2xl p-6 space-y-3">
            <h2 class="font-bold text-lg text-ink">Tujuan Program</h2>
            <ul class="list-disc list-inside text-sm text-muted space-y-2">
                <li>Memudahkan warga dan pengunjung menemukan UMKM lokal di Kelurahan Tambangan.</li>
                <li>Memetakan lokasi usaha warga secara terbuka menggunakan OpenStreetMap.</li>
                <li>Menyediakan akses menu digital melalui Google Drive dan kode QR siap cetak di warung.</li>
            </ul>
        </div>

        @if (config('sidiku.contact_whatsapp'))
            <div class="bg-soft rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="font-bold text-ink">Ingin mendaftarkan usaha Anda?</h2>
                    <p class="text-sm text-accent-dark mt-0.5">Hubungi pengelola SIDIKU Kelurahan Tambangan melalui WhatsApp.</p>
                </div>
                <a href="https://wa.me/{{ config('sidiku.contact_whatsapp') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark">
                    Hubungi Pengelola
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
