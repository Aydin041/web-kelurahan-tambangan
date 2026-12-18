@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-2xl font-extrabold text-ink">Dashboard</h1>
        <p class="text-sm text-muted mt-1">Ringkasan data UMKM Kelurahan Tambangan.</p>
    </div>
    <a href="{{ route('admin.umkm.create') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
        + Tambah UMKM
    </a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-surface border border-border rounded-2xl p-5">
        <p class="text-xs font-semibold text-muted uppercase tracking-wider">Total UMKM</p>
        <p class="text-3xl font-extrabold text-ink mt-2">{{ $totalUmkm }}</p>
    </div>
    <div class="bg-surface border border-border rounded-2xl p-5">
        <p class="text-xs font-semibold text-muted uppercase tracking-wider">Terbit</p>
        <p class="text-3xl font-extrabold text-accent mt-2">{{ $publishedCount }}</p>
    </div>
    <div class="bg-surface border border-border rounded-2xl p-5">
        <p class="text-xs font-semibold text-muted uppercase tracking-wider">Draf</p>
        <p class="text-3xl font-extrabold text-muted mt-2">{{ $draftCount }}</p>
    </div>
    <div class="bg-surface border border-border rounded-2xl p-5">
        <p class="text-xs font-semibold text-muted uppercase tracking-wider">Punya Menu</p>
        <p class="text-3xl font-extrabold text-ink mt-2">{{ $withMenuCount }}</p>
    </div>
</div>

<div class="bg-surface border border-border rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-border flex items-center justify-between">
        <h2 class="font-bold text-ink">5 UMKM Terakhir Diubah</h2>
        <a href="{{ route('admin.umkm.index') }}" class="text-sm font-semibold text-accent hover:underline">Lihat semua</a>
    </div>
    <div class="divide-y divide-border">
        @forelse ($recentUmkms as $umkm)
            <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <a href="{{ route('admin.umkm.edit', $umkm) }}" class="font-semibold text-ink hover:text-accent">
                        {{ $umkm->name }}
                    </a>
                    <p class="text-xs text-muted mt-0.5">
                        {{ $umkm->category->name }} &middot; Diubah {{ $umkm->updated_at->diffForHumans() }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $umkm->is_published ? 'bg-soft text-accent-dark' : 'bg-bg text-muted' }}">
                        {{ $umkm->is_published ? 'Terbit' : 'Draf' }}
                    </span>
                    <a href="{{ route('admin.umkm.edit', $umkm) }}" class="text-xs font-semibold text-accent hover:underline">Ubah</a>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-sm text-muted">Belum ada data UMKM.</div>
        @endforelse
    </div>
</div>
@endsection
