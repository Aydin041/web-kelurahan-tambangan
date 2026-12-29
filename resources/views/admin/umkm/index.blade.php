@extends('layouts.admin')

@section('title', 'Kelola UMKM')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-ink">Kelola UMKM</h1>
        <p class="text-sm text-muted mt-1">Tambah, ubah, terbitkan, atau kelola foto &amp; QR menu UMKM.</p>
    </div>
    <a href="{{ route('admin.umkm.create') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark transition-colors">
        + Tambah UMKM
    </a>
</div>

<form method="GET" action="{{ route('admin.umkm.index') }}" class="bg-surface border border-border rounded-2xl p-4 mb-6 flex flex-col sm:flex-row gap-3">
    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama usaha atau pemilik..." class="flex-1 rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
    <select name="status" class="rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
        <option value="">Semua Status</option>
        <option value="published" @selected($status === 'published')>Terbit</option>
        <option value="draft" @selected($status === 'draft')>Draf</option>
    </select>
    <button type="submit" class="px-5 py-2.5 rounded-xl bg-ink text-white text-sm font-semibold hover:opacity-90">Cari</button>
</form>

<div class="bg-surface border border-border rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-bg border-b border-border text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Usaha</th>
                    <th class="px-5 py-3.5 font-semibold">Kategori</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                    <th class="px-5 py-3.5 font-semibold">Menu</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($umkms as $umkm)
                    <tr class="hover:bg-bg/50">
                        <td class="px-5 py-4">
                            <div class="font-semibold text-ink">{{ $umkm->name }}</div>
                            <div class="text-xs text-muted">{{ $umkm->owner_name }}</div>
                        </td>
                        <td class="px-5 py-4 text-muted">{{ $umkm->category->name }}</td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.umkm.publikasi', $umkm) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $umkm->is_published ? 'bg-soft text-accent-dark' : 'bg-bg text-muted border border-border' }}">
                                    {{ $umkm->is_published ? 'Terbit' : 'Draf' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-4 text-xs">
                            @if ($umkm->menu_url)
                                <a href="{{ route('admin.umkm.kartu-qr', $umkm) }}" target="_blank" class="text-accent font-semibold hover:underline">Kartu QR</a>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('admin.umkm.edit', $umkm) }}" class="text-accent font-semibold hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('admin.umkm.destroy', $umkm) }}" class="inline" onsubmit="return confirm('Hapus UMKM ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-700 font-semibold hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-muted">Tidak ada data UMKM.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $umkms->links() }}
</div>
@endsection
