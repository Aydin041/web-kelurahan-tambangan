@extends('layouts.admin')

@section('title', 'Ubah UMKM: ' . $umkm->name)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-extrabold text-ink">Ubah UMKM</h1>
        <p class="text-sm text-muted mt-1">{{ $umkm->name }} &middot; <code>/umkm/{{ $umkm->slug }}</code></p>
    </div>
    <div class="flex items-center gap-3">
        @if ($umkm->is_published)
            <a href="{{ route('umkm.show', $umkm->slug) }}" target="_blank" class="px-4 py-2 rounded-xl border border-accent text-accent text-xs font-semibold hover:bg-soft">
                Lihat Halaman Publik &nearr;
            </a>
        @endif
        <a href="{{ route('admin.umkm.index') }}" class="text-sm font-semibold text-muted hover:text-ink">&larr; Kembali</a>
    </div>
</div>

<form method="POST" action="{{ route('admin.umkm.update', $umkm) }}">
    @csrf
    @method('PUT')
    @include('admin.umkm._form')

    <div class="mt-6 flex items-center gap-3">
        <button type="submit" class="px-6 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
            Simpan Perubahan
        </button>
    </div>
</form>

{{-- Bagian Foto --}}
<div class="mt-8 bg-surface border border-border rounded-2xl p-6 space-y-5">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-bold text-lg text-ink">Foto Produk / Usaha</h2>
            <p class="text-xs text-muted">Maksimal 4 foto (JPG, PNG, WebP, maks 2 MB). Otomatis dikompres ke WebP.</p>
        </div>
        <span class="text-xs font-semibold text-muted">{{ $umkm->photos->count() }} / 4 foto</span>
    </div>

    @if ($umkm->photos->count() < 4)
        <form method="POST" action="{{ route('admin.umkm.foto.store', $umkm) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3 items-start sm:items-end">
            @csrf
            <div class="flex-1 w-full">
                <label for="photo" class="block text-xs font-semibold text-ink mb-1">Pilih Foto</label>
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" required class="block w-full text-sm text-muted file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-soft file:text-accent-dark hover:file:bg-accent hover:file:text-white">
                @error('photo') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="w-full sm:w-56">
                <label for="caption" class="block text-xs font-semibold text-ink mb-1">Keterangan (opsional)</label>
                <input type="text" id="caption" name="caption" placeholder="Tampak depan warung" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-ink text-white text-sm font-semibold hover:opacity-90">
                Unggah Foto
            </button>
        </form>
    @endif

    @if ($umkm->photos->isNotEmpty())
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2">
            @foreach ($umkm->photos as $photo)
                <div class="border border-border rounded-xl overflow-hidden bg-bg flex flex-col">
                    <div class="aspect-[4/3] bg-placeholder relative">
                        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? $umkm->name }}" class="w-full h-full object-cover">
                        @if ($photo->is_cover)
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-accent text-white text-[11px] font-semibold">Sampul</span>
                        @endif
                    </div>
                    <div class="p-2.5 flex items-center justify-between gap-2 text-xs">
                        @if (! $photo->is_cover)
                            <form method="POST" action="{{ route('admin.foto.sampul', $photo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-accent font-semibold hover:underline">Jadikan sampul</button>
                            </form>
                        @else
                            <span class="text-muted">Foto utama</span>
                        @endif
                        <form method="POST" action="{{ route('admin.foto.destroy', $photo) }}" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-700 font-semibold hover:underline">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Bagian QR Menu --}}
@if ($umkm->menu_url)
    <div class="mt-8 bg-surface border border-border rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-bold text-lg text-ink">Kode QR Menu Digital</h2>
            <p class="text-xs text-muted mt-1">Unduh QR untuk ditempel di warung atau cetak kartu A6.</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.umkm.qr', [$umkm, 'svg']) }}" class="px-4 py-2.5 rounded-xl border border-accent text-accent text-xs font-semibold hover:bg-soft">
                Unduh SVG
            </a>
            <a href="{{ route('admin.umkm.qr', [$umkm, 'png']) }}" class="px-4 py-2.5 rounded-xl border border-accent text-accent text-xs font-semibold hover:bg-soft">
                Unduh PNG
            </a>
            <a href="{{ route('admin.umkm.kartu-qr', $umkm) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-accent text-white text-xs font-semibold hover:bg-accent-dark">
                Cetak Kartu QR (A6)
            </a>
        </div>
    </div>
@endif
@endsection

@push('scripts')
    @vite('resources/js/coordinate-picker.js')
@endpush
