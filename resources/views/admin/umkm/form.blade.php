@extends('layouts.admin')

@section('judul', $umkm->exists ? 'Ubah UMKM: ' . $umkm->nama : 'Tambah UMKM Baru')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">
            {{ $umkm->exists ? 'Ubah UMKM: ' . $umkm->nama : 'Tambah UMKM Baru' }}
        </h1>
        <p class="section-subtitle">
            @if ($umkm->exists)
                Kode QR tetap: <code>{{ $umkm->kode }}</code> ({{ $umkm->urlQr() }})
            @else
                Kode QR tetap akan dibuat otomatis dan tidak berubah meski nama atau slug diubah.
            @endif
        </p>
    </div>
    <div class="actions-inline">
        @if ($umkm->exists)
            <a href="{{ route('admin.umkm.produk.index', $umkm) }}" class="btn btn-secondary">
                Kelola Produk ({{ $umkm->produk->count() }})
            </a>
        @endif
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">&larr; Kembali</a>
    </div>
</div>

<div class="detail-layout">
    <div class="card">
        <div class="card-body" style="padding: 20px;">
            <form
                action="{{ $umkm->exists ? route('admin.umkm.update', $umkm) : route('admin.umkm.store') }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf
                @if ($umkm->exists)
                    @method('PUT')
                @endif

                <div class="grid-2">
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Usaha *</label>
                        <input id="nama" type="text" name="nama" value="{{ old('nama', $umkm->nama) }}" class="form-control" required>
                        @error('nama') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="pemilik" class="form-label">Nama Pemilik *</label>
                        <input id="pemilik" type="text" name="pemilik" value="{{ old('pemilik', $umkm->pemilik) }}" class="form-control" required>
                        @error('pemilik') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="kategori_id" class="form-label">Kategori *</label>
                        <select id="kategori_id" name="kategori_id" class="form-control" required>
                            @foreach ($daftarKategori as $kategori)
                                <option value="{{ $kategori->id }}" {{ (string) old('kategori_id', $umkm->kategori_id) === (string) $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama }}{{ $kategori->aktif ? '' : ' (Nonaktif)' }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="slug" class="form-label">Slug Alamat Web</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $umkm->slug) }}" class="form-control" placeholder="Kosongkan untuk dibuat otomatis">
                        <span class="form-help">Mengubah slug tidak mengubah alamat QR tetap /m/kode.</span>
                        @error('slug') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">Deskripsi Usaha *</label>
                    <textarea id="deskripsi" name="deskripsi" class="form-control" required>{{ old('deskripsi', $umkm->deskripsi) }}</textarea>
                    @error('deskripsi') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat Lengkap *</label>
                    <textarea id="alamat" name="alamat" class="form-control" style="min-height: 76px;" required>{{ old('alamat', $umkm->alamat) }}</textarea>
                    @error('alamat') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="rt" class="form-label">RT</label>
                        <input id="rt" type="text" name="rt" value="{{ old('rt', $umkm->rt) }}" class="form-control" placeholder="Contoh: 01">
                        @error('rt') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="rw" class="form-label">RW</label>
                        <input id="rw" type="text" name="rw" value="{{ old('rw', $umkm->rw) }}" class="form-control" placeholder="Contoh: 03">
                        @error('rw') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="jam_operasional" class="form-label">Jam Operasional</label>
                        <input id="jam_operasional" type="text" name="jam_operasional" value="{{ old('jam_operasional', $umkm->jam_operasional) }}" class="form-control" placeholder="Contoh: Senin–Sabtu, 08.00–17.00 WIB">
                        @error('jam_operasional') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label for="maps_url" class="form-label">Tautan Google Maps</label>
                        <input id="maps_url" type="url" name="maps_url" value="{{ old('maps_url', $umkm->maps_url) }}" class="form-control" placeholder="https://maps.google.com/...">
                        @error('maps_url') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label for="kontak_mode" class="form-label">Mode Kontak *</label>
                        <select id="kontak_mode" name="kontak_mode" class="form-control" data-kontak-mode required>
                            @foreach (\App\Models\Umkm::KONTAK_MODE as $kode => $label)
                                <option value="{{ $kode }}" {{ old('kontak_mode', $umkm->kontak_mode) === $kode ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('kontak_mode') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group" data-wa-group>
                        <label for="wa_nomor" class="form-label">Nomor WhatsApp (62xxxxxxxxxx)</label>
                        <input id="wa_nomor" type="text" name="wa_nomor" value="{{ old('wa_nomor', $umkm->wa_nomor) }}" class="form-control" placeholder="6281234567890">
                        <span class="form-help">Wajib diisi saat mode WhatsApp dipilih.</span>
                        @error('wa_nomor') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="alert alert-warning" data-kelurahan-info>
                    @if (filled($kontakKelurahan))
                        Mode <strong>Via Kelurahan</strong> akan menampilkan kontak resmi kelurahan: <strong>{{ $kontakKelurahan }}</strong>.
                    @else
                        Nomor kontak kelurahan pada Pengaturan belum terisi, sehingga mode <strong>Via Kelurahan</strong> belum dapat dipilih.
                    @endif
                </div>

                <div class="form-group">
                    <label for="menu_pdf_url" class="form-label">Tautan Menu PDF (Opsional)</label>
                    <input id="menu_pdf_url" type="url" name="menu_pdf_url" value="{{ old('menu_pdf_url', $umkm->menu_pdf_url) }}" class="form-control" placeholder="https://...">
                    <span class="form-help">Jika diisi dan UMKM berstatus Tayang, scan QR /m/kode akan langsung diarahkan ke PDF ini.</span>
                    @error('menu_pdf_url') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="foto_utama" class="form-label">Foto Utama (JPG/PNG/WebP, maks. 2 MB)</label>
                    <input id="foto_utama" type="file" name="foto_utama" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    @error('foto_utama') <span class="field-error">{{ $message }}</span> @enderror

                    @if ($umkm->fotoUrl())
                        <div style="margin-top: 8px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                            <img src="{{ $umkm->fotoUrl() }}" alt="{{ $umkm->nama }}" class="produk-thumb">
                            <label class="form-check">
                                <input type="checkbox" name="hapus_foto" value="1">
                                <span>Hapus foto utama saat disimpan</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-check">
                            <input
                                type="checkbox"
                                name="persetujuan_pemilik"
                                value="1"
                                {{ old('persetujuan_pemilik', $umkm->persetujuan_pemilik) ? 'checked' : '' }}
                            >
                            <span><strong>Persetujuan pemilik sudah diperoleh</strong> (wajib sebelum UMKM berstatus Tayang)</span>
                        </label>
                        @error('persetujuan_pemilik') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">Status Publikasi *</label>
                        <select id="status" name="status" class="form-control" required>
                            @foreach (\App\Models\Umkm::STATUS as $kode => $label)
                                <option value="{{ $kode }}" {{ old('status', $umkm->status) === $kode ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="actions-inline">
                    <button type="submit" class="btn btn-primary">
                        {{ $umkm->exists ? 'Simpan Perubahan' : 'Simpan UMKM' }}
                    </button>
                    <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <aside style="display: flex; flex-direction: column; gap: 16px;">
        @if ($umkm->exists && $qrSvg)
            <div class="qr-box">
                <h2 style="margin: 0; font-size: 1.05rem;">QR Menu Tetap</h2>
                <div class="qr-svg-wrap">{!! $qrSvg !!}</div>
                <div style="font-size: 0.85rem; color: var(--text-secondary); word-break: break-all;">
                    Kode: <strong>{{ $umkm->kode }}</strong><br>
                    {{ $umkm->urlQr() }}
                </div>
                <div class="actions-inline" style="width: 100%; justify-content: center;">
                    <a href="{{ route('admin.umkm.qr.unduh', $umkm) }}" class="btn btn-primary btn-sm">Unduh SVG</a>
                    <a href="{{ route('umkm.cetak-qr', $umkm->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">Cetak Kartu QR</a>
                </div>
                @if ($umkm->status === 'tayang')
                    <a href="{{ route('umkm.show', $umkm->slug) }}" target="_blank" rel="noopener noreferrer" style="font-size: 0.88rem;">
                        Lihat halaman publik &rarr;
                    </a>
                @endif
            </div>
        @endif

        <div class="info-panel">
            <h3 style="font-size: 1rem; margin-bottom: 6px;">Catatan Moderasi</h3>
            <p style="margin: 0; font-size: 0.9rem; color: var(--text-secondary);">
                Halaman publik hanya menampilkan UMKM berstatus <strong>Tayang</strong>. Sistem menolak penayangan jika kotak persetujuan pemilik belum dicentang.
            </p>
        </div>
    </aside>
</div>
@endsection
