@props(['holeColor' => '#0a1431', 'subtitle' => 'UMKM Tambangan'])

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <svg class="w-8 h-8 shrink-0" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <path d="M16 2C10.477 2 6 6.477 6 12C6 19.5 16 30 16 30C16 30 26 19.5 26 12C26 6.477 21.523 2 16 2Z" fill="#D69A2D"/>
        <circle cx="16" cy="12" r="4" fill="{{ $holeColor }}"/>
    </svg>
    <div class="leading-none">
        <span class="block text-white font-medium text-xl tracking-[1px]">SIDIKU</span>
        <span class="block text-slate-300 text-[11px] font-normal mt-1 tracking-wide">{{ $subtitle }}</span>
    </div>
</div>
