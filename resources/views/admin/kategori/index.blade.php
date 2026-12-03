@extends('layouts.admin')

@section('judul', 'Kelola Kategori UMKM')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Kategori UMKM</h1>
        <p class="section-subtitle">Tambah, ubah nama, atur urutan, atau aktif/nonaktifkan kategori UMKM.</p>
    </div>
</div>

<div class="detail-layout">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Nama Kategori</th>
                    <th>UMKM</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($daftarKategori as $kategori)
                    <tr>
                        <td>{{ $kategori->urutan }}</td>
                        <td>
                            <strong>{{ $kategori->nama }}</strong>
                            @if ($kategori->kunci)
                                <span class="badge badge-accent">Bawaan</span>
                            @endif
                            <br>
                            <span class="card-meta"><code>{{ $kategori->slug }}</code></span>
                        </td>
                        <td>{{ $kategori->umkm_count }}</td>
                        <td>
                            <span class="badge {{ $kategori->aktif ? 'badge-success' : 'badge-danger' }}">
                                {{ $kategori->aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="actions-inline">
                                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                @if (! $kategori->kunci)
                                    <form action="{{ route('admin.kategori.toggle', $kategori) }}" method="POST" style="margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-secondary btn-sm">
                                            {{ $kategori->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form
                                        action="{{ route('admin.kategori.destroy', $kategori) }}"
                                        method="POST"
                                        style="margin: 0;"
                                        onsubmit="return confirm('Hapus kategori {{ $kategori->nama }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card">
        <div class="card-body" style="padding: 18px;">
            <h2 class="section-title" style="font-size: 1.2rem; margin-bottom: 12px;">
                {{ $kategoriEdit ? 'Ubah Kategori: ' . $kategoriEdit->nama : 'Tambah Kategori Baru' }}
            </h2>

            <form
                action="{{ $kategoriEdit ? route('admin.kategori.update', $kategoriEdit) : route('admin.kategori.store') }}"
                method="POST"
            >
                @csrf
                @if ($kategoriEdit)
                    @method('PUT')
                @endif

                <div class="form-group">
                    <label for="nama" class="form-label">Nama Kategori *</label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama', $kategoriEdit?->nama) }}" class="form-control" required>
                    @error('nama') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="urutan" class="form-label">Urutan Tampil</label>
                    <input id="urutan" type="number" name="urutan" min="0" value="{{ old('urutan', $kategoriEdit?->urutan ?? ($daftarKategori->max('urutan') + 1)) }}" class="form-control">
                    @error('urutan') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                @if (! $kategoriEdit || ! $kategoriEdit->kunci)
                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="aktif" value="1" {{ old('aktif', $kategoriEdit?->aktif ?? true) ? 'checked' : '' }}>
                            <span>Kategori aktif (ditawarkan di formulir UMKM)</span>
                        </label>
                        @error('aktif') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                @else
                    <input type="hidden" name="aktif" value="1">
                    <p class="form-help" style="margin-bottom: 14px;">
                        Kategori bawaan berkunci selalu aktif dan tidak dapat dihapus.
                    </p>
                @endif

                <div class="actions-inline">
                    <button type="submit" class="btn btn-primary">
                        {{ $kategoriEdit ? 'Simpan Perubahan' : 'Tambah Kategori' }}
                    </button>
                    @if ($kategoriEdit)
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">Batal</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
