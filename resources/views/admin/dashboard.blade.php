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
    <div class="bg-surface border border-border rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-muted uppercase tracking-wider">Total UMKM</p>
            <p class="text-3xl font-extrabold text-ink mt-2">{{ $totalUmkm }}</p>
        </div>
        <svg class="w-8 h-8 text-[#D69A2D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/>
            <path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/>
            <path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/>
            <path d="M2 7h20"/>
        </svg>
    </div>
    <div class="bg-surface border border-border rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-muted uppercase tracking-wider">Terbit</p>
            <p class="text-3xl font-extrabold text-accent mt-2">{{ $publishedCount }}</p>
        </div>
        <svg class="w-8 h-8 text-[#D69A2D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
            <polyline points="22 4 12 14.01 9 11.01"/>
        </svg>
    </div>
    <div class="bg-surface border border-border rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-muted uppercase tracking-wider">Draf</p>
            <p class="text-3xl font-extrabold text-muted mt-2">{{ $draftCount }}</p>
        </div>
        <svg class="w-8 h-8 text-[#D69A2D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
            <polyline points="14 2 14 8 20 8"/>
        </svg>
    </div>
    <div class="bg-surface border border-border rounded-2xl p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-muted uppercase tracking-wider">Punya Menu</p>
            <p class="text-3xl font-extrabold text-ink mt-2">{{ $withMenuCount }}</p>
        </div>
        <svg class="w-8 h-8 text-[#D69A2D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect width="5" height="5" x="3" y="3" rx="1"/>
            <rect width="5" height="5" x="16" y="3" rx="1"/>
            <rect width="5" height="5" x="3" y="16" rx="1"/>
            <path d="M21 16h-3a2 2 0 0 0-2 2v3"/>
            <path d="M21 21v.01"/>
            <path d="M12 7v3a2 2 0 0 1-2 2H7"/>
        </svg>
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
