@php
    $isEdit = isset($umkm);
@endphp

<div class="space-y-6">
    {{-- Bagian Data Usaha --}}
    <div class="bg-surface border border-border rounded-2xl p-6 space-y-5">
        <h2 class="font-bold text-lg text-ink">Data Usaha</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-semibold text-ink mb-1.5">Nama Usaha *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $umkm->name ?? '') }}" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                @error('name') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-ink mb-1.5">Kategori *</label>
                <select id="category_id" name="category_id" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $umkm->category_id ?? '') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="owner_name" class="block text-sm font-semibold text-ink mb-1.5">Nama Pemilik *</label>
                <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name', $umkm->owner_name ?? '') }}" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                @error('owner_name') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="whatsapp" class="block text-sm font-semibold text-ink mb-1.5">Nomor WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $umkm->whatsapp ?? '') }}" placeholder="081234567890 atau 6281234567890" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                <p class="text-xs text-muted mt-1">Format 08xxxx otomatis diubah menjadi 628xxxx.</p>
                @error('whatsapp') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-ink mb-1.5">Deskripsi Singkat *</label>
            <textarea id="description" name="description" rows="3" maxlength="1000" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">{{ old('description', $umkm->description ?? '') }}</textarea>
            @error('description') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-2">
                <label for="address" class="block text-sm font-semibold text-ink mb-1.5">Alamat Lengkap *</label>
                <input type="text" id="address" name="address" value="{{ old('address', $umkm->address ?? '') }}" required class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                @error('address') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="rt" class="block text-sm font-semibold text-ink mb-1.5">RT</label>
                <input type="text" id="rt" name="rt" maxlength="3" value="{{ old('rt', $umkm->rt ?? '') }}" placeholder="01" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            </div>
            <div>
                <label for="rw" class="block text-sm font-semibold text-ink mb-1.5">RW</label>
                <input type="text" id="rw" name="rw" maxlength="3" value="{{ old('rw', $umkm->rw ?? '') }}" placeholder="02" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
            </div>
        </div>

        <div>
            <label for="opening_hours" class="block text-sm font-semibold text-ink mb-1.5">Jam Buka</label>
            <input type="text" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $umkm->opening_hours ?? '') }}" placeholder="Contoh: 08.00 - 17.00 WIB" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
        </div>
    </div>

    {{-- Bagian Lokasi Peta --}}
    <div class="bg-surface border border-border rounded-2xl p-6 space-y-4">
        <h2 class="font-bold text-lg text-ink">Lokasi di Peta</h2>
        <p class="text-xs text-muted">Klik atau geser pin di peta untuk mengisi koordinat, atau masukkan secara manual.</p>

        <div id="coordinate-picker-map"
             data-default-lat="{{ config('sidiku.map.default_lat') }}"
             data-default-lng="{{ config('sidiku.map.default_lng') }}"
             data-default-zoom="{{ config('sidiku.map.default_zoom') }}"
             class="w-full h-72 rounded-xl border border-border z-10"></div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="latitude" class="block text-sm font-semibold text-ink mb-1.5">Latitude</label>
                <input type="text" id="latitude" name="latitude" value="{{ old('latitude', $umkm->latitude ?? '') }}" placeholder="-7.0500000" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                @error('latitude') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="longitude" class="block text-sm font-semibold text-ink mb-1.5">Longitude</label>
                <input type="text" id="longitude" name="longitude" value="{{ old('longitude', $umkm->longitude ?? '') }}" placeholder="110.3300000" class="w-full rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                @error('longitude') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- Bagian Menu Digital --}}
    <div class="bg-surface border border-border rounded-2xl p-6 space-y-4">
        <h2 class="font-bold text-lg text-ink">Menu Digital (Google Drive)</h2>
        <div>
            <label for="menu_url" class="block text-sm font-semibold text-ink mb-1.5">Tautan Folder Google Drive</label>
            <div class="flex flex-col sm:flex-row gap-2">
                <input type="url" id="menu_url" name="menu_url" value="{{ old('menu_url', $umkm->menu_url ?? '') }}" placeholder="https://drive.google.com/drive/folders/..." class="flex-1 rounded-xl border-border text-sm focus:border-accent focus:ring-accent">
                <button type="button" onclick="const u=document.getElementById('menu_url').value; if(u) window.open(u, '_blank');" class="px-4 py-2.5 rounded-xl border border-accent text-accent text-sm font-semibold hover:bg-soft transition-colors">
                    Tes Tautan
                </button>
            </div>
            <p class="text-xs text-muted mt-1">Wajib diawali <code>https://drive.google.com/</code>. Disarankan memakai tautan folder agar QR tetap berlaku saat isi menu diubah.</p>
            @error('menu_url') <p class="text-xs text-red-700 mt-1">{{ $message }}</p> @enderror
        </div>

        <label class="inline-flex items-center gap-2.5 pt-2 cursor-pointer">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $umkm->is_published ?? false)) class="rounded border-border text-accent focus:ring-accent">
            <span class="text-sm font-semibold text-ink">Terbitkan UMKM ini di halaman publik</span>
        </label>
    </div>
</div>
