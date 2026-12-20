@props(['dark' => true])

@php
    $titleColor = $dark ? '#FFFFFF' : '#1B2A6B';
    $subtitleColor = $dark ? '#A9BBC7' : '#5B6B8C';
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-[12px]']) }}>
    <x-kawung-mark :dark="$dark" class="h-[44px] w-[44px] shrink-0" />
    <div class="leading-none">
        <span class="block font-sans font-extrabold text-[27px] tracking-[0.035em]" style="color: {{ $titleColor }};">SIDIKU</span>
        <span class="block font-normal text-[11px] mt-1" style="color: {{ $subtitleColor }};">UMKM Tambangan</span>
    </div>
</div>
