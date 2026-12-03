@extends('layouts.admin')

@section('judul', 'Dashboard Admin')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Dashboard Admin</h1>
        <p class="section-subtitle">
            Halo, {{ auth()->user()->name }}. Peran Anda: <strong>{{ auth()->user()->role }}</strong>.
        </p>
    </div>
    @can('umkm.kelola')
        <a href="{{ route('admin.umkm.create') }}" class="btn btn-primary">
            + Tambah UMKM
        </a>
    @endcan
</div>

<div class="hero-stats" style="margin-top: 0; margin-bottom: 24px;">
    <div class="stat-box">
        <div class="stat-value">{{ $ringkasan['umkm_total'] }}</div>
        <div class="stat-label">Total UMKM ({{ $ringkasan['umkm_tayang'] }} tayang)</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ $ringkasan['produk_total'] }}</div>
        <div class="stat-label">Total Produk / Menu</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ $ringkasan['galeri_total'] }}</div>
        <div class="stat-label">Foto Galeri</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ $ringkasan['proker_total'] }}</div>
        <div class="stat-label">Proker ({{ $ringkasan['aspirasi_baru'] }} aspirasi baru)</div>
    </div>
</div>

<div class="section-header">
    <h2 class="section-title">UMKM Terbaru</h2>
    @can('umkm.kelola')
        <a href="{{ route('admin.umkm.index') }}" class="btn btn-secondary btn-sm">Kelola Semua UMKM</a>
    @endcan
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama Usaha</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Produk</th>
                <th>Kode QR</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($umkmTerbaru as $umkm)
                <tr>
                    <td>
                        <strong>{{ $umkm->nama }}</strong><br>
                        <span class="card-meta">{{ $umkm->pemilik }}</span>
                    </td>
                    <td>{{ $umkm->labelKategori() }}</td>
                    <td>
                        <span class="badge {{ $umkm->status === 'tayang' ? 'badge-success' : ($umkm->status === 'draf' ? 'badge-warning' : 'badge-danger') }}">
                            {{ $umkm->labelStatus() }}
                        </span>
                    </td>
                    <td>{{ $umkm->produk_count }}</td>
                    <td><code>{{ $umkm->kode }}</code></td>
                    <td>
                        @can('umkm.kelola')
                            <div class="actions-inline">
                                <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <a href="{{ route('admin.umkm.produk.index', $umkm) }}" class="btn btn-secondary btn-sm">Produk</a>
                            </div>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="color: var(--text-secondary);">Belum ada data UMKM.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
