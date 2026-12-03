@extends('layouts.admin')

@section('judul', 'Pengaturan Situs')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Pengaturan Situs</h1>
        <p class="section-subtitle">Khusus Super Admin: kelola kontak kelurahan, tautan resmi, dan foto selayang pandang.</p>
    </div>
</div>

<div class="card" style="max-width: 760px;">
    <div class="card-body" style="padding: 20px;">
        <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="kontak_kelurahan" class="form-label">Nomor Kontak Kelurahan (Format 62xxxxxxxxxx)</label>
                <input
                    id="kontak_kelurahan"
                    type="text"
                    name="kontak_kelurahan"
                    value="{{ old('kontak_kelurahan', $kontakKelurahan) }}"
                    class="form-control"
                    placeholder="6281234567890"
                >
                <span class="form-help">
                    Dipakai untuk mode kontak <strong>Via Kelurahan</strong> pada UMKM serta ditampilkan di halaman Kontak.
                </span>
                @error('kontak_kelurahan') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="alamat_kelurahan" class="form-label">Alamat Kantor Kelurahan</label>
                <textarea id="alamat_kelurahan" name="alamat_kelurahan" class="form-control" style="min-height: 76px;" placeholder="Jl. Raya Tambangan, Kec. Mijen, Kota Semarang">{{ old('alamat_kelurahan', $alamatKelurahan) }}</textarea>
                @error('alamat_kelurahan') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="grid-2">
                <div class="form-group">
                    <label for="tautan_resmi" class="form-label">Tautan Situs Resmi Kelurahan</label>
                    <input id="tautan_resmi" type="url" name="tautan_resmi" value="{{ old('tautan_resmi', $tautanResmi) }}" class="form-control">
                    @error('tautan_resmi') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="tautan_iumk" class="form-label">Tautan Informasi IUMK</label>
                    <input id="tautan_iumk" type="url" name="tautan_iumk" value="{{ old('tautan_iumk', $tautanIumk) }}" class="form-control">
                    @error('tautan_iumk') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="foto_selayang_pandang" class="form-label">Foto Selayang Pandang Beranda (JPG/PNG/WebP, maks. 2 MB)</label>
                <input id="foto_selayang_pandang" type="file" name="foto_selayang_pandang" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                @error('foto_selayang_pandang') <span class="field-error">{{ $message }}</span> @enderror

                @if (filled($fotoSelayangPandang))
                    @php
                        $fotoUrl = str_starts_with($fotoSelayangPandang, 'img/')
                            ? asset($fotoSelayangPandang)
                            : asset('uploads/' . $fotoSelayangPandang);
                    @endphp
                    <div style="margin-top: 8px; display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <img src="{{ $fotoUrl }}" alt="Foto selayang pandang" class="produk-thumb">
                        <label class="form-check">
                            <input type="checkbox" name="hapus_foto" value="1">
                            <span>Hapus foto selayang pandang saat disimpan</span>
                        </label>
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
