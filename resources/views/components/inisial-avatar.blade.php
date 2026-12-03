@props([
    'url' => null,
    'alt' => '',
    'inisial' => 'U',
    'varian' => 'cover',
])

@if ($url)
    <img
        src="{{ $url }}"
        alt="{{ $alt }}"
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
