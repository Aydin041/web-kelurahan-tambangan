@props([
    'url' => null,
    'alt' => '',
    'inisial' => 'U',
    'varian' => 'cover',
    'lazy' => true,
])

@if ($url)
    <img
        src="{{ $url }}"
        alt="{{ $alt }}"
        width="{{ $varian === 'kotak' ? 72 : 800 }}"
        height="{{ $varian === 'kotak' ? 72 : 500 }}"
        @if ($lazy) loading="lazy" @endif
        decoding="async"
        class="{{ $varian === 'kotak' ? 'produk-thumb' : 'media-cover' }}"
    >
@else
    <div
        class="{{ $varian === 'kotak' ? 'avatar-inisial-kotak' : 'avatar-inisial' }}"
        aria-label="{{ $alt }}"
    >
        {{ $inisial }}
    </div>
@endif
