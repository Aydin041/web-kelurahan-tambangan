@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-extrabold text-ink">Kelola Kategori</h1>
    <p class="text-sm text-muted mt-1">Atur kategori usaha yang tampil di katalog publik.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-surface border border-border rounded-2xl p-6 h-fit">
        <h2 class="font-bold text-ink mb-4">Tambah Kategori</h2>
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-semibold text-ink mb-1">Nama Kategori *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                @error('name') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-semibold text-ink mb-1">Urutan</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-accent text-white text-sm font-semibold hover:bg-accent-dark">
                Tambah Kategori
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-surface border border-border rounded-2xl overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-bg border-b border-border text-xs uppercase text-muted">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Nama</th>
                    <th class="px-5 py-3.5 font-semibold">Urutan</th>
                    <th class="px-5 py-3.5 font-semibold">Jumlah UMKM</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @foreach ($categories as $category)
                    <tr>
                        <td class="px-5 py-3.5">
                            <form method="POST" action="{{ route('admin.kategori.update', $category) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="name" value="{{ $category->name }}" required class="rounded-lg border-border text-sm py-1.5 px-2.5 w-40 focus:border-accent focus:ring-accent">
                                <input type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" class="rounded-lg border-border text-sm py-1.5 px-2 w-16 focus:border-accent focus:ring-accent">
                                <button type="submit" class="text-xs font-semibold text-accent hover:underline">Simpan</button>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-muted">{{ $category->sort_order }}</td>
                        <td class="px-5 py-3.5 text-muted">{{ $category->umkms_count }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="{{ route('admin.kategori.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
