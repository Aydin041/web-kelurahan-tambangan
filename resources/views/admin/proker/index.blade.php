@extends('layouts.admin')

@section('judul', 'Kelola Proker KKN')

@section('konten')
<div class="section-header">
    <div>
        <h1 class="section-title" style="font-size: 1.55rem;">Kelola Proker KKN</h1>
        <p class="section-subtitle">Tambah, ubah, atur urutan, dan tayangkan program kerja KKN.</p>
    </div>
    <a href="{{ route('admin.proker.create') }}" class="btn btn-primary">+ Tambah Proker</a>
</div>

<div class="filter-bar">
    <form action="{{ route('admin.proker.index') }}" method="GET" class="grid-2" style="align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="q" class="form-label">Cari Proker</label>
            <input id="q" type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Judul atau ringkasan...">
        </div>
        <div class="actions-inline">
            <select name="kategori" class="form-control" style="flex: 1;" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                @foreach (\App\Models\Proker::KATEGORI as $kode => $label)
                    <option value="{{ $kode }}" {{ $kategoriAktif === $kode ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status" class="form-control" style="flex: 1;" aria-label="Filter status">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Proker::STATUS as $kode => $label)
                    <option value="{{ $kode }}" {{ $statusAktif === $kode ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
            @if ($cari !== '' || $kategoriAktif !== '' || $statusAktif !== '')
                <a href="{{ route('admin.proker.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Urutan</th>
                <th>Judul Proker</th>
                <th>Kategori</th>
                <th>Status</th>
                <th>Galeri</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarProker as $proker)
                <tr>
                    <td>{{ $proker->urutan }}</td>
                    <td>
                        <strong>{{ $proker->judul }}</strong>
                        @if ($proker->is_dummy)
                            <span class="badge badge-warning">Dummy</span>
                        @endif
                        <br>
                        <span class="card-meta">{{ \Illuminate\Support\Str::limit($proker->ringkasan, 70) }}</span>
                    </td>
                    <td>{{ $proker->labelKategori() }}</td>
                    <td>
                        <span class="badge {{ $proker->status === 'tayang' ? 'badge-success' : 'badge-warning' }}">
                            {{ $proker->labelStatus() }}
                        </span>
                    </td>
                    <td>{{ $proker->galeri_count }}</td>
                    <td>
                        <div class="actions-inline">
                            <a href="{{ route('admin.proker.edit', $proker) }}" class="btn btn-secondary btn-sm">Ubah</a>
                            <form
                                action="{{ route('admin.proker.destroy', $proker) }}"
                                method="POST"
                                style="margin: 0;"
                                onsubmit="return confirm('Hapus proker {{ $proker->judul }}?');"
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
                    <td colspan="6" style="color: var(--text-secondary);">Belum ada proker yang cocok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($daftarProker->hasPages())
    <div class="pagination-wrap">
        {{ $daftarProker->links() }}
    </div>
@endif
@endsection
