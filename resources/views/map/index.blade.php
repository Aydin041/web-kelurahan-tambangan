@extends('layouts.public')

@section('title', 'Peta Persebaran UMKM — SIDIKU')

@section('content')
<div class="max-w-container mx-auto px-4 sm:px-6 py-10">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-ink">Peta Persebaran UMKM</h1>
        <p class="text-sm text-muted mt-1">Klik penanda untuk melihat informasi singkat dan membuka detail usaha.</p>
    </div>

    <div class="flex gap-2 overflow-x-auto pb-4 mb-4">
        <button type="button" data-map-category="" class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold bg-ink text-white">
            Semua
        </button>
        @foreach ($categories as $category)
            <button type="button" data-map-category="{{ $category->slug }}" class="shrink-0 px-4 py-2 rounded-full text-xs font-semibold bg-surface border border-border text-muted hover:border-accent hover:text-accent">
                {{ $category->name }}
            </button>
        @endforeach
    </div>

    <div id="sidiku-map"
         data-url="{{ route('map.data') }}"
         data-focus="{{ $focusSlug }}"
         data-default-lat="{{ config('sidiku.map.default_lat') }}"
         data-default-lng="{{ config('sidiku.map.default_lng') }}"
         data-default-zoom="{{ config('sidiku.map.default_zoom') }}"
         class="w-full h-[520px] rounded-2xl border border-border z-10"></div>
</div>
@endsection

@push('scripts')
    @vite('resources/js/map.js')
@endpush
