@props(['umkm'])

<article class="bg-surface border border-border rounded-2xl overflow-hidden flex flex-col shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-accent/40 transition-all duration-200">
    <a href="{{ route('umkm.show', $umkm->slug) }}" class="block aspect-[4/3] bg-placeholder overflow-hidden relative">
        @if ($umkm->coverPhoto)
            <img src="{{ $umkm->coverPhoto->url }}" alt="{{ $umkm->name }}" loading="lazy" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-accent-dark/60 font-bold text-sm">
                {{ $umkm->category->name }}
            </div>
        @endif
        @if ($umkm->menu_url)
            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-soft text-accent-dark text-xs font-semibold">
                Menu digital tersedia
            </span>
        @endif
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <div class="flex items-center justify-between gap-2 text-xs text-muted mb-1.5">
            <span class="font-semibold text-accent">{{ $umkm->category->name }}</span>
            @if ($umkm->rt_rw)
                <span>{{ $umkm->rt_rw }}</span>
            @endif
        </div>

        <h3 class="font-bold text-lg text-ink leading-snug">
            <a href="{{ route('umkm.show', $umkm->slug) }}" class="hover:text-accent">
                {{ $umkm->name }}
            </a>
        </h3>

        <p class="text-sm text-muted mt-2 line-clamp-2 flex-1">
            {{ $umkm->description }}
        </p>

        <div class="mt-4 pt-4 border-t border-border flex items-center justify-between gap-2">
            <a href="{{ route('umkm.show', $umkm->slug) }}" class="text-sm font-semibold text-accent hover:underline">
                Lihat detail &rarr;
            </a>
            @if ($umkm->whatsapp_url)
                <a href="{{ $umkm->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-3.5 py-2 rounded-xl bg-accent text-white text-xs font-semibold hover:bg-accent-dark transition-colors">
                    WhatsApp
                </a>
            @endif
        </div>
    </div>
</article>
