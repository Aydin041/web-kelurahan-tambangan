@extends('layouts.admin')

@section('judul', $galeri->exists ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">
            {{ $galeri->exists ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri' }}
        </h1>
    </div>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card" style="max-width: 720px;">
    <div class="card-body" style="padding: 20px;">
        <form
            action="{{ $galeri->exists ? route('admin.galeri.update', $galeri) : route('admin.galeri.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if ($galeri->exists)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="judul" class="form-label">Judul Foto *</label>
                <input id="judul" type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" class="form-control" required>
                @error('judul') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="kategori" class="form-label">Kategori *</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        @foreach (\App\Models\Galeri::KATEGORI as $kode => $label)
                            <option value="{{ $kode }}" {{ old('kategori', $galeri->kategori) === $kode ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="proker_id" class="form-label">Tautkan ke Proker (Opsional)</label>
                    <select id="proker_id" name="proker_id" class="form-control">
                        <option value="">— Tidak ditautkan —</option>
                        @foreach ($daftarProker as $proker)
                            <option value="{{ $proker->id }}" {{ (string) old('proker_id', $galeri->proker_id) === (string) $proker->id ? 'selected' : '' }}>
                                {{ $proker->judul }}
                            </option>
                        @endforeach
                    </select>
                    @error('proker_id') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="tanggal_kegiatan" class="form-label">Tanggal Kegiatan</label>
                    <input id="tanggal_kegiatan" type="date" name="tanggal_kegiatan" value="{{ old('tanggal_kegiatan', $galeri->tanggal_kegiatan?->format('Y-m-d')) }}" class="form-control">
                    @error('tanggal_kegiatan') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status Publikasi *</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach (\App\Models\Galeri::STATUS as $kode => $label)
                            <option value="{{ $kode }}" {{ old('status', $galeri->status) === $kode ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">
                    Foto Kegiatan {{ $galeri->exists ? '(kosongkan jika tetap)' : '*' }} (JPG/PNG/WebP, maks. 2 MB)
                </label>
                <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="form-control" {{ $galeri->exists ? '' : 'required' }}>
                @error('foto') <span class="field-error">{{ $message }}</span> @enderror

                @if ($galeri->fotoUrl())
                    <div style="margin-top: 8px;">
                        <img src="{{ $galeri->fotoUrl() }}" alt="{{ $galeri->judul }}" class="produk-thumb">
                    </div>
                @endif
            </div>

            <div class="actions-inline">
                <button type="submit" class="btn btn-primary">
                    {{ $galeri->exists ? 'Simpan Perubahan' : 'Unggah Foto' }}
                </button>
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
