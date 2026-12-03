@extends('layouts.admin')

@section('judul', 'Produk UMKM: ' . $umkm->nama)

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Produk &amp; Menu: {{ $umkm->nama }}</h1>
        <p class="section-subtitle">Kelola daftar menu, harga, urutan tampil, dan foto produk.</p>
    </div>
    <div class="actions-inline">
        <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-secondary">Ubah Profil UMKM</a>
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">&larr; Daftar UMKM</a>
    </div>
</div>

<div class="detail-layout">
    <div class="card">
        <div class="card-body" style="padding: 18px;">
            <h2 class="section-title" style="margin-bottom: 12px;">Daftar Produk ({{ $umkm->produk->count() }})</h2>

            @if ($umkm->produk->isEmpty())
                <p style="margin: 0; color: var(--text-secondary);">Belum ada produk untuk UMKM ini.</p>
            @else
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach ($umkm->produk as $produk)
                        <div class="produk-item">
                            <x-inisial-avatar
                                :url="$produk->fotoUrl()"
                                :alt="$produk->nama"
                                :inisial="$produk->inisial()"
                                varian="kotak"
                            />
                            <div class="produk-info">
                                <div class="actions-inline" style="justify-content: space-between;">
                                    <h3 class="produk-nama">{{ $produk->nama }}</h3>
                                    <span class="badge">Urutan {{ $produk->urutan }}</span>
                                </div>
                                <div class="produk-harga">{{ $produk->hargaFormat() }}</div>
                                @if ($produk->keterangan)
                                    <p class="produk-ket">{{ $produk->keterangan }}</p>
                                @endif
                                <div class="actions-inline" style="margin-top: 10px;">
                                    <a href="{{ route('admin.umkm.produk.edit', [$umkm, $produk]) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                    <form
                                        action="{{ route('admin.umkm.produk.destroy', [$umkm, $produk]) }}"
                                        method="POST"
                                        style="margin: 0;"
                                        onsubmit="return confirm('Hapus produk {{ $produk->nama }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 18px;">
            <h2 class="section-title" style="margin-bottom: 12px;">
                {{ $produkEdit ? 'Ubah Produk: ' . $produkEdit->nama : 'Tambah Produk Baru' }}
            </h2>

            <form
                action="{{ $produkEdit ? route('admin.umkm.produk.update', [$umkm, $produkEdit]) : route('admin.umkm.produk.store', $umkm) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($produkEdit)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="nama" class="form-label">Nama Produk / Menu *</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $produkEdit?->nama) }}" class="form-control" required>
                    @error('nama') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="harga" class="form-label">Harga (Rupiah) *</label>
                        <input id="harga" type="number" name="harga" min="0" value="{{ old('harga', $produkEdit?->harga) }}" class="form-control" required>
                        @error('harga') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="urutan" class="form-label">Urutan Tampil</label>
                        <input id="urutan" type="number" name="urutan" min="0" value="{{ old('urutan', $produkEdit?->urutan ?? ($umkm->produk->count() + 1)) }}" class="form-control">
                        @error('urutan') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan" class="form-label">Keterangan Singkat</label>
                    <textarea id="keterangan" name="keterangan" class="form-control" style="min-height: 76px;">{{ old('keterangan', $produkEdit?->keterangan) }}</textarea>
                    @error('keterangan') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="foto" class="form-label">Foto Produk (JPG/PNG/WebP, maks. 2 MB)</label>
                    <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    @error('foto') <span class="field-error">{{ $message }}</span> @enderror

                    @if ($produkEdit?->fotoUrl())
                        <div style="margin-top: 8px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <img src="{{ $produkEdit->fotoUrl() }}" alt="{{ $produkEdit->nama }}" class="produk-thumb">
                            <label class="form-check">
                                <input type="checkbox" name="hapus_foto" value="1">
                                <span>Hapus foto produk</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="actions-inline">
                    <button type="submit" class="btn btn-primary">
                        {{ $produkEdit ? 'Simpan Produk' : 'Tambah Produk' }}
                    </button>
                    @if ($produkEdit)
                        <a href="{{ route('admin.umkm.produk.index', $umkm) }}" class="btn btn-secondary">Batal Ubah</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
