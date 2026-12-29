@extends('layouts.public')

@section('title', 'Daftar UMKM — SIDIKU')

@section('content')
<div class="max-w-container mx-auto px-4 sm:px-6 py-10 animate-fade-up">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-ink">Daftar UMKM</h1>
        <p class="text-sm text-muted mt-1">Cari usaha warga atau saring berdasarkan kategori.</p>
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('umkm.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
        @if ($categorySlug !== '')
            <input type="hidden" name="kategori" value="{{ $categorySlug }}">
        @endif
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha atau produk..." class="flex-1 rounded-xl border-border bg-surface text-sm px-4 py-3 focus:border-accent focus:ring-accent">
        <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
            Cari UMKM
        </button>
    </form>

    {{-- Chip Kategori --}}
    <div class="flex gap-2 overflow-x-auto pb-4 mb-6">
        <a href="{{ route('umkm.index', array_filter(['q' => $search])) }}"
           class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold {{ $categorySlug === '' ? 'bg-ink text-white' : 'bg-surface border border-border text-muted hover:border-accent hover:text-accent' }}">
            Semua
        </a>
        @foreach ($categories as $category)
            <a href="{{ route('umkm.index', array_filter(['q' => $search, 'kategori' => $category->slug])) }}"
               class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold {{ $categorySlug === $category->slug ? 'bg-ink text-white' : 'bg-surface border border-border text-muted hover:border-accent hover:text-accent' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    {{-- Grid UMKM --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($umkms as $umkm)
            <x-umkm-card :umkm="$umkm" />
        @empty
            <div class="col-span-full bg-surface border border-border rounded-2xl p-10 text-center">
                <p class="text-muted text-sm">Tidak ada UMKM yang sesuai dengan pencarian Anda.</p>
                <a href="{{ route('umkm.index') }}" class="inline-block mt-3 text-sm font-semibold text-accent hover:underline">Reset filter</a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $umkms->links() }}
    </div>
</div>
@endsection
