@extends('layouts.admin')

@section('judul', 'Kelola Galeri Kegiatan')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Kelola Galeri Kegiatan</h1>
        <p class="section-subtitle">Unggah dan kelola foto dokumentasi kegiatan KKN dan UMKM.</p>
    </div>
    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">+ Tambah Foto</a>
</div>

<div class="filter-bar">
    <form action="{{ route('admin.galeri.index') }}" method="GET" class="grid-2" style="align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="q" class="form-label">Cari Foto</label>
            <input id="q" type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Judul foto...">
        </div>
        <div class="actions-inline">
            <select name="kategori" class="form-control" style="flex: 1;" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach (\App\Models\Galeri::KATEGORI as $kode => $label)
                    <option value="{{ $kode }}" {{ $kategoriAktif === $kode ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control" style="flex: 1;" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Galeri::STATUS as $kode => $label)
                    <option value="{{ $kode }}" {{ $statusAktif === $kode ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($cari !== '' || $kategoriAktif !== '' || $statusAktif !== '')
                <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Foto</th>
                <th>Judul &amp; Proker</th>
                <th>Kategori</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarGaleri as $galeri)
                <tr>
                    <td>
                        <x-inisial-avatar
                            :url="$galeri->fotoUrl()"
                            :alt="$galeri->judul"
                            :inisial="$galeri->inisial()"
                            varian="kotak"
                        />
                    </td>
                    <td>
                        <strong>{{ $galeri->judul }}</strong>
                        @if ($galeri->is_dummy)
                            <span class="badge badge-warning">Dummy</span>
                        @endif
                        @if ($galeri->proker)
                            <br><span class="card-meta">Proker: {{ $galeri->proker->judul }}</span>
                        @endif
                    </td>
                    <td>{{ $galeri->labelKategori() }}</td>
                    <td>{{ $galeri->tanggal_kegiatan?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $galeri->status === 'tayang' ? 'badge-success' : 'badge-danger' }}">
                            {{ $galeri->labelStatus() }}
                        </span>
                    </td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-secondary btn-sm">Ubah</a>
                            <form
                                action="{{ route('admin.galeri.destroy', $galeri) }}"
                                method="POST"
                                style="margin: 0;"
                                onsubmit="return confirm('Hapus foto {{ $galeri->judul }}?');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="color: var(--text-secondary);">Belum ada foto galeri.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($daftarGaleri->hasPages())
    <div class="pagination-wrap">
        {{ $daftarGaleri->links() }}
    </div>
@endif
@endsection
