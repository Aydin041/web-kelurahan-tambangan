@extends('layouts.admin')

@section('judul', $proker->exists ? 'Ubah Proker: ' . $proker->judul : 'Tambah Proker Baru')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">
            {{ $proker->exists ? 'Ubah Proker: ' . $proker->judul : 'Tambah Proker Baru' }}
        </h1>
    </div>
    <a href="{{ route('admin.proker.index') }}" class="btn btn-secondary">&larr; Kembali</a>
</div>

<div class="card">
    <div class="card-body" style="padding: 20px;">
        <form
            action="{{ $proker->exists ? route('admin.proker.update', $proker) : route('admin.proker.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @if ($proker->exists)
                @method('PUT')
            @endif

            <div class="grid-2">
                <div class="form-group">
                    <label for="judul" class="form-label">Judul Proker *</label>
                    <input id="judul" type="text" name="judul" value="{{ old('judul', $proker->judul) }}" class="form-control" required>
                    @error('judul') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="slug" class="form-label">Slug Alamat Web</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $proker->slug) }}" class="form-control" placeholder="Kosongkan untuk dibuat otomatis">
                    @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="kategori" class="form-label">Kategori *</label>
                    <select id="kategori" name="kategori" class="form-control" required>
                        @foreach (\App\Models\Proker::KATEGORI as $kode => $label)
                            <option value="{{ $kode }}" {{ old('kategori', $proker->kategori) === $kode ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="urutan" class="form-label">Urutan Tampil</label>
                    <input id="urutan" type="number" name="urutan" min="0" value="{{ old('urutan', $proker->urutan) }}" class="form-control">
                    @error('urutan') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="ringkasan" class="form-label">Ringkasan *</label>
                <textarea id="ringkasan" name="ringkasan" class="form-control" style="min-height: 76px;" required>{{ old('ringkasan', $proker->ringkasan) }}</textarea>
                @error('ringkasan') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="tujuan" class="form-label">Tujuan *</label>
                <textarea id="tujuan" name="tujuan" class="form-control" style="min-height: 76px;" required>{{ old('tujuan', $proker->tujuan) }}</textarea>
                @error('tujuan') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="isi" class="form-label">Isi Penjelasan (teks biasa dengan paragraf) *</label>
                <textarea id="isi" name="isi" class="form-control" style="min-height: 150px;" required>{{ old('isi', $proker->isi) }}</textarea>
                @error('isi') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', $proker->tanggal_mulai?->format('Y-m-d')) }}" class="form-control">
                    @error('tanggal_mulai') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', $proker->tanggal_selesai?->format('Y-m-d')) }}" class="form-control">
                    @error('tanggal_selesai') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="foto_sampul" class="form-label">Foto Sampul (JPG/PNG/WebP, maks. 2 MB)</label>
                    <input id="foto_sampul" type="file" name="foto_sampul" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    @error('foto_sampul') <span class="field-error">{{ $message }}</span> @enderror

                    @if ($proker->fotoUrl())
                        <div style="margin-top: 8px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                            <img src="{{ $proker->fotoUrl() }}" alt="{{ $proker->judul }}" class="produk-thumb">
                            <label class="form-check">
                                <input type="checkbox" name="hapus_foto" value="1">
                                <span>Hapus foto sampul saat disimpan</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label for="status" class="form-label">Status Publikasi *</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach (\App\Models\Proker::STATUS as $kode => $label)
                            <option value="{{ $kode }}" {{ old('status', $proker->status) === $kode ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="actions-inline">
                <button type="submit" class="btn btn-primary">
                    {{ $proker->exists ? 'Simpan Perubahan' : 'Simpan Proker' }}
                </button>
                <a href="{{ route('admin.proker.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
