@extends('layouts.publik')

@section('judul', 'Kontak & Aspirasi Warga — Portal UMKM Kelurahan Tambangan')

@section('konten')
<section class="section section-white">
    <div class="container">
        <div class="section-header">
            <div>
                <h1 class="section-title" style="font-size: 1.7rem;">Kontak &amp; Aspirasi Warga</h1>
                <p class="section-subtitle">
                    Informasi kontak Kelurahan Tambangan serta formulir aspirasi warga terkait lingkungan dan UMKM.
                </p>
            </div>
        </div>

        <div class="detail-layout">
            <div class="card">
                <div class="card-body" style="padding: 22px;">
                    <h2 class="section-title" style="font-size: 1.25rem; margin-bottom: 6px;">Kirim Aspirasi</h2>
                    <p class="section-subtitle" style="margin: 0 0 16px;">
                        Formulir ini tidak meminta NIK, KK, atau foto KTP. Panjang pesan 10–1000 karakter.
                    </p>

                    <x-flash />

                    <form action="{{ route('kontak.store') }}" method="POST">
                        @csrf

                        <div class="hidden-field" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="nama" class="form-label">Nama (Opsional)</label>
                                <input id="nama" type="text" name="nama" value="{{ old('nama') }}" class="form-control" placeholder="Boleh dikosongkan">
                                @error('nama') <span class="field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="rw" class="form-label">RW (Opsional)</label>
                                <input id="rw" type="text" name="rw" value="{{ old('rw') }}" class="form-control" placeholder="Contoh: 02">
                                @error('rw') <span class="field-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="kategori" class="form-label">Kategori Aspirasi *</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="">— Pilih Kategori —</option>
                                @foreach ($daftarKategori as $kategori)
                                    <option value="{{ $kategori }}" {{ old('kategori') === $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-group">
                            <label for="pesan" class="form-label">Pesan Aspirasi * (10–1000 karakter)</label>
                            <textarea id="pesan" name="pesan" class="form-control" style="min-height: 130px;" required>{{ old('pesan') }}</textarea>
                            @error('pesan') <span class="field-error">{{ $message }}</span> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Aspirasi</button>
                    </form>
                </div>
            </div>

            <aside class="detail-sidebar">
                <div class="info-panel">
                    <h2 style="font-size: 1.1rem; margin-bottom: 10px;">Kontak Kelurahan Tambangan</h2>
                    <p style="margin: 0 0 10px;">
                        <strong>Alamat:</strong><br>
                        {{ $alamatKelurahan }}
                    </p>
                    <p style="margin: 0 0 14px;">
                        <strong>Nomor Kontak:</strong><br>
                        {{ $kontakKelurahan ?: 'Belum diatur oleh pengelola' }}
                    </p>
                    <div class="actions-inline">
                        @if (filled($kontakKelurahan))
                            <a
                                href="https://wa.me/{{ $kontakKelurahan }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-whatsapp btn-sm"
                                style="width: 100%;"
                            >
                                Hubungi via WhatsApp
                            </a>
                        @endif
                        <a
                            href="{{ $tautanResmi }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-secondary btn-sm"
                            style="width: 100%;"
                        >
                            Situs Resmi Kelurahan
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection
