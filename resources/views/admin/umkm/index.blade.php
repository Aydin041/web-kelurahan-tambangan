@extends('layouts.admin')

@section('judul', 'Kelola UMKM')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Kelola UMKM</h1>
        <p class="section-subtitle">Tambah, ubah, atur status tayang, kelola produk, dan unduh kartu QR.</p>
    </div>
    <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">+ Tambah UMKM</a>
</div>

<div class="filter-bar">
    <form action="{{ route('admin.umkm.index') }}" method="GET" class="grid-2" style="align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="q" class="form-label">Cari UMKM</label>
            <input id="q" type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Nama usaha, pemilik, atau kode QR...">
        </div>
        <div class="actions-inline">
            <select name="kategori" class="form-control" style="flex: 1;" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach ($daftarKategori as $kategori)
                    <option value="{{ $kategori->id }}" {{ (string) $kategoriAktif === (string) $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}{{ $kategori->aktif ? '' : ' (Nonaktif)' }}
                    </option>
                @endforeach
            </select>
            <select name="status" class="form-control" style="flex: 1;" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Umkm::STATUS as $kode => $label)
                    <option value="{{ $kode }}" {{ $statusAktif === $kode ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($cari !== '' || $kategoriAktif !== '' || $statusAktif !== '')
                <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Usaha &amp; Pemilik</th>
                <th>Kategori &amp; Kontak</th>
                <th>Status</th>
                <th>Produk</th>
                <th>Kode QR</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarUmkm as $umkm)
                <tr>
                    <td>
                        <strong>{{ $umkm->nama }}</strong>
                        @if ($umkm->is_dummy)
                            <span class="badge badge-warning">Dummy</span>
                        @endif
                        <br>
                        <span class="card-meta">{{ $umkm->pemilik }}</span>
                    </td>
                    <td>
                        {{ $umkm->labelKategori() }}<br>
                        <span class="card-meta">{{ $umkm->labelKontakMode() }}</span>
                    </td>
                    <td>
                        <span class="badge {{ $umkm->status === 'tayang' ? 'badge-success' : ($umkm->status === 'draf' ? 'badge-warning' : 'badge-danger') }}">
                            {{ $umkm->labelStatus() }}
                        </span>
                        <br>
                        <span class="card-meta">
                            {{ $umkm->persetujuan_pemilik ? 'Disetujui pemilik' : 'Belum disetujui' }}
                        </span>
                    </td>
                    <td>{{ $umkm->produk_count }}</td>
                    <td>
                        <code>{{ $umkm->kode }}</code><br>
                        <a href="{{ route('qr.redirect', $umkm->kode) }}" target="_blank" rel="noopener noreferrer" style="font-size: 0.82rem;">
                            Uji /m/{{ $umkm->kode }}
                        </a>
                    </td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-secondary btn-sm">Ubah</a>
                            <a href="{{ route('admin.umkm.produk.index', $umkm) }}" class="btn btn-secondary btn-sm">Produk</a>
                            <a href="{{ route('admin.umkm.qr.unduh', $umkm) }}" class="btn btn-secondary btn-sm">Unduh QR</a>
                            <a href="{{ route('umkm.cetak-qr', $umkm->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm">Cetak QR</a>
                            <form action="{{ route('admin.umkm.destroy', $umkm) }}" method="POST" style="margin: 0;" onsubmit="return confirm('Hapus UMKM {{ $umkm->nama }} beserta seluruh produknya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="color: var(--text-secondary);">Belum ada UMKM yang cocok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($daftarUmkm->hasPages())
    <div class="pagination-wrap">
        {{ $daftarUmkm->links() }}
    </div>
@endif
@endsection
